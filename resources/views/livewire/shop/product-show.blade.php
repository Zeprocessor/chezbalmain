@php
    $hasVariants = $product->variants->count() > 0;
    $currentVariant = $hasVariants ? $product->variants->firstWhere('id', $selectedVariant) : null;
    $totalStock = $hasVariants ? $product->variants->sum('quantity') : $product->quantity;
    $inStock = $product->quantity > 0 || $product->variants->sum('quantity') > 0;
@endphp

<div class="bg-cream">
    <div class="container mx-auto px-4 py-8 md:py-10">
        <!-- Fil d'Ariane -->
        <nav class="mb-8 truncate text-[11px] uppercase tracking-label text-ink/45" aria-label="Fil d'Ariane">
            <a href="{{ route('home') }}" class="transition hover:text-ink">Accueil</a>
            <span class="mx-2">/</span>
            <a href="{{ route('shop.index') }}" class="transition hover:text-ink">Boutique</a>
            <span class="mx-2">/</span>
            <a href="{{ route('shop.category', $product->category->slug) }}" class="transition hover:text-ink">{{ $product->category->name }}</a>
            <span class="mx-2">/</span>
            <span class="text-ink">{{ $product->name }}</span>
        </nav>

        <!-- Produit -->
        <div class="mb-20 lg:grid lg:grid-cols-12 lg:gap-12">
            <!-- Galerie (wire:ignore : statique, l'image choisie survit aux mises à jour Livewire) -->
            <div class="mb-8 lg:col-span-7 lg:mb-0" x-data="{ selectedImage: 0 }" wire:ignore>
                <div class="flex flex-col-reverse gap-3 md:flex-row">
                    @if($product->images->count() > 1)
                        <div class="no-scrollbar flex gap-3 overflow-x-auto md:w-20 md:flex-shrink-0 md:flex-col md:overflow-visible">
                            @foreach($product->images as $index => $image)
                                <button
                                    type="button"
                                    @click="selectedImage = {{ $index }}"
                                    :class="selectedImage === {{ $index }} ? 'ring-1 ring-ink opacity-100' : 'opacity-60 hover:opacity-100'"
                                    class="aspect-[3/4] w-16 flex-shrink-0 overflow-hidden bg-sand transition md:w-full"
                                    aria-label="Voir l'image {{ $index + 1 }}"
                                >
                                    <img src="{{ productImage($image->image_path) }}" alt="" class="h-full w-full object-cover">
                                </button>
                            @endforeach
                        </div>
                    @endif

                    <div class="relative aspect-[3/4] flex-1 overflow-hidden bg-sand">
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-ink/20" aria-hidden="true">
                            <span class="font-display text-8xl italic">CB</span>
                            <span class="mt-3 h-px w-12 bg-current"></span>
                        </div>

                        @foreach($product->images as $index => $image)
                            <img
                                x-show="selectedImage === {{ $index }}"
                                x-transition.opacity.duration.400ms
                                src="{{ productImage($image->image_path) }}"
                                alt="{{ $product->name }}"
                                onerror="this.style.display='none'"
                                class="absolute inset-0 h-full w-full object-cover"
                                @if($index > 0) style="display: none;" @endif
                            >
                        @endforeach

                        <div class="absolute left-4 top-4 flex flex-col items-start gap-1.5">
                            @if($product->is_on_sale)
                                <span class="bg-sale px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider text-white">-{{ $product->discount_percentage }}%</span>
                            @endif
                            @if($product->is_new)
                                <span class="bg-ink px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider text-white">Nouveau</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informations -->
            <div class="lg:col-span-5">
                <div class="lg:sticky lg:top-28">
                    <a href="{{ route('shop.category', $product->category->slug) }}" class="eyebrow transition hover:text-ink">
                        {{ $product->category->name }}
                    </a>

                    <h1 class="mt-3 font-display text-3xl font-medium leading-tight text-ink md:text-[2.6rem]">
                        {{ $product->name }}
                    </h1>

                    @if($reviewCount > 0)
                        <button type="button" wire:click="$set('activeTab', 'reviews')" class="mt-4 flex items-center gap-2 text-sm text-ink/60 transition hover:text-ink">
                            <span class="flex">{!! renderStars($averageRating) !!}</span>
                            <span class="underline underline-offset-4">{{ $reviewCount }} avis</span>
                        </button>
                    @endif

                    <!-- Prix -->
                    <div class="mt-6 flex flex-wrap items-baseline gap-3 border-y border-ink/10 py-5">
                        <span class="text-3xl font-semibold {{ $product->is_on_sale ? 'text-sale' : 'text-ink' }}">{{ formatPrice($product->price) }}</span>
                        @if($product->is_on_sale)
                            <span class="text-lg text-ink/40 line-through">{{ formatPrice($product->compare_price) }}</span>
                            <span class="bg-sale/10 px-2 py-1 text-xs font-bold text-sale">
                                Économisez {{ formatPrice($product->compare_price - $product->price) }}
                            </span>
                        @endif
                    </div>

                    @if($product->short_description)
                        <p class="mt-6 leading-relaxed text-ink/65">{{ $product->short_description }}</p>
                    @endif

                    <!-- Déclinaisons -->
                    @if($hasVariants)
                        @php
                            $sizes = $product->variants->pluck('size')->unique()->sort();
                            $colors = $product->variants->pluck('color')->unique()->sort();
                        @endphp

                        @if($sizes->count() > 0)
                            <fieldset class="mt-7">
                                <legend class="mb-3 flex w-full items-baseline justify-between">
                                    <span class="eyebrow !text-ink">Taille</span>
                                    @if($currentVariant)
                                        <span class="text-xs text-ink/50">Sélection : <span class="font-semibold text-ink">{{ $currentVariant->size }}</span></span>
                                    @endif
                                </legend>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($sizes as $size)
                                        @php
                                            $sizeVariants = $product->variants->where('size', $size);
                                            $hasStock = $sizeVariants->sum('quantity') > 0;
                                        @endphp
                                        <label class="{{ $hasStock ? 'cursor-pointer' : 'cursor-not-allowed' }}">
                                            <input
                                                type="radio"
                                                name="size"
                                                value="{{ $size }}"
                                                class="peer sr-only"
                                                @checked($currentVariant && $currentVariant->size === $size)
                                                @disabled(!$hasStock)
                                                wire:click="$set('selectedVariant', {{ $sizeVariants->first()->id }})"
                                            >
                                            <span class="inline-flex h-11 min-w-[3rem] items-center justify-center border px-3 text-sm font-semibold uppercase transition peer-checked:border-ink peer-checked:bg-ink peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-accent {{ $hasStock ? 'border-ink/20 text-ink hover:border-ink' : 'border-ink/10 text-ink/30 line-through' }}">
                                                {{ $size }}
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </fieldset>
                        @endif

                        @if($colors->count() > 0)
                            <div class="mt-6">
                                <p class="eyebrow mb-3 !text-ink">Couleur</p>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($colors as $color)
                                        <span class="rounded-full border px-3.5 py-1.5 text-xs capitalize {{ $currentVariant && $currentVariant->color === $color ? 'border-ink bg-ink text-white' : 'border-ink/20 text-ink/70' }}">{{ $color }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @endif

                    <!-- Quantité + panier -->
                    <div class="mt-8 flex flex-wrap items-stretch gap-3">
                        <div class="flex items-center border border-ink/20 bg-white" role="group" aria-label="Quantité">
                            <button type="button" wire:click="decrementQuantity" class="flex h-full w-11 items-center justify-center text-ink transition hover:bg-sand" aria-label="Diminuer la quantité">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                                </svg>
                            </button>
                            <span class="w-10 text-center text-sm font-semibold" aria-live="polite">{{ $quantity }}</span>
                            <button type="button" wire:click="incrementQuantity" class="flex h-full w-11 items-center justify-center text-ink transition hover:bg-sand" aria-label="Augmenter la quantité">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                            </button>
                        </div>

                        @if($inStock)
                            <button type="button" wire:click="addToCart" wire:loading.attr="disabled" wire:target="addToCart" class="btn-primary min-w-[12rem] flex-1 py-4">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 10.5V7a4 4 0 00-8 0v3.5M5 9h14l1 12H4L5 9z"/>
                                </svg>
                                <span wire:loading.remove wire:target="addToCart">Ajouter au panier</span>
                                <span wire:loading wire:target="addToCart">Ajout en cours...</span>
                            </button>
                        @else
                            <button type="button" disabled class="btn min-w-[12rem] flex-1 bg-ink/20 py-4 text-ink/60">
                                Rupture de stock
                            </button>
                        @endif

                        <button
                            type="button"
                            wire:click="toggleWishlist"
                            aria-label="{{ $isInWishlist ? 'Retirer des favoris' : 'Ajouter aux favoris' }}"
                            aria-pressed="{{ $isInWishlist ? 'true' : 'false' }}"
                            class="flex w-[3.25rem] items-center justify-center border transition {{ $isInWishlist ? 'border-sale bg-sale/5 text-sale' : 'border-ink/20 bg-white text-ink hover:border-ink' }}"
                        >
                            @if($isInWishlist)
                                <svg class="h-5 w-5 fill-current" viewBox="0 0 24 24">
                                    <path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                </svg>
                            @else
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                </svg>
                            @endif
                        </button>
                    </div>

                    @if($totalStock > 0 && $totalStock < 10)
                        <p class="mt-4 flex items-center gap-2 text-sm font-medium text-amber-700">
                            <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-amber-600"></span>
                            Plus que {{ $totalStock }} en stock - Commandez vite !
                        </p>
                    @endif

                    <!-- Réassurance -->
                    <ul class="mt-8 grid grid-cols-3 divide-x divide-ink/10 border border-ink/10 bg-white text-center">
                        <li class="px-2 py-4">
                            <svg class="mx-auto h-6 w-6 text-accent-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.2" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.4a1.1 1.1 0 01-1.1-1.1V14.25m17.2 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.1c.6 0 1.1-.5 1.1-1.1v-3.4a2 2 0 00-.3-1l-2-3.3a1.1 1.1 0 00-1-.5h-2.4m0 9.3V6.4c0-.6-.5-1.1-1.1-1.1H3.4c-.6 0-1.1.5-1.1 1.1v7.9"/>
                            </svg>
                            <p class="mt-2 text-[11px] leading-snug text-ink/70">Livraison partout en Côte d'Ivoire</p>
                        </li>
                        <li class="px-2 py-4">
                            <svg class="mx-auto h-6 w-6 text-accent-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.2" d="M2.25 18.75a60 60 0 0115.8 2.1c.7.2 1.45-.34 1.45-1.1V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.4c0-.6.5-1.1 1.1-1.1h17.3c.6 0 1.1.5 1.1 1.1v9.8c0 .6-.5 1.1-1.1 1.1H3.4c-.6 0-1.1-.5-1.1-1.1V6zm17.25-1.5v.75c0 .4.3.75.75.75h.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <p class="mt-2 text-[11px] leading-snug text-ink/70">Paiement à la livraison</p>
                        </li>
                        <li class="px-2 py-4">
                            <svg class="mx-auto h-6 w-6 text-accent-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.2" d="M16 15v-1a4 4 0 00-4-4H8m0 0l3 3m-3-3l3-3m9 14V5a2 2 0 00-2-2H6a2 2 0 00-2 2v16l4-2 4 2 4-2 4 2z"/>
                            </svg>
                            <p class="mt-2 text-[11px] leading-snug text-ink/70">Retours gratuits sous 14 jours</p>
                        </li>
                    </ul>

                    <p class="mt-4 text-xs text-ink/40">SKU : {{ $product->sku }}</p>
                </div>
            </div>
        </div>

        <!-- Onglets -->
        <div class="mb-20">
            <div class="no-scrollbar mb-8 flex gap-8 overflow-x-auto border-b border-ink/10" role="tablist">
                @foreach(['description' => 'Description', 'reviews' => 'Avis (' . $reviewCount . ')', 'shipping' => 'Livraison'] as $tab => $label)
                    <button
                        type="button"
                        role="tab"
                        aria-selected="{{ $activeTab === $tab ? 'true' : 'false' }}"
                        wire:click="$set('activeTab', '{{ $tab }}')"
                        class="-mb-px whitespace-nowrap border-b-2 pb-4 text-xs font-semibold uppercase tracking-label transition {{ $activeTab === $tab ? 'border-ink text-ink' : 'border-transparent text-ink/45 hover:text-ink' }}"
                    >
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            <!-- Description -->
            @if($activeTab === 'description')
                <div class="prose max-w-3xl leading-relaxed text-ink/75">
                    {!! nl2br(e($product->description)) !!}
                </div>
            @endif

            <!-- Avis -->
            @if($activeTab === 'reviews')
                <div class="lg:grid lg:grid-cols-3 lg:gap-12">
                    <div class="mb-8 border border-ink/10 bg-white p-6 lg:mb-0 lg:self-start">
                        <div class="text-center">
                            <p class="font-display text-6xl text-ink">{{ number_format($averageRating, 1, ',', ' ') }}</p>
                            <div class="mt-2 flex justify-center">{!! renderStars($averageRating) !!}</div>
                            <p class="mt-1 text-sm text-ink/55">{{ $reviewCount }} avis</p>
                        </div>

                        <div class="mt-6 space-y-2">
                            @foreach($ratingDistribution as $stars => $count)
                                @php
                                    $percentage = $reviewCount > 0 ? ($count / $reviewCount) * 100 : 0;
                                @endphp
                                <div class="flex items-center gap-3 text-xs text-ink/60">
                                    <span class="w-6">{{ $stars }}★</span>
                                    <div class="h-1.5 flex-1 overflow-hidden rounded-full bg-sand">
                                        <div class="h-full rounded-full bg-accent" style="width: {{ $percentage }}%"></div>
                                    </div>
                                    <span class="w-5 text-right">{{ $count }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="lg:col-span-2">
                        @if($product->reviews->count() > 0)
                            <div class="divide-y divide-ink/10">
                                @foreach($product->reviews as $review)
                                    <article class="py-6 first:pt-0">
                                        <div class="flex items-start justify-between gap-4">
                                            <div class="flex items-center gap-3">
                                                <span class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-full bg-ink font-display text-white">
                                                    {{ mb_strtoupper(mb_substr($review->user->name ?? '?', 0, 1)) }}
                                                </span>
                                                <div>
                                                    <p class="text-sm font-semibold text-ink">{{ $review->user->name ?? 'Client' }}</p>
                                                    <div class="mt-0.5 flex items-center gap-2">
                                                        <div class="flex">{!! renderStars($review->rating) !!}</div>
                                                        @if($review->is_verified_purchase)
                                                            <span class="text-[11px] font-medium text-emerald-700">Achat vérifié</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            <time class="flex-shrink-0 text-xs text-ink/45">{{ $review->created_at->format('d/m/Y') }}</time>
                                        </div>
                                        @if($review->title)
                                            <p class="mt-3 font-medium text-ink">{{ $review->title }}</p>
                                        @endif
                                        <p class="mt-1 leading-relaxed text-ink/70">{{ $review->comment }}</p>
                                    </article>
                                @endforeach
                            </div>
                        @else
                            <p class="py-8 text-center text-ink/50">Aucun avis pour le moment. Soyez le premier à donner votre avis !</p>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Livraison -->
            @if($activeTab === 'shipping')
                <div class="prose max-w-3xl text-ink/75">
                    <h3>Livraison</h3>
                    <ul>
                        <li><strong>Livraison standard :</strong> 3-5 jours ouvrables</li>
                        <li><strong>Zones couvertes :</strong> Toute la Côte d'Ivoire</li>
                    </ul>

                    <h3>Retours & Échanges</h3>
                    <ul>
                        <li>Retour gratuit sous 14 jours</li>
                        <li>Le produit doit être dans son état d'origine, non porté et avec les étiquettes</li>
                        <li>Échange possible pour une autre taille ou couleur</li>
                    </ul>

                    <h3>Paiement</h3>
                    <ul>
                        <li><strong>Paiement à la livraison :</strong> Payez en espèces au moment de la réception</li>
                    </ul>
                </div>
            @endif
        </div>

        <!-- Produits similaires -->
        @if($relatedProducts->count() > 0)
            <div class="border-t border-ink/10 pt-14">
                <p class="eyebrow">Vous aimerez aussi</p>
                <h2 class="section-title mb-10 mt-3">Produits similaires</h2>
                <div class="grid grid-cols-2 gap-3 sm:gap-5 md:grid-cols-4">
                    @foreach($relatedProducts as $relatedProduct)
                        <livewire:shop.product-card :product="$relatedProduct" :key="'related-'.$relatedProduct->id" />
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
