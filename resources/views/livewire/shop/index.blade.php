@php
    $hasFilters = $query || (!$slug && !empty($selectedCategories)) || $minPrice || $maxPrice
        || !empty($selectedSizes) || !empty($selectedColors) || $inStock || $featured || $new || $onSale;
@endphp

<div class="min-h-screen bg-cream">
    <!-- En-tête de page -->
    <div class="border-b border-ink/10 bg-sand">
        <div class="container mx-auto px-4 py-10 md:py-14">
            <nav class="text-[11px] uppercase tracking-label text-ink/45" aria-label="Fil d'Ariane">
                <a href="{{ route('home') }}" class="transition hover:text-ink">Accueil</a>
                <span class="mx-2">/</span>
                @if($currentCategory)
                    <a href="{{ route('shop.index') }}" class="transition hover:text-ink">Boutique</a>
                    <span class="mx-2">/</span>
                    <span class="text-ink">{{ $currentCategory->name }}</span>
                @else
                    <span class="text-ink">Boutique</span>
                @endif
            </nav>
            <h1 class="mt-4 font-display text-4xl font-medium text-ink md:text-5xl">
                {{ $currentCategory ? $currentCategory->name : 'Boutique' }}
            </h1>
            @if($currentCategory && $currentCategory->description)
                <p class="mt-3 max-w-xl text-ink/60">{{ $currentCategory->description }}</p>
            @endif
        </div>
    </div>

    <div class="container mx-auto px-4 py-10">
        <div class="lg:grid lg:grid-cols-4 lg:gap-10">
            <!-- Filtres (desktop) -->
            <aside class="hidden lg:col-span-1 lg:block">
                <div class="sticky top-28">
                    <div class="mb-6 flex items-center justify-between border-b border-ink pb-3">
                        <h2 class="font-display text-xl">Filtres</h2>
                        @if($hasFilters)
                            <button wire:click="clearFilters" class="text-xs font-medium text-sale underline-offset-4 hover:underline">
                                Réinitialiser
                            </button>
                        @endif
                    </div>

                    @include('livewire.shop.partials.filters')
                </div>
            </aside>

            <!-- Produits -->
            <div class="lg:col-span-3">
                <!-- Barre d'outils -->
                <div class="mb-6 flex flex-wrap items-center justify-between gap-3 border-b border-ink/10 pb-4">
                    <p class="text-sm text-ink/60" aria-live="polite">
                        <span class="font-semibold text-ink">{{ $products->total() }}</span> produit(s) trouvé(s)
                    </p>

                    <div class="flex items-center gap-3">
                        <button
                            x-data
                            @click="$dispatch('open-mobile-filters')"
                            class="inline-flex items-center gap-2 border border-ink/20 px-4 py-2.5 text-xs font-semibold uppercase tracking-label text-ink transition hover:border-ink lg:hidden"
                        >
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75"/>
                            </svg>
                            Filtres
                            @if($hasFilters)
                                <span class="h-1.5 w-1.5 rounded-full bg-sale"></span>
                            @endif
                        </button>

                        <label class="flex items-center gap-2 text-sm text-ink/60">
                            <span class="hidden sm:inline">Trier par</span>
                            <select wire:model.live="sortBy" aria-label="Trier les produits" class="field w-auto py-2 pr-9">
                                <option value="latest">Plus récent</option>
                                <option value="price_asc">Prix croissant</option>
                                <option value="price_desc">Prix décroissant</option>
                                <option value="name_asc">Nom A-Z</option>
                                <option value="name_desc">Nom Z-A</option>
                                <option value="popular">Plus populaire</option>
                                <option value="rating">Mieux notés</option>
                            </select>
                        </label>
                    </div>
                </div>

                @if($products->count() > 0)
                    <div class="grid grid-cols-2 gap-3 transition-opacity duration-300 sm:gap-5 md:grid-cols-3" wire:loading.class="opacity-40">
                        @foreach($products as $product)
                            <livewire:shop.product-card :product="$product" :key="'shop-'.$product->id" />
                        @endforeach
                    </div>

                    <div class="mt-12">
                        {{ $products->links() }}
                    </div>
                @else
                    <div class="border border-dashed border-ink/20 bg-white px-6 py-20 text-center">
                        <p class="font-display text-6xl italic text-ink/15" aria-hidden="true">0</p>
                        <h3 class="mt-4 font-display text-2xl text-ink">Aucun produit trouvé</h3>
                        <p class="mt-2 text-sm text-ink/60">Essayez de modifier vos critères de recherche</p>
                        <button wire:click="clearFilters" class="btn-primary mt-8">
                            Réinitialiser les filtres
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Filtres (mobile) -->
    <div
        x-data="{ open: false }"
        @open-mobile-filters.window="open = true"
        @keydown.escape.window="open = false"
        x-show="open"
        class="fixed inset-0 z-50 lg:hidden"
        role="dialog"
        aria-modal="true"
        aria-label="Filtres"
        style="display: none;"
    >
        <div x-show="open" x-transition.opacity.duration.300ms @click="open = false" class="absolute inset-0 bg-ink/50"></div>

        <div x-show="open"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="translate-x-full"
             x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="translate-x-0"
             x-transition:leave-end="translate-x-full"
             class="absolute inset-y-0 right-0 flex w-[88%] max-w-sm flex-col bg-cream">
            <div class="flex items-center justify-between border-b border-ink/10 px-6 py-5">
                <h2 class="font-display text-xl">Filtres</h2>
                <button @click="open = false" class="-mr-2 p-2 text-ink" aria-label="Fermer les filtres">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto px-6 py-6">
                @include('livewire.shop.partials.filters')
            </div>

            <div class="grid grid-cols-2 gap-3 border-t border-ink/10 px-6 py-4">
                <button wire:click="clearFilters" class="btn-outline px-3">Réinitialiser</button>
                <button @click="open = false" class="btn-primary px-3">Voir {{ $products->total() }} produit(s)</button>
            </div>
        </div>
    </div>
</div>
