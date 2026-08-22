<div class="bg-gray-50 min-h-screen py-8">
    <div class="container mx-auto px-4">
        <h1 class="text-3xl font-bold text-gray-900 mb-8 font-montserrat">Recherche</h1>

        <!-- Search Bar -->
        <div class="mb-8 max-w-2xl">
            <input
                type="text"
                wire:model.live.debounce.400ms="query"
                placeholder="Rechercher des produits..."
                autofocus
                class="w-full px-6 py-4 text-lg border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-900 focus:border-transparent"
            >
        </div>

        @if(strlen($query) >= 2)
            @if($products instanceof \Illuminate\Pagination\LengthAwarePaginator && $products->count() > 0)
                <p class="text-gray-600 mb-6">{{ $products->total() }} résultat(s) pour "<strong>{{ $query }}</strong>"</p>

                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @foreach($products as $product)
                        <livewire:shop.product-card :product="$product" :key="'search-'.$product->id" />
                    @endforeach
                </div>

                <div class="mt-8">{{ $products->links() }}</div>
            @else
                <div class="bg-white rounded-lg shadow-sm p-12 text-center">
                    <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Aucun résultat pour "{{ $query }}"</h3>
                    <p class="text-gray-600">Essayez avec d'autres mots-clés</p>
                </div>
            @endif
        @elseif(strlen($query) > 0)
            <p class="text-gray-600">Tapez au moins 2 caractères pour rechercher</p>
        @endif
    </div>
</div>
