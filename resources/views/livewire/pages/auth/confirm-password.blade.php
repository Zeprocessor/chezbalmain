<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $password = '';

    /**
     * Confirm the current user's password.
     */
    public function confirmPassword(): void
    {
        $this->validate([
            'password' => ['required', 'string'],
        ]);

        if (! Auth::guard('web')->validate([
            'email' => Auth::user()->email,
            'password' => $this->password,
        ])) {
            throw ValidationException::withMessages([
                'password' => __('auth.password'),
            ]);
        }

        session(['auth.password_confirmed_at' => time()]);

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div>
    <div class="mb-6">
        <h1 class="font-montserrat text-2xl font-bold text-gray-900">Confirmation requise</h1>
        <p class="mt-1 text-sm text-gray-500">
            Cette section est protégée. Merci de confirmer votre mot de passe pour continuer.
        </p>
    </div>

    <form wire:submit="confirmPassword" class="space-y-4">
        <!-- Mot de passe -->
        <div>
            <x-input-label for="password" value="Mot de passe" />

            <x-text-input wire:model="password"
                          id="password"
                          class="block mt-1 w-full"
                          type="password"
                          name="password"
                          placeholder="••••••••"
                          required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <x-primary-button class="w-full py-3">
            <span wire:loading.remove wire:target="confirmPassword">Confirmer</span>
            <span wire:loading wire:target="confirmPassword">Vérification...</span>
        </x-primary-button>
    </form>
</div>
