<div class="bg-gray-50 min-h-screen py-8">
    <div class="container mx-auto px-4">
        <h1 class="text-3xl font-bold text-gray-900 mb-8 font-montserrat">Panier</h1>

        @if($cartItems->count() > 0)
            <div class="lg:grid lg:grid-cols-3 lg:gap-8">
                <!-- Cart Items -->
                <div class="lg:col-span-2 space-y-4 mb-8 lg:mb-0">
                    @foreach($cartItems as $item)
                        <div class="bg-white rounded-lg shadow-sm p-4 md:p-6" wire:key="cart-item-{{ $item->id }}">
                            <div class="flex gap-4">
                                <!-- Product Image -->
                                <a href="{{ route('product.show', $item->product->slug) }}" class="flex-shrink-0">
                                    @if($item->product->primary_image)
                                        <img src="{{ productImage($item->product->primary_image) }}" alt="{{ $item->product->name }}" class="w-24 h-24 md:w-32 md:h-32 object-cover rounded-lg">
                                    @else
                                        <div class="w-24 h-24 md:w-32 md:h-32 bg-gray-200 rounded-lg flex items-center justify-center">
                                            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                    @endif
                                </a>

                                <!-- Product Details -->
                                <div class="flex-1 min-w-0">
                                    <div class="flex justify-between items-start mb-2">
                                        <div class="flex-1">
                                            <a href="{{ route('product.show', $item->product->slug) }}" class="font-semibold text-gray-900 hover:text-gray-700 block">
                                                {{ $item->product->name }}
                                            </a>
                                            <p class="text-sm text-gray-500">{{ $item->product->category->name }}</p>

                                            @if($item->variant)
                                                <div class="mt-1 text-sm text-gray-600">
                                                    <span>Taille: {{ $item->variant->size }}</span>
                                                    <span class="mx-2">•</span>
                                                    <span>Couleur: {{ $item->variant->color }}</span>
                                                </div>
                                            @endif
                                        </div>

                                        <!-- Remove Button (Desktop) -->
                                        <button wire:click="removeItem({{ $item->id }})" class="hidden md:block text-red-600 hover:text-red-700 ml-4">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </div>

                                    <div class="flex items-center justify-between mt-4">
                                        <!-- Quantity Controls -->
                                        <div class="flex items-center border border-gray-300 rounded-lg">
                                            <button wire:click="updateQuantity({{ $item->id }}, {{ $item->quantity - 1 }})" class="px-3 py-1 hover:bg-gray-100" {{ $item->quantity <= 1 ? 'disabled' : '' }}>
                                                -
                                            </button>
                                            <input type="number" value="{{ $item->quantity }}" readonly class="w-12 text-center border-x border-gray-300 py-1">
                                            <button wire:click="updateQuantity({{ $item->id }}, {{ $item->quantity + 1 }})" class="px-3 py-1 hover:bg-gray-100">
                                                +
                                            </button>
                                        </div>

                                        <!-- Price -->
                                        <div class="text-right">
                                            <p class="font-bold text-gray-900">{{ formatPrice($item->product->price * $item->quantity) }}</p>
                                            <p class="text-sm text-gray-500">{{ formatPrice($item->product->price) }} / unité</p>
                                        </div>
                                    </div>

                                    <!-- Remove Button (Mobile) -->
                                    <button wire:click="removeItem({{ $item->id }})" class="md:hidden mt-3 text-red-600 hover:text-red-700 text-sm flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                        Retirer
                                    </button>

                                    <!-- Stock Warning -->
                                    @php
                                        $stockAvailable = $item->variant ? $item->variant->quantity : $item->product->quantity;
                                    @endphp
                                    @if($stockAvailable < 5 && $stockAvailable > 0)
                                        <p class="text-sm text-orange-600 mt-2">Plus que {{ $stockAvailable }} en stock</p>
                                    @elseif($stockAvailable <= 0)
                                        <p class="text-sm text-red-600 mt-2">Rupture de stock</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <!-- Clear Cart -->
                    <div class="text-right">
                        <button wire:click="clearCart" wire:confirm="Êtes-vous sûr de vouloir vider le panier ?" class="text-red-600 hover:text-red-700 text-sm font-medium">
                            Vider le panier
                        </button>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-lg shadow-sm p-6 sticky top-24">
                        <h2 class="text-xl font-bold text-gray-900 mb-4">Récapitulatif</h2>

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

                            @if($freeShippingThreshold > 0 && $cartTotal > 0 && $cartTotal < $freeShippingThreshold)
                                <p class="text-sm text-orange-600 bg-orange-50 p-3 rounded">
                                    Ajoutez {{ formatPrice($freeShippingThreshold - $cartTotal) }} pour la livraison gratuite
                                </p>
                            @endif

                            <!-- Coupon -->
                            <div class="border-t pt-3">
                                @if($appliedCouponCode)
                                    <div class="flex items-center justify-between bg-green-50 border border-green-200 rounded px-3 py-2">
                                        <span class="text-sm font-semibold text-green-800">Code {{ $appliedCouponCode }}</span>
                                        <button type="button" wire:click="removeCoupon" class="text-sm text-red-600 hover:text-red-700 font-medium">
                                            Retirer
                                        </button>
                                    </div>
                                @else
                                    <form wire:submit="applyCoupon" class="flex gap-2">
                                        <input
                                            type="text"
                                            wire:model="couponCode"
                                            placeholder="Code promo"
                                            class="flex-1 min-w-0 border-gray-300 rounded-lg text-sm focus:border-gray-900 focus:ring-gray-900 uppercase"
                                        >
                                        <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-900 rounded-lg text-sm font-semibold hover:bg-gray-200 transition">
                                            Appliquer
                                        </button>
                                    </form>
                                @endif
                            </div>

                            <div class="border-t pt-3">
                                <div class="flex justify-between text-lg font-bold text-gray-900">
                                    <span>Total</span>
                                    <span>{{ formatPrice($total) }}</span>
                                </div>
                            </div>
                        </div>

                        @auth
                            <a href="{{ route('checkout.index') }}" class="block w-full py-3 bg-gray-900 text-white text-center rounded-lg font-semibold hover:bg-gray-800 transition mb-3">
                                Passer la commande
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="block w-full py-3 bg-gray-900 text-white text-center rounded-lg font-semibold hover:bg-gray-800 transition mb-3">
                                Connexion pour commander
                            </a>
                        @endauth

                        <a href="{{ route('shop.index') }}" class="block w-full py-3 border border-gray-300 text-gray-900 text-center rounded-lg font-semibold hover:bg-gray-50 transition">
                            Continuer mes achats
                        </a>

                        <!-- Payment Methods -->
                        <div class="mt-6 pt-6 border-t">
                            <p class="text-sm text-gray-600 mb-2">Mode de paiement</p>
                            <div class="flex items-center gap-2">
                                <span class="text-xs text-gray-600">Paiement à la livraison</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <!-- Empty Cart -->
            <div class="bg-white rounded-lg shadow-sm p-12 text-center">
                <svg class="w-24 h-24 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
                <h2 class="text-2xl font-bold text-gray-900 mb-2">Votre panier est vide</h2>
                <p class="text-gray-600 mb-6">Découvrez notre collection et ajoutez des produits à votre panier</p>
                <a href="{{ route('shop.index') }}" class="inline-block px-8 py-3 bg-gray-900 text-white rounded-lg font-semibold hover:bg-gray-800 transition">
                    Découvrir la boutique
                </a>
            </div>
        @endif
    </div>
</div>
