<?php

namespace App\Livewire\Shop;

use Livewire\Component;
use Livewire\WithPagination;
use App\Services\SearchService;
use App\Models\Category;

class Index extends Component
{
    use WithPagination;

    public $slug = null; // Category slug from route
    public $query = '';
    public $selectedCategories = [];
    public $minPrice = '';
    public $maxPrice = '';
    public $selectedSizes = [];
    public $selectedColors = [];
    public $inStock = false;
    public $featured = false;
    public $new = false;
    public $onSale = false;
    public $sortBy = 'latest';

    protected $queryString = [
        'query' => ['except' => ''],
        'sortBy' => ['except' => 'latest'],
        'inStock' => ['except' => false],
        'featured' => ['except' => false],
        'new' => ['except' => false],
        'onSale' => ['except' => false],
    ];

    public function mount($slug = null)
    {
        $this->slug = $slug;

        // Set category filter from URL
        if ($slug) {
            $category = Category::where('slug', $slug)->first();
            if ($category) {
                $this->selectedCategories = [$category->id];
            }
        }

        // Set filters from query parameters
        if (request()->has('query')) {
            $this->query = request('query');
        }
        if (request()->has('in_stock')) {
            $this->inStock = (bool) request('in_stock');
        }
        if (request()->has('featured')) {
            $this->featured = (bool) request('featured');
        }
        if (request()->has('new')) {
            $this->new = (bool) request('new');
        }
        if (request()->has('on_sale')) {
            $this->onSale = (bool) request('on_sale');
        }
    }

    public function updatingQuery()
    {
        $this->resetPage();
    }

    public function updatingSelectedCategories()
    {
        $this->resetPage();
    }

    public function updatingMinPrice()
    {
        $this->resetPage();
    }

    public function updatingMaxPrice()
    {
        $this->resetPage();
    }

    public function updatingSelectedSizes()
    {
        $this->resetPage();
    }

    public function updatingSelectedColors()
    {
        $this->resetPage();
    }

    public function updatingSortBy()
    {
        $this->resetPage();
    }

    public function clearFilters()
    {
        $this->reset([
            'query',
            'selectedCategories',
            'minPrice',
            'maxPrice',
            'selectedSizes',
            'selectedColors',
            'inStock',
            'featured',
            'new',
            'onSale',
            'sortBy'
        ]);

        // Keep category if from URL
        if ($this->slug) {
            $category = Category::where('slug', $this->slug)->first();
            if ($category) {
                $this->selectedCategories = [$category->id];
            }
        }

        $this->resetPage();
    }

    public function render()
    {
        $searchService = app(SearchService::class);

        // Build filters array
        $filters = [
            'query' => $this->query,
            'sort_by' => $this->sortBy,
        ];

        if (!empty($this->selectedCategories)) {
            $filters['category'] = $this->selectedCategories;
        }

        if ($this->minPrice !== '') {
            $filters['min_price'] = $this->minPrice;
        }

        if ($this->maxPrice !== '') {
            $filters['max_price'] = $this->maxPrice;
        }

        if (!empty($this->selectedSizes)) {
            $filters['size'] = $this->selectedSizes;
        }

        if (!empty($this->selectedColors)) {
            $filters['color'] = $this->selectedColors;
        }

        if ($this->inStock) {
            $filters['in_stock'] = true;
        }

        if ($this->featured) {
            $filters['featured'] = true;
        }

        if ($this->new) {
            $filters['new'] = true;
        }

        if ($this->onSale) {
            $filters['on_sale'] = true;
        }

        // Get products
        $products = $searchService->search($filters, 12);

        // Get all categories
        $categories = Category::where('is_active', true)
            ->whereNull('parent_id')
            ->orderBy('name')
            ->get();

        // Get available filter options
        $categoryId = !empty($this->selectedCategories) ? $this->selectedCategories[0] : null;
        $availableFilters = $searchService->getAvailableFilters($categoryId);

        // Get current category if slug provided
        $currentCategory = $this->slug
            ? Category::where('slug', $this->slug)->first()
            : null;

        return view('livewire.shop.index', [
            'products' => $products,
            'categories' => $categories,
            'availableFilters' => $availableFilters,
            'currentCategory' => $currentCategory,
        ])->layout('layouts.shop', [
            'title' => $currentCategory ? $currentCategory->name : 'Boutique',
        ]);
    }
}
