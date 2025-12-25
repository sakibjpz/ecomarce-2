<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // Example main categories
        $categories = [
            ['name' => 'Laptops', 'slug' => 'laptops', 'order' => 1],
            ['name' => 'Desktops', 'slug' => 'desktops', 'order' => 2],
            ['name' => 'Accessories', 'slug' => 'accessories', 'order' => 3],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        // Example subcategories
        $laptops = Category::where('slug', 'laptops')->first();
        Category::create([
            'name' => 'Gaming Laptops',
            'slug' => 'gaming-laptops',
            'parent_id' => $laptops->id,
            'order' => 1,
        ]);
        Category::create([
            'name' => 'Business Laptops',
            'slug' => 'business-laptops',
            'parent_id' => $laptops->id,
            'order' => 2,
        ]);
    }
}
