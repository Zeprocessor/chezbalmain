<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Chez Balmain' }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700|montserrat:500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-900">
    <div class="min-h-screen flex flex-col">

        <!-- Bandeau -->
        <div class="bg-gray-900 text-white py-2">
            <div class="container mx-auto px-4 flex items-center justify-between text-sm">
                <span class="hidden sm:inline">Livraison partout en Côte d'Ivoire · Paiement à la livraison</span>
                <a href="{{ route('shop.index') }}" class="ml-auto hover:text-accent transition">
                    Retour à la boutique
                </a>
            </div>
        </div>

        <div class="flex-1 flex flex-col justify-center items-center px-4 py-10 sm:py-16">

            <!-- Logo -->
            <a href="{{ route('home') }}" class="text-center mb-8" wire:navigate>
                <span class="block font-montserrat text-3xl font-bold tracking-wide text-gray-900">
                    CHEZ BALMAIN
                </span>
                <span class="mt-2 block h-px w-16 mx-auto bg-accent"></span>
                <span class="mt-2 block text-xs uppercase tracking-[0.2em] text-gray-500">
                    Vêtements pour homme
                </span>
            </a>

            <!-- Carte -->
            <div class="w-full sm:max-w-md bg-white shadow-sm border border-gray-100 rounded-lg px-6 py-8 sm:px-8">
                {{ $slot }}
            </div>

            <p class="mt-8 text-center text-xs text-gray-500">
                &copy; {{ date('Y') }} Chez Balmain. Tous droits réservés.
            </p>
        </div>
    </div>
</body>
</html>
