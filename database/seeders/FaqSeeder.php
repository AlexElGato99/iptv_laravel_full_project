<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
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
                'question' => 'What is IPTV?',
                'answer' => 'IPTV (Internet Protocol Television) is a system where television services are delivered using the Internet protocol suite over a network such as the internet, instead of traditional terrestrial, satellite, or cable formats. With IPTV, you can stream live TV channels and on-demand content directly to your devices.',
                'order' => 1,
                'status' => true,
            ],
            [
                'question' => 'What devices are supported?',
                'answer' => 'Our IPTV service works on virtually any device with an internet connection: Smart TVs (Samsung, LG, Android TV, etc.), Android devices (phones and tablets), iOS devices (iPhone and iPad), Amazon Fire Stick / Fire TV, MAG boxes, Computers (Windows, Mac, Linux), and Enigma2 devices.',
                'order' => 2,
                'status' => true,
            ],
            [
                'question' => 'How many devices can I use simultaneously?',
                'answer' => 'The number of simultaneous connections depends on your subscription plan. Most plans allow 1-3 devices to stream at the same time. Check our pricing page for specific details about each plan.',
                'order' => 3,
                'status' => true,
            ],
            [
                'question' => 'What internet speed do I need?',
                'answer' => 'For optimal streaming quality, we recommend: SD Quality: 3-5 Mbps, HD Quality: 5-10 Mbps, Full HD: 10-15 Mbps, 4K Quality: 25+ Mbps.',
                'order' => 4,
                'status' => true,
            ],
            [
                'question' => 'Do you offer a free trial?',
                'answer' => 'Yes! Some of our subscription plans include a free trial period. You can test our service and explore all features before committing to a paid subscription. Check our pricing page for plans with trial periods.',
                'order' => 5,
                'status' => true,
            ],
            [
                'question' => 'How do I cancel my subscription?',
                'answer' => 'You can cancel your subscription at any time from your account settings. Go to the Billing section and click on "Cancel Subscription". Your service will remain active until the end of your current billing period.',
                'order' => 6,
                'status' => true,
            ],
            [
                'question' => 'What payment methods do you accept?',
                'answer' => 'We accept various payment methods including credit/debit cards (Visa, MasterCard, American Express), PayPal, and other secure payment options. All transactions are processed securely through encrypted payment gateways.',
                'order' => 7,
                'status' => true,
            ],
            [
                'question' => 'Is there a setup fee?',
                'answer' => 'No, there are no setup fees or hidden charges. You only pay the subscription price shown on our pricing page. The setup is simple and can be done in minutes following our tutorial guide.',
                'order' => 8,
                'status' => true,
            ],
            [
                'question' => 'What if I experience buffering or quality issues?',
                'answer' => 'If you experience streaming issues, try these steps: Check your internet connection speed, Restart your device and IPTV player, Try a different server if your app supports it, Clear your app cache, Contact our support team if issues persist.',
                'order' => 9,
                'status' => true,
            ],
            [
                'question' => 'How can I contact customer support?',
                'answer' => 'Our support team is available 24/7 to assist you. You can reach us through: Contact form on our website, Email support, Live chat (for subscribers).',
                'order' => 10,
                'status' => true,
            ],
        ];

        foreach ($faqs as $faq) {
            \App\Models\Faq::create($faq);
        }

        // Update home settings with default FAQ heading
        $homeSettings = \App\Models\HomeSettings::first();
        if ($homeSettings) {
            $homeSettings->faq_section_heading = 'Frequently Asked Questions';
            $homeSettings->save();
        }
    }
}
