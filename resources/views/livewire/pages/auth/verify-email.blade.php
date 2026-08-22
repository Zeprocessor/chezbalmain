<?php

use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    /**
     * Send an email verification notification to the user.
     */
    public function sendVerification(): void
    {
        if (Auth::user()->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);

            return;
        }

        Auth::user()->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }

    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }
}; ?>

<div>
    <div class="mb-6">
        <h1 class="font-montserrat text-2xl font-bold text-gray-900">Vérifiez votre email</h1>
        <p class="mt-1 text-sm text-gray-500">
            Merci pour votre inscription ! Cliquez sur le lien que nous venons de vous envoyer par email
            pour activer votre compte. Si vous ne l'avez pas reçu, nous pouvons vous en renvoyer un.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm font-medium text-green-700">
            Un nouveau lien de vérification vient d'être envoyé à votre adresse email.
        </div>
    @endif

    <x-primary-button wire:click="sendVerification" class="w-full py-3">
        <span wire:loading.remove wire:target="sendVerification">Renvoyer l'email de vérification</span>
        <span wire:loading wire:target="sendVerification">Envoi...</span>
    </x-primary-button>

    <p class="mt-6 text-center text-sm text-gray-600">
        <button wire:click="logout" type="button" class="font-semibold text-gray-900 hover:underline">
            Se déconnecter
        </button>
    </p>
</div>
