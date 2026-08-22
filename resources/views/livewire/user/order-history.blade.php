<div class="bg-gray-50 min-h-screen py-8">
    <div class="container mx-auto px-4">
        <h1 class="text-3xl font-bold text-gray-900 mb-8 font-montserrat">Mes Commandes</h1>

        <!-- Status Filter -->
        <div class="mb-6 flex flex-wrap gap-2">
            <button wire:click="$set('statusFilter', '')" class="px-4 py-2 rounded-full text-sm font-medium {{ $statusFilter === '' ? 'bg-gray-900 text-white' : 'bg-white text-gray-700 border hover:bg-gray-50' }}">Toutes</button>
            <button wire:click="$set('statusFilter', 'pending')" class="px-4 py-2 rounded-full text-sm font-medium {{ $statusFilter === 'pending' ? 'bg-gray-900 text-white' : 'bg-white text-gray-700 border hover:bg-gray-50' }}">En attente</button>
            <button wire:click="$set('statusFilter', 'confirmed')" class="px-4 py-2 rounded-full text-sm font-medium {{ $statusFilter === 'confirmed' ? 'bg-gray-900 text-white' : 'bg-white text-gray-700 border hover:bg-gray-50' }}">Confirmées</button>
            <button wire:click="$set('statusFilter', 'shipped')" class="px-4 py-2 rounded-full text-sm font-medium {{ $statusFilter === 'shipped' ? 'bg-gray-900 text-white' : 'bg-white text-gray-700 border hover:bg-gray-50' }}">Expédiées</button>
            <button wire:click="$set('statusFilter', 'delivered')" class="px-4 py-2 rounded-full text-sm font-medium {{ $statusFilter === 'delivered' ? 'bg-gray-900 text-white' : 'bg-white text-gray-700 border hover:bg-gray-50' }}">Livrées</button>
            <button wire:click="$set('statusFilter', 'cancelled')" class="px-4 py-2 rounded-full text-sm font-medium {{ $statusFilter === 'cancelled' ? 'bg-gray-900 text-white' : 'bg-white text-gray-700 border hover:bg-gray-50' }}">Annulées</button>
        </div>

        @if($orders->count() > 0)
            <div class="space-y-4">
                @foreach($orders as $order)
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <div class="flex flex-wrap justify-between items-start gap-4 mb-4">
                            <div>
                                <p class="font-bold text-gray-900 text-lg">{{ $order->order_number }}</p>
                                <p class="text-sm text-gray-500">{{ $order->created_at->format('d/m/Y à H:i') }}</p>
                            </div>
                            <div class="flex items-center gap-3">
                                {!! orderStatusBadge($order->status) !!}
                                {!! paymentStatusBadge($order->payment_status) !!}
                            </div>
                        </div>

                        <!-- Items Preview -->
                        <div class="flex flex-wrap gap-2 mb-4">
                            @foreach($order->items->take(4) as $item)
                                <div class="w-16 h-16 bg-gray-100 rounded overflow-hidden">
                                    @if($item->product && $item->product->primary_image)
                                        <img src="{{ productImage($item->product->primary_image) }}" alt="" class="w-full h-full object-cover">
                                    @endif
                                </div>
                            @endforeach
                            @if($order->items->count() > 4)
                                <div class="w-16 h-16 bg-gray-100 rounded flex items-center justify-center text-gray-500 text-sm">
                                    +{{ $order->items->count() - 4 }}
                                </div>
                            @endif
                        </div>

                        <div class="flex flex-wrap justify-between items-center pt-4 border-t">
                            <div>
                                <span class="text-gray-600">{{ $order->items->count() }} article(s)</span>
                                <span class="mx-2 text-gray-400">|</span>
                                <span class="font-bold text-gray-900">{{ formatPrice($order->total) }}</span>
                            </div>
                            <a href="{{ route('orders.show', $order->id) }}" class="px-4 py-2 bg-gray-900 text-white rounded-lg text-sm font-semibold hover:bg-gray-800 transition">
                                Voir détails
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-lg shadow-sm p-12 text-center">
                <svg class="w-24 h-24 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <h2 class="text-2xl font-bold text-gray-900 mb-2">Aucune commande</h2>
                <p class="text-gray-600 mb-6">Vous n'avez pas encore passé de commande</p>
                <a href="{{ route('shop.index') }}" class="inline-block px-8 py-3 bg-gray-900 text-white rounded-lg font-semibold hover:bg-gray-800 transition">
                    Découvrir la boutique
                </a>
            </div>
        @endif
    </div>
</div>
