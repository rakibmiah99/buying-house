<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = [
            [
                'name' => 'Padma Apparels Buying House Ltd.',
                'description' => 'A Dhaka-based buying house connecting global brands with compliant, quality-focused garment factories across Bangladesh.',
                'about' => 'Padma Apparels Buying House Ltd. has worked with international retailers for over a decade, managing sourcing, quality assurance, and logistics for woven and knit apparel. Our team of merchandisers and QC inspectors ensures every order is delivered on time and to specification.',
                'address' => 'House 24, Road 7, Gulshan 1, Dhaka 1212, Bangladesh',
                'contact' => '+880 1711-234567',
                'email' => 'info@padmaapparels.com',
                'product_and_services' => [
                    'Woven Garments Sourcing',
                    'Knitwear Sourcing',
                    'Quality Assurance & Inspection',
                    'Compliance Audit',
                    'Sample Development',
                    'Logistics & Shipping',
                ],
            ],
            [
                'name' => 'Meghna Textile Sourcing Co.',
                'description' => 'Specialized buying house for home textile and denim products, serving European and North American retail brands.',
                'about' => 'Meghna Textile Sourcing Co. partners with certified mills and factories to deliver home textile and denim products that meet strict retail quality and sustainability requirements. We provide full transparency from fabric sourcing through final shipment.',
                'address' => 'Plot 15, Section 7, Mirpur Industrial Area, Dhaka 1216, Bangladesh',
                'contact' => '+880 1819-876543',
                'email' => 'contact@meghnatextile.com',
                'product_and_services' => [
                    'Home Textile Sourcing',
                    'Denim & Washing Development',
                    'Fabric & Trim Sourcing',
                    'Social Compliance Audit',
                ],
            ],
        ];

        foreach ($companies as $company) {
            $company['banner'] = UploadedFile::fake()
                ->image(str()->slug($company['name']).'-banner.jpg', 1600, 500)
                ->store('companies', 'public');

            Company::create($company);
        }
    }
}
