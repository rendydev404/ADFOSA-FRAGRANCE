<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'gender',
        'sku',
        'images',
        'ingredients',
        'size',
        'is_featured',
        'is_active'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'images' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Generate slug and SKU
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($product) {
            $product->slug = \Str::slug($product->name);
            $product->sku = 'PRD-' . strtoupper(\Str::random(8));
        });
    }

    // Scope for featured products
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    // Scope for active products
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Scope for filtering by gender
    public function scopeByGender($query, $gender)
    {
        return $query->where('gender', $gender);
    }

    // Scope for filtering by price range
    public function scopeByPriceRange($query, $min, $max)
    {
        return $query->whereBetween('price', [$min, $max]);
    }

    // Scope for filtering by category
    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    // Check if product is in stock
    public function isInStock()
    {
        return $this->stock > 0;
    }

    // Decrease stock
    public function decreaseStock($quantity)
    {
        if ($this->stock >= $quantity) {
            $this->decrement('stock', $quantity);
            return true;
        }
        return false;
    }

    // Increase stock
    public function increaseStock($quantity)
    {
        $this->increment('stock', $quantity);
    }
}
