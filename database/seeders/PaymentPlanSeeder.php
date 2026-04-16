<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PaymentPlan;

class PaymentPlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Basic Consultation',
                'description' => 'Perfect for quick questions and initial guidance',
                'price' => 29.99,
                'currency' => 'USD',
                'duration_minutes' => 30,
                'features' => [
                    '30-minute consultation session',
                    'Basic research guidance',
                    'Email follow-up',
                    'Resource recommendations'
                ],
                'is_active' => true,
            ],
            [
                'name' => 'Standard Consultation',
                'description' => 'Comprehensive research consultation for most needs',
                'price' => 49.99,
                'currency' => 'USD',
                'duration_minutes' => 60,
                'features' => [
                    '60-minute consultation session',
                    'Detailed research analysis',
                    'Methodology guidance',
                    'Document review',
                    'Email support for 7 days'
                ],
                'is_active' => true,
            ],
            [
                'name' => 'Premium Consultation',
                'description' => 'Complete research support from start to finish',
                'price' => 99.99,
                'currency' => 'USD',
                'duration_minutes' => 90,
                'features' => [
                    '90-minute consultation session',
                    'Comprehensive research planning',
                    'Data analysis guidance',
                    'Writing assistance',
                    'Multiple follow-up sessions',
                    'Priority email support',
                    'Document editing service'
                ],
                'is_active' => true,
            ],
            [
                'name' => 'Emergency Consultation',
                'description' => 'Urgent help when you need it most',
                'price' => 79.99,
                'currency' => 'USD',
                'duration_minutes' => 45,
                'features' => [
                    'Same-day consultation',
                    'Priority scheduling',
                    'Urgent problem solving',
                    'Quick turnaround',
                    '24-hour email support'
                ],
                'is_active' => true,
            ],
        ];

        foreach ($plans as $plan) {
            PaymentPlan::create($plan);
        }
    }
}
