<article class="group relative flex h-full flex-col bg-white text-ink ring-1 ring-ink/5 transition duration-500 hover:-translate-y-1 hover:shadow-lift">
    <!-- Product Image -->
    <a href="{{ route('product.show', $product->slug) }}" class="relative block aspect-[3/4] overflow-hidden bg-sand">
        {{-- Fond de repli : visible sans image, ou si le fichier est introuvable --}}
        <div class="absolute inset-0 flex flex-col items-center justify-center text-ink/20" aria-hidden="true">
            <span class="font-display text-5xl italic">CB</span>
            <span class="mt-2 h-px w-8 bg-current"></span>
        </div>

        @if($product->primary_image)
            <img src="{{ productImage($product->primary_image) }}"
                 alt="{{ $product->name }}"
                 loading="lazy"
                 onerror="this.style.display='none'"
                 class="absolute inset-0 h-full w-full object-cover transition duration-700 ease-out group-hover:scale-105 {{ $product->quantity <= 0 ? 'opacity-60 grayscale' : '' }}">
        @endif

        <!-- Badges -->
        <div class="absolute left-3 top-3 flex flex-col items-start gap-1.5">
            @if($product->is_on_sale)
                <span class="bg-sale px-2 py-1 text-[10px] font-bold uppercase tracking-wider text-white">-{{ $product->discount_percentage }}%</span>
            @endif
            @if($product->is_new)
                <span class="bg-ink px-2 py-1 text-[10px] font-bold uppercase tracking-wider text-white">Nouveau</span>
            @endif
        </div>

        @if($product->quantity <= 0)
            <span class="absolute inset-x-0 bottom-0 bg-white/90 py-2 text-center text-[10px] font-bold uppercase tracking-label text-ink">Épuisé</span>
        @else
            <!-- Voir le produit (au survol) -->
            <span class="absolute inset-x-3 bottom-3 hidden translate-y-3 items-center justify-center gap-2 bg-ink/95 py-3 text-[11px] font-semibold uppercase tracking-label text-white opacity-0 transition duration-300 group-hover:translate-y-0 group-hover:opacity-100 md:flex">
                Voir le produit
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </span>
        @endif
    </a>

    <!-- Wishlist Button -->
    @auth
        <button
            wire:click="toggleWishlist"
            aria-label="{{ $isInWishlist ? 'Retirer des favoris' : 'Ajouter aux favoris' }}"
            aria-pressed="{{ $isInWishlist ? 'true' : 'false' }}"
            class="absolute right-3 top-3 flex h-9 w-9 items-center justify-center rounded-full bg-white/90 shadow-sm backdrop-blur transition hover:scale-110 hover:bg-white"
        >
            @if($isInWishlist)
                <svg class="h-[18px] w-[18px] fill-current text-sale" viewBox="0 0 24 24">
                    <path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                </svg>
            @else
                <svg class="h-[18px] w-[18px] text-ink" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                </svg>
            @endif
        </button>
    @endauth

    <!-- Product Info -->
    <div class="flex flex-1 flex-col p-4">
        <div class="flex items-center justify-between gap-2">
            <p class="truncate text-[10px] font-semibold uppercase tracking-label text-ink/45">{{ $product->category->name }}</p>

            @if($product->average_rating > 0)
                <p class="flex flex-shrink-0 items-center gap-1 text-xs text-ink/60" title="{{ number_format($product->average_rating, 1, ',', ' ') }} sur 5">
                    <svg class="h-3.5 w-3.5 fill-current text-accent" viewBox="0 0 20 20">
                        <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                    </svg>
                    <span class="font-semibold text-ink">{{ number_format($product->average_rating, 1, ',', ' ') }}</span>
                    <span>({{ $product->approved_reviews_count }})</span>
                </p>
            @endif
        </div>

        <a href="{{ route('product.show', $product->slug) }}" class="mt-1.5 block text-sm font-medium leading-snug text-ink line-clamp-2 transition hover:text-accent-dark">
            {{ $product->name }}
        </a>

        <div class="mt-auto flex flex-wrap items-baseline gap-x-2 pt-3">
            <span class="text-base font-semibold {{ $product->is_on_sale ? 'text-sale' : 'text-ink' }}">{{ formatPrice($product->price) }}</span>
            @if($product->is_on_sale)
                <span class="text-xs text-ink/40 line-through">{{ formatPrice($product->compare_price) }}</span>
            @endif
        </div>

        @if($product->quantity > 0 && $product->quantity < 5)
            <p class="mt-1.5 text-xs font-medium text-amber-700">Plus que {{ $product->quantity }} en stock</p>
        @endif
    </div>
</article>
