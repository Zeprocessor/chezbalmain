<?php

use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Livewire\Volt\Component;

new class extends Component
{
    public string $password = '';

    /**
     * Delete the currently authenticated user.
     */
    public function deleteUser(Logout $logout): void
    {
        $this->validate([
            'password' => ['required', 'string', 'current_password'],
        ]);

        tap(Auth::user(), $logout(...))->delete();

        $this->redirect('/', navigate: true);
    }
}; ?>

<section class="space-y-6">
    <header>
        <h2 class="font-montserrat text-lg font-bold text-gray-900">
            Supprimer mon compte
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            La suppression de votre compte est définitive : vos données, vos commandes et vos favoris
            seront effacés. Pensez à conserver ce que vous souhaitez garder avant de continuer.
        </p>
    </header>

    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >Supprimer mon compte</x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->isNotEmpty()" focusable>
        <form wire:submit="deleteUser" class="p-6">

            <h2 class="font-montserrat text-lg font-bold text-gray-900">
                Confirmez-vous la suppression de votre compte ?
            </h2>

            <p class="mt-1 text-sm text-gray-600">
                Cette action est irréversible. Saisissez votre mot de passe pour confirmer la
                suppression définitive de votre compte.
            </p>

            <div class="mt-6">
                <x-input-label for="password" value="Mot de passe" class="sr-only" />

                <x-text-input
                    wire:model="password"
                    id="password"
                    name="password"
                    type="password"
                    class="mt-1 block w-3/4"
                    placeholder="Mot de passe"
                />

                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">
                    Annuler
                </x-secondary-button>

                <x-danger-button class="ms-3">
                    Supprimer mon compte
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
