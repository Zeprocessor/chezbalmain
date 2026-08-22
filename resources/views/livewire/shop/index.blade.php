<div class="bg-gray-50 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <!-- Page Header -->
        <div class="mb-8">
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2 font-montserrat">
                {{ $currentCategory ? $currentCategory->name : 'Boutique' }}
            </h1>
            @if($currentCategory)
                <p class="text-gray-600">{{ $currentCategory->description }}</p>
            @endif
        </div>

        <!-- Main Content -->
        <div class="lg:grid lg:grid-cols-4 lg:gap-8">
            <!-- Sidebar Filters (Desktop) -->
            <aside class="hidden lg:block lg:col-span-1">
                <div class="bg-white rounded-lg shadow-sm p-6 sticky top-24">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="font-bold text-lg">Filtres</h2>
                        @if($query || !empty($selectedCategories) || $minPrice || $maxPrice || !empty($selectedSizes) || !empty($selectedColors) || $inStock || $featured || $new || $onSale)
                            <button wire:click="clearFilters" class="text-sm text-red-600 hover:text-red-700">
                                Réinitialiser
                            </button>
                        @endif
                    </div>

                    <!-- Search -->
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Recherche</label>
                        <input
                            type="text"
                            wire:model.live.debounce.500ms="query"
                            placeholder="Rechercher..."
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-900 focus:border-transparent"
                        >
                    </div>

                    <!-- Categories -->
                    @if(!$slug)
                        <div class="mb-6">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Catégories</label>
                            <div class="space-y-2">
                                @foreach($categories as $category)
                                    <label class="flex items-center">
                                        <input
                                            type="checkbox"
                                            wire:model.live="selectedCategories"
                                            value="{{ $category->id }}"
                                            class="rounded text-gray-900 focus:ring-gray-900"
                                        >
                                        <span class="ml-2 text-sm text-gray-700">{{ $category->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Price Range -->
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Prix (FCFA)</label>
                        <div class="flex items-center gap-2">
                            <input
                                type="number"
                                wire:model.live.debounce.500ms="minPrice"
                                placeholder="Min"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-900 focus:border-transparent"
                            >
                            <span class="text-gray-500">-</span>
                            <input
                                type="number"
                                wire:model.live.debounce.500ms="maxPrice"
                                placeholder="Max"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-900 focus:border-transparent"
                            >
                        </div>
                        @if($availableFilters['price_range'])
                            <p class="text-xs text-gray-500 mt-1">
                                {{ formatPrice($availableFilters['price_range']['min']) }} - {{ formatPrice($availableFilters['price_range']['max']) }}
                            </p>
                        @endif
                    </div>

                    <!-- Sizes -->
                    @if(!empty($availableFilters['sizes']))
                        <div class="mb-6">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Tailles</label>
                            <div class="flex flex-wrap gap-2">
                                @foreach($availableFilters['sizes'] as $size)
                                    <label class="cursor-pointer">
                                        <input
                                            type="checkbox"
                                            wire:model.live="selectedSizes"
                                            value="{{ $size }}"
                                            class="sr-only peer"
                                        >
                                        <span class="inline-block px-3 py-1 border border-gray-300 rounded text-sm peer-checked:bg-gray-900 peer-checked:text-white peer-checked:border-gray-900">
                                            {{ $size }}
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Colors -->
                    @if(!empty($availableFilters['colors']))
                        <div class="mb-6">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Couleurs</label>
                            <div class="space-y-2">
                                @foreach($availableFilters['colors'] as $color)
                                    <label class="flex items-center">
                                        <input
                                            type="checkbox"
                                            wire:model.live="selectedColors"
                                            value="{{ $color }}"
                                            class="rounded text-gray-900 focus:ring-gray-900"
                                        >
                                        <span class="ml-2 text-sm text-gray-700 capitalize">{{ $color }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Quick Filters -->
                    <div class="border-t pt-4">
                        <label class="flex items-center mb-2">
                            <input
                                type="checkbox"
                                wire:model.live="inStock"
                                class="rounded text-gray-900 focus:ring-gray-900"
                            >
                            <span class="ml-2 text-sm text-gray-700">En stock uniquement</span>
                        </label>
                        <label class="flex items-center mb-2">
                            <input
                                type="checkbox"
                                wire:model.live="featured"
                                class="rounded text-gray-900 focus:ring-gray-900"
                            >
                            <span class="ml-2 text-sm text-gray-700">Produits vedette</span>
                        </label>
                        <label class="flex items-center mb-2">
                            <input
                                type="checkbox"
                                wire:model.live="new"
                                class="rounded text-gray-900 focus:ring-gray-900"
                            >
                            <span class="ml-2 text-sm text-gray-700">Nouveautés</span>
                        </label>
                        <label class="flex items-center">
                            <input
                                type="checkbox"
                                wire:model.live="onSale"
                                class="rounded text-gray-900 focus:ring-gray-900"
                            >
                            <span class="ml-2 text-sm text-gray-700">En promotion</span>
                        </label>
                    </div>
                </div>
            </aside>

            <!-- Products Grid -->
            <div class="lg:col-span-3">
                <!-- Toolbar -->
                <div class="bg-white rounded-lg shadow-sm p-4 mb-6 flex flex-wrap items-center justify-between gap-4">
                    <div class="text-sm text-gray-600">
                        {{ $products->total() }} produit(s) trouvé(s)
                    </div>

                    <!-- Mobile Filter Button -->
                    <button
                        x-data
                        @click="$dispatch('open-mobile-filters')"
                        class="lg:hidden px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium hover:bg-gray-50"
                    >
                        <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                        </svg>
                        Filtres
                    </button>

                    <!-- Sort -->
                    <select
                        wire:model.live="sortBy"
                        class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-900 focus:border-transparent"
                    >
                        <option value="latest">Plus récent</option>
                        <option value="price_asc">Prix croissant</option>
                        <option value="price_desc">Prix décroissant</option>
                        <option value="name_asc">Nom A-Z</option>
                        <option value="name_desc">Nom Z-A</option>
                        <option value="popular">Plus populaire</option>
                        <option value="rating">Mieux notés</option>
                    </select>
                </div>

                <!-- Products -->
                @if($products->count() > 0)
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-6 mb-8">
                        @foreach($products as $product)
                            <livewire:shop.product-card :product="$product" :key="'shop-'.$product->id" />
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-8">
                        {{ $products->links() }}
                    </div>
                @else
                    <!-- No Results -->
                    <div class="bg-white rounded-lg shadow-sm p-12 text-center">
                        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Aucun produit trouvé</h3>
                        <p class="text-gray-600 mb-4">Essayez de modifier vos critères de recherche</p>
                        <button wire:click="clearFilters" class="px-6 py-2 bg-gray-900 text-white rounded-lg hover:bg-gray-800">
                            Réinitialiser les filtres
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Mobile Filters Modal -->
    <div
        x-data="{ open: false }"
        @open-mobile-filters.window="open = true"
        x-show="open"
        x-transition
        class="fixed inset-0 z-50 lg:hidden"
        style="display: none;"
    >
        <!-- Overlay -->
        <div @click="open = false" class="absolute inset-0 bg-black bg-opacity-50"></div>

        <!-- Modal -->
        <div class="absolute right-0 top-0 bottom-0 w-80 bg-white overflow-y-auto p-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="font-bold text-lg">Filtres</h2>
                <button @click="open = false" class="text-gray-500 hover:text-gray-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Same filters as desktop sidebar -->
            <div class="space-y-6">
                <!-- Add mobile version of filters here if needed -->
                <p class="text-sm text-gray-600">Utilisez la version desktop pour accéder à tous les filtres</p>
            </div>
        </div>
    </div>
</div>
