<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PricingTab;
use App\Models\PricingPlan;

class DynamicPricingSeeder extends Seeder
{
    public function run(): void
    {
        // Create Device Tabs
        $tab1Device = PricingTab::create([
            'name' => '1 Device',
            'description' => 'Perfect for individual use',
            'device_count' => 1,
            'sorting' => 1,
            'status' => 'active',
        ]);

        $tab2Devices = PricingTab::create([
            'name' => '2 Devices',
            'description' => 'Great for couples or small families',
            'device_count' => 2,
            'sorting' => 2,
            'status' => 'active',
        ]);

        $tab3Devices = PricingTab::create([
            'name' => '3 Devices',
            'description' => 'Ideal for families',
            'device_count' => 3,
            'sorting' => 3,
            'status' => 'active',
        ]);

        // Plans for 1 Device Tab
        $this->createPlansForTab($tab1Device, [
            ['name' => '1 Month', 'months' => 1, 'price' => 9.99, 'popular' => 'no'],
            ['name' => '3 Months', 'months' => 3, 'price' => 24.99, 'popular' => 'no', 'discount' => 17],
            ['name' => '6 Months', 'months' => 6, 'price' => 44.99, 'popular' => 'yes', 'discount' => 25],
            ['name' => '12 Months', 'months' => 12, 'price' => 79.99, 'popular' => 'no', 'discount' => 33],
        ]);

        // Plans for 2 Devices Tab
        $this->createPlansForTab($tab2Devices, [
            ['name' => '1 Month', 'months' => 1, 'price' => 14.99, 'popular' => 'no'],
            ['name' => '3 Months', 'months' => 3, 'price' => 39.99, 'popular' => 'no', 'discount' => 11],
            ['name' => '6 Months', 'months' => 6, 'price' => 69.99, 'popular' => 'yes', 'discount' => 22],
            ['name' => '12 Months', 'months' => 12, 'price' => 119.99, 'popular' => 'no', 'discount' => 33],
        ]);

        // Plans for 3 Devices Tab
        $this->createPlansForTab($tab3Devices, [
            ['name' => '1 Month', 'months' => 1, 'price' => 19.99, 'popular' => 'no'],
            ['name' => '3 Months', 'months' => 3, 'price' => 54.99, 'popular' => 'no', 'discount' => 8],
            ['name' => '6 Months', 'months' => 6, 'price' => 94.99, 'popular' => 'yes', 'discount' => 21],
            ['name' => '12 Months', 'months' => 12, 'price' => 159.99, 'popular' => 'no', 'discount' => 33],
        ]);
    }

    private function createPlansForTab($tab, $plans)
    {
        foreach ($plans as $index => $planData) {
            $plan = PricingPlan::create([
                'pricing_tab_id' => $tab->id,
                'name' => $planData['name'],
                'price' => $planData['price'],
                'currency' => '$',
                'duration_months' => $planData['months'],
                'discount_percentage' => $planData['discount'] ?? null,
                'popular' => $planData['popular'],
                'checkout_type' => 'whatsapp',
                'checkout_value' => '971501234567', // Replace with actual WhatsApp number
                'sorting' => $index + 1,
                'status' => 'active',
            ]);

            // Add features
            $features = [
                'Full HD & 4K Quality',
                $tab->device_count . ' Simultaneous Connections',
                '99.9% Uptime Guarantee',
                '24/7 Customer Support',
                'EPG & VOD Library',
                'All Premium Channels',
                'Anti-Freeze Technology',
                'Instant Activation',
            ];

            foreach ($features as $featureIndex => $feature) {
                $plan->features()->create([
                    'feature_text' => $feature,
                    'sorting' => $featureIndex,
                ]);
            }
        }
    }
}
