<div class="bg-gray-50 min-h-screen py-8">
    <div class="container mx-auto px-4 max-w-4xl">
        <!-- Back -->
        <a href="{{ route('orders.index') }}" class="inline-flex items-center text-gray-600 hover:text-gray-900 mb-6">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Retour aux commandes
        </a>

        <!-- Order Header -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <div class="flex flex-wrap justify-between items-start gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 font-montserrat">{{ $order->order_number }}</h1>
                    <p class="text-gray-500">Passée le {{ $order->created_at->format('d/m/Y à H:i') }}</p>
                </div>
                <div class="flex items-center gap-3">
                    {!! orderStatusBadge($order->status) !!}
                    {!! paymentStatusBadge($order->payment_status) !!}
                </div>
            </div>

            <!-- Progress Bar -->
            @if(!in_array($order->status, ['cancelled']))
                @php
                    $steps = ['pending' => 'En attente', 'confirmed' => 'Confirmée', 'processing' => 'En traitement', 'shipped' => 'Expédiée', 'delivered' => 'Livrée'];
                    $currentIndex = array_search($order->status, array_keys($steps));
                @endphp
                <div class="mt-6">
                    <div class="flex justify-between">
                        @foreach($steps as $key => $label)
                            @php $index = array_search($key, array_keys($steps)); @endphp
                            <div class="flex flex-col items-center flex-1">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold {{ $index <= $currentIndex ? 'bg-green-500 text-white' : 'bg-gray-200 text-gray-500' }}">
                                    @if($index < $currentIndex)
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                    @else
                                        {{ $index + 1 }}
                                    @endif
                                </div>
                                <p class="text-xs mt-1 text-center {{ $index <= $currentIndex ? 'text-green-600 font-semibold' : 'text-gray-500' }}">{{ $label }}</p>
                            </div>
                        @endforeach
                    </div>
                    <div class="flex mt-2 px-4">
                        @for($i = 0; $i < count($steps) - 1; $i++)
                            <div class="flex-1 h-1 rounded {{ $i < $currentIndex ? 'bg-green-500' : 'bg-gray-200' }}"></div>
                        @endfor
                    </div>
                </div>
            @endif
        </div>

        <div class="grid md:grid-cols-2 gap-6 mb-6">
            <!-- Shipping Address -->
            @if($order->shippingAddress)
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h2 class="font-bold text-gray-900 mb-3">Adresse de livraison</h2>
                    <div class="text-gray-700 text-sm">
                        <p class="font-semibold">{{ $order->shippingAddress->full_name }}</p>
                        <p>{{ $order->shippingAddress->address_line1 }}</p>
                        @if($order->shippingAddress->address_line2)
                            <p>{{ $order->shippingAddress->address_line2 }}</p>
                        @endif
                        <p>{{ trim($order->shippingAddress->postal_code . ' ' . $order->shippingAddress->city) }}</p>
                        <p>{{ $order->shippingAddress->country }}</p>
                        <p class="mt-2">Tél: {{ $order->shippingAddress->phone }}</p>
                    </div>
                </div>
            @endif

            <!-- Payment Info -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h2 class="font-bold text-gray-900 mb-3">Paiement</h2>
                <div class="text-sm text-gray-700 space-y-2">
                    <div class="flex justify-between">
                        <span>Mode de paiement</span>
                        <span class="font-medium">Paiement à la livraison</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Statut</span>
                        <span>{!! paymentStatusBadge($order->payment_status) !!}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Items -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <h2 class="font-bold text-gray-900 mb-4">Articles commandés</h2>
            <div class="space-y-4">
                @foreach($order->items as $item)
                    <div class="flex gap-4 pb-4 border-b last:border-b-0 last:pb-0">
                        <div class="w-20 h-20 bg-gray-100 rounded overflow-hidden flex-shrink-0">
                            @if($item->product && $item->product->primary_image)
                                <img src="{{ productImage($item->product->primary_image) }}" alt="" class="w-full h-full object-cover">
                            @endif
                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-gray-900">{{ $item->product->name ?? 'Produit supprimé' }}</p>
                            @if($item->variant)
                                <p class="text-sm text-gray-500">{{ $item->variant->size }} / {{ $item->variant->color }}</p>
                            @endif
                            <p class="text-sm text-gray-600">Qté: {{ $item->quantity }} x {{ formatPrice($item->price) }}</p>
                        </div>
                        <p class="font-semibold text-gray-900">{{ formatPrice($item->total) }}</p>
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
                    <span>{{ $order->shipping_cost > 0 ? formatPrice($order->shipping_cost) : 'Gratuite' }}</span>
                </div>
                @if($order->tax > 0)
                    <div class="flex justify-between text-gray-600">
                        <span>Taxes</span>
                        <span>{{ formatPrice($order->tax) }}</span>
                    </div>
                @endif
                <div class="flex justify-between text-lg font-bold text-gray-900 border-t pt-2">
                    <span>Total</span>
                    <span>{{ formatPrice($order->total) }}</span>
                </div>
            </div>
        </div>

        <!-- Notes -->
        @if($order->notes)
            <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                <h2 class="font-bold text-gray-900 mb-2">Notes</h2>
                <p class="text-gray-700">{{ $order->notes }}</p>
            </div>
        @endif

        <!-- Actions -->
        <div class="flex items-center justify-center gap-4">
            <!-- Download Invoice -->
            <a href="{{ route('orders.invoice', $order) }}" class="inline-flex items-center px-6 py-2 bg-gray-900 text-white rounded-lg hover:bg-gray-800 transition font-medium">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Télécharger la facture
            </a>

            <!-- Cancel Button -->
            @if(in_array($order->status, ['pending', 'confirmed']))
                <button
                    wire:click="cancelOrder"
                    wire:confirm="Êtes-vous sûr de vouloir annuler cette commande ?"
                    class="px-6 py-2 border border-red-500 text-red-500 rounded-lg hover:bg-red-50 transition font-medium"
                >
                    Annuler la commande
                </button>
            @endif
        </div>
    </div>
</div>
