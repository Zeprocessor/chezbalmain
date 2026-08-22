<?php

namespace App\Services;

use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CartService
{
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
            $total += $item->product->price * $item->quantity;
        }

        return round($total, 2);
    }

    /**
     * Get cart count (total items)
     */
    public function getCartCount(): int
    {
        $userId = Auth::id();
        $sessionId = $userId ? null : $this->getSessionId();

        return CartItem::where(function ($query) use ($userId, $sessionId) {
            if ($userId) {
                $query->where('user_id', $userId);
            } else {
                $query->where('session_id', $sessionId);
            }
        })->sum('quantity');
    }

    /**
     * Merge guest cart with user cart after login
     */
    public function mergeCarts(string $guestSessionId, int $userId): bool
    {
        $guestItems = CartItem::where('session_id', $guestSessionId)->get();

        foreach ($guestItems as $guestItem) {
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
                // Transfer guest item to user
                $guestItem->update([
                    'user_id' => $userId,
                    'session_id' => null,
                ]);
            }
        }

        return true;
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
            // Check if product is still active
            if (!$item->product || !$item->product->is_active) {
                $errors[] = "Le produit {$item->product->name} n'est plus disponible.";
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

        return $errors;
    }
}
