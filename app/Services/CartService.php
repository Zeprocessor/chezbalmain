<?php

namespace App\Services;

use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CartService
{
    /**
     * Cart count memoised for the current request.
     *
     * The service is a singleton and the counter is read by every layout, so
     * without this the same COUNT query ran on each rendered view.
     */
    protected ?int $cachedCount = null;

    /**
     * Forget the memoised counter after a change to the cart
     */
    protected function forgetCachedCount(): void
    {
        $this->cachedCount = null;
    }

    /**
     * Get the current session ID for guest cart
     */
    protected function getSessionId(): string
    {
        if (!Session::has('cart_session_id')) {
            Session::put('cart_session_id', uniqid('cart_', true));
        }

        return Session::get('cart_session_id');
    }

    /**
     * Add product to cart
     */
    public function addToCart(int $productId, ?int $variantId = null, int $quantity = 1): bool
    {
        $product = Product::find($productId);

        if (!$product || !$product->is_active) {
            return false;
        }

        // Verify variant exists if provided
        if ($variantId) {
            $variant = ProductVariant::where('id', $variantId)
                ->where('product_id', $productId)
                ->first();

            if (!$variant) {
                return false;
            }

            // Check variant stock
            if ($variant->quantity < $quantity) {
                return false;
            }
        } else {
            // Check product stock
            if ($product->quantity < $quantity) {
                return false;
            }
        }

        $userId = Auth::id();
        $sessionId = $userId ? null : $this->getSessionId();

        // Check if item already exists in cart
        $existingItem = CartItem::where(function ($query) use ($userId, $sessionId) {
                if ($userId) {
                    $query->where('user_id', $userId);
                } else {
                    $query->where('session_id', $sessionId);
                }
            })
            ->where('product_id', $productId)
            ->where('product_variant_id', $variantId)
            ->first();

        if ($existingItem) {
            // Update quantity
            $newQuantity = $existingItem->quantity + $quantity;

            // Check stock for new total quantity
            $stockAvailable = $variantId
                ? $variant->quantity
                : $product->quantity;

            if ($newQuantity > $stockAvailable) {
                return false;
            }

            $existingItem->update(['quantity' => $newQuantity]);
        } else {
            // Create new cart item
            CartItem::create([
                'user_id' => $userId,
                'session_id' => $sessionId,
                'product_id' => $productId,
                'product_variant_id' => $variantId,
                'quantity' => $quantity,
            ]);
        }

        $this->forgetCachedCount();

        return true;
    }

    /**
     * Update cart item quantity
     */
    public function updateQuantity(int $cartItemId, int $quantity): bool
    {
        if ($quantity < 1) {
            return $this->removeFromCart($cartItemId);
        }

        $cartItem = $this->findCartItem($cartItemId);

        if (!$cartItem) {
            return false;
        }

        // Check stock
        $stockAvailable = $cartItem->product_variant_id
            ? $cartItem->variant->quantity
            : $cartItem->product->quantity;

        if ($quantity > $stockAvailable) {
            return false;
        }

        $cartItem->update(['quantity' => $quantity]);

        $this->forgetCachedCount();

        return true;
    }

    /**
     * Remove item from cart
     */
    public function removeFromCart(int $cartItemId): bool
    {
        $cartItem = $this->findCartItem($cartItemId);

        if (!$cartItem) {
            return false;
        }

        $cartItem->delete();

        $this->forgetCachedCount();

        return true;
    }

    /**
     * Clear entire cart
     */
    public function clearCart(): bool
    {
        $userId = Auth::id();
        $sessionId = $userId ? null : $this->getSessionId();

        CartItem::where(function ($query) use ($userId, $sessionId) {
            if ($userId) {
                $query->where('user_id', $userId);
            } else {
                $query->where('session_id', $sessionId);
            }
        })->delete();

        $this->forgetCachedCount();

        return true;
    }

    /**
     * Get all cart items for current user/session
     */
    public function getCartItems()
    {
        $userId = Auth::id();
        $sessionId = $userId ? null : $this->getSessionId();

        return CartItem::with(['product.images', 'variant'])
            ->where(function ($query) use ($userId, $sessionId) {
                if ($userId) {
                    $query->where('user_id', $userId);
                } else {
                    $query->where('session_id', $sessionId);
                }
            })
            ->get();
    }

    /**
     * Get cart total (subtotal)
     */
    public function getCartTotal(): float
    {
        $items = $this->getCartItems();
        $total = 0;

        foreach ($items as $item) {
            if (!$item->product) {
                continue;
            }

            $total += $item->product->price * $item->quantity;
        }

        return round($total, 2);
    }

    /**
     * Get cart count (total items)
     */
    public function getCartCount(): int
    {
        if ($this->cachedCount !== null) {
            return $this->cachedCount;
        }

        $userId = Auth::id();
        $sessionId = $userId ? null : $this->getSessionId();

        return $this->cachedCount = (int) CartItem::where(function ($query) use ($userId, $sessionId) {
            if ($userId) {
                $query->where('user_id', $userId);
            } else {
                $query->where('session_id', $sessionId);
            }
        })->sum('quantity');
    }

    /**
     * Shipping cost for a given subtotal.
     *
     * Free above the `free_shipping_threshold` setting (0 disables the rule).
     */
    public function getShippingCost(?float $subtotal = null): float
    {
        $subtotal = $subtotal ?? $this->getCartTotal();

        if ($subtotal <= 0) {
            return 0.0;
        }

        $threshold = (float) Setting::get('free_shipping_threshold', 0);

        if ($threshold > 0 && $subtotal >= $threshold) {
            return 0.0;
        }

        return (float) Setting::get('standard_shipping_cost', 0);
    }

    /**
     * Apply a coupon code to the current cart.
     *
     * @return array{success: bool, message: string}
     */
    public function applyCoupon(string $code): array
    {
        $code = strtoupper(trim($code));

        if ($code === '') {
            return ['success' => false, 'message' => 'Veuillez saisir un code promo.'];
        }

        $coupon = Coupon::whereRaw('UPPER(code) = ?', [$code])->first();

        if (!$coupon) {
            return ['success' => false, 'message' => 'Ce code promo est introuvable.'];
        }

        $subtotal = $this->getCartTotal();

        if ($subtotal <= 0) {
            return ['success' => false, 'message' => 'Votre panier est vide.'];
        }

        if (!$coupon->isValid($subtotal)) {
            if ($coupon->min_order_value && $subtotal < $coupon->min_order_value) {
                return [
                    'success' => false,
                    'message' => 'Ce code promo requiert un minimum de ' . formatPrice($coupon->min_order_value) . '.',
                ];
            }

            return ['success' => false, 'message' => "Ce code promo n'est plus valable."];
        }

        Session::put('coupon_code', $coupon->code);

        return [
            'success' => true,
            'message' => 'Code promo « ' . $coupon->code . ' » appliqué : -' . formatPrice($coupon->getDiscountAmount($subtotal)) . '.',
        ];
    }

    /**
     * Remove the coupon currently applied to the cart
     */
    public function removeCoupon(): void
    {
        Session::forget('coupon_code');
    }

    /**
     * Coupon currently applied to the cart, if it is still valid
     */
    public function getAppliedCoupon(?float $subtotal = null): ?Coupon
    {
        $code = Session::get('coupon_code');

        if (!$code) {
            return null;
        }

        $coupon = Coupon::whereRaw('UPPER(code) = ?', [strtoupper($code)])->first();
        $subtotal = $subtotal ?? $this->getCartTotal();

        // Drop silently a coupon that expired or no longer matches the cart
        if (!$coupon || !$coupon->isValid($subtotal)) {
            $this->removeCoupon();

            return null;
        }

        return $coupon;
    }

    /**
     * Full pricing breakdown of the cart.
     *
     * Single source of truth shared by the cart page, the checkout and OrderService.
     *
     * @return array{subtotal: float, discount: float, coupon: ?Coupon, shipping: float, total: float}
     */
    public function getSummary(): array
    {
        $subtotal = $this->getCartTotal();
        $coupon = $this->getAppliedCoupon($subtotal);
        $discount = $coupon ? round((float) $coupon->getDiscountAmount($subtotal), 2) : 0.0;
        $shipping = $this->getShippingCost($subtotal);
        $total = (float) max(0, round($subtotal - $discount + $shipping, 2));

        return [
            'subtotal' => $subtotal,
            'discount' => $discount,
            'coupon' => $coupon,
            'shipping' => $shipping,
            'total' => $total,
        ];
    }

    /**
     * Merge guest cart with user cart after login
     */
    public function mergeCarts(string $guestSessionId, int $userId): bool
    {
        $guestItems = CartItem::with(['product', 'variant'])
            ->where('session_id', $guestSessionId)
            ->get();

        foreach ($guestItems as $guestItem) {
            // Skip (and drop) items whose product or variant disappeared meanwhile
            if (!$guestItem->product || ($guestItem->product_variant_id && !$guestItem->variant)) {
                $guestItem->delete();
                continue;
            }

            // Check if user already has this item
            $userItem = CartItem::where('user_id', $userId)
                ->where('product_id', $guestItem->product_id)
                ->where('product_variant_id', $guestItem->product_variant_id)
                ->first();

            if ($userItem) {
                // Merge quantities
                $newQuantity = $userItem->quantity + $guestItem->quantity;

                // Check stock
                $stockAvailable = $guestItem->product_variant_id
                    ? $guestItem->variant->quantity
                    : $guestItem->product->quantity;

                $userItem->update([
                    'quantity' => min($newQuantity, $stockAvailable)
                ]);

                $guestItem->delete();
            } else {
                // Transfer guest item to user, capped to what is actually in stock
                $stockAvailable = $guestItem->product_variant_id
                    ? $guestItem->variant->quantity
                    : $guestItem->product->quantity;

                if ($stockAvailable < 1) {
                    $guestItem->delete();
                    continue;
                }

                $guestItem->update([
                    'user_id' => $userId,
                    'session_id' => null,
                    'quantity' => min($guestItem->quantity, $stockAvailable),
                ]);
            }
        }

        $this->forgetCachedCount();

        return true;
    }

    /**
     * Merge the cart built while browsing as a guest into the freshly logged-in user's cart.
     *
     * Called right after authentication: the session payload (and therefore
     * `cart_session_id`) survives session regeneration, only the session ID changes.
     */
    public function mergeGuestCartOnLogin(int $userId): void
    {
        $guestSessionId = Session::get('cart_session_id');

        if (!$guestSessionId) {
            return;
        }

        $this->mergeCarts($guestSessionId, $userId);

        // The guest identifier is consumed: a new one will be issued if the user logs out
        Session::forget('cart_session_id');
    }

    /**
     * Find cart item ensuring it belongs to current user/session
     */
    protected function findCartItem(int $cartItemId): ?CartItem
    {
        $userId = Auth::id();
        $sessionId = $userId ? null : $this->getSessionId();

        return CartItem::where('id', $cartItemId)
            ->where(function ($query) use ($userId, $sessionId) {
                if ($userId) {
                    $query->where('user_id', $userId);
                } else {
                    $query->where('session_id', $sessionId);
                }
            })
            ->first();
    }

    /**
     * Validate cart items (check stock, active products)
     */
    public function validateCart(): array
    {
        $items = $this->getCartItems();
        $errors = [];

        foreach ($items as $item) {
            // Check if product is still available (may have been deleted or deactivated)
            if (!$item->product || !$item->product->is_active) {
                $errors[] = "Un produit de votre panier n'est plus disponible et a été retiré.";
                $item->delete();
                continue;
            }

            // The variant may have been removed while the product remains
            if ($item->product_variant_id && !$item->variant) {
                $errors[] = "Une déclinaison de {$item->product->name} n'est plus disponible et a été retirée.";
                $item->delete();
                continue;
            }

            // Check stock
            $stockAvailable = $item->product_variant_id
                ? $item->variant->quantity
                : $item->product->quantity;

            if ($item->quantity > $stockAvailable) {
                if ($stockAvailable > 0) {
                    $item->update(['quantity' => $stockAvailable]);
                    $errors[] = "La quantité de {$item->product->name} a été ajustée selon le stock disponible.";
                } else {
                    $errors[] = "Le produit {$item->product->name} est en rupture de stock.";
                    $item->delete();
                }
            }
        }

        if (!empty($errors)) {
            $this->forgetCachedCount();
        }

        return $errors;
    }
}
