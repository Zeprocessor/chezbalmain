<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Chez Balmain' }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700|bodoni-moda:400,400i,500,500i,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-cream text-ink">
    <div class="min-h-screen flex flex-col">

        <!-- Bandeau -->
        <div class="bg-ink text-white py-2.5">
            <div class="container mx-auto px-4 flex items-center justify-between text-[11px] uppercase tracking-label">
                <span class="hidden sm:inline">Livraison partout en Côte d'Ivoire · Paiement à la livraison</span>
                <a href="{{ route('shop.index') }}" class="ml-auto hover:text-accent-light transition">
                    Retour à la boutique
                </a>
            </div>
        </div>

        <div class="flex-1 flex flex-col justify-center items-center px-4 py-10 sm:py-16">

            <!-- Logo -->
            <a href="{{ route('home') }}" class="text-center mb-8" wire:navigate>
                <span class="block font-display text-3xl font-semibold tracking-[0.22em] text-ink">
                    CHEZ BALMAIN
                </span>
                <span class="mt-2 block h-px w-16 mx-auto bg-accent"></span>
                <span class="mt-2 block text-[10px] uppercase tracking-[0.4em] text-accent-dark">
                    Vêtements pour homme
                </span>
            </a>

            <!-- Carte -->
            <div class="w-full sm:max-w-md bg-white shadow-lift ring-1 ring-ink/5 px-6 py-8 sm:px-8">
                {{ $slot }}
            </div>

            <p class="mt-8 text-center text-xs text-gray-500">
                &copy; {{ date('Y') }} Chez Balmain. Tous droits réservés.
            </p>
        </div>
    </div>
</body>
</html>
