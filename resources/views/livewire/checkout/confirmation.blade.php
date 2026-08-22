<div class="bg-gray-50 min-h-screen py-12">
    <div class="container mx-auto px-4 max-w-3xl">
        <!-- Success Message -->
        <div class="bg-white rounded-lg shadow-sm p-8 text-center mb-8">
            <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2 font-montserrat">Commande Confirmée !</h1>
            <p class="text-gray-600 mb-2">Merci pour votre commande. Nous vous enverrons un email de confirmation.</p>
            <p class="text-lg font-semibold text-gray-900">Commande N° {{ $order->order_number }}</p>
        </div>

        <!-- Order Details -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Détails de la commande</h2>

            <div class="grid grid-cols-2 gap-4 mb-6 text-sm">
                <div>
                    <p class="text-gray-500">Statut</p>
                    <p class="font-semibold">{!! orderStatusBadge($order->status) !!}</p>
                </div>
                <div>
                    <p class="text-gray-500">Paiement</p>
                    <p class="font-semibold">{!! paymentStatusBadge($order->payment_status) !!}</p>
                </div>
                <div>
                    <p class="text-gray-500">Mode de paiement</p>
                    <p class="font-semibold">Paiement à la livraison</p>
                </div>
                <div>
                    <p class="text-gray-500">Date</p>
                    <p class="font-semibold">{{ $order->created_at->format('d/m/Y à H:i') }}</p>
                </div>
            </div>

            <!-- Items -->
            <div class="border-t pt-4">
                <h3 class="font-semibold text-gray-900 mb-3">Articles commandés</h3>
                @foreach($order->items as $item)
                    <div class="flex justify-between items-center py-3 border-b last:border-b-0">
                        <div class="flex-1">
                            <p class="font-medium text-gray-900">{{ $item->product->name }}</p>
                            @if($item->variant)
                                <p class="text-sm text-gray-500">{{ $item->variant->size }} / {{ $item->variant->color }}</p>
                            @endif
                            <p class="text-sm text-gray-600">Qté: {{ $item->quantity }}</p>
                        </div>
                        <p class="font-semibold">{{ formatPrice($item->total) }}</p>
                    </div>
                @endforeach
            </div>

            <!-- Totals -->
            <div class="border-t mt-4 pt-4 space-y-2">
                <div class="flex justify-between text-gray-600">
                    <span>Sous-total</span>
                    <span>{{ formatPrice($order->subtotal) }}</span>
                </div>
                @if($order->discount > 0)
                    <div class="flex justify-between text-green-600 font-medium">
                        <span>Remise{{ $order->coupon_code ? ' (' . $order->coupon_code . ')' : '' }}</span>
                        <span>-{{ formatPrice($order->discount) }}</span>
                    </div>
                @endif
                <div class="flex justify-between text-gray-600">
                    <span>Livraison</span>
                    <span>
                        @if($order->shipping_cost > 0)
                            {{ formatPrice($order->shipping_cost) }}
                        @else
                            <span class="text-green-600">Gratuite</span>
                        @endif
                    </span>
                </div>
                <div class="flex justify-between text-lg font-bold text-gray-900 border-t pt-2">
                    <span>Total</span>
                    <span>{{ formatPrice($order->total) }}</span>
                </div>
            </div>
        </div>

        <!-- Shipping Address -->
        @if($order->shippingAddress)
            <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Adresse de livraison</h2>
                <div class="text-gray-700">
                    <p class="font-semibold">{{ $order->shippingAddress->full_name }}</p>
                    <p>{{ $order->shippingAddress->address_line1 }}</p>
                    @if($order->shippingAddress->address_line2)
                        <p>{{ $order->shippingAddress->address_line2 }}</p>
                    @endif
                    <p>{{ $order->shippingAddress->city }}</p>
                    <p>{{ $order->shippingAddress->country }}</p>
                    <p class="mt-2">Tél: {{ $order->shippingAddress->phone }}</p>
                </div>
            </div>
        @endif

        <!-- Actions -->
        <div class="flex flex-wrap gap-4 justify-center">
            <a href="{{ route('orders.index') }}" class="px-6 py-3 bg-gray-900 text-white rounded-lg font-semibold hover:bg-gray-800 transition">
                Mes commandes
            </a>
            <a href="{{ route('shop.index') }}" class="px-6 py-3 border border-gray-300 text-gray-900 rounded-lg font-semibold hover:bg-gray-50 transition">
                Continuer mes achats
            </a>
        </div>
    </div>
</div>
