<?php

namespace App\Livewire\Admin\Settings;

use Livewire\Component;
use App\Models\Setting;

class Index extends Component
{
    // Informations du site
    public $site_name = 'Chez Balmain';
    public $site_email = 'contact@chezbalmain.com';
    public $site_phone = '+225 00 00 00 00 00';
    public $site_address = 'Abidjan, Côte d\'Ivoire';

    // Livraison
    public $standard_shipping_cost = 30;
    public $express_shipping_cost = 60;
    public $free_shipping_threshold = 0;

    // Stock
    public $low_stock_threshold = 5;
    public $admin_email = '';

    // TVA
    public $tax_rate = 20;
    public $tax_enabled = false;

    // Commandes
    public $min_order_amount = 0;
    public $max_order_items = 50;
    public $order_prefix = 'ORD';

    public $activeTab = 'general';

    protected $rules = [
        'site_name' => 'required|string|max:255',
        'site_email' => 'required|email|max:255',
        'site_phone' => 'nullable|string|max:50',
        'site_address' => 'nullable|string|max:500',
        'standard_shipping_cost' => 'required|numeric|min:0',
        'express_shipping_cost' => 'required|numeric|min:0',
        'free_shipping_threshold' => 'required|numeric|min:0',
        'low_stock_threshold' => 'required|integer|min:0',
        'admin_email' => 'nullable|email|max:255',
        'tax_rate' => 'required|numeric|min:0|max:100',
        'tax_enabled' => 'boolean',
        'min_order_amount' => 'required|numeric|min:0',
        'max_order_items' => 'required|integer|min:1',
        'order_prefix' => 'required|string|max:10',
    ];

    public function mount()
    {
        // Load all settings from DB
        $this->site_name = Setting::get('site_name', $this->site_name);
        $this->site_email = Setting::get('site_email', $this->site_email);
        $this->site_phone = Setting::get('site_phone', $this->site_phone);
        $this->site_address = Setting::get('site_address', $this->site_address);

        $this->standard_shipping_cost = Setting::get('standard_shipping_cost', $this->standard_shipping_cost);
        $this->express_shipping_cost = Setting::get('express_shipping_cost', $this->express_shipping_cost);
        $this->free_shipping_threshold = Setting::get('free_shipping_threshold', $this->free_shipping_threshold);

        $this->low_stock_threshold = Setting::get('low_stock_threshold', $this->low_stock_threshold);
        $this->admin_email = Setting::get('admin_email', '');

        $this->tax_rate = Setting::get('tax_rate', $this->tax_rate);
        $this->tax_enabled = (bool) Setting::get('tax_enabled', $this->tax_enabled);

        $this->min_order_amount = Setting::get('min_order_amount', $this->min_order_amount);
        $this->max_order_items = Setting::get('max_order_items', $this->max_order_items);
        $this->order_prefix = Setting::get('order_prefix', $this->order_prefix);
    }

    public function saveGeneral()
    {
        $this->validate([
            'site_name' => 'required|string|max:255',
            'site_email' => 'required|email|max:255',
            'site_phone' => 'nullable|string|max:50',
            'site_address' => 'nullable|string|max:500',
        ]);

        Setting::setMany([
            'site_name' => $this->site_name,
            'site_email' => $this->site_email,
            'site_phone' => $this->site_phone,
            'site_address' => $this->site_address,
        ]);

        session()->flash('success', 'Informations générales sauvegardées.');
    }

    public function saveShipping()
    {
        $this->validate([
            'standard_shipping_cost' => 'required|numeric|min:0',
            'express_shipping_cost' => 'required|numeric|min:0',
            'free_shipping_threshold' => 'required|numeric|min:0',
        ]);

        Setting::setMany([
            'standard_shipping_cost' => $this->standard_shipping_cost,
            'express_shipping_cost' => $this->express_shipping_cost,
            'free_shipping_threshold' => $this->free_shipping_threshold,
        ]);

        session()->flash('success', 'Paramètres de livraison sauvegardés.');
    }

    public function saveStock()
    {
        $this->validate([
            'low_stock_threshold' => 'required|integer|min:0',
            'admin_email' => 'nullable|email|max:255',
        ]);

        Setting::setMany([
            'low_stock_threshold' => $this->low_stock_threshold,
            'admin_email' => $this->admin_email,
        ]);

        session()->flash('success', 'Paramètres de stock sauvegardés.');
    }

    public function saveTax()
    {
        $this->validate([
            'tax_rate' => 'required|numeric|min:0|max:100',
            'tax_enabled' => 'boolean',
        ]);

        Setting::setMany([
            'tax_rate' => $this->tax_rate,
            'tax_enabled' => $this->tax_enabled ? '1' : '0',
        ]);

        session()->flash('success', 'Paramètres de taxe sauvegardés.');
    }

    public function saveOrders()
    {
        $this->validate([
            'min_order_amount' => 'required|numeric|min:0',
            'max_order_items' => 'required|integer|min:1',
            'order_prefix' => 'required|string|max:10',
        ]);

        Setting::setMany([
            'min_order_amount' => $this->min_order_amount,
            'max_order_items' => $this->max_order_items,
            'order_prefix' => $this->order_prefix,
        ]);

        session()->flash('success', 'Paramètres de commandes sauvegardés.');
    }

    public function render()
    {
        return view('livewire.admin.settings.index')->layout('layouts.admin', ['title' => 'Paramètres']);
    }
}
