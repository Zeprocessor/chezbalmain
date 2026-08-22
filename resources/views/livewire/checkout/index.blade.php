<div class="bg-gray-50 min-h-screen py-8">
    <div class="container mx-auto px-4">
        <h1 class="text-3xl font-bold text-gray-900 mb-8 font-montserrat">Finaliser la commande</h1>

        @if (session()->has('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                {{ session('error') }}
            </div>
        @endif

        <form wire:submit="placeOrder">
            <div class="lg:grid lg:grid-cols-3 lg:gap-8">
                <!-- Checkout Form -->
                <div class="lg:col-span-2 space-y-6 mb-8 lg:mb-0">
                    <!-- Shipping Address -->
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <h2 class="text-xl font-bold text-gray-900 mb-6">Adresse de livraison</h2>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Full Name -->
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nom complet *</label>
                                <input
                                    type="text"
                                    wire:model="full_name"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-900 focus:border-transparent @error('full_name') border-red-500 @enderror"
                                >
                                @error('full_name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>

                            <!-- Phone -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Téléphone *</label>
                                <input
                                    type="tel"
                                    wire:model="phone"
                                    placeholder="+225 XX XX XX XX XX"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-900 focus:border-transparent @error('phone') border-red-500 @enderror"
                                >
                                @error('phone') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>

                            <!-- City -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Ville *</label>
                                <input
                                    type="text"
                                    wire:model="city"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-900 focus:border-transparent @error('city') border-red-500 @enderror"
                                >
                                @error('city') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>

                            <!-- Address Line 1 -->
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Adresse *</label>
                                <input
                                    type="text"
                                    wire:model="address_line1"
                                    placeholder="Numéro et nom de rue"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-900 focus:border-transparent @error('address_line1') border-red-500 @enderror"
                                >
                                @error('address_line1') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>

                            <!-- Address Line 2 -->
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Complément d'adresse (optionnel)</label>
                                <input
                                    type="text"
                                    wire:model="address_line2"
                                    placeholder="Appartement, étage, etc."
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-900 focus:border-transparent"
                                >
                            </div>

                            <!-- Country -->
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Pays *</label>
                                <input
                                    type="text"
                                    wire:model="country"
                                    readonly
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-50"
                                >
                            </div>

                            <!-- Save as Default -->
                            <div class="md:col-span-2">
                                <label class="flex items-center">
                                    <input
                                        type="checkbox"
                                        wire:model="save_as_default"
                                        class="rounded text-gray-900 focus:ring-gray-900"
                                    >
                                    <span class="ml-2 text-sm text-gray-700">Enregistrer comme adresse par défaut</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Order Notes -->
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <h2 class="text-xl font-bold text-gray-900 mb-4">Notes de commande (optionnel)</h2>
                        <textarea
                            wire:model="notes"
                            rows="4"
                            placeholder="Instructions spéciales pour la livraison..."
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-900 focus:border-transparent"
                        ></textarea>
                    </div>

                    <!-- Payment Method -->
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <h2 class="text-xl font-bold text-gray-900 mb-4">Mode de paiement</h2>
                        <div class="border border-gray-300 rounded-lg p-4 bg-gray-50">
                            <div class="flex items-start">
                                <svg class="w-6 h-6 text-green-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <div class="ml-3">
                                    <p class="font-semibold text-gray-900">Paiement à la livraison</p>
                                    <p class="text-sm text-gray-600 mt-1">Payez en espèces lors de la réception de votre commande</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-lg shadow-sm p-6 sticky top-24">
                        <h2 class="text-xl font-bold text-gray-900 mb-4">Récapitulatif</h2>

                        <!-- Cart Items -->
                        <div class="max-h-64 overflow-y-auto mb-4 border-b pb-4">
                            @foreach($cartItems as $item)
                                <div class="flex gap-3 mb-3" wire:key="checkout-item-{{ $item->id }}">
                                    @if($item->product->primary_image)
                                        <img src="{{ productImage($item->product->primary_image) }}" alt="{{ $item->product->name }}" class="w-16 h-16 object-cover rounded">
                                    @endif
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-gray-900 truncate">{{ $item->product->name }}</p>
                                        @if($item->variant)
                                            <p class="text-xs text-gray-500">{{ $item->variant->size }} / {{ $item->variant->color }}</p>
                                        @endif
                                        <p class="text-sm text-gray-600">{{ $item->quantity }} × {{ formatPrice($item->product->price) }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Totals -->
                        <div class="space-y-3 mb-6">
                            <div class="flex justify-between text-gray-600">
                                <span>Sous-total</span>
                                <span>{{ formatPrice($cartTotal) }}</span>
                            </div>

                            @if($discount > 0)
                                <div class="flex justify-between text-green-600 font-medium">
                                    <span>Remise ({{ $appliedCouponCode }})</span>
                                    <span>-{{ formatPrice($discount) }}</span>
                                </div>
                            @endif

                            <div class="flex justify-between text-gray-600">
                                <span>Livraison</span>
                                <span>
                                    @if($shippingCost > 0)
                                        {{ formatPrice($shippingCost) }}
                                    @else
                                        <span class="text-green-600 font-semibold">Gratuite</span>
                                    @endif
                                </span>
                            </div>

                            <div class="border-t pt-3">
                                <div class="flex justify-between text-lg font-bold text-gray-900">
                                    <span>Total</span>
                                    <span>{{ formatPrice($total) }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Place Order Button -->
                        <button
                            type="submit"
                            class="w-full py-3 bg-gray-900 text-white rounded-lg font-semibold hover:bg-gray-800 transition disabled:opacity-50 disabled:cursor-not-allowed"
                            wire:loading.attr="disabled"
                        >
                            <span wire:loading.remove>Confirmer la commande</span>
                            <span wire:loading>Traitement en cours...</span>
                        </button>

                        <p class="text-xs text-gray-500 text-center mt-4">
                            En passant commande, vous acceptez nos conditions générales de vente
                        </p>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
