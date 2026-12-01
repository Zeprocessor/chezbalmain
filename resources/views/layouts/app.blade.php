<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Mon compte - Chez Balmain' }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700|bodoni-moda:400,400i,500,500i,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="font-sans antialiased bg-gray-50">
    <!-- Header du site -->
    <livewire:components.header />

    <div class="min-h-screen">
        <!-- Page Heading -->
        @if (isset($header))
            <header class="bg-white border-b border-gray-100">
                <div class="container mx-auto px-4 py-6">
                    {{ $header }}
                </div>
            </header>
        @endif

        <!-- Page Content -->
        <main>
            {{ $slot }}
        </main>
    </div>

    <!-- Footer du site -->
    <livewire:components.footer />

    <!-- Toast Notifications -->
    <div x-data="{ show: false, message: '' }"
         x-on:notify.window="show = true; message = $event.detail; setTimeout(() => show = false, 3000)"
         x-show="show"
         x-transition
         class="fixed bottom-4 right-4 z-50 max-w-sm"
         style="display: none;">
        <div class="bg-green-500 text-white px-6 py-4 rounded-lg shadow-lg">
            <p x-text="message"></p>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
