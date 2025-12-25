<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Brand;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            ['name' => 'HP', 'slug' => 'hp', 'order' => 1],
            ['name' => 'Asus', 'slug' => 'asus', 'order' => 2],
            ['name' => 'Lenovo', 'slug' => 'lenovo', 'order' => 3],
        ];

        foreach ($brands as $brand) {
            Brand::create($brand);
        }
    }
}
