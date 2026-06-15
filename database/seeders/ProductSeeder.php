<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure we always have at least one category for the FK relationship.
        $category = Category::query()->first();
        if (! $category) {
            $category = Category::query()->create([
                'name' => 'Demo Category',
                'description' => 'Seeder category',
                'is_active' => true,
            ]);
        }


        Product::query()->updateOrCreate(
            [
                'category_id' => $category->id,
                'name' => 'Demo Product',
            ],
            [
                'image' => null,
                'price' => 19.99,
                'stock' => 25,
                'is_active' => true,
            ]
        );
    }
}

