<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Plan;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Basic',
                'description' => 'Perfect for individuals',
                'price' => 9.99,
                'currency' => 'USD',
                'interval' => 'month',
                'status' => 'active',
                'featured' => 'disable',
                'max_devices' => 1,
                'trial_days' => 7,
                'sorting' => 1
            ],
            [
                'name' => 'Standard',
                'description' => 'Great for families',
                'price' => 14.99,
                'currency' => 'USD',
                'interval' => 'month',
                'status' => 'active',
                'featured' => 'active',
                'max_devices' => 2,
                'trial_days' => 7,
                'sorting' => 2
            ],
            [
                'name' => 'Premium',
                'description' => 'Best value for power users',
                'price' => 19.99,
                'currency' => 'USD',
                'interval' => 'month',
                'status' => 'active',
                'featured' => 'disable',
                'max_devices' => 3,
                'trial_days' => 7,
                'sorting' => 3
            ],
            [
                'name' => 'Annual Basic',
                'description' => 'Save 20% with annual billing',
                'price' => 99.99,
                'currency' => 'USD',
                'interval' => 'year',
                'status' => 'active',
                'featured' => 'disable',
                'max_devices' => 1,
                'trial_days' => 0,
                'sorting' => 4
            ]
        ];

        foreach ($plans as $plan) {
            Plan::create($plan);
        }
    }
}
