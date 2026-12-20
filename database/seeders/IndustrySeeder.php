<?php

namespace Database\Seeders;

use App\Models\Industry;
use Illuminate\Database\Seeder;

class IndustrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $industries = [
            [
                'icon' => 'bx bx-layer',
                'title' => 'Woven & Knit Apparel',
                'description' => 'Shirts, trousers, polos, and t-shirts sourced from vetted woven and knit manufacturing units across Bangladesh.',
            ],
            [
                'icon' => 'bx bx-cut',
                'title' => 'Denim & Casual Wear',
                'description' => 'Washed and raw denim, jeans, jackets, and casual bottoms produced with modern washing and finishing facilities.',
            ],
            [
                'icon' => 'bx bx-bed',
                'title' => 'Home Textile & Bedding',
                'description' => 'Bed linen, towels, curtains, and cushion covers manufactured to international textile and safety standards.',
            ],
            [
                'icon' => 'bx bx-shopping-bag',
                'title' => 'Footwear & Leather Goods',
                'description' => 'Casual and safety footwear, along with leather bags and belts, sourced from certified tanneries and footwear units.',
            ],
            [
                'icon' => 'bx bx-mask',
                'title' => 'Personal Protective Equipment',
                'description' => 'Medical gowns, face masks, and industrial safety wear produced under strict hygiene and quality controls.',
            ],
            [
                'icon' => 'bx bx-box',
                'title' => 'Bags & Accessories',
                'description' => 'Tote bags, backpacks, and fashion accessories manufactured to meet retail and promotional order requirements.',
            ],
        ];

        foreach ($industries as $industry) {
            Industry::create($industry);
        }
    }
}
