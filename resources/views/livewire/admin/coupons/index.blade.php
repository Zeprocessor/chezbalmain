<div>
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Coupons</h1>
        <a href="{{ route('admin.coupons.create') }}" class="px-4 py-2 bg-gray-900 text-white rounded-lg hover:bg-gray-800 transition">+ Nouveau coupon</a>
    </div>

    <div class="mb-4">
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Rechercher par code..." class="px-4 py-2 border border-gray-300 rounded-lg w-full md:w-80 focus:ring-2 focus:ring-gray-900 focus:border-transparent">
    </div>

    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50 text-xs text-gray-500 uppercase">
                <tr>
                    <th class="px-6 py-3 text-left">Code</th>
                    <th class="px-6 py-3 text-left">Type</th>
                    <th class="px-6 py-3 text-left">Valeur</th>
                    <th class="px-6 py-3 text-center">Utilisations</th>
                    <th class="px-6 py-3 text-left">Validité</th>
                    <th class="px-6 py-3 text-center">Statut</th>
                    <th class="px-6 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($coupons as $coupon)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-mono font-bold text-gray-900">{{ $coupon->code }}</td>
                        <td class="px-6 py-4 text-sm">{{ $coupon->type === 'percentage' ? 'Pourcentage' : 'Fixe' }}</td>
                        <td class="px-6 py-4 text-sm font-semibold">
                            {{ $coupon->type === 'percentage' ? $coupon->value . '%' : formatPrice($coupon->value) }}
                        </td>
                        <td class="px-6 py-4 text-center text-sm">
                            {{ $coupon->used_count }} / {{ $coupon->max_uses ?? '∞' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            @if($coupon->expires_at)
                                {{ $coupon->expires_at->format('d/m/Y') }}
                                @if($coupon->expires_at->isPast())
                                    <span class="text-red-500 text-xs">(Expiré)</span>
                                @endif
                            @else
                                Illimité
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            <button wire:click="toggleActive({{ $coupon->id }})" class="px-2 py-1 text-xs font-semibold rounded-full {{ $coupon->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $coupon->is_active ? 'Actif' : 'Inactif' }}
                            </button>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.coupons.edit', $coupon->id) }}" class="text-blue-600 hover:text-blue-800 text-sm mr-3">Modifier</a>
                            <button wire:click="delete({{ $coupon->id }})" wire:confirm="Supprimer ce coupon ?" class="text-red-600 hover:text-red-800 text-sm">Supprimer</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-6 py-8 text-center text-gray-500">Aucun coupon</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $coupons->links() }}</div>
</div>
