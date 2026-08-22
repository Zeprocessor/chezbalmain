<div class="bg-white">
    <div class="container mx-auto px-4 py-8">
        <!-- Breadcrumb -->
        <nav class="text-sm text-gray-500 mb-8">
            <a href="{{ route('home') }}" class="hover:text-gray-900">Accueil</a>
            <span class="mx-2">/</span>
            <a href="{{ route('shop.index') }}" class="hover:text-gray-900">Boutique</a>
            <span class="mx-2">/</span>
            <a href="{{ route('shop.category', $product->category->slug) }}" class="hover:text-gray-900">{{ $product->category->name }}</a>
            <span class="mx-2">/</span>
            <span class="text-gray-900">{{ $product->name }}</span>
        </nav>

        <!-- Product Section -->
        <div class="lg:grid lg:grid-cols-2 lg:gap-12 mb-16">
            <!-- Product Images -->
            <div x-data="{ selectedImage: 0 }">
                <!-- Main Image -->
                <div class="aspect-[3/4] bg-gray-100 rounded-lg overflow-hidden mb-4">
                    @if($product->images->count() > 0)
                        @foreach($product->images as $index => $image)
                            <img
                                x-show="selectedImage === {{ $index }}"
                                src="{{ productImage($image->image_path) }}"
                                alt="{{ $product->name }}"
                                class="w-full h-full object-cover"
                            >
                        @endforeach
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-400">
                            <svg class="w-24 h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                    @endif
                </div>

                <!-- Thumbnail Gallery -->
                @if($product->images->count() > 1)
                    <div class="grid grid-cols-5 gap-2">
                        @foreach($product->images as $index => $image)
                            <button
                                @click="selectedImage = {{ $index }}"
                                :class="selectedImage === {{ $index }} ? 'ring-2 ring-gray-900' : 'ring-1 ring-gray-200'"
                                class="aspect-square rounded-lg overflow-hidden"
                            >
                                <img src="{{ productImage($image->image_path) }}" alt="" class="w-full h-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Product Info -->
            <div>
                <!-- Category -->
                <a href="{{ route('shop.category', $product->category->slug) }}" class="text-sm text-gray-500 hover:text-gray-700 uppercase tracking-wide">
                    {{ $product->category->name }}
                </a>

                <!-- Product Name -->
                <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mt-2 mb-4 font-montserrat">
                    {{ $product->name }}
                </h1>

                <!-- Rating -->
                @if($reviewCount > 0)
                    <div class="flex items-center gap-2 mb-4">
                        <div class="flex">{!! renderStars($averageRating) !!}</div>
                        <span class="text-gray-600">({{ $reviewCount }} avis)</span>
                    </div>
                @endif

                <!-- Price -->
                <div class="mb-6">
                    <div class="flex items-baseline gap-3">
                        <span class="text-3xl font-bold text-gray-900">{{ formatPrice($product->price) }}</span>
                        @if($product->is_on_sale)
                            <span class="text-xl text-gray-500 line-through">{{ formatPrice($product->compare_price) }}</span>
                            <span class="px-2 py-1 bg-red-500 text-white text-sm font-semibold rounded">-{{ $product->discount_percentage }}%</span>
                        @endif
                    </div>
                </div>

                <!-- Short Description -->
                @if($product->short_description)
                    <p class="text-gray-600 mb-6">{{ $product->short_description }}</p>
                @endif

                <!-- Variants Selection -->
                @if($product->variants->count() > 0)
                    @php
                        $sizes = $product->variants->pluck('size')->unique()->sort();
                        $colors = $product->variants->pluck('color')->unique()->sort();
                    @endphp

                    <!-- Size Selection -->
                    @if($sizes->count() > 0)
                        <div class="mb-6">
                            <label class="block text-sm font-semibold text-gray-700 mb-3">Taille</label>
                            <div class="flex flex-wrap gap-2">
                                @foreach($sizes as $size)
                                    @php
                                        $sizeVariants = $product->variants->where('size', $size);
                                        $hasStock = $sizeVariants->sum('quantity') > 0;
                                    @endphp
                                    <label class="cursor-pointer {{ !$hasStock ? 'opacity-50 cursor-not-allowed' : '' }}">
                                        <input
                                            type="radio"
                                            name="size"
                                            value="{{ $size }}"
                                            class="sr-only peer"
                                            {{ !$hasStock ? 'disabled' : '' }}
                                            wire:click="$set('selectedVariant', {{ $sizeVariants->first()->id }})"
                                        >
                                        <span class="inline-block px-4 py-2 border-2 border-gray-300 rounded-lg text-sm font-medium peer-checked:border-gray-900 peer-checked:bg-gray-900 peer-checked:text-white hover:border-gray-500 transition">
                                            {{ $size }}
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Color Selection -->
                    @if($colors->count() > 0)
                        <div class="mb-6">
                            <label class="block text-sm font-semibold text-gray-700 mb-3">Couleur</label>
                            <div class="flex flex-wrap gap-3">
                                @foreach($colors as $color)
                                    <span class="px-3 py-1 border border-gray-300 rounded-full text-sm capitalize">{{ $color }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endif

                <!-- Quantity -->
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-3">Quantité</label>
                    <div class="flex items-center border border-gray-300 rounded-lg w-fit">
                        <button wire:click="decrementQuantity" class="px-4 py-2 hover:bg-gray-100 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                            </svg>
                        </button>
                        <span class="px-6 py-2 border-x border-gray-300 font-semibold">{{ $quantity }}</span>
                        <button wire:click="incrementQuantity" class="px-4 py-2 hover:bg-gray-100 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Add to Cart & Wishlist -->
                <div class="flex gap-4 mb-6">
                    @if($product->quantity > 0 || $product->variants->sum('quantity') > 0)
                        <button
                            wire:click="addToCart"
                            class="flex-1 py-3 bg-gray-900 text-white rounded-lg font-semibold hover:bg-gray-800 transition flex items-center justify-center gap-2"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                            </svg>
                            <span wire:loading.remove wire:target="addToCart">Ajouter au panier</span>
                            <span wire:loading wire:target="addToCart">Ajout en cours...</span>
                        </button>
                    @else
                        <button disabled class="flex-1 py-3 bg-gray-400 text-white rounded-lg font-semibold cursor-not-allowed">
                            Rupture de stock
                        </button>
                    @endif

                    <button
                        wire:click="toggleWishlist"
                        class="px-4 py-3 border-2 rounded-lg transition {{ $isInWishlist ? 'border-red-500 bg-red-50 text-red-500' : 'border-gray-300 hover:border-gray-500 text-gray-700' }}"
                    >
                        @if($isInWishlist)
                            <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                                <path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                        @else
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                        @endif
                    </button>
                </div>

                <!-- Stock Status -->
                @php
                    $totalStock = $product->variants->count() > 0 ? $product->variants->sum('quantity') : $product->quantity;
                @endphp
                @if($totalStock > 0 && $totalStock < 10)
                    <p class="text-sm text-orange-600 mb-4">Plus que {{ $totalStock }} en stock - Commandez vite !</p>
                @endif

                <!-- Features -->
                <div class="border-t pt-6 space-y-3">
                    <div class="flex items-center gap-3 text-sm text-gray-600">
                        <svg class="w-5 h-5 text-green-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Livraison partout en Côte d'Ivoire
                    </div>
                    <div class="flex items-center gap-3 text-sm text-gray-600">
                        <svg class="w-5 h-5 text-green-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Paiement à la livraison
                    </div>
                    <div class="flex items-center gap-3 text-sm text-gray-600">
                        <svg class="w-5 h-5 text-green-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Retours gratuits sous 14 jours
                    </div>
                    <div class="flex items-center gap-3 text-sm text-gray-600">
                        <svg class="w-5 h-5 text-green-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        SKU: {{ $product->sku }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabs: Description / Reviews -->
        <div class="border-t pt-8 mb-16">
            <div class="flex border-b mb-8">
                <button
                    wire:click="$set('activeTab', 'description')"
                    class="px-6 py-3 font-semibold border-b-2 transition {{ $activeTab === 'description' ? 'border-gray-900 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700' }}"
                >
                    Description
                </button>
                <button
                    wire:click="$set('activeTab', 'reviews')"
                    class="px-6 py-3 font-semibold border-b-2 transition {{ $activeTab === 'reviews' ? 'border-gray-900 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700' }}"
                >
                    Avis ({{ $reviewCount }})
                </button>
                <button
                    wire:click="$set('activeTab', 'shipping')"
                    class="px-6 py-3 font-semibold border-b-2 transition {{ $activeTab === 'shipping' ? 'border-gray-900 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700' }}"
                >
                    Livraison
                </button>
            </div>

            <!-- Description Tab -->
            @if($activeTab === 'description')
                <div class="prose max-w-none text-gray-700">
                    {!! nl2br(e($product->description)) !!}
                </div>
            @endif

            <!-- Reviews Tab -->
            @if($activeTab === 'reviews')
                <div>
                    <!-- Rating Summary -->
                    <div class="bg-gray-50 rounded-lg p-6 mb-8">
                        <div class="md:flex md:items-center md:gap-8">
                            <div class="text-center mb-4 md:mb-0">
                                <p class="text-5xl font-bold text-gray-900">{{ number_format($averageRating, 1) }}</p>
                                <div class="flex justify-center mt-2">{!! renderStars($averageRating) !!}</div>
                                <p class="text-sm text-gray-600 mt-1">{{ $reviewCount }} avis</p>
                            </div>

                            <!-- Rating Distribution -->
                            <div class="flex-1 space-y-2">
                                @foreach($ratingDistribution as $stars => $count)
                                    @php
                                        $percentage = $reviewCount > 0 ? ($count / $reviewCount) * 100 : 0;
                                    @endphp
                                    <div class="flex items-center gap-2">
                                        <span class="text-sm text-gray-600 w-8">{{ $stars }}★</span>
                                        <div class="flex-1 h-2 bg-gray-200 rounded-full overflow-hidden">
                                            <div class="h-full bg-yellow-400 rounded-full" style="width: {{ $percentage }}%"></div>
                                        </div>
                                        <span class="text-sm text-gray-600 w-8">{{ $count }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Reviews List -->
                    @if($product->reviews->count() > 0)
                        <div class="space-y-6">
                            @foreach($product->reviews as $review)
                                <div class="border-b pb-6">
                                    <div class="flex items-start justify-between mb-2">
                                        <div>
                                            <p class="font-semibold text-gray-900">{{ $review->user->name }}</p>
                                            <div class="flex items-center gap-2 mt-1">
                                                <div class="flex">{!! renderStars($review->rating) !!}</div>
                                                @if($review->is_verified_purchase)
                                                    <span class="text-xs text-green-600 font-medium">Achat vérifié</span>
                                                @endif
                                            </div>
                                        </div>
                                        <span class="text-sm text-gray-500">{{ $review->created_at->format('d/m/Y') }}</span>
                                    </div>
                                    @if($review->title)
                                        <p class="font-medium text-gray-900 mt-2">{{ $review->title }}</p>
                                    @endif
                                    <p class="text-gray-700 mt-1">{{ $review->comment }}</p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-center text-gray-500 py-8">Aucun avis pour le moment. Soyez le premier à donner votre avis !</p>
                    @endif
                </div>
            @endif

            <!-- Shipping Tab -->
            @if($activeTab === 'shipping')
                <div class="prose max-w-none text-gray-700">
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

        <!-- Related Products -->
        @if($relatedProducts->count() > 0)
            <div class="border-t pt-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-8 font-montserrat">Produits similaires</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    @foreach($relatedProducts as $relatedProduct)
                        <livewire:shop.product-card :product="$relatedProduct" :key="'related-'.$relatedProduct->id" />
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
