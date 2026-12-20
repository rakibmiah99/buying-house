<?php

namespace Database\Seeders;

use App\Models\Process;
use Illuminate\Database\Seeder;

class ProcessSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $processes = [
            [
                'icon' => 'bx bx-receipt',
                'title' => 'Buyer Requirement & Costing',
                'description' => 'We capture your tech pack, quantity, and target price, then prepare a detailed costing sheet before any factory is approached.',
            ],
            [
                'icon' => 'bx bx-search-alt',
                'title' => 'Sourcing & Supplier Selection',
                'description' => 'Factories are shortlisted based on capacity, certifications, and past performance, then matched against your order requirements.',
            ],
            [
                'icon' => 'bx bx-clipboard',
                'title' => 'Sample Development & Approval',
                'description' => 'Fit and pre-production samples are developed, reviewed internally, and submitted for your approval before bulk cutting begins.',
            ],
            [
                'icon' => 'bx bx-cog',
                'title' => 'Bulk Production & Monitoring',
                'description' => 'Production is tracked against the TNA calendar with regular in-line checks to catch issues before they affect the line.',
            ],
            [
                'icon' => 'bx bx-shield-quarter',
                'title' => 'Final Inspection & Compliance',
                'description' => 'A final random inspection against AQL 2.5 is carried out along with a compliance check before packing is approved.',
            ],
            [
                'icon' => 'bx bx-paper-plane',
                'title' => 'Shipping & Delivery',
                'description' => 'Shipment documents are prepared, cargo is booked, and the order is tracked through to final delivery at your destination port.',
            ],
        ];

        foreach ($processes as $position => $process) {
            Process::create([...$process, 'position' => $position + 1]);
        }
    }
}
