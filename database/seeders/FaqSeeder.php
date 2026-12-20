<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faqs = [
            [
                'question' => 'What is your minimum order quantity (MOQ)?',
                'answer' => '<p>Our typical MOQ starts at <strong>500 pieces per style/color</strong>, though this can vary depending on the product category and factory. Contact our merchandising team for an exact quote on your order.</p>',
            ],
            [
                'question' => 'Which countries do you currently export to?',
                'answer' => '<p>We regularly ship to buyers across <strong>Europe, North America, and the Middle East</strong>, with established freight-forwarding partners handling both sea and air cargo.</p>',
            ],
            [
                'question' => 'Can you source fabric and trims on our behalf?',
                'answer' => '<p>Yes. We manage end-to-end <strong>fabric and trim sourcing</strong>, including lab testing, so you only need to approve the final submission before bulk booking.</p>',
            ],
            [
                'question' => 'How do you handle quality control?',
                'answer' => '<p>Every order goes through <strong>in-line, mid-line, and final random inspection</strong> against AQL 2.5 standards, with detailed reports shared before shipment.</p>',
            ],
            [
                'question' => 'What is your typical production lead time?',
                'answer' => '<p>Lead time generally ranges from <strong>45 to 75 days</strong> from sample approval, depending on order quantity, fabric availability, and factory booking.</p>',
            ],
            [
                'question' => 'Do you support private label and custom branding?',
                'answer' => '<p>Absolutely. We support <strong>private label packaging, woven labels, and custom hangtags</strong> tailored to your brand guidelines.</p>',
            ],
        ];

        foreach ($faqs as $position => $faq) {
            Faq::create([...$faq, 'position' => $position + 1]);
        }
    }
}
