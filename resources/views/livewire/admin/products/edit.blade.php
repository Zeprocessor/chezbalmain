<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Modifier le produit</h1>
            <p class="text-sm text-gray-600 mt-1">{{ $product->name }}</p>
        </div>
        <a href="{{ route('admin.products.index') }}" class="text-gray-600 hover:text-gray-900 font-semibold py-2 px-4 border border-gray-300 rounded-lg transition duration-150">
            <svg class="w-5 h-5 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Retour
        </a>
    </div>

    <form wire:submit="update">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Basic Information -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4">Informations de base</h2>

                    <div class="mb-4">
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                            Nom du produit <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="name" wire:model.live="name" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('name') border-red-500 @enderror">
                        @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="slug" class="block text-sm font-medium text-gray-700 mb-1">
                            Slug <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="slug" wire:model="slug" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('slug') border-red-500 @enderror">
                        @error('slug') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="short_description" class="block text-sm font-medium text-gray-700 mb-1">Description courte</label>
                        <textarea id="short_description" wire:model="short_description" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('short_description') border-red-500 @enderror" placeholder="Maximum 500 caractères"></textarea>
                        @error('short_description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea id="description" wire:model="description" rows="6" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('description') border-red-500 @enderror"></textarea>
                        @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <!-- Existing Images -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4">Images du produit</h2>

                    @if(count($existingImages) > 0)
                        <div class="mb-6">
                            <h3 class="text-sm font-medium text-gray-700 mb-3">Images actuelles</h3>
                            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                                @foreach($existingImages as $img)
                                    <div class="relative group rounded-lg overflow-hidden border-2 {{ $img['is_primary'] ? 'border-blue-500' : 'border-gray-200' }}">
                                        <img src="{{ asset('storage/' . $img['path']) }}" alt="Image produit" class="w-full h-32 object-cover">

                                        <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-2">
                                            @if(!$img['is_primary'])
                                                <button type="button" wire:click="setExistingPrimary({{ $img['id'] }})" class="p-1.5 bg-blue-600 text-white rounded-full hover:bg-blue-700" title="Définir comme principale">
                                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                    </svg>
                                                </button>
                                            @endif
                                            <button type="button" wire:click="removeExistingImage({{ $img['id'] }})" wire:confirm="Supprimer cette image ?" class="p-1.5 bg-red-600 text-white rounded-full hover:bg-red-700" title="Supprimer">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                </svg>
                                            </button>
                                        </div>

                                        @if($img['is_primary'])
                                            <div class="absolute top-1 left-1 bg-blue-600 text-white text-xs px-2 py-0.5 rounded">
                                                Principale
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Upload New Images -->
                    <div>
                        <h3 class="text-sm font-medium text-gray-700 mb-3">Ajouter de nouvelles images</h3>
                        <div
                            x-data="{ isDragging: false }"
                            x-on:dragover.prevent="isDragging = true"
                            x-on:dragleave.prevent="isDragging = false"
                            x-on:drop.prevent="isDragging = false"
                            :class="isDragging ? 'border-blue-500 bg-blue-50' : 'border-gray-300 bg-gray-50'"
                            class="border-2 border-dashed rounded-lg p-6 text-center transition"
                        >
                            <svg class="mx-auto h-10 w-10 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <label class="inline-block cursor-pointer px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">
                                Parcourir
                                <input type="file" wire:model="newImages" multiple accept="image/*" class="hidden">
                            </label>
                            <p class="text-xs text-gray-500 mt-2">PNG, JPG, WEBP. Max 2 Mo par image.</p>
                        </div>

                        <div wire:loading wire:target="newImages" class="mt-3 flex items-center text-sm text-blue-600">
                            <svg class="animate-spin h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                            </svg>
                            Chargement des images...
                        </div>

                        @error('newImages.*')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    @if(count($newImages) > 0)
                        <div class="mt-4">
                            <h4 class="text-xs font-medium text-gray-500 mb-2 uppercase">Nouvelles images</h4>
                            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                                @foreach($newImages as $index => $image)
                                    <div class="relative group rounded-lg overflow-hidden border-2 border-green-300">
                                        <img src="{{ $image->temporaryUrl() }}" alt="Preview" class="w-full h-32 object-cover">
                                        <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                                            <button type="button" wire:click="removeNewImage({{ $index }})" class="p-1.5 bg-red-600 text-white rounded-full hover:bg-red-700">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                </svg>
                                            </button>
                                        </div>
                                        <div class="absolute top-1 left-1 bg-green-600 text-white text-xs px-2 py-0.5 rounded">
                                            Nouvelle
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Inventory -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4">Inventaire</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="sku" class="block text-sm font-medium text-gray-700 mb-1">SKU</label>
                            <input type="text" id="sku" wire:model="sku" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('sku') border-red-500 @enderror">
                            @error('sku') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="barcode" class="block text-sm font-medium text-gray-700 mb-1">Code-barres</label>
                            <input type="text" id="barcode" wire:model="barcode" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('barcode') border-red-500 @enderror">
                            @error('barcode') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div class="md:col-span-2">
                            <label for="quantity" class="block text-sm font-medium text-gray-700 mb-1">
                                Quantité en stock <span class="text-red-500">*</span>
                            </label>
                            <input type="number" id="quantity" wire:model="quantity" min="0" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('quantity') border-red-500 @enderror">
                            @error('quantity') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4">Catégorie</h2>
                    <select id="category_id" wire:model="category_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('category_id') border-red-500 @enderror">
                        <option value="">Sélectionner une catégorie</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="bg-white rounded-lg shadow-sm p-6" x-data="{
                    price: $wire.entangle('price'),
                    comparePrice: $wire.entangle('compare_price'),
                    wasOnSale: false,
                    showConfetti: false,
                    get isOnSale() {
                        let on = this.comparePrice && parseFloat(this.comparePrice) > parseFloat(this.price) && parseFloat(this.price) > 0;
                        if (on && !this.wasOnSale) { this.wasOnSale = true; this.triggerConfetti(); }
                        if (!on) this.wasOnSale = false;
                        return on;
                    },
                    get discountPercent() {
                        if (!this.isOnSale) return 0;
                        return Math.round(((parseFloat(this.comparePrice) - parseFloat(this.price)) / parseFloat(this.comparePrice)) * 100);
                    },
                    get savings() {
                        if (!this.isOnSale) return 0;
                        return (parseFloat(this.comparePrice) - parseFloat(this.price)).toFixed(0);
                    },
                    triggerConfetti() {
                        this.showConfetti = true;
                        setTimeout(() => this.showConfetti = false, 1500);
                    }
                }">
                    <style>
                        @keyframes promo-shake { 0%,100%{transform:translateX(0)} 25%{transform:translateX(-3px)} 75%{transform:translateX(3px)} }
                        @keyframes promo-pop { 0%{transform:scale(0) rotate(-12deg);opacity:0} 50%{transform:scale(1.2) rotate(3deg);opacity:1} 100%{transform:scale(1) rotate(0deg);opacity:1} }
                        @keyframes promo-slide-down { 0%{transform:translateY(-10px);opacity:0;max-height:0} 100%{transform:translateY(0);opacity:1;max-height:300px} }
                        @keyframes promo-pulse-ring { 0%{box-shadow:0 0 0 0 rgba(220,38,38,0.4)} 70%{box-shadow:0 0 0 8px rgba(220,38,38,0)} 100%{box-shadow:0 0 0 0 rgba(220,38,38,0)} }
                        @keyframes promo-strike { 0%{width:0} 100%{width:100%} }
                        @keyframes confetti-fall { 0%{transform:translateY(0) rotate(0deg);opacity:1} 100%{transform:translateY(60px) rotate(360deg);opacity:0} }
                        @keyframes promo-glow { 0%,100%{box-shadow:0 0 5px rgba(220,38,38,0.2)} 50%{box-shadow:0 0 20px rgba(220,38,38,0.4)} }
                        .promo-badge-enter { animation: promo-pop 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards; }
                        .promo-section-active { animation: promo-glow 2s ease-in-out infinite; }
                        .promo-preview-enter { animation: promo-slide-down 0.4s ease-out forwards; overflow:hidden; }
                        .confetti-particle { position:absolute; width:6px; height:6px; border-radius:50%; animation: confetti-fall 1.2s ease-out forwards; pointer-events:none; }
                    </style>

                    <h2 class="text-lg font-semibold text-gray-800 mb-4">Prix</h2>
                    <div class="mb-4">
                        <label for="price" class="block text-sm font-medium text-gray-700 mb-1">Prix de vente <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <input type="number" id="price" wire:model.live="price" step="0.01" min="0" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 @error('price') border-red-500 @enderror">
                            <span class="absolute right-3 top-2 text-gray-500">FCFA</span>
                        </div>
                        @error('price') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- Promotion Section -->
                    <div class="mb-4 p-4 rounded-xl border-2 transition-all duration-500 relative overflow-hidden"
                         :class="isOnSale ? 'border-red-400 bg-gradient-to-br from-red-50 to-orange-50 shadow-lg promo-section-active' : 'border-dashed border-gray-200 bg-gray-50'">

                        <!-- Confetti particles -->
                        <template x-if="showConfetti">
                            <div class="absolute inset-0 pointer-events-none overflow-hidden">
                                <template x-for="i in 12" :key="i">
                                    <div class="confetti-particle"
                                         :style="`left:${Math.random()*100}%;top:${Math.random()*30}%;background:${['#dc2626','#f59e0b','#10b981','#3b82f6','#8b5cf6','#ec4899'][Math.floor(Math.random()*6)]};animation-delay:${Math.random()*0.5}s;animation-duration:${0.8+Math.random()*0.8}s;width:${4+Math.random()*6}px;height:${4+Math.random()*6}px;border-radius:${Math.random()>0.5?'50%':'2px'}`">
                                    </div>
                                </template>
                            </div>
                        </template>

                        <div class="flex items-center justify-between mb-3">
                            <label for="compare_price" class="text-sm font-semibold transition-colors duration-300 flex items-center gap-2" :class="isOnSale ? 'text-red-700' : 'text-gray-700'">
                                <span x-show="isOnSale" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 rotate-180" x-transition:enter-end="opacity-100 rotate-0" class="inline-block">
                                    <svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 2a2 2 0 00-2 2v14l3.5-2 3.5 2 3.5-2 3.5 2V4a2 2 0 00-2-2H5zm4.707 3.707a1 1 0 00-1.414-1.414l-3 3a1 1 0 000 1.414l3 3a1 1 0 001.414-1.414L8.414 9H10a3 3 0 013 3v1a1 1 0 102 0v-1a5 5 0 00-5-5H8.414l1.293-1.293z" clip-rule="evenodd"/></svg>
                                </span>
                                <span x-text="isOnSale ? 'Promotion active' : 'Ancien prix (promotion)'"></span>
                            </label>

                            <!-- Animated discount badge -->
                            <div x-show="isOnSale" x-cloak
                                 x-transition:enter="promo-badge-enter"
                                 x-transition:leave="transition ease-in duration-200"
                                 x-transition:leave-start="opacity-100 scale-100"
                                 x-transition:leave-end="opacity-0 scale-75"
                                 class="relative">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-black bg-red-600 text-white shadow-lg"
                                      style="animation: promo-pulse-ring 2s infinite">
                                    -<span x-text="discountPercent"></span>%
                                </span>
                            </div>
                        </div>

                        <div class="relative">
                            <input type="number" id="compare_price" wire:model.live="compare_price" step="0.01" min="0"
                                   class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 @error('compare_price') border-red-500 @enderror"
                                   :class="isOnSale ? 'border-red-300 bg-white ring-1 ring-red-200' : 'border-gray-300'">
                            <span class="absolute right-3 top-2 text-gray-500">FCFA</span>
                        </div>

                        <!-- Inactive hint -->
                        <p x-show="!isOnSale" x-cloak class="mt-2 text-xs text-gray-500 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Remplissez avec un prix supérieur au prix de vente pour activer la promotion.
                        </p>

                        <!-- Active promotion preview -->
                        <div x-show="isOnSale" x-cloak
                             x-transition:enter="promo-preview-enter"
                             x-transition:leave="transition ease-in duration-200"
                             x-transition:leave-start="opacity-100"
                             x-transition:leave-end="opacity-0"
                             class="mt-4">

                            <!-- Storefront preview card -->
                            <div class="bg-white rounded-lg p-4 shadow-sm border border-red-100">
                                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    Aperçu boutique
                                </p>

                                <div class="flex items-center gap-3">
                                    <div class="flex items-baseline gap-2 flex-wrap">
                                        <span class="text-2xl font-black text-gray-900" x-text="parseFloat(price).toFixed(0) + ' FCFA'"></span>
                                        <span class="relative text-base text-gray-400">
                                            <span x-text="parseFloat(comparePrice).toFixed(0) + ' FCFA'"></span>
                                            <span class="absolute left-0 top-1/2 h-0.5 bg-red-500" style="animation: promo-strike 0.6s ease-out 0.2s forwards; width:0;"></span>
                                        </span>
                                    </div>
                                </div>

                                <div class="mt-3 flex items-center gap-2">
                                    <span class="inline-flex items-center gap-1 px-2 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-md">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        Économie : <span x-text="savings"></span> FCFA
                                    </span>
                                    <span class="inline-flex items-center gap-1 px-2 py-1 bg-red-100 text-red-700 text-xs font-semibold rounded-md">
                                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12.395 2.553a1 1 0 00-1.45-.385c-.345.23-.614.558-.822.88-.214.33-.403.713-.57 1.116-.334.804-.614 1.768-.84 2.734a31.365 31.365 0 00-.613 3.58 2.64 2.64 0 01-.945-1.067c-.328-.68-.398-1.534-.398-2.654A1 1 0 005.05 6.05 6.981 6.981 0 003 11a7 7 0 1011.95-4.95c-.592-.591-.98-.985-1.348-1.467-.363-.476-.724-1.063-1.207-2.03zM12.12 15.12A3 3 0 017 13s.879.5 2.5.5c0-1 .5-4 1.25-4.5.5 1 .786 1.293 1.371 1.879A2.99 2.99 0 0113 13a2.99 2.99 0 01-.879 2.121z" clip-rule="evenodd"/></svg>
                                        -<span x-text="discountPercent"></span>% de réduction
                                    </span>
                                </div>
                            </div>
                        </div>

                        @error('compare_price') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="cost_price" class="block text-sm font-medium text-gray-700 mb-1">Prix de revient</label>
                        <div class="relative">
                            <input type="number" id="cost_price" wire:model="cost_price" step="0.01" min="0" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('cost_price') border-red-500 @enderror">
                            <span class="absolute right-3 top-2 text-gray-500">FCFA</span>
                        </div>
                        @error('cost_price') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4">Options</h2>
                    <div class="mb-4">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" wire:model="is_active" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <span class="ml-2 text-sm font-medium text-gray-700">Produit actif</span>
                        </label>
                    </div>
                    <div class="mb-4">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" wire:model="is_featured" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <span class="ml-2 text-sm font-medium text-gray-700">Produit vedette</span>
                        </label>
                    </div>
                    <div>
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" wire:model="is_new" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <span class="ml-2 text-sm font-medium text-gray-700">Nouveau produit</span>
                        </label>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm p-6">
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg transition duration-150">
                        <svg class="w-5 h-5 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Mettre à jour le produit
                    </button>
                </div>
            </div>
        </div>
    </form>

    {{-- Déclinaisons (taille / couleur) : formulaire distinct, sauvegarde immédiate --}}
    <div class="bg-white rounded-lg shadow-sm p-6 mt-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-semibold text-gray-800">Déclinaisons</h2>
            <span class="text-sm text-gray-500">{{ count($variants) }} déclinaison(s)</span>
        </div>

        @if (session()->has('variant_success'))
            <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg text-sm">
                {{ session('variant_success') }}
            </div>
        @endif

        <p class="text-sm text-gray-500 mb-4">
            Le stock de chaque déclinaison est décompté séparément du stock global du produit.
        </p>

        @if (count($variants) > 0)
            <div class="overflow-x-auto mb-6">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="text-left text-gray-500 border-b">
                            <th class="py-2 pr-4 font-medium">Taille</th>
                            <th class="py-2 pr-4 font-medium">Couleur</th>
                            <th class="py-2 pr-4 font-medium">SKU</th>
                            <th class="py-2 pr-4 font-medium">Stock</th>
                            <th class="py-2 font-medium"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($variants as $variant)
                            <tr class="border-b last:border-0" wire:key="variant-{{ $variant['id'] }}">
                                <td class="py-2 pr-4 font-medium text-gray-900">{{ $variant['size'] }}</td>
                                <td class="py-2 pr-4 text-gray-700">{{ $variant['color'] }}</td>
                                <td class="py-2 pr-4 text-gray-500">{{ $variant['sku'] }}</td>
                                <td class="py-2 pr-4">
                                    <input
                                        type="number"
                                        min="0"
                                        value="{{ $variant['quantity'] }}"
                                        wire:change="updateVariantQuantity({{ $variant['id'] }}, $event.target.value)"
                                        class="w-24 px-2 py-1 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500"
                                    >
                                </td>
                                <td class="py-2 text-right">
                                    <button
                                        type="button"
                                        wire:click="removeVariant({{ $variant['id'] }})"
                                        wire:confirm="Supprimer cette déclinaison ?"
                                        class="text-red-600 hover:text-red-700 font-medium"
                                    >
                                        Supprimer
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-sm text-gray-500 mb-6">Aucune déclinaison pour ce produit.</p>
        @endif

        <form wire:submit="addVariant" class="border-t pt-4">
            <h3 class="text-sm font-medium text-gray-700 mb-3">Ajouter une déclinaison</h3>
            <div class="grid grid-cols-1 md:grid-cols-5 gap-3 items-start">
                <div>
                    <input type="text" wire:model="newVariant.size" placeholder="Taille (M, L...)" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    @error('newVariant.size') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <input type="text" wire:model="newVariant.color" placeholder="Couleur" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    @error('newVariant.color') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <input type="text" wire:model="newVariant.sku" placeholder="SKU" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    @error('newVariant.sku') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <input type="number" min="0" wire:model="newVariant.quantity" placeholder="Stock" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    @error('newVariant.quantity') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="px-4 py-2 bg-gray-900 text-white rounded-lg font-medium hover:bg-gray-800 transition">
                    Ajouter
                </button>
            </div>
        </form>
    </div>
</div>
