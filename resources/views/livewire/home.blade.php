<div>
    <!-- Hero Section -->
    <section class="relative bg-gray-900 text-white">
        <div class="container mx-auto px-4 py-24 md:py-32">
            <div class="max-w-3xl">
                <h1 class="text-4xl md:text-6xl font-bold mb-6 font-montserrat">
                    Élégance & Style
                    <span class="block text-yellow-400">Pour Homme</span>
                </h1>
                <p class="text-xl mb-8 text-gray-300">
                    Découvrez notre collection exclusive de vêtements pour homme. Qualité premium, design moderne.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('shop.index') }}" class="px-8 py-3 bg-white text-gray-900 rounded-lg font-semibold hover:bg-gray-100 transition">
                        Découvrir la boutique
                    </a>
                    <a href="{{ route('shop.index', ['on_sale' => 1]) }}" class="px-8 py-3 bg-yellow-500 text-gray-900 rounded-lg font-semibold hover:bg-yellow-400 transition">
                        Promotions
                    </a>
                </div>
            </div>
        </div>
        <div class="absolute bottom-0 left-0 right-0 h-16 bg-gradient-to-t from-white to-transparent"></div>
    </section>

    <!-- Categories Grid -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4 font-montserrat">Nos Catégories</h2>
                <p class="text-gray-600">Explorez nos collections par catégorie</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($categories as $category)
                    <a href="{{ route('shop.category', $category->slug) }}" class="group relative overflow-hidden rounded-lg bg-gray-100 aspect-square hover:shadow-lg transition">
                        @if($category->image)
                            <img src="{{ Storage::url($category->image) }}" alt="{{ $category->name }}" class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                        @else
                            <div class="absolute inset-0 flex items-center justify-center bg-gray-200">
                                <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent z-10"></div>
                        <div class="absolute bottom-0 left-0 right-0 p-6 z-20">
                            <h3 class="font-bold text-xl mb-1 text-white">{{ $category->name }}</h3>
                            <p class="text-sm text-gray-300">{{ $category->description }}</p>
                        </div>
                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition z-10"></div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    @if($featuredProducts->count() > 0)
        <section class="py-16 bg-gray-50">
            <div class="container mx-auto px-4">
                <div class="flex justify-between items-center mb-12">
                    <div>
                        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2 font-montserrat">Produits Vedette</h2>
                        <p class="text-gray-600">Notre sélection des meilleurs produits</p>
                    </div>
                    <a href="{{ route('shop.index', ['featured' => 1]) }}" class="text-gray-900 font-semibold hover:text-gray-700 flex items-center">
                        Tout voir
                        <svg class="w-5 h-5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @foreach($featuredProducts as $product)
                        <livewire:shop.product-card :product="$product" :key="'featured-'.$product->id" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- New Arrivals -->
    @if($newArrivals->count() > 0)
        <section class="py-16 bg-white">
            <div class="container mx-auto px-4">
                <div class="flex justify-between items-center mb-12">
                    <div>
                        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2 font-montserrat">Nouveautés</h2>
                        <p class="text-gray-600">Découvrez nos derniers arrivages</p>
                    </div>
                    <a href="{{ route('shop.index', ['new' => 1]) }}" class="text-gray-900 font-semibold hover:text-gray-700 flex items-center">
                        Tout voir
                        <svg class="w-5 h-5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @foreach($newArrivals as $product)
                        <livewire:shop.product-card :product="$product" :key="'new-'.$product->id" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Promo Banner - Carousel -->
    @if($onSaleProducts->count() > 0)
        <section class="py-16 bg-gradient-to-r from-gray-900 via-gray-800 to-gray-900 text-white overflow-hidden relative">
            {{-- Animated background particles --}}
            <div class="absolute inset-0 overflow-hidden pointer-events-none">
                <div class="promo-particle promo-particle-1"></div>
                <div class="promo-particle promo-particle-2"></div>
                <div class="promo-particle promo-particle-3"></div>
                <div class="promo-particle promo-particle-4"></div>
                <div class="promo-particle promo-particle-5"></div>
            </div>

            <div class="container mx-auto px-4 relative z-10">
                {{-- Header --}}
                <div class="text-center mb-12">
                    <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-red-500/20 border border-red-500/30 rounded-full text-red-400 text-sm font-semibold mb-4 promo-badge-pulse">
                        <span class="w-2 h-2 bg-red-500 rounded-full animate-ping"></span>
                        OFFRES EN COURS
                    </div>
                    <h2 class="text-3xl md:text-5xl font-bold mb-4 font-montserrat">
                        Promotions
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 to-orange-500">Exceptionnelles</span>
                    </h2>
                    <p class="text-lg text-gray-400">Jusqu'à <span class="text-yellow-400 font-bold text-2xl">-50%</span> sur une sélection de produits</p>
                </div>

                {{-- Carousel --}}
                <div
                    x-data="{
                        current: 0,
                        total: {{ $onSaleProducts->count() }},
                        perPage: 4,
                        autoplay: null,
                        direction: 'right',
                        transitioning: false,
                        get maxIndex() { return Math.max(0, Math.ceil(this.total / this.perPage) - 1) },
                        next() {
                            if (this.transitioning) return;
                            this.direction = 'right';
                            this.transitioning = true;
                            this.current = this.current >= this.maxIndex ? 0 : this.current + 1;
                            setTimeout(() => this.transitioning = false, 700);
                        },
                        prev() {
                            if (this.transitioning) return;
                            this.direction = 'left';
                            this.transitioning = true;
                            this.current = this.current <= 0 ? this.maxIndex : this.current - 1;
                            setTimeout(() => this.transitioning = false, 700);
                        },
                        goTo(index) {
                            if (this.transitioning || index === this.current) return;
                            this.direction = index > this.current ? 'right' : 'left';
                            this.transitioning = true;
                            this.current = index;
                            setTimeout(() => this.transitioning = false, 700);
                        },
                        startAutoplay() {
                            this.autoplay = setInterval(() => this.next(), 4000);
                        },
                        stopAutoplay() {
                            clearInterval(this.autoplay);
                        },
                        init() {
                            this.startAutoplay();
                            // Responsive perPage
                            const updatePerPage = () => {
                                if (window.innerWidth < 640) this.perPage = 1;
                                else if (window.innerWidth < 768) this.perPage = 2;
                                else if (window.innerWidth < 1024) this.perPage = 3;
                                else this.perPage = 4;
                            };
                            updatePerPage();
                            window.addEventListener('resize', updatePerPage);
                        }
                    }"
                    @mouseenter="stopAutoplay()"
                    @mouseleave="startAutoplay()"
                    class="relative"
                >
                    {{-- Carousel Track --}}
                    <div class="overflow-hidden rounded-2xl">
                        <div
                            class="flex transition-transform duration-700 ease-[cubic-bezier(0.25,0.1,0.25,1)]"
                            :style="'transform: translateX(-' + (current * 100) + '%)'"
                        >
                            @foreach($onSaleProducts->chunk(4) as $chunkIndex => $chunk)
                                <div class="w-full flex-shrink-0 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 px-1">
                                    @foreach($chunk as $product)
                                        <div
                                            class="promo-card-wrapper"
                                            :class="current === {{ $chunkIndex }} ? 'promo-card-visible' : 'promo-card-hidden'"
                                        >
                                            <div class="relative">
                                                <livewire:shop.product-card :product="$product" :key="'sale-'.$product->id" />
                                                {{-- Promo overlay glow --}}
                                                <div class="absolute -inset-0.5 bg-gradient-to-r from-yellow-400/20 to-orange-500/20 rounded-lg blur-sm -z-10 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Navigation Arrows --}}
                    <button
                        @click="prev()"
                        class="absolute left-0 top-1/2 -translate-y-1/2 -translate-x-2 md:-translate-x-5 w-12 h-12 bg-white/10 backdrop-blur-md border border-white/20 rounded-full flex items-center justify-center text-white hover:bg-white/20 hover:scale-110 active:scale-95 transition-all duration-300 shadow-lg z-20"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </button>
                    <button
                        @click="next()"
                        class="absolute right-0 top-1/2 -translate-y-1/2 translate-x-2 md:translate-x-5 w-12 h-12 bg-white/10 backdrop-blur-md border border-white/20 rounded-full flex items-center justify-center text-white hover:bg-white/20 hover:scale-110 active:scale-95 transition-all duration-300 shadow-lg z-20"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>

                    {{-- Dots Pagination --}}
                    <div class="flex justify-center items-center gap-3 mt-8">
                        <template x-for="i in (maxIndex + 1)" :key="i">
                            <button
                                @click="goTo(i - 1)"
                                class="relative h-3 rounded-full transition-all duration-500 overflow-hidden"
                                :class="current === (i - 1) ? 'w-10 bg-yellow-400' : 'w-3 bg-white/30 hover:bg-white/50'"
                            >
                                <span
                                    x-show="current === (i - 1)"
                                    class="absolute inset-0 bg-gradient-to-r from-yellow-400 to-orange-500 rounded-full"
                                    x-transition:enter="transition-all duration-500"
                                    x-transition:enter-start="scale-x-0 origin-left"
                                    x-transition:enter-end="scale-x-100 origin-left"
                                ></span>
                            </button>
                        </template>
                    </div>

                    {{-- Counter --}}
                    <div class="text-center mt-4 text-sm text-gray-500">
                        <span class="text-yellow-400 font-bold" x-text="current + 1"></span>
                        <span>/</span>
                        <span x-text="maxIndex + 1"></span>
                    </div>
                </div>

                {{-- CTA --}}
                <div class="text-center mt-10">
                    <a href="{{ route('shop.index', ['on_sale' => 1]) }}" class="inline-flex items-center gap-2 px-8 py-3 bg-gradient-to-r from-yellow-400 to-orange-500 text-gray-900 rounded-full font-bold hover:shadow-lg hover:shadow-yellow-500/30 hover:-translate-y-0.5 active:translate-y-0 transition-all duration-300">
                        Voir toutes les promotions
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>
            </div>

            <style>
                /* Floating particles */
                .promo-particle {
                    position: absolute;
                    border-radius: 50%;
                    background: radial-gradient(circle, rgba(251, 191, 36, 0.15), transparent 70%);
                    animation: promoFloat 15s infinite ease-in-out;
                }
                .promo-particle-1 { width: 300px; height: 300px; top: -100px; left: -50px; animation-delay: 0s; }
                .promo-particle-2 { width: 200px; height: 200px; bottom: -50px; right: 10%; animation-delay: -3s; animation-duration: 12s; }
                .promo-particle-3 { width: 150px; height: 150px; top: 20%; right: -30px; animation-delay: -6s; animation-duration: 18s; }
                .promo-particle-4 { width: 100px; height: 100px; bottom: 30%; left: 20%; animation-delay: -9s; animation-duration: 20s; }
                .promo-particle-5 { width: 250px; height: 250px; top: 50%; right: 30%; animation-delay: -4s; animation-duration: 14s; }

                @keyframes promoFloat {
                    0%, 100% { transform: translate(0, 0) scale(1); opacity: 0.3; }
                    25% { transform: translate(30px, -40px) scale(1.1); opacity: 0.5; }
                    50% { transform: translate(-20px, 20px) scale(0.9); opacity: 0.3; }
                    75% { transform: translate(40px, 30px) scale(1.05); opacity: 0.4; }
                }

                /* Badge pulse */
                .promo-badge-pulse {
                    animation: promoBadgePulse 2s infinite ease-in-out;
                }
                @keyframes promoBadgePulse {
                    0%, 100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.3); }
                    50% { box-shadow: 0 0 20px 5px rgba(239, 68, 68, 0.15); }
                }

                /* Card animations */
                .promo-card-wrapper {
                    transition: all 0.6s cubic-bezier(0.25, 0.1, 0.25, 1);
                }
                .promo-card-visible {
                    opacity: 1;
                    transform: translateY(0) scale(1);
                }
                .promo-card-hidden {
                    opacity: 0;
                    transform: translateY(20px) scale(0.95);
                }
                .promo-card-wrapper:nth-child(1) { transition-delay: 0.05s; }
                .promo-card-wrapper:nth-child(2) { transition-delay: 0.12s; }
                .promo-card-wrapper:nth-child(3) { transition-delay: 0.19s; }
                .promo-card-wrapper:nth-child(4) { transition-delay: 0.26s; }
            </style>
        </section>
    @endif

    <!-- Features -->
    <section class="py-16 bg-white border-t">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="w-16 h-16 bg-gray-900 text-white rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Livraison Rapide</h3>
                    <p class="text-gray-600">Livraison partout en Côte d'Ivoire</p>
                </div>

                <div class="text-center">
                    <div class="w-16 h-16 bg-gray-900 text-white rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Paiement à la Livraison</h3>
                    <p class="text-gray-600">Payez en espèces à la réception</p>
                </div>

                <div class="text-center">
                    <div class="w-16 h-16 bg-gray-900 text-white rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Retours Faciles</h3>
                    <p class="text-gray-600">Retours gratuits sous 14 jours</p>
                </div>
            </div>
        </div>
    </section>
</div>
