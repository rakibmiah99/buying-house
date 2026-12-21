<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class ProductSeeder extends Seeder
{
    /**
     * Maps each product category to the generated textile swatch that represents it.
     *
     * @var array<string, string>
     */
    private array $categoryImages = [
        'Woven Garments' => 'woven-apparel',
        'Knitwear' => 'knit',
        'Denim' => 'denim',
        'Home Textile' => 'home-textile',
        'Footwear' => 'footwear-leather',
        'Bags & Accessories' => 'bags-accessories',
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $productsByCategory = [
            'Woven Garments' => [
                [
                    'name' => 'Men\'s Formal Cotton Shirt',
                    'description' => '<p>100% cotton formal shirt with a tailored fit, available in multiple colorways. Suitable for corporate and retail private-label orders.</p>',
                ],
                [
                    'name' => 'Cargo Chino Trousers',
                    'description' => '<p>Mid-weight twill cargo trousers with reinforced stitching, offered in standard and plus-size ranges.</p>',
                ],
            ],
            'Knitwear' => [
                [
                    'name' => 'Classic Pique Polo Shirt',
                    'description' => '<p>Breathable pique knit polo shirt, pre-shrunk and available in a wide range of GSM options for retail and corporate wear.</p>',
                ],
                [
                    'name' => 'Crewneck Fleece Sweatshirt',
                    'description' => '<p>Brushed fleece sweatshirt with ribbed cuffs and hem, suitable for winter retail collections and private label branding.</p>',
                ],
            ],
            'Denim' => [
                [
                    'name' => 'Slim Fit Stretch Jeans',
                    'description' => '<p>Stretch denim jeans with a slim fit silhouette, available in multiple washes including stone, raw, and acid wash.</p>',
                ],
                [
                    'name' => 'Classic Denim Jacket',
                    'description' => '<p>Mid-weight denim jacket with button-front closure and chest pockets, finished with custom washing on request.</p>',
                ],
            ],
            'Home Textile' => [
                [
                    'name' => 'Cotton Bedsheet Set',
                    'description' => '<p>200 thread count cotton bedsheet set including pillow covers, OEKO-TEX certified and available in custom prints.</p>',
                ],
                [
                    'name' => 'Terry Cotton Bath Towel',
                    'description' => '<p>Soft, highly absorbent 100% terry cotton towel available in multiple GSM weights and custom jacquard borders.</p>',
                ],
            ],
            'Footwear' => [
                [
                    'name' => 'Canvas Casual Sneaker',
                    'description' => '<p>Lightweight canvas sneaker with rubber outsole, suitable for casual retail footwear lines.</p>',
                ],
                [
                    'name' => 'Leather Safety Boot',
                    'description' => '<p>Genuine leather safety boot with steel toe cap, designed for industrial and workwear orders.</p>',
                ],
            ],
            'Bags & Accessories' => [
                [
                    'name' => 'Canvas Tote Bag',
                    'description' => '<p>Heavy-duty canvas tote bag with reinforced handles, ideal for promotional and retail branding.</p>',
                ],
                [
                    'name' => 'Laptop Backpack',
                    'description' => '<p>Water-resistant polyester backpack with a padded laptop compartment, available in custom colors and branding.</p>',
                ],
            ],
        ];

        foreach ($productsByCategory as $categoryName => $products) {
            $category = ProductCategory::where('name', $categoryName)->first();

            if (! $category) {
                continue;
            }

            $fabricKey = $this->categoryImages[$categoryName] ?? 'woven-apparel';

            foreach ($products as $productData) {
                $product = Product::create([
                    'product_category_id' => $category->id,
                    'name' => $productData['name'],
                    'description' => $productData['description'],
                ]);

                foreach ([1 => $fabricKey, 2 => $fabricKey.'-detail'] as $index => $sourceName) {
                    $sourcePath = public_path("site/images/products/{$sourceName}.jpg");

                    if (! is_file($sourcePath)) {
                        continue;
                    }

                    $destination = 'products/'.str()->slug($productData['name']).'-'.$index.'.jpg';
                    Storage::disk('public')->put($destination, file_get_contents($sourcePath));

                    $product->images()->create([
                        'image' => $destination,
                        'is_thumbnail' => $index === 1,
                    ]);
                }
            }
        }
    }
}
