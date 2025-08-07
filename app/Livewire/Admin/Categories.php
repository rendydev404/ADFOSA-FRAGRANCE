<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Rule;
use Illuminate\Support\Facades\Storage;
use App\Services\ImageService;
use App\Services\CacheService;
use App\Rules\ValidImage;

class Categories extends Component
{
    use WithPagination;
    use WithFileUploads;

    public $showModal = false;
    public $editMode = false;
    public $categoryId;

    #[Rule('required|string|max:255')]
    public $name = '';

    #[Rule('required|string|max:1000')]
    public $description = '';

    #[Rule('nullable')]
    #[Rule(ValidImage::class)]
    public $image;

    #[Rule('boolean')]
    public $is_active = true;

    public function create()
    {
        $this->reset(['name', 'description', 'image', 'is_active', 'categoryId']);
        $this->editMode = false;
        $this->showModal = true;
    }

    public function edit(Category $category)
    {
        $this->categoryId = $category->id;
        $this->name = $category->name;
        $this->description = $category->description;
        $this->is_active = $category->is_active;
        $this->editMode = true;
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate();

        try {
            if ($this->editMode) {
                $category = Category::findOrFail($this->categoryId);
            } else {
                $category = new Category();
            }

            $category->name = $this->name;
            $category->description = $this->description;
            $category->is_active = $this->is_active;

            if ($this->image) {
                if ($category->image) {
                    Storage::delete($category->image);
                }
                $imageService = new ImageService();
                $category->image = $imageService->optimize($this->image, 'categories', [300, 600]);
            }

            $category->save();

            $cacheService = new CacheService();
            $cacheService->clearCategoryCache($category);

            $this->dispatch('success', $this->editMode ? 'Category updated successfully.' : 'Category created successfully.');
            $this->showModal = false;
        } catch (\Exception $e) {
            $this->dispatch('error', 'Failed to save category: ' . $e->getMessage());
        }
    }

    public function delete(Category $category)
    {
        try {
            if ($category->products()->exists()) {
                throw new \Exception('Cannot delete category with associated products.');
            }

            if ($category->image) {
                Storage::delete($category->image);
            }

            $category->delete();
            $this->dispatch('success', 'Category deleted successfully.');
        } catch (\Exception $e) {
            $this->dispatch('error', 'Failed to delete category: ' . $e->getMessage());
        }
    }

    #[Layout('layouts.admin')]
    public function render()
    {
        return view('livewire.admin.categories', [
            'categories' => Category::withCount('products')
                ->latest()
                ->paginate(10)
        ]);
    }
}