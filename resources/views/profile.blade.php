<x-app-layout>
    <x-slot name="header">
        <h1 class="font-montserrat text-2xl font-bold text-gray-900">Mon profil</h1>
        <p class="mt-1 text-sm text-gray-500">Gérez vos informations personnelles et la sécurité de votre compte.</p>
    </x-slot>

    <div class="container mx-auto px-4 py-10">
        <div class="max-w-3xl mx-auto space-y-6">
            <!-- Raccourcis vers l'espace client -->
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('orders.index') }}" class="px-4 py-2 bg-white border border-gray-200 rounded-lg text-sm font-medium text-gray-700 hover:border-gray-900 hover:text-gray-900 transition">
                    Mes commandes
                </a>
                <a href="{{ route('wishlist.index') }}" class="px-4 py-2 bg-white border border-gray-200 rounded-lg text-sm font-medium text-gray-700 hover:border-gray-900 hover:text-gray-900 transition">
                    Mes favoris
                </a>
                <a href="{{ route('user.reviews') }}" class="px-4 py-2 bg-white border border-gray-200 rounded-lg text-sm font-medium text-gray-700 hover:border-gray-900 hover:text-gray-900 transition">
                    Mes avis
                </a>
            </div>

            <div class="p-6 sm:p-8 bg-white border border-gray-100 shadow-sm rounded-lg">
                <div class="max-w-xl">
                    <livewire:profile.update-profile-information-form />
                </div>
            </div>

            <div class="p-6 sm:p-8 bg-white border border-gray-100 shadow-sm rounded-lg">
                <div class="max-w-xl">
                    <livewire:profile.update-password-form />
                </div>
            </div>

            <div class="p-6 sm:p-8 bg-white border border-gray-100 shadow-sm rounded-lg">
                <div class="max-w-xl">
                    <livewire:profile.delete-user-form />
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
