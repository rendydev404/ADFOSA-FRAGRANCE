<?php

namespace App\Livewire\Admin;

use App\Models\Banner;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use App\Services\ImageService;
use App\Services\CacheService;
use App\Rules\ValidImage;

class Banners extends Component
{
    use WithPagination;
    use WithFileUploads;

    public $showModal = false;
    public $editMode = false;
    public $bannerId;

    #[Rule('required|string|max:255')]
    public $title = '';

    #[Rule('nullable|string|max:1000')]
    public $description = '';

    #[Rule('nullable|string|max:255')]
    public $url = '';

    #[Rule('required|integer|min:0')]
    public $position = 0;

    #[Rule('boolean')]
    public $is_active = true;

    #[Rule('nullable|date')]
    public $start_date;

    #[Rule('nullable|date')]
    public $end_date;

    #[Rule('nullable')]
    #[Rule(new ValidImage())]
    public $image;

    protected function rules()
    {
        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'url' => 'nullable|string|max:255',
            'position' => 'required|integer|min:0',
            'is_active' => 'boolean',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
        ];

        // Image is required only for new banners
        if (!$this->editMode) {
            $rules['image'] = ['required', 'image', 'max:2048', new ValidImage()];
        } else {
            $rules['image'] = ['nullable', 'image', 'max:2048', new ValidImage()];
        }

        return $rules;
    }

    public function mount()
    {
        try {
            // Check if user is authenticated and is admin
            if (!auth()->check()) {
                abort(403, 'Please login first.');
            }

            if (!auth()->user()->is_admin) {
                abort(403, 'Access denied. Admin privileges required.');
            }

            Log::info('Banners component mounted successfully for user: ' . auth()->id());
        } catch (\Exception $e) {
            Log::error('Error in mount method: ' . $e->getMessage());
            abort(500, 'Failed to initialize component.');
        }
    }

    public function create()
    {
        try {
            $this->reset([
                'title', 'description', 'url', 'position',
                'is_active', 'start_date', 'end_date', 'image',
                'bannerId'
            ]);
            $this->editMode = false;
            $this->showModal = true;
            $this->resetErrorBag();
        } catch (\Exception $e) {
            Log::error('Error in create method: ' . $e->getMessage());
            $this->dispatch('error', 'Failed to create banner form: ' . $e->getMessage());
        }
    }

    public function edit(Banner $banner)
    {
        try {
            $this->bannerId = $banner->id;
            $this->title = $banner->title;
            $this->description = $banner->description;
            $this->url = $banner->url;
            $this->position = $banner->position;
            $this->is_active = $banner->is_active;
            $this->start_date = $banner->start_date;
            $this->end_date = $banner->end_date;
            $this->editMode = true;
            $this->showModal = true;
            $this->resetErrorBag();
        } catch (\Exception $e) {
            Log::error('Error in edit method: ' . $e->getMessage());
            $this->dispatch('error', 'Failed to edit banner: ' . $e->getMessage());
        }
    }

    public function closeModal()
    {
        try {
            $this->showModal = false;
            $this->reset([
                'title', 'description', 'url', 'position',
                'is_active', 'start_date', 'end_date', 'image',
                'bannerId'
            ]);
            $this->editMode = false;
            $this->resetErrorBag();
        } catch (\Exception $e) {
            Log::error('Error in closeModal method: ' . $e->getMessage());
        }
    }

    public function save()
    {
        try {
            Log::info('Starting banner save process');
            
            // Validate first
            $this->validate($this->rules());
            Log::info('Validation passed');

            // Check if we have required data
            if (empty($this->title)) {
                throw new \Exception('Title is required.');
            }

            if (!$this->editMode && !$this->image) {
                throw new \Exception('Image is required for new banners.');
            }

            if ($this->editMode) {
                $banner = Banner::findOrFail($this->bannerId);
                Log::info('Editing existing banner: ' . $banner->id);
            } else {
                $banner = new Banner();
                Log::info('Creating new banner');
            }

            $banner->title = $this->title;
            $banner->description = $this->description ?? '';
            $banner->url = $this->url ?? '';
            $banner->position = (int) ($this->position ?? 0);
            $banner->is_active = (bool) ($this->is_active ?? true);
            
            // Handle date formatting properly
            if (!empty($this->start_date)) {
                try {
                    $banner->start_date = \Carbon\Carbon::parse($this->start_date);
                    Log::info('Start date parsed: ' . $banner->start_date);
                } catch (\Exception $e) {
                    throw new \Exception('Invalid start date format.');
                }
            } else {
                $banner->start_date = null;
            }

            if (!empty($this->end_date)) {
                try {
                    $banner->end_date = \Carbon\Carbon::parse($this->end_date);
                    Log::info('End date parsed: ' . $banner->end_date);
                } catch (\Exception $e) {
                    throw new \Exception('Invalid end date format.');
                }
            } else {
                $banner->end_date = null;
            }

            // Handle image upload
            if ($this->image) {
                try {
                    Log::info('Processing image upload');
                    if ($banner->image && Storage::exists('public/' . $banner->image)) {
                        Storage::delete('public/' . $banner->image);
                        Log::info('Deleted old image: ' . $banner->image);
                    }
                    $imageService = new ImageService();
                    $banner->image = $imageService->optimize($this->image, 'banners', [300, 600, 1200]);
                    Log::info('Image optimized and saved: ' . $banner->image);
                } catch (\Exception $e) {
                    Log::error('Image processing error: ' . $e->getMessage());
                    throw new \Exception('Failed to process image: ' . $e->getMessage());
                }
            }

            $banner->save();
            Log::info('Banner saved successfully: ' . $banner->id);

            // Clear banner cache
            try {
                $cacheService = new CacheService();
                $cacheService->clearBannerCache();
                Log::info('Banner cache cleared');
            } catch (\Exception $e) {
                // Log cache error but don't fail the save
                Log::warning('Failed to clear banner cache: ' . $e->getMessage());
            }

            $this->dispatch('success', $this->editMode ? 'Banner updated successfully.' : 'Banner created successfully.');
            $this->showModal = false;
            Log::info('Banner save process completed successfully');
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation error: ' . json_encode($e->errors()));
            $this->dispatch('error', 'Validation failed: ' . implode(', ', $e->errors()));
        } catch (\Exception $e) {
            Log::error('Save error: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            $this->dispatch('error', 'Failed to save banner: ' . $e->getMessage());
        }
    }

    public function delete(Banner $banner)
    {
        try {
            Log::info('Deleting banner: ' . $banner->id);
            
            if ($banner->image) {
                Storage::delete($banner->image);
                Log::info('Deleted banner image: ' . $banner->image);
            }

            $banner->delete();
            Log::info('Banner deleted successfully');

            // Clear banner cache
            try {
                $cacheService = new CacheService();
                $cacheService->clearBannerCache();
                Log::info('Banner cache cleared after delete');
            } catch (\Exception $e) {
                Log::warning('Failed to clear banner cache after delete: ' . $e->getMessage());
            }

            $this->dispatch('success', 'Banner deleted successfully.');
        } catch (\Exception $e) {
            Log::error('Delete error: ' . $e->getMessage());
            $this->dispatch('error', 'Failed to delete banner: ' . $e->getMessage());
        }
    }

    #[Layout('layouts.admin')]
    public function render()
    {
        try {
            Log::info('Rendering banners page');
            
            // Check authentication again
            if (!auth()->check()) {
                Log::error('User not authenticated in render method');
                abort(403, 'Please login first.');
            }

            if (!auth()->user()->is_admin) {
                Log::error('User not admin in render method: ' . auth()->id());
                abort(403, 'Access denied. Admin privileges required.');
            }

            // Try to get banners with fallback
            try {
                $cacheService = new CacheService();
                $banners = $cacheService->getPaginatedBanners(10);
                Log::info('Banners loaded from cache');
            } catch (\Exception $e) {
                Log::error('Cache error, falling back to direct query: ' . $e->getMessage());
                // Fallback to direct query if cache fails
                $banners = Banner::orderBy('position')->paginate(10);
            }
            
            Log::info('Banners page rendered successfully');
            return view('livewire.admin.banners', [
                'banners' => $banners
            ]);
        } catch (\Exception $e) {
            Log::error('Error in render method: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            
            // Return error view instead of throwing exception
            return view('livewire.admin.banners', [
                'banners' => collect([]),
                'error' => 'Failed to load banners. Please try again.'
            ]);
        }
    }
}