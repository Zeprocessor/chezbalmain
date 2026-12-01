<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0B1320">

    <title>{{ $title ?? 'Chez Balmain - Vêtements Pour Homme' }}</title>
    <meta name="description" content="{{ $description ?? 'Boutique en ligne de vêtements élégants pour homme. Chemises, pantalons, jeans, vestes et accessoires de qualité.' }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700|bodoni-moda:400,400i,500,500i,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Additional Styles -->
    @stack('styles')
</head>
<body class="font-sans antialiased bg-cream text-ink">
    <a href="#contenu" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:bg-ink focus:px-4 focus:py-2 focus:text-sm focus:text-white">
        Aller au contenu
    </a>

    <!-- Header -->
    <livewire:components.header />

    <!-- Main Content -->
    <main id="contenu" class="min-h-screen">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <livewire:components.footer />

    <!-- Animation festive (Admin → Animations), dessinée par resources/js/festive.js -->
    @php $festive = app(\App\Services\FestiveService::class)->current(); @endphp
    @if($festive)
        <canvas data-festive="{{ $festive['theme'] }}" class="pointer-events-none fixed inset-0 z-30 h-full w-full" aria-hidden="true"></canvas>

        <button type="button" data-festive-toggle style="display: none;"
                class="fixed bottom-5 left-5 z-40 flex h-10 w-10 items-center justify-center rounded-full bg-white text-accent-dark shadow-lift ring-1 ring-ink/10 transition hover:scale-110">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.8 15.9L9 18.75l-.8-2.85a4.5 4.5 0 00-3.1-3.1L2.25 12l2.85-.8a4.5 4.5 0 003.1-3.1L9 5.25l.8 2.85a4.5 4.5 0 003.1 3.1l2.85.8-2.85.8a4.5 4.5 0 00-3.1 3.1zM18.26 8.7L18 9.75l-.26-1.05a3.4 3.4 0 00-2.45-2.45L14.25 6l1.04-.26a3.4 3.4 0 002.45-2.45L18 2.25l.26 1.04a3.4 3.4 0 002.45 2.45L21.75 6l-1.04.26a3.4 3.4 0 00-2.45 2.45z"/>
            </svg>
        </button>
    @endif

    <!-- Toast Notifications -->
    <div x-data="{ show: false, message: '', timer: null, get isError() { return String(this.message).startsWith('Erreur') } }"
         x-on:notify.window="message = $event.detail; show = true; clearTimeout(timer); timer = setTimeout(() => show = false, 3200)"
         x-show="show"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-4"
         class="fixed inset-x-4 bottom-5 z-50 flex justify-center sm:inset-x-auto sm:right-6 sm:justify-end"
         role="status"
         aria-live="polite"
         style="display: none;">
        <div class="flex max-w-sm items-center gap-3 bg-ink px-5 py-4 text-sm text-white shadow-lift">
            <span class="flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full"
                  :class="isError ? 'bg-sale' : 'bg-accent'">
                <svg x-show="!isError" class="h-3.5 w-3.5 text-ink" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                </svg>
                <svg x-show="isError" class="h-3.5 w-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </span>
            <p x-text="message"></p>
        </div>
    </div>

    <!-- Additional Scripts -->
    @stack('scripts')
</body>
</html>
