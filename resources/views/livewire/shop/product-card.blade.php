<div class="group relative bg-white rounded-lg overflow-hidden shadow-sm hover:shadow-md transition">
    <!-- Product Image -->
    <a href="{{ route('product.show', $product->slug) }}" class="block relative aspect-[3/4] overflow-hidden bg-gray-100">
        @if($product->primary_image)
            <img src="{{ productImage($product->primary_image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
        @else
            <div class="w-full h-full flex items-center justify-center text-gray-400">
                <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
        @endif

        <!-- Badges -->
        <div class="absolute top-2 left-2 flex flex-col gap-2">
            @if($product->is_new)
                <span class="px-2 py-1 bg-blue-500 text-white text-xs font-semibold rounded">Nouveau</span>
            @endif
            @if($product->is_on_sale)
                <span class="px-2 py-1 bg-red-500 text-white text-xs font-semibold rounded">-{{ $product->discount_percentage }}%</span>
            @endif
        </div>

        <!-- Wishlist Button -->
        @auth
            <button
                wire:click.prevent="toggleWishlist"
                class="absolute top-2 right-2 w-8 h-8 flex items-center justify-center rounded-full bg-white/90 hover:bg-white shadow-sm transition"
            >
                @if($isInWishlist)
                    <svg class="w-5 h-5 text-red-500 fill-current" viewBox="0 0 24 24">
                        <path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                @else
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                @endif
            </button>
        @endauth
    </a>

    <!-- Product Info -->
    <div class="p-4">
        <!-- Category -->
        <p class="text-xs text-gray-500 mb-1">{{ $product->category->name }}</p>

        <!-- Product Name -->
        <a href="{{ route('product.show', $product->slug) }}" class="block font-semibold text-gray-900 mb-2 hover:text-gray-700 line-clamp-2">
            {{ $product->name }}
        </a>

        <!-- Rating -->
        @if($product->average_rating > 0)
            <div class="flex items-center gap-1 mb-2">
                <div class="flex">
                    {!! renderStars($product->average_rating) !!}
                </div>
                <span class="text-sm text-gray-600">({{ $product->reviews()->where('is_approved', true)->count() }})</span>
            </div>
        @endif

        <!-- Price -->
        <div class="flex items-baseline gap-2">
            <span class="text-lg font-bold text-gray-900">{{ formatPrice($product->price) }}</span>
            @if($product->compare_price)
                <span class="text-sm text-gray-500 line-through">{{ formatPrice($product->compare_price) }}</span>
            @endif
        </div>

        <!-- Stock Status -->
        @if($product->quantity <= 0)
            <p class="text-sm text-red-600 mt-2">Rupture de stock</p>
        @elseif($product->quantity < 5)
            <p class="text-sm text-orange-600 mt-2">Plus que {{ $product->quantity }} en stock</p>
        @endif
    </div>

    <!-- Quick Add to Cart (on hover) -->
    <div class="absolute bottom-0 left-0 right-0 p-4 transform translate-y-full group-hover:translate-y-0 transition-transform duration-300">
        <a href="{{ route('product.show', $product->slug) }}" class="block w-full py-2 bg-gray-900 text-white text-center rounded-lg font-semibold hover:bg-gray-800 transition">
            Voir le produit
        </a>
    </div>
</div>
