<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                'icon' => 'bx bx-search-alt',
                'title' => 'Sourcing & Procurement',
                'description' => 'We identify and vet the right factories for your product mix, negotiate pricing, and manage procurement of fabrics, trims, and accessories on your behalf.',
            ],
            [
                'icon' => 'bx bx-shield-quarter',
                'title' => 'Quality Inspection',
                'description' => 'In-line, mid-line, and final random inspections carried out by our QC team to ensure every shipment meets your AQL standards before it leaves the factory.',
            ],
            [
                'icon' => 'bx bx-certification',
                'title' => 'Compliance Audit',
                'description' => 'Social and technical compliance audits covering labor standards, safety, and factory capability, aligned with BSCI, WRAP, and buyer-specific codes of conduct.',
            ],
            [
                'icon' => 'bx bx-clipboard',
                'title' => 'Sample Development',
                'description' => 'Fit, pre-production, and salesman samples developed and approved in coordination with your design team, with fast turnaround ahead of bulk production.',
            ],
            [
                'icon' => 'bx bx-task',
                'title' => 'Merchandising',
                'description' => 'Dedicated merchandisers track every order from costing to shipment, keeping you updated on production status, TNA, and any risks to delivery dates.',
            ],
            [
                'icon' => 'bx bx-paper-plane',
                'title' => 'Logistics & Shipping',
                'description' => 'End-to-end shipment coordination including documentation, freight forwarding, and customs clearance for both sea and air cargo.',
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
