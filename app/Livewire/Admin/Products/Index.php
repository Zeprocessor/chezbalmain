<?php

namespace App\Livewire\Admin\Products;

use App\Models\Product;
use App\Models\Category;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Str;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $categoryFilter = '';
    public $statusFilter = '';
    public $stockFilter = '';
    public $sortField = 'created_at';
    public $sortDirection = 'desc';
    public $selectedProducts = [];
    public $selectAll = false;

    protected $queryString = [
        'search' => ['except' => ''],
        'categoryFilter' => ['except' => ''],
        'statusFilter' => ['except' => ''],
        'stockFilter' => ['except' => ''],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingCategoryFilter()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function updatingStockFilter()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function toggleActive($productId)
    {
        $product = Product::find($productId);
        if ($product) {
            $product->update(['is_active' => !$product->is_active]);
            session()->flash('success', 'Statut du produit mis à jour avec succès.');
        }
    }

    public function deleteProduct($productId)
    {
        $product = Product::find($productId);
        if ($product) {
            $product->delete();
            session()->flash('success', 'Produit supprimé avec succès.');
        }
    }

    public function bulkDelete()
    {
        if (count($this->selectedProducts) > 0) {
            Product::whereIn('id', $this->selectedProducts)->delete();
            $this->selectedProducts = [];
            $this->selectAll = false;
            session()->flash('success', 'Produits sélectionnés supprimés avec succès.');
        }
    }

    public function bulkActivate()
    {
        if (count($this->selectedProducts) > 0) {
            Product::whereIn('id', $this->selectedProducts)->update(['is_active' => true]);
            $this->selectedProducts = [];
            $this->selectAll = false;
            session()->flash('success', 'Produits sélectionnés activés avec succès.');
        }
    }

    public function bulkDeactivate()
    {
        if (count($this->selectedProducts) > 0) {
            Product::whereIn('id', $this->selectedProducts)->update(['is_active' => false]);
            $this->selectedProducts = [];
            $this->selectAll = false;
            session()->flash('success', 'Produits sélectionnés désactivés avec succès.');
        }
    }

    public function updatedSelectAll($value)
    {
        if ($value) {
            $this->selectedProducts = $this->products->pluck('id')->toArray();
        } else {
            $this->selectedProducts = [];
        }
    }

    public function getProductsProperty()
    {
        return Product::query()
            ->with(['category', 'images'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('sku', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->categoryFilter, function ($query) {
                $query->where('category_id', $this->categoryFilter);
            })
            ->when($this->statusFilter !== '', function ($query) {
                $query->where('is_active', $this->statusFilter);
            })
            ->when($this->stockFilter === 'in_stock', function ($query) {
                $query->where('quantity', '>', 0);
            })
            ->when($this->stockFilter === 'out_of_stock', function ($query) {
                $query->where('quantity', '<=', 0);
            })
            ->when($this->stockFilter === 'low_stock', function ($query) {
                $query->where('quantity', '>', 0)->where('quantity', '<=', 10);
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(15);
    }

    public function render()
    {
        $categories = Category::active()->orderBy('name')->get();

        return view('livewire.admin.products.index', [
            'products' => $this->products,
            'categories' => $categories,
        ])->layout('layouts.admin', ['title' => 'Produits']);
    }
}
