<?php

namespace App\Livewire\Search;

use Livewire\Component;
use Livewire\WithPagination;
use App\Services\SearchService;

class Index extends Component
{
    use WithPagination;

    public $query = '';

    protected $queryString = ['query'];

    public function mount()
    {
        $this->query = request('query', '');
    }

    public function updatingQuery()
    {
        $this->resetPage();
    }

    public function render()
    {
        $products = collect();

        if (strlen($this->query) >= 2) {
            $searchService = app(SearchService::class);
            $products = $searchService->search(['query' => $this->query], 12);
        }

        return view('livewire.search.index', [
            'products' => $products,
        ])->layout('layouts.shop', [
            'title' => 'Recherche',
        ]);
    }
}
