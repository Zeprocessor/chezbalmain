<header class="bg-white shadow-sm sticky top-0 z-40" x-data="{ mobileMenuOpen: false, searchOpen: false }">
    <!-- Top Bar -->
    <div class="bg-gray-900 text-white py-2">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center text-sm">
                <div class="hidden md:flex space-x-4">
                    <span>📞 +225 XX XX XX XX XX</span>
                    <span>✉️ contact@chezbalmain.com</span>
                </div>
                <div class="ml-auto flex items-center space-x-4">
                    @auth
                        <a href="{{ route('orders.index') }}" class="hover:text-gray-300">Mes Commandes</a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="hover:text-gray-300">Déconnexion</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="hover:text-gray-300">Connexion</a>
                        <a href="{{ route('register') }}" class="hover:text-gray-300">Inscription</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <!-- Main Header -->
    <div class="container mx-auto px-4 py-4">
        <div class="flex items-center justify-between">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="text-2xl font-bold text-gray-900">
                <span class="font-montserrat">CHEZ BALMAIN</span>
            </a>

            <!-- Desktop Navigation -->
            <nav class="hidden lg:flex space-x-8">
                <a href="{{ route('home') }}" class="text-gray-700 hover:text-gray-900 font-medium {{ request()->routeIs('home') ? 'text-gray-900 border-b-2 border-gray-900' : '' }}">
                    Accueil
                </a>
                <a href="{{ route('shop.index') }}" class="text-gray-700 hover:text-gray-900 font-medium {{ request()->routeIs('shop.*') ? 'text-gray-900 border-b-2 border-gray-900' : '' }}">
                    Boutique
                </a>

                <!-- Categories Dropdown -->
                <div class="relative group">
                    <button class="text-gray-700 hover:text-gray-900 font-medium flex items-center">
                        Catégories
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="absolute left-0 mt-2 w-48 bg-white rounded-md shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200">
                        @foreach($categories as $category)
                            <a href="{{ route('shop.category', $category->slug) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                {{ $category->name }}
                            </a>
                        @endforeach
                    </div>
                </div>

                @auth
                    <a href="{{ route('wishlist.index') }}" class="text-gray-700 hover:text-gray-900 font-medium {{ request()->routeIs('wishlist.*') ? 'text-gray-900 border-b-2 border-gray-900' : '' }}">
                        Favoris
                    </a>
                @endauth
            </nav>

            <!-- Icons -->
            <div class="flex items-center space-x-4">
                <!-- Search -->
                <button @click="searchOpen = !searchOpen" class="text-gray-700 hover:text-gray-900">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </button>

                <!-- Wishlist -->
                @auth
                    <a href="{{ route('wishlist.index') }}" class="relative text-gray-700 hover:text-gray-900 hidden lg:block">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                        @if($wishlistCount > 0)
                            <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                                {{ $wishlistCount }}
                            </span>
                        @endif
                    </a>
                @endauth

                <!-- Cart -->
                <a href="{{ route('cart.index') }}" class="relative text-gray-700 hover:text-gray-900">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    @if($cartCount > 0)
                        <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>

                <!-- Mobile Menu Toggle -->
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="lg:hidden text-gray-700 hover:text-gray-900">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Search Bar (Expandable) -->
        <div x-show="searchOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 transform -translate-y-2"
             x-transition:enter-end="opacity-100 transform translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 transform translate-y-0"
             x-transition:leave-end="opacity-0 transform -translate-y-2"
             class="mt-4"
             style="display: none;">
            <form wire:submit.prevent="performSearch" class="relative">
                <input
                    type="text"
                    wire:model.defer="search"
                    placeholder="Rechercher des produits..."
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-900 focus:border-transparent"
                >
                <button type="submit" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-900">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </button>
            </form>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="mobileMenuOpen"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 transform -translate-y-full"
         x-transition:enter-end="opacity-100 transform translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 transform translate-y-0"
         x-transition:leave-end="opacity-0 transform -translate-y-full"
         class="lg:hidden bg-white border-t"
         style="display: none;">
        <nav class="container mx-auto px-4 py-4 space-y-2">
            <a href="{{ route('home') }}" class="block py-2 text-gray-700 hover:text-gray-900 font-medium">Accueil</a>
            <a href="{{ route('shop.index') }}" class="block py-2 text-gray-700 hover:text-gray-900 font-medium">Boutique</a>

            <div class="py-2">
                <p class="font-medium text-gray-900 mb-2">Catégories</p>
                @foreach($categories as $category)
                    <a href="{{ route('shop.category', $category->slug) }}" class="block py-1 pl-4 text-gray-700 hover:text-gray-900">
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>

            @auth
                <a href="{{ route('wishlist.index') }}" class="block py-2 text-gray-700 hover:text-gray-900 font-medium">
                    Favoris ({{ $wishlistCount }})
                </a>
            @endauth
        </nav>
    </div>
</header>
