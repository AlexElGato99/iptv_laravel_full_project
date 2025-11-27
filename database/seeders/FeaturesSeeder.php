<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FeaturesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $features = [
            [
                'title' => 'Live Streaming Quality',
                'description' => 'Crystal clear HD streaming',
                'icon_path' => 'static/img/icons/001-live.svg',
                'order' => 1,
                'status' => 'active',
            ],
            [
                'title' => 'Instant Activation',
                'description' => 'Start watching immediately',
                'icon_path' => 'static/img/icons/002-stopwatch.svg',
                'order' => 2,
                'status' => 'active',
            ],
            [
                'title' => 'Secure Payments',
                'description' => '100% safe transactions',
                'icon_path' => 'static/img/icons/003-verified.svg',
                'order' => 3,
                'status' => 'active',
            ],
            [
                'title' => 'Money Back Guarantee',
                'description' => 'Full refund policy',
                'icon_path' => 'static/img/icons/004-refund.svg',
                'order' => 4,
                'status' => 'active',
            ],
            [
                'title' => '24/7 Support',
                'description' => 'Always here to help',
                'icon_path' => 'static/img/icons/005-customer-support.svg',
                'order' => 5,
                'status' => 'active',
            ],
            [
                'title' => 'Device Compatibility',
                'description' => 'Works on all devices',
                'icon_path' => 'static/img/icons/006-devices.svg',
                'order' => 6,
                'status' => 'active',
            ],
        ];

        foreach ($features as $feature) {
            \App\Models\Feature::create($feature);
        }
    }
}
