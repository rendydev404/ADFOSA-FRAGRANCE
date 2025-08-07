<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Men\'s Fragrances',
                'description' => 'Koleksi parfum pria terbaik dengan aroma maskulin dan elegan',
                'image' => 'categories/mens-fragrances.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'Women\'s Fragrances',
                'description' => 'Parfum wanita dengan aroma feminin dan mewah',
                'image' => 'categories/womens-fragrances.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'Unisex Fragrances',
                'description' => 'Parfum unisex yang cocok untuk pria dan wanita',
                'image' => 'categories/unisex-fragrances.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'Luxury Fragrances',
                'description' => 'Parfum mewah dari brand ternama dunia',
                'image' => 'categories/luxury-fragrances.jpg',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
