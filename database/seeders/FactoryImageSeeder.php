<?php

namespace Database\Seeders;

use App\Models\FactoryImage;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;

class FactoryImageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $images = [
            'Cutting Section',
            'Sewing Floor',
            'Finishing & Packing',
            'Fabric Inspection',
            'Printing Unit',
            'Warehouse',
        ];

        foreach ($images as $position => $name) {
            FactoryImage::create([
                'name' => $name,
                'image' => UploadedFile::fake()->image(str()->slug($name).'.jpg', 1200, 800)->store('factory-images', 'public'),
                'position' => $position + 1,
            ]);
        }
    }
}
