<div class="p-6">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Paramètres</h1>
        <p class="text-gray-600 mt-1">Configurez les paramètres de votre boutique</p>
    </div>

    @if (session()->has('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tabs --}}
    <div class="border-b border-gray-200 mb-6">
        <nav class="flex space-x-6">
            <button
                wire:click="$set('activeTab', 'general')"
                class="pb-3 px-1 text-sm font-medium border-b-2 transition {{ $activeTab === 'general' ? 'border-gray-900 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700' }}"
            >
                Général
            </button>
            <button
                wire:click="$set('activeTab', 'shipping')"
                class="pb-3 px-1 text-sm font-medium border-b-2 transition {{ $activeTab === 'shipping' ? 'border-gray-900 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700' }}"
            >
                Livraison
            </button>
            <button
                wire:click="$set('activeTab', 'tax')"
                class="pb-3 px-1 text-sm font-medium border-b-2 transition {{ $activeTab === 'tax' ? 'border-gray-900 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700' }}"
            >
                Taxes
            </button>
            <button
                wire:click="$set('activeTab', 'orders')"
                class="pb-3 px-1 text-sm font-medium border-b-2 transition {{ $activeTab === 'orders' ? 'border-gray-900 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700' }}"
            >
                Commandes
            </button>
            <button
                wire:click="$set('activeTab', 'stock')"
                class="pb-3 px-1 text-sm font-medium border-b-2 transition {{ $activeTab === 'stock' ? 'border-gray-900 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700' }}"
            >
                Stock
            </button>
        </nav>
    </div>

    {{-- General Tab --}}
    @if($activeTab === 'general')
        <div class="bg-white rounded-lg shadow-sm p-6 max-w-2xl">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Informations générales</h2>
            <form wire:submit.prevent="saveGeneral">
                <div class="space-y-4">
                    <div>
                        <label for="site_name" class="block text-sm font-medium text-gray-700 mb-1">Nom du site</label>
                        <input type="text" id="site_name" wire:model="site_name" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-900 focus:border-transparent">
                        @error('site_name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="site_email" class="block text-sm font-medium text-gray-700 mb-1">Email de contact</label>
                        <input type="email" id="site_email" wire:model="site_email" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-900 focus:border-transparent">
                        @error('site_email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="site_phone" class="block text-sm font-medium text-gray-700 mb-1">Téléphone</label>
                        <input type="text" id="site_phone" wire:model="site_phone" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-900 focus:border-transparent">
                        @error('site_phone') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="site_address" class="block text-sm font-medium text-gray-700 mb-1">Adresse</label>
                        <textarea id="site_address" wire:model="site_address" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-900 focus:border-transparent"></textarea>
                        @error('site_address') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="mt-6">
                    <button type="submit" class="px-6 py-2.5 bg-gray-900 text-white rounded-lg hover:bg-gray-800 transition font-medium">
                        Sauvegarder
                    </button>
                </div>
            </form>
        </div>
    @endif

    {{-- Shipping Tab --}}
    @if($activeTab === 'shipping')
        <div class="bg-white rounded-lg shadow-sm p-6 max-w-2xl">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Paramètres de livraison</h2>
            <form wire:submit.prevent="saveShipping">
                <div class="space-y-4">
                    <div>
                        <label for="standard_shipping_cost" class="block text-sm font-medium text-gray-700 mb-1">
                            Frais de livraison standard
                        </label>
                        <div class="relative">
                            <input type="number" id="standard_shipping_cost" wire:model="standard_shipping_cost" step="0.01" min="0" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-900 focus:border-transparent">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">FCFA</span>
                        </div>
                        @error('standard_shipping_cost') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="express_shipping_cost" class="block text-sm font-medium text-gray-700 mb-1">
                            Frais de livraison express
                        </label>
                        <div class="relative">
                            <input type="number" id="express_shipping_cost" wire:model="express_shipping_cost" step="0.01" min="0" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-900 focus:border-transparent">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">FCFA</span>
                        </div>
                        @error('express_shipping_cost') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="free_shipping_threshold" class="block text-sm font-medium text-gray-700 mb-1">
                            Livraison offerte à partir de
                        </label>
                        <div class="relative">
                            <input type="number" id="free_shipping_threshold" wire:model="free_shipping_threshold" step="0.01" min="0" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-900 focus:border-transparent">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">FCFA</span>
                        </div>
                        <p class="mt-1 text-sm text-gray-500">Mettre 0 pour désactiver la livraison gratuite.</p>
                        @error('free_shipping_threshold') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="mt-6">
                    <button type="submit" class="px-6 py-2.5 bg-gray-900 text-white rounded-lg hover:bg-gray-800 transition font-medium">
                        Sauvegarder
                    </button>
                </div>
            </form>
        </div>
    @endif

    {{-- Tax Tab --}}
    @if($activeTab === 'tax')
        <div class="bg-white rounded-lg shadow-sm p-6 max-w-2xl">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Paramètres de taxe</h2>
            <form wire:submit.prevent="saveTax">
                <div class="space-y-4">
                    <div>
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" wire:model="tax_enabled" class="w-5 h-5 rounded border-gray-300 text-gray-900 focus:ring-gray-900">
                            <span class="text-sm font-medium text-gray-700">Activer la TVA</span>
                        </label>
                        <p class="mt-1 ml-8 text-xs text-gray-500">Ajouter la TVA sur les commandes</p>
                    </div>

                    <div>
                        <label for="tax_rate" class="block text-sm font-medium text-gray-700 mb-1">
                            Taux de TVA
                        </label>
                        <div class="relative">
                            <input type="number" id="tax_rate" wire:model="tax_rate" step="0.01" min="0" max="100" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-900 focus:border-transparent">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">%</span>
                        </div>
                        @error('tax_rate') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="mt-6">
                    <button type="submit" class="px-6 py-2.5 bg-gray-900 text-white rounded-lg hover:bg-gray-800 transition font-medium">
                        Sauvegarder
                    </button>
                </div>
            </form>
        </div>
    @endif

    {{-- Orders Tab --}}
    @if($activeTab === 'orders')
        <div class="bg-white rounded-lg shadow-sm p-6 max-w-2xl">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Paramètres de commandes</h2>
            <form wire:submit.prevent="saveOrders">
                <div class="space-y-4">
                    <div>
                        <label for="order_prefix" class="block text-sm font-medium text-gray-700 mb-1">
                            Préfixe des commandes
                        </label>
                        <input type="text" id="order_prefix" wire:model="order_prefix" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-900 focus:border-transparent uppercase">
                        <p class="mt-1 text-xs text-gray-500">Ex: ORD, CB, CMD...</p>
                        @error('order_prefix') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="min_order_amount" class="block text-sm font-medium text-gray-700 mb-1">
                            Montant minimum de commande
                        </label>
                        <div class="relative">
                            <input type="number" id="min_order_amount" wire:model="min_order_amount" step="0.01" min="0" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-900 focus:border-transparent">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">FCFA</span>
                        </div>
                        <p class="mt-1 text-xs text-gray-500">Mettre 0 pour pas de minimum</p>
                        @error('min_order_amount') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="max_order_items" class="block text-sm font-medium text-gray-700 mb-1">
                            Nombre maximum d'articles par commande
                        </label>
                        <input type="number" id="max_order_items" wire:model="max_order_items" min="1" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-900 focus:border-transparent">
                        @error('max_order_items') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="mt-6">
                    <button type="submit" class="px-6 py-2.5 bg-gray-900 text-white rounded-lg hover:bg-gray-800 transition font-medium">
                        Sauvegarder
                    </button>
                </div>
            </form>
        </div>
    @endif

    {{-- Stock Tab --}}
    @if($activeTab === 'stock')
        <div class="bg-white rounded-lg shadow-sm p-6 max-w-2xl">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Alertes de stock</h2>
            <form wire:submit.prevent="saveStock">
                <div class="space-y-4">
                    <div>
                        <label for="low_stock_threshold" class="block text-sm font-medium text-gray-700 mb-1">
                            Seuil de stock faible
                        </label>
                        <input type="number" id="low_stock_threshold" wire:model="low_stock_threshold" min="0" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-900 focus:border-transparent">
                        <p class="mt-1 text-sm text-gray-500">Une alerte est envoyée quand un produit atteint ce niveau ou passe en dessous (au maximum une fois par jour).</p>
                        @error('low_stock_threshold') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="admin_email" class="block text-sm font-medium text-gray-700 mb-1">
                            Email destinataire des alertes
                        </label>
                        <input type="email" id="admin_email" wire:model="admin_email" placeholder="{{ config('mail.from.address') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-900 focus:border-transparent">
                        <p class="mt-1 text-sm text-gray-500">Laisser vide pour utiliser l'adresse d'expédition du site.</p>
                        @error('admin_email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="mt-6">
                    <button type="submit" class="px-6 py-2.5 bg-gray-900 text-white rounded-lg hover:bg-gray-800 transition font-medium">
                        Sauvegarder
                    </button>
                </div>
            </form>
        </div>
    @endif
</div>
