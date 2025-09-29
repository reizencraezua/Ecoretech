<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DiscountRule;

class DiscountRuleSeeder extends Seeder
{
    public function run()
    {
        $discountRules = [
            [
                'rule_name' => 'Bulk Order - 10+ Items',
                'min_quantity' => 10,
                'max_quantity' => 24,
                'discount_type' => 'percentage',
                'discount_percentage' => 5.00,
                'discount_amount' => 0,
                'valid_from' => null,
                'valid_until' => null,
                'is_active' => true,
            ],
            [
                'rule_name' => 'Bulk Order - 25+ Items',
                'min_quantity' => 25,
                'max_quantity' => 49,
                'discount_type' => 'percentage',
                'discount_percentage' => 10.00,
                'discount_amount' => 0,
                'valid_from' => null,
                'valid_until' => null,
                'is_active' => true,
            ],
            [
                'rule_name' => 'Bulk Order - 50+ Items',
                'min_quantity' => 50,
                'max_quantity' => 99,
                'discount_type' => 'percentage',
                'discount_percentage' => 15.00,
                'discount_amount' => 0,
                'valid_from' => null,
                'valid_until' => null,
                'is_active' => true,
            ],
            [
                'rule_name' => 'Bulk Order - 100+ Items',
                'min_quantity' => 100,
                'max_quantity' => null,
                'discount_type' => 'percentage',
                'discount_percentage' => 20.00,
                'discount_amount' => 0,
                'valid_from' => null,
                'valid_until' => null,
                'is_active' => true,
            ],
            [
                'rule_name' => 'Small Order Bonus',
                'min_quantity' => 1,
                'max_quantity' => 4,
                'discount_type' => 'fixed',
                'discount_percentage' => 0,
                'discount_amount' => 5.00,
                'valid_from' => null,
                'valid_until' => null,
                'is_active' => true,
            ],
            [
                'rule_name' => 'Holiday Special - 20% Off',
                'min_quantity' => 5,
                'max_quantity' => null,
                'discount_type' => 'percentage',
                'discount_percentage' => 20.00,
                'discount_amount' => 0,
                'valid_from' => '2024-12-01',
                'valid_until' => '2024-12-31',
                'is_active' => true,
            ],
        ];

        foreach ($discountRules as $rule) {
            DiscountRule::create($rule);
        }
    }
}