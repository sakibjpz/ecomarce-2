<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $gamingLaptopCategory = Category::where('slug', 'gaming-laptops')->first();
        $asusBrand = Brand::where('slug', 'asus')->first();

        Product::create([
            'category_id' => $gamingLaptopCategory->id,
            'brand_id' => $asusBrand->id,
            'name' => 'Asus ROG Gaming Laptop',
            'slug' => 'asus-rog-gaming-laptop',
            'sku' => 'ASUS-ROG-001',
            'short_description' => 'High-performance gaming laptop',
            'description' => 'This Asus ROG laptop is perfect for gaming and heavy tasks.',
            'price' => 2500,
            'sale_price' => 2200,
            'stock' => 10,
            'is_active' => true,
            'is_featured' => true,
        ]);
    }
}
