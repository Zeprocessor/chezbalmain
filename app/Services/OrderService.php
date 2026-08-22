<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ShippingAddress;
use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Mail\OrderConfirmation;
use App\Mail\OrderStatusChanged;
use App\Mail\LowStockAlert;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use App\Models\Setting;
use App\Services\CartService;

class OrderService
{
    /**
     * Create a new order from cart items
     */
    public function createOrder(int $userId, array $shippingData, string $paymentMethod = 'cash_on_delivery', ?string $notes = null): ?Order
    {
        try {
            DB::beginTransaction();

            // Get cart items
            $cartItems = CartItem::with(['product', 'variant'])
                ->where('user_id', $userId)
                ->get();

            if ($cartItems->isEmpty()) {
                throw new \Exception('Le panier est vide.');
            }

            // Validate stock availability
            foreach ($cartItems as $item) {
                if (!$item->product || !$item->product->is_active) {
                    throw new \Exception("Un produit de votre panier n'est plus disponible.");
                }

                if ($item->product_variant_id && !$item->variant) {
                    throw new \Exception("Une déclinaison de {$item->product->name} n'est plus disponible.");
                }

                $stockAvailable = $item->product_variant_id
                    ? $item->variant->quantity
                    : $item->product->quantity;

                if ($item->quantity > $stockAvailable) {
                    throw new \Exception("Stock insuffisant pour {$item->product->name}.");
                }
            }

            // Calculate totals
            $subtotal = 0;
            foreach ($cartItems as $item) {
                $subtotal += $item->product->price * $item->quantity;
            }
            $subtotal = round($subtotal, 2);

            $minOrderAmount = (float) Setting::get('min_order_amount', 0);
            if ($minOrderAmount > 0 && $subtotal < $minOrderAmount) {
                throw new \Exception('Le montant minimum de commande est de ' . formatPrice($minOrderAmount) . '.');
            }

            // Coupon and shipping come from the cart of the current session
            $coupon = $this->resolveCoupon($userId, $subtotal);
            $discount = $coupon ? round((float) $coupon->getDiscountAmount($subtotal), 2) : 0.0;

            $tax = 0; // Can be calculated based on business rules
            $shippingCost = $this->calculateShippingCost($subtotal);
            $total = (float) max(0, round($subtotal - $discount + $tax + $shippingCost, 2));

            // Generate unique order number
            $orderNumber = $this->generateOrderNumber();

            // Create order
            $order = Order::create([
                'user_id' => $userId,
                'coupon_id' => $coupon?->id,
                'coupon_code' => $coupon?->code,
                'order_number' => $orderNumber,
                'status' => 'pending',
                'subtotal' => $subtotal,
                'discount' => $discount,
                'tax' => $tax,
                'shipping_cost' => $shippingCost,
                'total' => $total,
                'payment_method' => $paymentMethod,
                'payment_status' => 'pending',
                'notes' => $notes,
            ]);

            // Create shipping address
            ShippingAddress::create([
                'order_id' => $order->id,
                'user_id' => $userId,
                'full_name' => $shippingData['full_name'],
                'phone' => $shippingData['phone'],
                'address_line1' => $shippingData['address_line1'],
                'address_line2' => $shippingData['address_line2'] ?? null,
                'city' => $shippingData['city'],
                'country' => $shippingData['country'] ?? "Côte d'Ivoire",
                'is_default' => $shippingData['save_as_default'] ?? false,
            ]);

            // Create order items and update stock
            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'product_variant_id' => $item->product_variant_id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price,
                    'total' => $item->product->price * $item->quantity,
                ]);

                // Decrease stock, guarding against a concurrent order emptying it first.
                // (No-op lock on SQLite, effective once the project runs on MySQL.)
                if ($item->product_variant_id) {
                    $affected = ProductVariant::where('id', $item->product_variant_id)
                        ->where('quantity', '>=', $item->quantity)
                        ->decrement('quantity', $item->quantity);
                } else {
                    $affected = Product::where('id', $item->product_id)
                        ->where('quantity', '>=', $item->quantity)
                        ->decrement('quantity', $item->quantity);
                }

                if ($affected === 0) {
                    throw new \Exception("Stock insuffisant pour {$item->product->name}.");
                }
            }

            // Consume the coupon
            if ($coupon) {
                $coupon->increment('used_count');
            }

            // Clear cart
            CartItem::where('user_id', $userId)->delete();

            DB::commit();

            // The coupon has been consumed by this order
            if ($coupon) {
                app(CartService::class)->removeCoupon();
            }

            $order->load(['items.product', 'shippingAddress', 'user']);

            // Send order confirmation email
            try {
                Mail::to($order->user->email)->send(new OrderConfirmation($order));
            } catch (\Exception $e) {
                \Log::warning('Failed to send order confirmation email: ' . $e->getMessage());
            }

            // Check for low stock products and alert admin
            $this->checkLowStockAlert();

            return $order;

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Update order status
     */
    public function updateOrderStatus(int $orderId, string $status): bool
    {
        $validStatuses = ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'];

        if (!in_array($status, $validStatuses)) {
            return false;
        }

        $order = Order::find($orderId);

        if (!$order) {
            return false;
        }

        // Update payment status when order is delivered
        if ($status === 'delivered' && $order->payment_method === 'cash_on_delivery') {
            $order->update([
                'status' => $status,
                'payment_status' => 'paid',
            ]);
        } else {
            $order->update(['status' => $status]);
        }

        // Send status change email to customer
        try {
            $order->load('user');
            Mail::to($order->user->email)->send(new OrderStatusChanged($order, $status));
        } catch (\Exception $e) {
            \Log::warning('Failed to send order status email: ' . $e->getMessage());
        }

        return true;
    }

    /**
     * Cancel order
     */
    public function cancelOrder(int $orderId): bool
    {
        try {
            DB::beginTransaction();

            $order = Order::with('items.product', 'items.variant')->find($orderId);

            if (!$order) {
                throw new \Exception('Commande introuvable.');
            }

            // Can only cancel pending or confirmed orders
            if (!in_array($order->status, ['pending', 'confirmed'])) {
                throw new \Exception('Cette commande ne peut plus être annulée.');
            }

            // Restore stock (products or variants deleted meanwhile are simply skipped)
            foreach ($order->items as $item) {
                if ($item->product_variant_id) {
                    $item->variant?->increment('quantity', $item->quantity);
                } else {
                    $item->product?->increment('quantity', $item->quantity);
                }
            }

            // Give the coupon use back
            if ($order->coupon_id) {
                Coupon::where('id', $order->coupon_id)
                    ->where('used_count', '>', 0)
                    ->decrement('used_count');
            }

            // Update order status
            $order->update([
                'status' => 'cancelled',
                'payment_status' => 'failed',
            ]);

            DB::commit();

            return true;

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Get order by order number
     */
    public function getOrderByNumber(string $orderNumber): ?Order
    {
        return Order::with(['items.product', 'items.variant', 'shippingAddress'])
            ->where('order_number', $orderNumber)
            ->first();
    }

    /**
     * Get user orders
     */
    public function getUserOrders(int $userId, ?string $status = null)
    {
        $query = Order::with(['items.product', 'shippingAddress'])
            ->where('user_id', $userId)
            ->latest();

        if ($status) {
            $query->where('status', $status);
        }

        return $query->get();
    }

    /**
     * Check for low stock products and send alert to admin.
     *
     * Throttled to one alert per day: the previous version mailed the whole
     * low-stock list on every single order.
     */
    protected function checkLowStockAlert(): void
    {
        if (Cache::has('low_stock_alert_sent')) {
            return;
        }

        $threshold = (int) Setting::get('low_stock_threshold', 5);

        $lowStockProducts = Product::where('is_active', true)
            ->where('quantity', '<=', $threshold)
            ->get();

        if ($lowStockProducts->isEmpty()) {
            return;
        }

        try {
            $adminEmail = Setting::get('admin_email') ?: config('mail.from.address');

            Mail::to($adminEmail)->send(new LowStockAlert($lowStockProducts));
            Cache::put('low_stock_alert_sent', true, now()->addDay());
        } catch (\Exception $e) {
            \Log::warning('Failed to send low stock alert: ' . $e->getMessage());
        }
    }

    /**
     * Generate unique order number
     */
    protected function generateOrderNumber(): string
    {
        $prefix = strtoupper((string) Setting::get('order_prefix', 'ORD'));

        do {
            $orderNumber = $prefix . '-' . date('Ymd') . '-' . strtoupper(Str::random(6));
        } while (Order::where('order_number', $orderNumber)->exists());

        return $orderNumber;
    }

    /**
     * Calculate shipping cost based on order total.
     *
     * Delegated to CartService so the cart, the checkout and the order
     * always agree on the amount charged.
     */
    protected function calculateShippingCost(float $subtotal): float
    {
        return app(CartService::class)->getShippingCost($subtotal);
    }

    /**
     * Coupon applied to the cart being ordered.
     *
     * The code lives in the session, so it is only honoured when the order is
     * placed by the user browsing (never from a queued job or an admin action).
     */
    protected function resolveCoupon(int $userId, float $subtotal): ?Coupon
    {
        if (Auth::id() !== $userId) {
            return null;
        }

        return app(CartService::class)->getAppliedCoupon($subtotal);
    }

    /**
     * Get order statistics (for admin dashboard)
     */
    public function getOrderStatistics(): array
    {
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $processingOrders = Order::where('status', 'processing')->count();
        $deliveredOrders = Order::where('status', 'delivered')->count();
        $cancelledOrders = Order::where('status', 'cancelled')->count();

        $totalRevenue = Order::whereIn('status', ['delivered'])->sum('total');
        $monthlyRevenue = Order::whereIn('status', ['delivered'])
            ->whereMonth('created_at', now()->month)
            ->sum('total');

        return [
            'total_orders' => $totalOrders,
            'pending_orders' => $pendingOrders,
            'processing_orders' => $processingOrders,
            'delivered_orders' => $deliveredOrders,
            'cancelled_orders' => $cancelledOrders,
            'total_revenue' => $totalRevenue,
            'monthly_revenue' => $monthlyRevenue,
        ];
    }
}
