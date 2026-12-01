{{-- -top-9 : le bandeau d'annonce (h-9) défile, seule la barre principale reste collée --}}
<header class="sticky -top-9 z-40"
        x-data="{ mobileMenuOpen: false, searchOpen: false }"
        @keydown.escape.window="mobileMenuOpen = false; searchOpen = false">

    <!-- Bandeau d'annonce -->
    <div class="h-9 bg-ink text-white">
        <div class="container mx-auto flex h-full items-center justify-between gap-4 px-4 text-[11px] uppercase tracking-label">
            @php $festiveMessage = app(\App\Services\FestiveService::class)->current()['message'] ?? null; @endphp
            <p class="truncate text-white/80">
                @if($festiveMessage)
                    {{-- Message de la période festive, saisi dans Admin → Animations --}}
                    <span class="font-semibold text-accent-light">✦ {{ $festiveMessage }}</span>
                @else
                    <span class="text-accent-light">Livraison partout en Côte d'Ivoire</span>
                    <span class="mx-2 hidden text-white/30 sm:inline">/</span>
                    <span class="hidden sm:inline">Paiement à la livraison</span>
                @endif
            </p>
            <div class="flex flex-shrink-0 items-center gap-5">
                @auth
                    <a href="{{ route('orders.index') }}" class="hidden transition hover:text-accent-light sm:inline">Mes commandes</a>
                @else
                    <a href="{{ route('login') }}" class="transition hover:text-accent-light">Connexion</a>
                    <a href="{{ route('register') }}" class="hidden transition hover:text-accent-light sm:inline">Inscription</a>
                @endauth
            </div>
        </div>
    </div>

    <!-- Barre principale -->
    <div class="relative border-b border-ink/10 bg-cream/90 backdrop-blur-md">
        <div class="container mx-auto grid h-16 grid-cols-[1fr_auto_1fr] items-center gap-4 px-4 lg:h-20">

            <!-- Gauche : navigation -->
            <div class="flex items-center">
                <button @click="mobileMenuOpen = true" class="-ml-2 p-2 text-ink lg:hidden" aria-label="Ouvrir le menu">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 7h16M4 12h16M4 17h10"/>
                    </svg>
                </button>

                <nav class="hidden items-center gap-8 lg:flex" aria-label="Navigation principale">
                    @php
                        $navLink = 'relative py-2 text-xs font-semibold uppercase tracking-label text-ink/70 transition hover:text-ink after:absolute after:inset-x-0 after:bottom-0 after:h-px after:origin-left after:bg-ink after:transition-transform after:duration-300';
                    @endphp
                    <a href="{{ route('shop.index') }}" class="{{ $navLink }} {{ request()->routeIs('shop.index') ? '!text-ink after:scale-x-100' : 'after:scale-x-0 hover:after:scale-x-100' }}">
                        Boutique
                    </a>

                    <!-- Catégories -->
                    <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" @focusout="if (!$el.contains($event.relatedTarget)) open = false">
                        <button type="button" @click="open = !open" :aria-expanded="open"
                                class="{{ $navLink }} flex items-center gap-1.5 {{ request()->routeIs('shop.category') ? '!text-ink after:scale-x-100' : 'after:scale-x-0 hover:after:scale-x-100' }}">
                            Catégories
                            <svg class="h-3 w-3 transition-transform duration-300" :class="open && 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div x-show="open"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 translate-y-2"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100"
                             x-transition:leave-end="opacity-0"
                             class="absolute left-0 top-full w-[30rem] pt-3"
                             style="display: none;">
                            <div class="border border-ink/10 bg-white p-6 shadow-lift">
                                <p class="eyebrow mb-4">Nos univers</p>
                                <div class="grid grid-cols-2 gap-x-8 gap-y-1">
                                    @foreach($categories as $category)
                                        <a href="{{ route('shop.category', $category->slug) }}"
                                           class="group/item flex items-center justify-between border-b border-ink/5 py-2.5 text-sm text-ink/80 transition hover:text-ink">
                                            {{ $category->name }}
                                            <svg class="h-3.5 w-3.5 -translate-x-1 text-accent opacity-0 transition group-hover/item:translate-x-0 group-hover/item:opacity-100" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                            </svg>
                                        </a>
                                    @endforeach
                                </div>
                                <a href="{{ route('shop.index') }}" class="link-underline mt-6">Toute la boutique</a>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('shop.index', ['on_sale' => 1]) }}" class="{{ $navLink }} !text-sale after:scale-x-0 after:!bg-sale hover:after:scale-x-100">
                        Promotions
                    </a>
                </nav>
            </div>

            <!-- Centre : logo -->
            <a href="{{ route('home') }}" class="text-center leading-none" aria-label="Chez Balmain — accueil">
                <span class="block whitespace-nowrap font-display text-xl font-semibold tracking-[0.22em] text-ink sm:text-2xl lg:text-[1.7rem]">CHEZ BALMAIN</span>
                <span class="mt-1.5 hidden text-[9px] uppercase tracking-[0.45em] text-accent-dark lg:block">Vêtements pour homme</span>
            </a>

            <!-- Droite : actions -->
            <div class="flex items-center justify-end gap-1 sm:gap-2">
                <button @click="searchOpen = !searchOpen; if (searchOpen) $nextTick(() => $refs.searchInput.focus())"
                        class="p-2 text-ink transition hover:text-accent-dark" aria-label="Rechercher" :aria-expanded="searchOpen">
                    <svg class="h-[22px] w-[22px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-5.2-5.2m2.2-5.3a7.5 7.5 0 11-15 0 7.5 7.5 0 0115 0z"/>
                    </svg>
                </button>

                <!-- Compte -->
                @auth
                    <div class="relative hidden sm:block" x-data="{ open: false }" @click.outside="open = false">
                        <button @click="open = !open" class="p-2 text-ink transition hover:text-accent-dark" aria-label="Mon compte" :aria-expanded="open">
                            <svg class="h-[22px] w-[22px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.1a7.5 7.5 0 0115 0A17.9 17.9 0 0112 21.75c-2.7 0-5.2-.6-7.5-1.65z"/>
                            </svg>
                        </button>
                        <div x-show="open" x-transition.opacity.duration.200ms
                             class="absolute right-0 top-full mt-3 w-60 border border-ink/10 bg-white py-2 shadow-lift"
                             style="display: none;">
                            <div class="border-b border-ink/10 px-5 pb-3 pt-2">
                                <p class="eyebrow">Bonjour</p>
                                <p class="mt-1 truncate text-sm font-semibold text-ink">{{ auth()->user()->name }}</p>
                            </div>
                            @if(auth()->user()->is_admin)
                                <a href="{{ route('admin.dashboard') }}" class="block px-5 py-2.5 text-sm font-medium text-accent-dark hover:bg-cream">Administration</a>
                            @endif
                            <a href="{{ route('profile') }}" class="block px-5 py-2.5 text-sm text-ink/80 hover:bg-cream hover:text-ink">Mon profil</a>
                            <a href="{{ route('orders.index') }}" class="block px-5 py-2.5 text-sm text-ink/80 hover:bg-cream hover:text-ink">Mes commandes</a>
                            <a href="{{ route('user.reviews') }}" class="block px-5 py-2.5 text-sm text-ink/80 hover:bg-cream hover:text-ink">Mes avis</a>
                            <form method="POST" action="{{ route('logout') }}" class="mt-1 border-t border-ink/10 pt-1">
                                @csrf
                                <button type="submit" class="block w-full px-5 py-2.5 text-left text-sm text-ink/60 hover:bg-cream hover:text-ink">Déconnexion</button>
                            </form>
                        </div>
                    </div>

                    <!-- Favoris -->
                    <a href="{{ route('wishlist.index') }}" class="relative hidden p-2 text-ink transition hover:text-accent-dark sm:block" aria-label="Mes favoris">
                        <svg class="h-[22px] w-[22px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                        @if($wishlistCount > 0)
                            <span class="absolute right-0 top-0 flex h-[18px] min-w-[18px] items-center justify-center rounded-full bg-accent px-1 text-[10px] font-bold text-ink">
                                {{ $wishlistCount }}
                            </span>
                        @endif
                    </a>
                @else
                    <a href="{{ route('login') }}" class="hidden p-2 text-ink transition hover:text-accent-dark sm:block" aria-label="Connexion">
                        <svg class="h-[22px] w-[22px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.1a7.5 7.5 0 0115 0A17.9 17.9 0 0112 21.75c-2.7 0-5.2-.6-7.5-1.65z"/>
                        </svg>
                    </a>
                @endauth

                <!-- Panier -->
                <a href="{{ route('cart.index') }}" class="relative p-2 text-ink transition hover:text-accent-dark" aria-label="Panier">
                    <svg class="h-[22px] w-[22px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 10.5V7a4 4 0 00-8 0v3.5M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    @if($cartCount > 0)
                        <span class="absolute right-0 top-0 flex h-[18px] min-w-[18px] items-center justify-center rounded-full bg-ink px-1 text-[10px] font-bold text-white">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>
            </div>
        </div>

        <!-- Recherche -->
        <div x-show="searchOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click.outside="searchOpen = false"
             class="absolute inset-x-0 top-full border-b border-ink/10 bg-cream shadow-lift"
             style="display: none;">
            <form wire:submit="performSearch" class="container mx-auto flex items-center gap-4 px-4 py-6" role="search">
                <svg class="h-6 w-6 flex-shrink-0 text-ink/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-5.2-5.2m2.2-5.3a7.5 7.5 0 11-15 0 7.5 7.5 0 0115 0z"/>
                </svg>
                <input
                    type="search"
                    x-ref="searchInput"
                    wire:model="search"
                    placeholder="Que recherchez-vous ?"
                    aria-label="Rechercher un produit"
                    class="min-w-0 flex-1 border-0 border-b border-ink/20 bg-transparent px-0 py-2 font-display text-xl text-ink placeholder-ink/30 focus:border-ink focus:ring-0 md:text-2xl"
                >
                <button type="submit" class="btn-primary hidden sm:inline-flex">Rechercher</button>
                <button type="button" @click="searchOpen = false" class="p-2 text-ink/50 hover:text-ink" aria-label="Fermer la recherche">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </form>
        </div>
    </div>

    <!-- Menu mobile -->
    <div x-show="mobileMenuOpen" class="fixed inset-0 z-50 lg:hidden" style="display: none;" role="dialog" aria-modal="true" aria-label="Menu">
        <div x-show="mobileMenuOpen" x-transition.opacity.duration.300ms @click="mobileMenuOpen = false" class="absolute inset-0 bg-ink/50"></div>

        <div x-show="mobileMenuOpen"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="-translate-x-full"
             x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="translate-x-0"
             x-transition:leave-end="-translate-x-full"
             class="absolute inset-y-0 left-0 flex w-[86%] max-w-sm flex-col overflow-y-auto bg-cream">
            <div class="flex items-center justify-between border-b border-ink/10 px-6 py-5">
                <span class="font-display text-lg font-semibold tracking-[0.2em]">CHEZ BALMAIN</span>
                <button @click="mobileMenuOpen = false" class="-mr-2 p-2 text-ink" aria-label="Fermer le menu">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <nav class="flex-1 px-6 py-6">
                <a href="{{ route('home') }}" class="block border-b border-ink/10 py-4 font-display text-2xl text-ink">Accueil</a>
                <a href="{{ route('shop.index') }}" class="block border-b border-ink/10 py-4 font-display text-2xl text-ink">Boutique</a>
                <a href="{{ route('shop.index', ['on_sale' => 1]) }}" class="block border-b border-ink/10 py-4 font-display text-2xl text-sale">Promotions</a>

                <p class="eyebrow mb-3 mt-8">Catégories</p>
                <div class="grid grid-cols-2 gap-x-4">
                    @foreach($categories as $category)
                        <a href="{{ route('shop.category', $category->slug) }}" class="py-2 text-sm text-ink/80">
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>
            </nav>

            <div class="border-t border-ink/10 px-6 py-6 text-sm">
                @auth
                    <p class="eyebrow mb-3">{{ auth()->user()->name }}</p>
                    @if(auth()->user()->is_admin)
                        <a href="{{ route('admin.dashboard') }}" class="block py-2 font-medium text-accent-dark">Administration</a>
                    @endif
                    <a href="{{ route('profile') }}" class="block py-2 text-ink/80">Mon profil</a>
                    <a href="{{ route('orders.index') }}" class="block py-2 text-ink/80">Mes commandes</a>
                    <a href="{{ route('wishlist.index') }}" class="block py-2 text-ink/80">Favoris ({{ $wishlistCount }})</a>
                    <a href="{{ route('user.reviews') }}" class="block py-2 text-ink/80">Mes avis</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block py-2 text-ink/50">Déconnexion</button>
                    </form>
                @else
                    <div class="grid grid-cols-2 gap-3">
                        <a href="{{ route('login') }}" class="btn-primary px-4">Connexion</a>
                        <a href="{{ route('register') }}" class="btn-outline px-4">Inscription</a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</header>
