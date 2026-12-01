@php
    // Petite icône et courte description de chaque animation
    $themeDetails = [
        'none' => ['icon' => '∅', 'hint' => 'La boutique reste sobre.'],
        'snow' => ['icon' => '❄', 'hint' => 'Flocons qui tombent doucement.'],
        'confetti' => ['icon' => '🎉', 'hint' => 'Confettis aux couleurs de la marque.'],
        'stars' => ['icon' => '✦', 'hint' => 'Étoiles qui scintillent.'],
        'hearts' => ['icon' => '♥', 'hint' => 'Cœurs qui s\'envolent.'],
        'ivoire' => ['icon' => '🇨🇮', 'hint' => 'Confettis orange, blanc et vert.'],
    ];

    $statusStyles = [
        'active' => 'bg-emerald-50 text-emerald-800 ring-emerald-600/20',
        'scheduled' => 'bg-amber-50 text-amber-800 ring-amber-600/20',
        'ended' => 'bg-gray-100 text-gray-600 ring-gray-300',
        'off' => 'bg-gray-100 text-gray-600 ring-gray-300',
    ];
@endphp

<div class="p-6">
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Animations festives</h1>
            <p class="mt-1 text-gray-600">Habillez la boutique pour les fêtes : fin d'année, nouvel an, Saint-Valentin, fête nationale...</p>
        </div>
        <a href="{{ route('home') }}" target="_blank" class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
            Voir la boutique
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
            </svg>
        </a>
    </div>

    @if (session()->has('success'))
        <div class="mb-4 rounded-lg bg-green-100 p-4 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <!-- État actuel -->
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4 rounded-lg bg-white p-5 shadow-sm">
        <div class="flex flex-wrap items-center gap-3">
            <span class="inline-flex items-center gap-2 rounded-full px-3 py-1 text-sm font-semibold ring-1 ring-inset {{ $statusStyles[$status['state']] }}">
                <span class="h-2 w-2 rounded-full {{ $status['state'] === 'active' ? 'animate-pulse bg-emerald-500' : ($status['state'] === 'scheduled' ? 'bg-amber-500' : 'bg-gray-400') }}"></span>
                {{ $status['label'] }}
            </span>
            <span class="text-sm text-gray-600">{{ $status['detail'] }}</span>
        </div>

        @if($status['state'] !== 'off')
            <button type="button" wire:click="disable" wire:confirm="Désactiver l'animation sur la boutique ?" class="text-sm font-medium text-red-600 hover:text-red-700">
                Désactiver maintenant
            </button>
        @endif
    </div>

    <form wire:submit="save"
          x-data="{ theme: $wire.entangle('festive_theme') }"
          class="grid grid-cols-1 gap-6 xl:grid-cols-5">

        <!-- Réglages -->
        <div class="space-y-6 xl:col-span-3">
            <div class="rounded-lg bg-white p-6 shadow-sm">
                <h2 class="mb-4 text-lg font-semibold text-gray-800">1. Choisissez l'animation</h2>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2" role="radiogroup" aria-label="Animation">
                    @foreach($themes as $value => $label)
                        <label class="flex cursor-pointer items-start gap-3 rounded-lg border p-4 transition"
                               :class="theme === '{{ $value }}' ? 'border-gray-900 bg-gray-50 ring-1 ring-gray-900' : 'border-gray-200 hover:border-gray-400'">
                            <input type="radio" name="festive_theme" value="{{ $value }}" x-model="theme" class="sr-only">
                            <span class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-full bg-gray-100 text-lg" aria-hidden="true">
                                @if($value === 'ivoire')
                                    {{-- Drapeau dessiné : l'émoji drapeau ne s'affiche pas sous Windows --}}
                                    <span class="flex h-3.5 w-5 overflow-hidden rounded-sm ring-1 ring-gray-300"><span class="flex-1 bg-[#F77F00]"></span><span class="flex-1 bg-white"></span><span class="flex-1 bg-[#009E60]"></span></span>
                                @else
                                    {{ $themeDetails[$value]['icon'] ?? '✦' }}
                                @endif
                            </span>
                            <span>
                                <span class="block text-sm font-semibold text-gray-900">{{ $label }}</span>
                                <span class="mt-0.5 block text-xs text-gray-500">{{ $themeDetails[$value]['hint'] ?? '' }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>
                @error('festive_theme') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="rounded-lg bg-white p-6 shadow-sm">
                <h2 class="mb-4 text-lg font-semibold text-gray-800">2. Message du bandeau <span class="text-sm font-normal text-gray-500">(facultatif)</span></h2>
                <input type="text" id="festive_message" wire:model="festive_message" maxlength="120"
                       placeholder="Joyeuses fêtes ! -10 % avec le code NOEL"
                       aria-label="Message du bandeau"
                       class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-transparent focus:ring-2 focus:ring-gray-900">
                <p class="mt-1 text-xs text-gray-500">Remplace le texte du bandeau tout en haut du site tant que l'animation est active. 120 caractères maximum.</p>
                @error('festive_message') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="rounded-lg bg-white p-6 shadow-sm">
                <h2 class="mb-4 text-lg font-semibold text-gray-800">3. Période <span class="text-sm font-normal text-gray-500">(facultative)</span></h2>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="festive_start" class="mb-1 block text-sm font-medium text-gray-700">Du</label>
                        <input type="date" id="festive_start" wire:model="festive_start" class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-transparent focus:ring-2 focus:ring-gray-900">
                        @error('festive_start') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="festive_end" class="mb-1 block text-sm font-medium text-gray-700">Au</label>
                        <input type="date" id="festive_end" wire:model="festive_end" class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-transparent focus:ring-2 focus:ring-gray-900">
                        @error('festive_end') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>
                <p class="mt-3 text-xs text-gray-500">
                    Avec des dates, l'animation démarre et s'arrête toute seule (dates incluses).
                    Sans dates, elle reste active jusqu'à ce que vous la désactiviez.
                </p>
            </div>

            <div class="flex items-center gap-4">
                <button type="submit" class="rounded-lg bg-gray-900 px-6 py-2.5 font-medium text-white transition hover:bg-gray-800" wire:loading.attr="disabled" wire:target="save">
                    <span wire:loading.remove wire:target="save">Enregistrer</span>
                    <span wire:loading wire:target="save">Enregistrement...</span>
                </button>
                <p class="text-xs text-gray-500">Le changement est visible sur la boutique dès l'enregistrement.</p>
            </div>
        </div>

        <!-- Aperçu -->
        <div class="xl:col-span-2">
            <div class="sticky top-6 rounded-lg bg-white p-6 shadow-sm">
                <h2 class="mb-1 text-lg font-semibold text-gray-800">Aperçu</h2>
                <p class="mb-4 text-xs text-gray-500">L'aperçu suit votre choix avant même l'enregistrement.</p>

                {{-- wire:ignore : le canvas est piloté par resources/js/festive.js, pas par Livewire --}}
                <div wire:ignore
                     x-effect="const chosen = theme; $nextTick(() => window.festivePreview && window.festivePreview($refs.preview, chosen))"
                     class="relative h-72 overflow-hidden rounded-lg border border-gray-200 bg-cream">
                    <div class="flex h-8 items-center bg-ink px-4 text-[9px] uppercase tracking-label text-accent-light">Bandeau du site</div>
                    <div class="px-5 pt-8">
                        <p class="font-display text-2xl text-ink">Élégance &amp; style</p>
                        <p class="font-display text-2xl italic text-accent-dark">pour homme</p>
                        <span class="mt-5 inline-block bg-ink px-4 py-2 text-[9px] font-semibold uppercase tracking-label text-white">Découvrir</span>
                    </div>
                    <div class="absolute inset-x-0 bottom-0 h-16 bg-navy"></div>
                    <canvas x-ref="preview" class="pointer-events-none absolute inset-0 h-full w-full" aria-hidden="true"></canvas>
                    <p x-show="theme === 'none'" class="absolute inset-x-0 bottom-5 text-center text-xs text-white/70">Aucune animation</p>
                </div>

                <ul class="mt-5 space-y-2 text-xs text-gray-500">
                    <li>• S'affiche sur toutes les pages de la boutique, sans gêner les clics.</li>
                    <li>• Chaque visiteur peut la couper avec le bouton rond en bas à gauche.</li>
                    <li>• Masquée chez ceux qui ont demandé à réduire les animations.</li>
                </ul>
            </div>
        </div>
    </form>
</div>
