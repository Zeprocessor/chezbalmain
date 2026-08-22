<?php

namespace App\Livewire\Admin\Coupons;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Coupon;

class Index extends Component
{
    use WithPagination;

    public $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function toggleActive($id)
    {
        $coupon = Coupon::findOrFail($id);
        $coupon->update(['is_active' => !$coupon->is_active]);
    }

    public function delete($id)
    {
        Coupon::findOrFail($id)->delete();
    }

    public function render()
    {
        $coupons = Coupon::when($this->search, function ($query) {
                $query->where('code', 'like', '%' . $this->search . '%');
            })
            ->latest()
            ->paginate(15);

        return view('livewire.admin.coupons.index', [
            'coupons' => $coupons,
        ])->layout('layouts.admin', ['title' => 'Coupons']);
    }
}
