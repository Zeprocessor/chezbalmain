<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ShippingAddress;
use App\Models\CartItem;
use App\Models\Product;
use App\Mail\OrderConfirmation;
use App\Mail\OrderStatusChanged;
use App\Mail\LowStockAlert;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;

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
                    throw new \Exception("Le produit {$item->product->name} n'est plus disponible.");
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

            $tax = 0; // Can be calculated based on business rules
            $shippingCost = $this->calculateShippingCost($subtotal);
            $total = $subtotal + $tax + $shippingCost;

            // Generate unique order number
            $orderNumber = $this->generateOrderNumber();

            // Create order
            $order = Order::create([
                'user_id' => $userId,
                'order_number' => $orderNumber,
                'status' => 'pending',
                'subtotal' => $subtotal,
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

                // Decrease stock
                if ($item->product_variant_id) {
                    $item->variant->decrement('quantity', $item->quantity);
                } else {
                    $item->product->decrement('quantity', $item->quantity);
                }
            }

            // Clear cart
            CartItem::where('user_id', $userId)->delete();

            DB::commit();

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

            $order = Order::with('items')->find($orderId);

            if (!$order) {
                throw new \Exception('Commande introuvable.');
            }

            // Can only cancel pending or confirmed orders
            if (!in_array($order->status, ['pending', 'confirmed'])) {
                throw new \Exception('Cette commande ne peut plus être annulée.');
            }

            // Restore stock
            foreach ($order->items as $item) {
                if ($item->product_variant_id) {
                    $item->variant->increment('quantity', $item->quantity);
                } else {
                    $item->product->increment('quantity', $item->quantity);
                }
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
     * Generate invoice PDF
     */
    public function generateInvoicePdf(int $orderId): string
    {
        $order = Order::with(['user', 'items.product', 'items.variant', 'shippingAddress'])
            ->findOrFail($orderId);

        $pdf = Pdf::loadView('pdfs.invoice', compact('order'));

        $fileName = "facture-{$order->order_number}.pdf";
        $path = storage_path("app/public/invoices/{$fileName}");

        // Ensure directory exists
        if (!file_exists(dirname($path))) {
            mkdir(dirname($path), 0755, true);
        }

        $pdf->save($path);

        return $fileName;
    }

    /**
     * Check for low stock products and send alert to admin
     */
    protected function checkLowStockAlert(): void
    {
        $lowStockProducts = Product::where('is_active', true)
            ->where('quantity', '<=', 5)
            ->get();

        if ($lowStockProducts->isNotEmpty()) {
            try {
                $adminEmail = config('mail.from.address', 'admin@chezbalmain.com');
                Mail::to($adminEmail)->send(new LowStockAlert($lowStockProducts));
            } catch (\Exception $e) {
                \Log::warning('Failed to send low stock alert: ' . $e->getMessage());
            }
        }
    }

    /**
     * Generate unique order number
     */
    protected function generateOrderNumber(): string
    {
        do {
            $orderNumber = 'ORD-' . date('Ymd') . '-' . strtoupper(Str::random(6));
        } while (Order::where('order_number', $orderNumber)->exists());

        return $orderNumber;
    }

    /**
     * Calculate shipping cost based on order total
     */
    protected function calculateShippingCost(float $subtotal): float
    {
        $standardCost = (float) Setting::get('standard_shipping_cost', 30);

        return $standardCost;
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
