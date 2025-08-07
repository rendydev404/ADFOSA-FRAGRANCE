<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use App\Models\Product;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Rule;
use Illuminate\Support\Facades\Storage;
use App\Services\ImageService;
use App\Services\CacheService;
use App\Rules\ValidPrice;
use App\Rules\ValidStock;

class Products extends Component
{
    use WithPagination;
    use WithFileUploads;

    public $showModal = false;
    public $editMode = false;
    public $productId;

    #[Rule('required|string|max:255')]
    public $name = '';

    #[Rule('required|string|max:1000')]
    public $description = '';

    #[Rule(['required', new ValidPrice])]
    public $price = 0;

    #[Rule(['required', new ValidStock])]
    public $stock = 0;

    #[Rule('required|string|in:male,female,unisex')]
    public $gender = 'unisex';

    #[Rule('nullable|string|max:255')]
    public $size = '';

    #[Rule('nullable|string|max:1000')]
    public $ingredients = '';

    #[Rule('required|exists:categories,id')]
    public $category_id;

    #[Rule('boolean')]
    public $is_featured = false;

    #[Rule('boolean')]
    public $is_active = true;

    public $images = [];

    #[Rule('nullable|array')]
    public $new_images = [];

    public function create()
    {
        $this->resetValidation();
        $this->reset(['name', 'description', 'price', 'stock', 'category_id', 'gender', 'images', 'productId']);
        $this->editMode = false;
        $this->showModal = true;
    }

    public function edit(Product $product)
    {
        $this->productId = $product->id;
        $this->name = $product->name;
        $this->description = $product->description;
        $this->price = $product->price;
        $this->stock = $product->stock;
        $this->gender = $product->gender;
        $this->size = $product->size;
        $this->ingredients = $product->ingredients;
        $this->category_id = $product->category_id;
        $this->is_featured = $product->is_featured;
        $this->is_active = $product->is_active;
        $this->images = $product->images ?? [];
        $this->editMode = true;
        $this->showModal = true;
        $this->dispatch('$refresh');
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->reset([
            'name', 'description', 'price', 'stock', 'gender',
            'size', 'ingredients', 'category_id', 'is_featured',
            'is_active', 'images', 'new_images', 'productId'
        ]);
        $this->editMode = false;
    }

    public function removeImage($index)
    {
        if (isset($this->images[$index])) {
            Storage::delete($this->images[$index]);
            unset($this->images[$index]);
            $this->images = array_values($this->images);
        }
    }

    public function save()
    {
        try {
            $this->validate();

            if ($this->editMode) {
                $product = Product::findOrFail($this->productId);
            } else {
                $product = new Product();
            }

            $product->fill([
                'name' => $this->name,
                'description' => $this->description,
                'price' => $this->price,
                'stock' => $this->stock,
                'category_id' => $this->category_id,
                'gender' => $this->gender,
                'size' => $this->size,
                'ingredients' => $this->ingredients,
                'is_featured' => $this->is_featured,
                'is_active' => $this->is_active,
            ]);

            // Handle image uploads
            $existingImages = is_array($this->images) ? $this->images : [];
            if (!empty($this->new_images)) {
                $newImages = [];
                $imageService = new ImageService();
                
                foreach ($this->new_images as $image) {
                    if (!$image->isValid() || 
                        !in_array($image->getMimeType(), ['image/jpeg', 'image/png', 'image/webp']) || 
                        $image->getSize() > 2048 * 1024) {
                        throw new \Exception('Invalid image format or size. Please use JPEG, PNG, or WebP format under 2MB.');
                    }
                    
                    $optimizedPath = $imageService->optimize($image, 'products', [300, 600]);
                    $newImages[] = $optimizedPath;
                }
                
                $product->images = array_merge($existingImages, $newImages);
            } else {
                $product->images = $existingImages;
            }

            $product->save();

            $cacheService = new CacheService();
            $cacheService->clearProductCache($product);

            $this->dispatch('success', $this->editMode ? 'Product updated successfully.' : 'Product created successfully.');
            $this->showModal = false;
            $this->reset(['new_images']);
            $this->dispatch('product-saved');
        } catch (\Exception $e) {
            $this->dispatch('error', 'Failed to save product: ' . $e->getMessage());
        }
    }

    public function delete(Product $product)
    {
        try {
            if ($product->orderItems()->exists()) {
                throw new \Exception('Cannot delete product with associated orders.');
            }

            if ($product->images) {
                foreach ($product->images ?? [] as $image) {
                    Storage::delete($image);
                }
            }

            $product->delete();
            $this->dispatch('success', 'Product deleted successfully.');
        } catch (\Exception $e) {
            $this->dispatch('error', 'Failed to delete product: ' . $e->getMessage());
        }
    }

    #[Layout('layouts.admin')]
    public function render()
    {
        return view('livewire.admin.products', [
            'products' => Product::with('category')
                ->latest()
                ->paginate(10),
            'categories' => Category::where('is_active', true)->get()
        ]);
    }
}
