{{-- Filtres de la boutique : inclus dans la colonne (desktop) et dans le tiroir (mobile) --}}
<div class="space-y-8">
    <!-- Recherche -->
    <div>
        <label class="eyebrow mb-3 block !text-ink">Recherche</label>
        <div class="relative">
            <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-ink/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-5.2-5.2m2.2-5.3a7.5 7.5 0 11-15 0 7.5 7.5 0 0115 0z"/>
            </svg>
            <input
                type="search"
                wire:model.live.debounce.500ms="query"
                placeholder="Rechercher..."
                aria-label="Rechercher dans la boutique"
                class="field pl-9"
            >
        </div>
    </div>

    <!-- Catégories -->
    @if(!$slug)
        <fieldset>
            <legend class="eyebrow mb-3 !text-ink">Catégories</legend>
            <div class="space-y-2.5">
                @foreach($categories as $category)
                    <label class="flex cursor-pointer items-center gap-3 text-sm text-ink/75 transition hover:text-ink">
                        <input type="checkbox" wire:model.live="selectedCategories" value="{{ $category->id }}" class="check">
                        {{ $category->name }}
                    </label>
                @endforeach
            </div>
        </fieldset>
    @endif

    <!-- Prix -->
    <fieldset>
        <legend class="eyebrow mb-3 !text-ink">Prix (FCFA)</legend>
        <div class="flex items-center gap-2">
            <input type="number" min="0" wire:model.live.debounce.500ms="minPrice" placeholder="Min" aria-label="Prix minimum" class="field">
            <span class="text-ink/30">—</span>
            <input type="number" min="0" wire:model.live.debounce.500ms="maxPrice" placeholder="Max" aria-label="Prix maximum" class="field">
        </div>
        @if($availableFilters['price_range'])
            <p class="mt-2 text-xs text-ink/45">
                De {{ formatPrice($availableFilters['price_range']['min']) }} à {{ formatPrice($availableFilters['price_range']['max']) }}
            </p>
        @endif
    </fieldset>

    <!-- Tailles -->
    @if(!empty($availableFilters['sizes']))
        <fieldset>
            <legend class="eyebrow mb-3 !text-ink">Tailles</legend>
            <div class="flex flex-wrap gap-2">
                @foreach($availableFilters['sizes'] as $size)
                    <label class="cursor-pointer">
                        <input type="checkbox" wire:model.live="selectedSizes" value="{{ $size }}" class="peer sr-only">
                        <span class="inline-flex min-w-[2.75rem] items-center justify-center border border-ink/20 px-3 py-2 text-xs font-semibold uppercase text-ink transition hover:border-ink peer-checked:border-ink peer-checked:bg-ink peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-accent">
                            {{ $size }}
                        </span>
                    </label>
                @endforeach
            </div>
        </fieldset>
    @endif

    <!-- Couleurs -->
    @if(!empty($availableFilters['colors']))
        <fieldset>
            <legend class="eyebrow mb-3 !text-ink">Couleurs</legend>
            <div class="flex flex-wrap gap-2">
                @foreach($availableFilters['colors'] as $color)
                    <label class="cursor-pointer">
                        <input type="checkbox" wire:model.live="selectedColors" value="{{ $color }}" class="peer sr-only">
                        <span class="inline-flex items-center rounded-full border border-ink/20 px-3.5 py-1.5 text-xs capitalize text-ink transition hover:border-ink peer-checked:border-ink peer-checked:bg-ink peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-accent">
                            {{ $color }}
                        </span>
                    </label>
                @endforeach
            </div>
        </fieldset>
    @endif

    <!-- Filtres rapides -->
    <fieldset class="border-t border-ink/10 pt-6">
        <legend class="sr-only">Filtres rapides</legend>
        <div class="space-y-2.5">
            <label class="flex cursor-pointer items-center gap-3 text-sm text-ink/75 transition hover:text-ink">
                <input type="checkbox" wire:model.live="inStock" class="check">
                En stock uniquement
            </label>
            <label class="flex cursor-pointer items-center gap-3 text-sm text-ink/75 transition hover:text-ink">
                <input type="checkbox" wire:model.live="featured" class="check">
                Produits vedette
            </label>
            <label class="flex cursor-pointer items-center gap-3 text-sm text-ink/75 transition hover:text-ink">
                <input type="checkbox" wire:model.live="new" class="check">
                Nouveautés
            </label>
            <label class="flex cursor-pointer items-center gap-3 text-sm text-ink/75 transition hover:text-ink">
                <input type="checkbox" wire:model.live="onSale" class="check">
                En promotion
            </label>
        </div>
    </fieldset>
</div>
