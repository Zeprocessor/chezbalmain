<?php

namespace App\Livewire\Components;

use Livewire\Component;
use App\Models\Category;

class Footer extends Component
{
    public function render()
    {
        $categories = Category::where('is_active', true)
            ->whereNull('parent_id')
            ->orderBy('name')
            ->limit(6)
            ->get();

        return view('livewire.components.footer', [
            'categories' => $categories,
        ]);
    }
}
