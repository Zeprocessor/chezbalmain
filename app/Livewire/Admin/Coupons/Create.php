<?php

namespace App\Livewire\Admin\Coupons;

use Livewire\Component;
use App\Models\Coupon;
use Illuminate\Support\Str;

class Create extends Component
{
    public $code = '';
    public $type = 'percentage';
    public $value = '';
    public $min_order_value = '';
    public $max_uses = '';
    public $starts_at = '';
    public $expires_at = '';
    public $is_active = true;

    protected $rules = [
        'code' => 'required|string|max:50|unique:coupons,code',
        'type' => 'required|in:fixed,percentage',
        'value' => 'required|numeric|min:0',
        'min_order_value' => 'nullable|numeric|min:0',
        'max_uses' => 'nullable|integer|min:1',
        'starts_at' => 'nullable|date',
        'expires_at' => 'nullable|date|after:starts_at',
        'is_active' => 'boolean',
    ];

    public function generateCode()
    {
        $this->code = strtoupper(Str::random(8));
    }

    public function save()
    {
        $this->validate();

        Coupon::create([
            'code' => strtoupper($this->code),
            'type' => $this->type,
            'value' => $this->value,
            'min_order_value' => $this->min_order_value ?: null,
            'max_uses' => $this->max_uses ?: null,
            'starts_at' => $this->starts_at ?: null,
            'expires_at' => $this->expires_at ?: null,
            'is_active' => $this->is_active,
        ]);

        return redirect()->route('admin.coupons.index');
    }

    public function render()
    {
        return view('livewire.admin.coupons.form', [
            'isEdit' => false,
        ])->layout('layouts.admin', ['title' => 'Créer coupon']);
    }
}
