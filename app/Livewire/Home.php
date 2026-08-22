<?php

namespace App\Livewire;

use Livewire\Component;
use App\Services\SearchService;
use App\Models\Category;

class Home extends Component
{
    public function render()
    {
        $searchService = app(SearchService::class);

        $featuredProducts = $searchService->getFeaturedProducts(8);
        $newArrivals = $searchService->getNewArrivals(8);
        $onSaleProducts = $searchService->getOnSaleProducts(12);

        $categories = Category::where('is_active', true)
            ->whereNull('parent_id')
            ->orderBy('name')
            ->get();

        return view('livewire.home', [
            'featuredProducts' => $featuredProducts,
            'newArrivals' => $newArrivals,
            'onSaleProducts' => $onSaleProducts,
            'categories' => $categories,
        ])->layout('layouts.shop');
    }
}
