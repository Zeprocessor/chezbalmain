@php
    // Les visuels du hero viennent des catégories qui ont une image
    $heroCategories = $categories->filter(fn ($category) => $category->image)->take(2)->values();
    $heroMain = $heroCategories->get(0);
    $heroSecond = $heroCategories->get(1);

    $reveal = 'x-data="{ shown: false }" x-intersect.once.margin.-60px="shown = true" :class="shown && \'is-visible\'"';
@endphp

<div>
    <!-- Hero -->
    <section class="relative overflow-hidden bg-cream">
        {{-- Grand monogramme en filigrane --}}
        <span class="pointer-events-none absolute -left-6 top-1/2 hidden -translate-y-1/2 select-none font-display text-[26rem] italic leading-none text-ink/[0.035] lg:block" aria-hidden="true">B</span>

        <div class="container relative mx-auto grid items-center gap-12 px-4 py-14 md:py-20 lg:grid-cols-2 lg:gap-8 lg:py-24">
            <div class="max-w-xl">
                <p class="eyebrow flex items-center gap-3 animate-fade-up">
                    <span class="h-px w-10 bg-accent"></span>
                    Collection homme · Abidjan
                </p>
                <h1 class="mt-6 font-display text-5xl font-medium leading-[1.02] text-ink animate-fade-up sm:text-6xl xl:text-7xl" style="animation-delay: 80ms">
                    Élégance &amp; style
                    <span class="block italic text-accent-dark">pour homme</span>
                </h1>
                <p class="mt-7 max-w-md text-base leading-relaxed text-ink/65 animate-fade-up md:text-lg" style="animation-delay: 160ms">
                    Découvrez notre collection exclusive de vêtements pour homme. Qualité premium, design moderne.
                </p>
                <div class="mt-9 flex flex-wrap gap-3 animate-fade-up" style="animation-delay: 240ms">
                    <a href="{{ route('shop.index') }}" class="btn-primary">
                        Découvrir la boutique
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                    <a href="{{ route('shop.index', ['on_sale' => 1]) }}" class="btn-outline">Promotions</a>
                </div>

                <dl class="mt-12 grid max-w-md grid-cols-3 gap-6 border-t border-ink/10 pt-6 animate-fade-up" style="animation-delay: 320ms">
                    <div>
                        <dt class="font-display text-2xl text-ink">{{ $categories->count() }}</dt>
                        <dd class="mt-1 text-[11px] uppercase tracking-wider text-ink/50">Univers</dd>
                    </div>
                    <div>
                        <dt class="font-display text-2xl text-ink">14 j</dt>
                        <dd class="mt-1 text-[11px] uppercase tracking-wider text-ink/50">Pour changer d'avis</dd>
                    </div>
                    <div>
                        <dt class="font-display text-2xl text-ink">0 F</dt>
                        <dd class="mt-1 text-[11px] uppercase tracking-wider text-ink/50">À payer d'avance</dd>
                    </div>
                </dl>
            </div>

            <!-- Visuels -->
            <div class="relative mx-auto w-full max-w-md lg:max-w-none lg:pl-10">
                <div class="relative ml-auto w-[78%]">
                    {{-- Cadre décalé --}}
                    <span class="absolute -right-3 -top-3 h-full w-full rounded-t-full border border-accent/60 sm:-right-5 sm:-top-5" aria-hidden="true"></span>

                    <a href="{{ $heroMain ? route('shop.category', $heroMain->slug) : route('shop.index') }}"
                       class="group relative block aspect-[3/4] overflow-hidden rounded-t-full bg-ink animate-fade-up" style="animation-delay: 200ms">
                        <span class="absolute inset-0 flex items-center justify-center font-display text-8xl italic text-white/10" aria-hidden="true">CB</span>
                        @if($heroMain)
                            <img src="{{ Storage::url($heroMain->image) }}" alt="{{ $heroMain->name }}"
                                 onerror="this.style.display='none'"
                                 class="absolute inset-0 h-full w-full object-cover transition duration-[1200ms] ease-out group-hover:scale-105">
                            <span class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-ink/80 to-transparent px-6 pb-5 pt-16 text-right text-[11px] font-semibold uppercase tracking-label text-white">
                                {{ $heroMain->name }} →
                            </span>
                        @endif
                    </a>
                </div>

                @if($heroSecond)
                    <a href="{{ route('shop.category', $heroSecond->slug) }}"
                       class="group absolute bottom-6 left-0 block w-[40%] overflow-hidden border-[6px] border-cream bg-sand shadow-lift animate-fade-up lg:left-4" style="animation-delay: 380ms">
                        <div class="aspect-[4/5] overflow-hidden">
                            <img src="{{ Storage::url($heroSecond->image) }}" alt="{{ $heroSecond->name }}"
                                 onerror="this.style.display='none'"
                                 class="h-full w-full object-cover transition duration-[1200ms] ease-out group-hover:scale-105">
                        </div>
                        <span class="block bg-cream px-2 pb-1 pt-3 text-[10px] font-semibold uppercase tracking-label text-ink">
                            {{ $heroSecond->name }}
                        </span>
                    </a>
                @endif
            </div>
        </div>
    </section>

    <!-- Bandeau défilant -->
    <div class="overflow-hidden border-y border-navy bg-navy py-3.5 text-accent-light" aria-hidden="true">
        <div class="flex w-max animate-marquee">
            @for($i = 0; $i < 2; $i++)
                <div class="flex flex-shrink-0 items-center whitespace-nowrap text-[11px] font-semibold uppercase tracking-[0.3em]">
                    @foreach(['Livraison partout en Côte d\'Ivoire', 'Paiement à la livraison', 'Retours gratuits sous 14 jours', 'Nouvelle collection', 'Qualité premium'] as $message)
                        <span class="px-8">{{ $message }}</span>
                        <span class="text-white/30">✦</span>
                    @endforeach
                </div>
            @endfor
        </div>
    </div>

    <!-- Catégories -->
    @if($categories->count() > 0)
        <section class="bg-cream py-20 md:py-24">
            <div class="container mx-auto px-4">
                <div class="reveal mb-10 flex flex-wrap items-end justify-between gap-4 md:mb-12" {!! $reveal !!}>
                    <div>
                        <p class="eyebrow">Explorer</p>
                        <h2 class="section-title mt-3">Nos catégories</h2>
                    </div>
                    <a href="{{ route('shop.index') }}" class="link-underline">
                        Toute la boutique
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>

                {{-- Défilement horizontal sur mobile, grille à partir de md --}}
                <div class="reveal no-scrollbar -mx-4 flex snap-x snap-mandatory scroll-px-4 gap-4 overflow-x-auto px-4 md:mx-0 md:grid md:grid-cols-4 md:gap-5 md:overflow-visible md:px-0" {!! $reveal !!}>
                    @foreach($categories as $category)
                        <a href="{{ route('shop.category', $category->slug) }}"
                           class="group relative block aspect-[3/4] w-[62%] flex-shrink-0 snap-start overflow-hidden bg-ink sm:w-[40%] md:w-auto">
                            <span class="absolute inset-0 flex items-center justify-center font-display text-7xl italic text-white/10" aria-hidden="true">{{ mb_substr($category->name, 0, 1) }}</span>
                            @if($category->image)
                                <img src="{{ Storage::url($category->image) }}" alt="" loading="lazy"
                                     onerror="this.style.display='none'"
                                     class="absolute inset-0 h-full w-full object-cover transition duration-[1200ms] ease-out group-hover:scale-110">
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-ink/85 via-ink/10 to-transparent transition duration-500 group-hover:from-ink/95"></div>

                            <span class="absolute left-4 top-4 font-display text-sm italic text-white/70">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>

                            <div class="absolute inset-x-0 bottom-0 p-5">
                                <h3 class="font-display text-2xl font-medium text-white">{{ $category->name }}</h3>
                                <span class="mt-3 flex items-center gap-2 text-[10px] font-semibold uppercase tracking-label text-accent-light">
                                    <span class="h-px w-6 bg-accent-light transition-all duration-500 group-hover:w-12"></span>
                                    Découvrir
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Produits vedette -->
    @if($featuredProducts->count() > 0)
        <section class="bg-sand py-20 md:py-24">
            <div class="container mx-auto px-4">
                <div class="reveal mb-10 flex flex-wrap items-end justify-between gap-4 md:mb-12" {!! $reveal !!}>
                    <div>
                        <p class="eyebrow">Notre sélection</p>
                        <h2 class="section-title mt-3">Produits vedette</h2>
                    </div>
                    <a href="{{ route('shop.index', ['featured' => 1]) }}" class="link-underline">
                        Tout voir
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>

                <div class="reveal grid grid-cols-2 gap-3 sm:gap-5 md:grid-cols-3 lg:grid-cols-4" {!! $reveal !!}>
                    @foreach($featuredProducts as $product)
                        <livewire:shop.product-card :product="$product" :key="'featured-'.$product->id" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Promotions -->
    @if($onSaleProducts->count() > 0)
        <section class="relative overflow-hidden bg-navy py-20 text-white md:py-24"
                 x-data="{ slide(direction) { $refs.track.scrollBy({ left: direction * $refs.track.clientWidth * 0.85, behavior: 'smooth' }) } }">
            <span class="pointer-events-none absolute -right-10 -top-24 select-none font-display text-[22rem] italic leading-none text-white/[0.04]" aria-hidden="true">%</span>

            <div class="container relative mx-auto px-4">
                <div class="reveal mb-10 flex flex-wrap items-end justify-between gap-6 md:mb-12" {!! $reveal !!}>
                    <div>
                        <p class="eyebrow !text-accent-light">Offres en cours</p>
                        <h2 class="mt-3 font-display text-3xl font-medium leading-tight md:text-[2.6rem]">
                            Promotions <span class="italic text-accent-light">exceptionnelles</span>
                        </h2>
                        <p class="mt-3 text-sm text-white/55">Une sélection de pièces à prix réduit, dans la limite des stocks.</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" @click="slide(-1)" aria-label="Promotions précédentes"
                                class="flex h-11 w-11 items-center justify-center rounded-full border border-white/20 text-white transition hover:border-accent-light hover:text-accent-light">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </button>
                        <button type="button" @click="slide(1)" aria-label="Promotions suivantes"
                                class="flex h-11 w-11 items-center justify-center rounded-full border border-white/20 text-white transition hover:border-accent-light hover:text-accent-light">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div x-ref="track" class="no-scrollbar -mx-4 flex snap-x snap-mandatory scroll-px-4 gap-3 overflow-x-auto px-4 pb-2 sm:gap-5">
                    @foreach($onSaleProducts as $product)
                        <div class="w-[62%] flex-shrink-0 snap-start sm:w-[40%] md:w-[30%] lg:w-[23.4%]">
                            <livewire:shop.product-card :product="$product" :key="'sale-'.$product->id" />
                        </div>
                    @endforeach
                </div>

                <div class="mt-12 text-center">
                    <a href="{{ route('shop.index', ['on_sale' => 1]) }}" class="btn-gold">
                        Voir toutes les promotions
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>
            </div>
        </section>
    @endif

    <!-- Nouveautés -->
    @if($newArrivals->count() > 0)
        <section class="bg-cream py-20 md:py-24">
            <div class="container mx-auto px-4">
                <div class="reveal mb-10 flex flex-wrap items-end justify-between gap-4 md:mb-12" {!! $reveal !!}>
                    <div>
                        <p class="eyebrow">Derniers arrivages</p>
                        <h2 class="section-title mt-3">Nouveautés</h2>
                    </div>
                    <a href="{{ route('shop.index', ['new' => 1]) }}" class="link-underline">
                        Tout voir
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>

                <div class="reveal grid grid-cols-2 gap-3 sm:gap-5 md:grid-cols-3 lg:grid-cols-4" {!! $reveal !!}>
                    @foreach($newArrivals as $product)
                        <livewire:shop.product-card :product="$product" :key="'new-'.$product->id" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Appel final -->
    <section class="bg-sand">
        <div class="container mx-auto px-4 py-20 text-center md:py-24">
            <div class="reveal mx-auto max-w-2xl" {!! $reveal !!}>
                <p class="eyebrow">Chez Balmain</p>
                <h2 class="mt-4 font-display text-4xl font-medium leading-tight text-ink md:text-5xl">
                    Commandez aujourd'hui,<br>
                    <span class="italic text-accent-dark">payez à la livraison.</span>
                </h2>
                <p class="mx-auto mt-6 max-w-md text-ink/60">
                    Livraison partout en Côte d'Ivoire et retours gratuits sous 14 jours.
                </p>
                <a href="{{ route('shop.index') }}" class="btn-primary mt-9">Découvrir la boutique</a>
            </div>
        </div>
    </section>
</div>
