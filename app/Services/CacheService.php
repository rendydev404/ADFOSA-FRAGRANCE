<?php

namespace App\Services;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;

class CacheService
{
    const CACHE_TTL = 3600; // 1 hour

    public function getActiveBanners()
    {
        return Banner::active()->ordered()->get();
    }

    public function getActiveCategories()
    {
        return Category::where('is_active', true)->get();
    }

    public function getFeaturedProducts()
    {
        return Product::active()->featured()->with('category')->take(8)->get();
    }

    public function getProductsByCategory($categoryId)
    {
        return Product::active()->where('category_id', $categoryId)->get();
    }

    public function getPaginatedBanners($perPage = 10)
    {
        return Banner::orderBy('position')->paginate($perPage);
    }
}