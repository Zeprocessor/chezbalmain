<div class="p-6">
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Commande #{{ $order->order_number }}</h1>
            <p class="text-gray-600 mt-1">{{ $order->created_at->format('d/m/Y à H:i') }}</p>
        </div>
        <a
            href="{{ route('admin.orders.index') }}"
            class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700"
        >
            Retour à la liste
        </a>
    </div>

    @if (session()->has('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Order Items -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-800">Articles commandés</h2>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @foreach ($order->items as $item)
                            <div class="flex items-start space-x-4 pb-4 border-b border-gray-200 last:border-0">
                                <img
                                    src="{{ productImage($item->product?->primary_image) }}"
                                    alt="{{ $item->product->name ?? '' }}"
                                    class="w-20 h-20 object-cover rounded"
                                >
                                <div class="flex-1">
                                    <h3 class="font-semibold text-gray-900">{{ $item->product->name ?? 'Produit supprimé' }}</h3>
                                    @if ($item->variant)
                                        <p class="text-sm text-gray-600">
                                            Variante: {{ $item->variant->size }} - {{ $item->variant->color }}
                                        </p>
                                    @endif
                                    <p class="text-sm text-gray-600 mt-1">
                                        Quantité: {{ $item->quantity }}
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold text-gray-900">{!! formatPrice($item->price) !!}</p>
                                    <p class="text-sm text-gray-600">Total: {!! formatPrice($item->total) !!}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Shipping Address -->
            @if ($order->shippingAddress)
                <div class="bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-lg font-semibold text-gray-800">Adresse de livraison</h2>
                    </div>
                    <div class="p-6">
                        <div class="text-gray-700">
                            <p class="font-semibold">{{ $order->shippingAddress->full_name }}</p>
                            <p class="mt-2">{{ $order->shippingAddress->address_line1 }}</p>
                            @if ($order->shippingAddress->address_line2)
                                <p>{{ $order->shippingAddress->address_line2 }}</p>
                            @endif
                            <p>
                                {{ trim($order->shippingAddress->postal_code . ' ' . $order->shippingAddress->city) }}
                            </p>
                            @if ($order->shippingAddress->state)
                                <p>{{ $order->shippingAddress->state }}</p>
                            @endif
                            <p>{{ $order->shippingAddress->country }}</p>
                            <p class="mt-2">Téléphone: {{ $order->shippingAddress->phone }}</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Order Status -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-800">Statut</h2>
                </div>
                <div class="p-6">
                    <form wire:submit.prevent="updateStatus">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Statut de la commande</label>
                            <select
                                wire:model="selectedStatus"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            >
                                <option value="pending">En attente</option>
                                <option value="confirmed">Confirmée</option>
                                <option value="processing">En traitement</option>
                                <option value="shipped">Expédiée</option>
                                <option value="delivered">Livrée</option>
                                <option value="cancelled">Annulée</option>
                            </select>
                        </div>
                        <button
                            type="submit"
                            class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700"
                        >
                            Mettre à jour le statut
                        </button>
                    </form>
                </div>
            </div>

            <!-- Customer Info -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-800">Client</h2>
                </div>
                <div class="p-6">
                    <div class="text-gray-700">
                        <p class="font-semibold">{{ $order->user->name }}</p>
                        <p class="text-sm text-gray-600 mt-1">{{ $order->user->email }}</p>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-800">Résumé</h2>
                </div>
                <div class="p-6">
                    <div class="space-y-3">
                        <div class="flex justify-between text-gray-700">
                            <span>Sous-total</span>
                            <span>{!! formatPrice($order->subtotal) !!}</span>
                        </div>
                        @if ($order->discount > 0)
                            <div class="flex justify-between text-green-600 font-medium">
                                <span>Remise{{ $order->coupon_code ? ' (' . $order->coupon_code . ')' : '' }}</span>
                                <span>-{!! formatPrice($order->discount) !!}</span>
                            </div>
                        @endif
                        <div class="flex justify-between text-gray-700">
                            <span>Livraison</span>
                            <span>{!! formatPrice($order->shipping_cost) !!}</span>
                        </div>
                        @if ($order->tax > 0)
                            <div class="flex justify-between text-gray-700">
                                <span>TVA</span>
                                <span>{!! formatPrice($order->tax) !!}</span>
                            </div>
                        @endif
                        <div class="border-t border-gray-200 pt-3 flex justify-between font-bold text-lg text-gray-900">
                            <span>Total</span>
                            <span>{!! formatPrice($order->total) !!}</span>
                        </div>
                    </div>

                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-gray-700">Méthode de paiement</span>
                            <span class="font-semibold text-gray-900">
                                {{ $order->payment_method === 'cash_on_delivery' ? 'Paiement à la livraison' : $order->payment_method }}
                            </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-700">Statut paiement</span>
                            <span>{!! paymentStatusBadge($order->payment_status) !!}</span>
                        </div>
                    </div>

                    @if ($order->notes)
                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <p class="text-sm font-medium text-gray-700 mb-2">Notes</p>
                            <p class="text-sm text-gray-600">{{ $order->notes }}</p>
                        </div>
                    @endif

                    <!-- Download Invoice -->
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <a href="{{ route('admin.orders.invoice', $order) }}" class="w-full inline-flex items-center justify-center px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-900 transition">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Télécharger la facture
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
