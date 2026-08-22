<div>
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">{{ $isEdit ? 'Modifier le coupon' : 'Créer un coupon' }}</h1>
        <a href="{{ route('admin.coupons.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">
            Retour à la liste
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-sm p-6">
        <form wire:submit.prevent="save">
            {{-- Code du coupon --}}
            <div class="mb-6">
                <label for="code" class="block text-sm font-medium text-gray-700 mb-2">Code du coupon</label>
                <div class="flex gap-3">
                    <input
                        type="text"
                        id="code"
                        wire:model="code"
                        placeholder="Ex: PROMO20"
                        class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-900 focus:border-transparent uppercase"
                    >
                    @if(!$isEdit)
                        <button
                            type="button"
                            wire:click="generateCode"
                            class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition whitespace-nowrap"
                        >
                            Générer
                        </button>
                    @endif
                </div>
                @error('code')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Type et valeur --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700 mb-2">Type de réduction</label>
                    <select
                        id="type"
                        wire:model="type"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-900 focus:border-transparent"
                    >
                        <option value="percentage">Pourcentage (%)</option>
                        <option value="fixed">Montant fixe (FCFA)</option>
                    </select>
                    @error('type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="value" class="block text-sm font-medium text-gray-700 mb-2">Valeur</label>
                    <div class="relative">
                        <input
                            type="number"
                            id="value"
                            wire:model="value"
                            step="0.01"
                            min="0"
                            placeholder="0.00"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-900 focus:border-transparent"
                        >
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">
                            {{ $type === 'percentage' ? '%' : 'FCFA' }}
                        </span>
                    </div>
                    @error('value')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Conditions --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="min_order_value" class="block text-sm font-medium text-gray-700 mb-2">Montant minimum de commande</label>
                    <div class="relative">
                        <input
                            type="number"
                            id="min_order_value"
                            wire:model="min_order_value"
                            step="0.01"
                            min="0"
                            placeholder="Optionnel"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-900 focus:border-transparent"
                        >
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">FCFA</span>
                    </div>
                    @error('min_order_value')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="max_uses" class="block text-sm font-medium text-gray-700 mb-2">Nombre maximum d'utilisations</label>
                    <input
                        type="number"
                        id="max_uses"
                        wire:model="max_uses"
                        min="1"
                        placeholder="Illimité"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-900 focus:border-transparent"
                    >
                    @error('max_uses')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Dates --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="starts_at" class="block text-sm font-medium text-gray-700 mb-2">Date de début</label>
                    <input
                        type="date"
                        id="starts_at"
                        wire:model="starts_at"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-900 focus:border-transparent"
                    >
                    @error('starts_at')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="expires_at" class="block text-sm font-medium text-gray-700 mb-2">Date d'expiration</label>
                    <input
                        type="date"
                        id="expires_at"
                        wire:model="expires_at"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-900 focus:border-transparent"
                    >
                    @error('expires_at')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Statut actif --}}
            <div class="mb-8">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input
                        type="checkbox"
                        wire:model="is_active"
                        class="w-5 h-5 rounded border-gray-300 text-gray-900 focus:ring-gray-900"
                    >
                    <span class="text-sm font-medium text-gray-700">Coupon actif</span>
                </label>
            </div>

            {{-- Boutons --}}
            <div class="flex items-center gap-4 border-t border-gray-200 pt-6">
                <button
                    type="submit"
                    class="px-6 py-2.5 bg-gray-900 text-white rounded-lg hover:bg-gray-800 transition font-medium"
                >
                    {{ $isEdit ? 'Mettre à jour' : 'Créer le coupon' }}
                </button>
                <a
                    href="{{ route('admin.coupons.index') }}"
                    class="px-6 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition font-medium"
                >
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
