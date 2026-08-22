<?php

namespace App\Livewire\Admin\Users;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;

class Index extends Component
{
    use WithPagination;

    public $search = '';

    protected $queryString = ['search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function toggleAdmin($userId)
    {
        $user = User::find($userId);

        if ($user) {
            // Prevent self-demotion
            if ($user->id === auth()->id()) {
                session()->flash('error', 'Vous ne pouvez pas modifier votre propre statut administrateur.');
                return;
            }

            $user->update(['is_admin' => !$user->is_admin]);
            session()->flash('success', 'Statut administrateur mis à jour.');
        }
    }

    public function render()
    {
        $users = User::withCount('orders')
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%');
            })
            ->latest()
            ->paginate(15);

        return view('livewire.admin.users.index', [
            'users' => $users,
        ])->layout('layouts.admin', ['title' => 'Utilisateurs']);
    }
}
