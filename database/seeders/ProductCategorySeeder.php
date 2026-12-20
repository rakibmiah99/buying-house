<?php

namespace Database\Seeders;

use App\Models\ProductCategory;
use Illuminate\Database\Seeder;

class ProductCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Woven Garments',
            'Knitwear',
            'Denim',
            'Home Textile',
            'Footwear',
            'Bags & Accessories',
        ];

        foreach ($categories as $position => $name) {
            ProductCategory::create([
                'name' => $name,
                'position' => $position + 1,
            ]);
        }
    }
}
