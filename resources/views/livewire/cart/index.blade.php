@php
    $itemCount = $cartItems->sum('quantity');
    $showShippingHint = $freeShippingThreshold > 0 && $cartTotal > 0;
    $shippingProgress = $showShippingHint ? min(100, ($cartTotal / $freeShippingThreshold) * 100) : 0;
@endphp

<div class="min-h-screen bg-cream">
    <!-- En-tête de page -->
    <div class="border-b border-ink/10 bg-sand">
        <div class="container mx-auto px-4 py-10 md:py-12">
            <p class="eyebrow">Votre sélection</p>
            <h1 class="mt-3 font-display text-4xl font-medium text-ink md:text-5xl">Panier</h1>
            @if($itemCount > 0)
                <p class="mt-2 text-sm text-ink/55">{{ $itemCount }} article(s)</p>
            @endif
        </div>
    </div>

    <div class="container mx-auto px-4 py-10">
        @if($cartItems->count() > 0)
            <div class="lg:grid lg:grid-cols-3 lg:gap-10">
                <!-- Articles -->
                <div class="mb-10 lg:col-span-2 lg:mb-0">
                    @if($showShippingHint)
                        <div class="mb-6 border border-ink/10 bg-white p-5">
                            @if($cartTotal < $freeShippingThreshold)
                                <p class="text-sm text-ink/75">
                                    Ajoutez <span class="font-semibold text-ink">{{ formatPrice($freeShippingThreshold - $cartTotal) }}</span> pour la livraison gratuite
                                </p>
                            @else
                                <p class="flex items-center gap-2 text-sm font-medium text-emerald-700">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Vous bénéficiez de la livraison offerte
                                </p>
                            @endif
                            <div class="mt-3 h-1 overflow-hidden rounded-full bg-sand" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ round($shippingProgress) }}" aria-label="Progression vers la livraison gratuite">
                                <div class="h-full rounded-full bg-accent transition-all duration-700" style="width: {{ $shippingProgress }}%"></div>
                            </div>
                        </div>
                    @endif

                    <div class="divide-y divide-ink/10 border-y border-ink/10">
                        @foreach($cartItems as $item)
                            {{-- Un produit supprimé entre-temps ne doit pas casser la page --}}
                            @continue(!$item->product)

                            @php
                                $stockAvailable = $item->variant ? $item->variant->quantity : $item->product->quantity;
                            @endphp

                            <div class="flex gap-4 py-6 sm:gap-6" wire:key="cart-item-{{ $item->id }}">
                                <a href="{{ route('product.show', $item->product->slug) }}" class="relative block h-32 w-24 flex-shrink-0 overflow-hidden bg-sand sm:h-40 sm:w-32">
                                    <span class="absolute inset-0 flex items-center justify-center font-display text-3xl italic text-ink/20" aria-hidden="true">CB</span>
                                    @if($item->product->primary_image)
                                        <img src="{{ productImage($item->product->primary_image) }}" alt="{{ $item->product->name }}"
                                             onerror="this.style.display='none'"
                                             class="absolute inset-0 h-full w-full object-cover">
                                    @endif
                                </a>

                                <div class="flex min-w-0 flex-1 flex-col">
                                    <div class="flex items-start justify-between gap-4">
                                        <div class="min-w-0">
                                            <p class="text-[10px] font-semibold uppercase tracking-label text-ink/45">{{ $item->product->category->name ?? '' }}</p>
                                            <a href="{{ route('product.show', $item->product->slug) }}" class="mt-1 block font-medium text-ink transition hover:text-accent-dark">
                                                {{ $item->product->name }}
                                            </a>

                                            @if($item->variant)
                                                <p class="mt-1.5 text-sm text-ink/60">
                                                    Taille: {{ $item->variant->size }}
                                                    <span class="mx-1.5 text-ink/25">•</span>
                                                    Couleur: {{ $item->variant->color }}
                                                </p>
                                            @endif

                                            @if($stockAvailable < 5 && $stockAvailable > 0)
                                                <p class="mt-1.5 text-xs font-medium text-amber-700">Plus que {{ $stockAvailable }} en stock</p>
                                            @elseif($stockAvailable <= 0)
                                                <p class="mt-1.5 text-xs font-medium text-sale">Rupture de stock</p>
                                            @endif
                                        </div>

                                        <p class="flex-shrink-0 text-right font-semibold text-ink">{{ formatPrice($item->product->price * $item->quantity) }}</p>
                                    </div>

                                    <div class="mt-auto flex items-end justify-between gap-4 pt-4">
                                        <div class="flex items-center border border-ink/20 bg-white" role="group" aria-label="Quantité">
                                            <button type="button" wire:click="updateQuantity({{ $item->id }}, {{ $item->quantity - 1 }})"
                                                    class="flex h-9 w-9 items-center justify-center text-ink transition hover:bg-sand disabled:opacity-30"
                                                    aria-label="Diminuer la quantité" @disabled($item->quantity <= 1)>
                                                <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                                                </svg>
                                            </button>
                                            <span class="w-9 text-center text-sm font-semibold">{{ $item->quantity }}</span>
                                            <button type="button" wire:click="updateQuantity({{ $item->id }}, {{ $item->quantity + 1 }})"
                                                    class="flex h-9 w-9 items-center justify-center text-ink transition hover:bg-sand"
                                                    aria-label="Augmenter la quantité">
                                                <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                                </svg>
                                            </button>
                                        </div>

                                        <div class="text-right">
                                            <p class="text-xs text-ink/45">{{ formatPrice($item->product->price) }} / unité</p>
                                            <button type="button" wire:click="removeItem({{ $item->id }})" class="mt-1 text-xs font-medium text-ink/55 underline underline-offset-4 transition hover:text-sale">
                                                Retirer
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-5 flex items-center justify-between">
                        <a href="{{ route('shop.index') }}" class="link-underline">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18"/>
                            </svg>
                            Continuer mes achats
                        </a>
                        <button wire:click="clearCart" wire:confirm="Êtes-vous sûr de vouloir vider le panier ?" class="text-xs font-medium text-ink/50 underline underline-offset-4 transition hover:text-sale">
                            Vider le panier
                        </button>
                    </div>
                </div>

                <!-- Récapitulatif -->
                <div class="lg:col-span-1">
                    <div class="sticky top-28 bg-white p-6 ring-1 ring-ink/10 md:p-8">
                        <h2 class="font-display text-2xl text-ink">Récapitulatif</h2>

                        <dl class="mt-6 space-y-3 text-sm">
                            <div class="flex justify-between text-ink/65">
                                <dt>Sous-total</dt>
                                <dd class="text-ink">{{ formatPrice($cartTotal) }}</dd>
                            </div>

                            @if($discount > 0)
                                <div class="flex justify-between font-medium text-emerald-700">
                                    <dt>Remise ({{ $appliedCouponCode }})</dt>
                                    <dd>-{{ formatPrice($discount) }}</dd>
                                </div>
                            @endif

                            <div class="flex justify-between text-ink/65">
                                <dt>Livraison</dt>
                                <dd class="text-ink">
                                    @if($shippingCost > 0)
                                        {{ formatPrice($shippingCost) }}
                                    @else
                                        <span class="font-semibold text-emerald-700">Gratuite</span>
                                    @endif
                                </dd>
                            </div>
                        </dl>

                        <!-- Code promo -->
                        <div class="mt-6 border-t border-ink/10 pt-6">
                            @if($appliedCouponCode)
                                <div class="flex items-center justify-between border border-dashed border-emerald-600/50 bg-emerald-50 px-3.5 py-2.5">
                                    <span class="text-sm font-semibold text-emerald-800">Code {{ $appliedCouponCode }}</span>
                                    <button type="button" wire:click="removeCoupon" class="text-xs font-medium text-ink/60 underline underline-offset-4 hover:text-sale">
                                        Retirer
                                    </button>
                                </div>
                            @else
                                <form wire:submit="applyCoupon" class="flex gap-2">
                                    <input
                                        type="text"
                                        wire:model="couponCode"
                                        placeholder="Code promo"
                                        aria-label="Code promo"
                                        class="field min-w-0 flex-1 uppercase placeholder:normal-case"
                                    >
                                    <button type="submit" class="border border-ink px-4 text-xs font-semibold uppercase tracking-label text-ink transition hover:bg-ink hover:text-white">
                                        Appliquer
                                    </button>
                                </form>
                            @endif
                        </div>

                        <div class="mt-6 flex items-baseline justify-between border-t border-ink pt-5">
                            <span class="text-sm font-semibold uppercase tracking-label text-ink">Total</span>
                            <span class="text-2xl font-semibold text-ink">{{ formatPrice($total) }}</span>
                        </div>

                        @auth
                            <a href="{{ route('checkout.index') }}" class="btn-primary mt-6 w-full py-4">
                                Passer la commande
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn-primary mt-6 w-full py-4">
                                Connexion pour commander
                            </a>
                        @endauth

                        <p class="mt-5 flex items-center justify-center gap-2 text-xs text-ink/50">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12.75L11.25 15 15 9.75m-3-7.04A11.96 11.96 0 013.6 6 12 12 0 003 9.75c0 5.6 3.8 10.3 9 11.6 5.2-1.3 9-6 9-11.6 0-1.3-.2-2.6-.6-3.75A11.96 11.96 0 0112 2.7z"/>
                            </svg>
                            Paiement à la livraison
                        </p>
                    </div>
                </div>
            </div>
        @else
            <!-- Panier vide -->
            <div class="mx-auto max-w-lg py-16 text-center">
                <span class="mx-auto flex h-24 w-24 items-center justify-center rounded-full bg-sand">
                    <svg class="h-10 w-10 text-ink/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.2" d="M16 10.5V7a4 4 0 00-8 0v3.5M5 9h14l1 12H4L5 9z"/>
                    </svg>
                </span>
                <h2 class="mt-8 font-display text-3xl text-ink">Votre panier est vide</h2>
                <p class="mt-3 text-ink/60">Découvrez notre collection et ajoutez des produits à votre panier</p>
                <a href="{{ route('shop.index') }}" class="btn-primary mt-8">
                    Découvrir la boutique
                </a>
            </div>
        @endif
    </div>
</div>
