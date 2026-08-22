<?php

namespace App\Livewire\Admin\Coupons;

use Livewire\Component;
use App\Models\Coupon;

class Edit extends Component
{
    public Coupon $coupon;

    public $code = '';
    public $type = 'percentage';
    public $value = '';
    public $min_order_value = '';
    public $max_uses = '';
    public $starts_at = '';
    public $expires_at = '';
    public $is_active = true;

    protected function rules()
    {
        return [
            'code' => 'required|string|max:50|unique:coupons,code,' . $this->coupon->id,
            'type' => 'required|in:fixed,percentage',
            'value' => 'required|numeric|min:0',
            'min_order_value' => 'nullable|numeric|min:0',
            'max_uses' => 'nullable|integer|min:1',
            'starts_at' => 'nullable|date',
            'expires_at' => 'nullable|date',
            'is_active' => 'boolean',
        ];
    }

    public function mount(Coupon $coupon)
    {
        $this->coupon = $coupon;
        $this->code = $coupon->code;
        $this->type = $coupon->type;
        $this->value = $coupon->value;
        $this->min_order_value = $coupon->min_order_value;
        $this->max_uses = $coupon->max_uses;
        $this->starts_at = $coupon->starts_at?->format('Y-m-d');
        $this->expires_at = $coupon->expires_at?->format('Y-m-d');
        $this->is_active = $coupon->is_active;
    }

    public function save()
    {
        $this->validate();

        $this->coupon->update([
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
            'isEdit' => true,
        ])->layout('layouts.admin', ['title' => 'Modifier coupon']);
    }
}
