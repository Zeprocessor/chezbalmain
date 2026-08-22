<div class="bg-gray-50 min-h-screen py-8">
    <div class="container mx-auto px-4">
        <h1 class="text-3xl font-bold text-gray-900 mb-8 font-montserrat">Mes Favoris</h1>

        @if(count($products) > 0)
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($products as $product)
                    <div class="bg-white rounded-lg shadow-sm overflow-hidden group" wire:key="wish-{{ $product->id }}">
                        <!-- Product Image -->
                        <a href="{{ route('product.show', $product->slug) }}" class="block relative aspect-[3/4] overflow-hidden bg-gray-100">
                            @if($product->primary_image)
                                <img src="{{ productImage($product->primary_image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-400">
                                    <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                            @endif
                            @if($product->is_on_sale)
                                <span class="absolute top-2 left-2 px-2 py-1 bg-red-500 text-white text-xs font-semibold rounded">-{{ $product->discount_percentage }}%</span>
                            @endif
                        </a>

                        <div class="p-4">
                            <a href="{{ route('product.show', $product->slug) }}" class="font-semibold text-gray-900 hover:text-gray-700 block mb-2 line-clamp-2">{{ $product->name }}</a>
                            <div class="flex items-baseline gap-2 mb-4">
                                <span class="text-lg font-bold text-gray-900">{{ formatPrice($product->price) }}</span>
                                @if($product->compare_price)
                                    <span class="text-sm text-gray-500 line-through">{{ formatPrice($product->compare_price) }}</span>
                                @endif
                            </div>

                            <div class="flex gap-2">
                                <button wire:click="addToCart({{ $product->id }})" class="flex-1 py-2 bg-gray-900 text-white rounded-lg text-sm font-semibold hover:bg-gray-800 transition">
                                    Ajouter au panier
                                </button>
                                <button wire:click="removeFromWishlist({{ $product->id }})" class="px-3 py-2 border border-red-300 text-red-500 rounded-lg hover:bg-red-50 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-lg shadow-sm p-12 text-center">
                <svg class="w-24 h-24 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                <h2 class="text-2xl font-bold text-gray-900 mb-2">Aucun favori</h2>
                <p class="text-gray-600 mb-6">Ajoutez des produits à vos favoris en cliquant sur le coeur</p>
                <a href="{{ route('shop.index') }}" class="inline-block px-8 py-3 bg-gray-900 text-white rounded-lg font-semibold hover:bg-gray-800 transition">
                    Découvrir la boutique
                </a>
            </div>
        @endif
    </div>
</div>
