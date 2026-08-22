<?php

namespace App\Livewire\Admin\Categories;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class Index extends Component
{
    use WithFileUploads;

    public $showModal = false;
    public $editingId = null;
    public $name = '';
    public $slug = '';
    public $description = '';
    public $is_active = true;
    public $image = null;
    public $existingImage = null;

    protected $rules = [
        'name' => 'required|string|max:255',
        'slug' => 'required|string|max:255',
        'description' => 'nullable|string|max:500',
        'is_active' => 'boolean',
        'image' => 'nullable|image|max:2048',
    ];

    public function updatedName($value)
    {
        if (!$this->editingId) {
            $this->slug = Str::slug($value);
        }
    }

    public function openCreate()
    {
        $this->reset(['editingId', 'name', 'slug', 'description', 'is_active', 'image', 'existingImage']);
        $this->is_active = true;
        $this->showModal = true;
    }

    public function openEdit($id)
    {
        $category = Category::findOrFail($id);
        $this->editingId = $category->id;
        $this->name = $category->name;
        $this->slug = $category->slug;
        $this->description = $category->description;
        $this->is_active = $category->is_active;
        $this->existingImage = $category->image;
        $this->image = null;
        $this->showModal = true;
    }

    public function removeImage()
    {
        if ($this->editingId && $this->existingImage) {
            Storage::disk('public')->delete($this->existingImage);
            Category::findOrFail($this->editingId)->update(['image' => null]);
            $this->existingImage = null;
        }
        $this->image = null;
    }

    public function save()
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'is_active' => $this->is_active,
        ];

        // Handle image upload
        if ($this->image) {
            // Delete old image if editing
            if ($this->editingId && $this->existingImage) {
                Storage::disk('public')->delete($this->existingImage);
            }
            $data['image'] = $this->image->store('categories', 'public');
        }

        if ($this->editingId) {
            $category = Category::findOrFail($this->editingId);
            $category->update($data);
        } else {
            Category::create($data);
        }

        $this->showModal = false;
        $this->reset(['editingId', 'name', 'slug', 'description', 'image', 'existingImage']);
    }

    public function toggleActive($id)
    {
        $category = Category::findOrFail($id);
        $category->update(['is_active' => !$category->is_active]);
    }

    public function delete($id)
    {
        $category = Category::findOrFail($id);
        if ($category->products()->count() > 0) {
            session()->flash('error', 'Impossible de supprimer: cette catégorie contient des produits.');
            return;
        }

        // Delete image
        if ($category->image) {
            Storage::disk('public')->delete($category->image);
        }

        $category->delete();
    }

    public function render()
    {
        $categories = Category::withCount('products')->orderBy('name')->get();

        return view('livewire.admin.categories.index', [
            'categories' => $categories,
        ])->layout('layouts.admin', ['title' => 'Catégories']);
    }
}
