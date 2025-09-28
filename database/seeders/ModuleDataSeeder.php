<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Size;
use App\Models\Unit;
use App\Models\LayoutFeeSetting;

class ModuleDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Categories
        $categories = [
            [
                'category_name' => 'Apparel',
                'category_description' => 'Clothing and wearable items',
                'category_color' => '#3B82F6',
                'is_active' => true,
            ],
            [
                'category_name' => 'Print & Promotional',
                'category_description' => 'Printed materials and promotional items',
                'category_color' => '#10B981',
                'is_active' => true,
            ],
            [
                'category_name' => 'Office Supplies',
                'category_description' => 'Office and business materials',
                'category_color' => '#F59E0B',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create Units first
        $units = [
            // Quantity units
            ['unit_name' => 'Pieces', 'unit_code' => 'pcs', 'description' => 'Individual items', 'is_active' => true],
            ['unit_name' => 'Sets', 'unit_code' => 'sets', 'description' => 'Complete sets', 'is_active' => true],
            ['unit_name' => 'Dozens', 'unit_code' => 'doz', 'description' => '12 pieces', 'is_active' => true],
            ['unit_name' => 'Boxes', 'unit_code' => 'boxes', 'description' => 'Boxed items', 'is_active' => true],
            ['unit_name' => 'Bundles', 'unit_code' => 'bundles', 'description' => 'Bundled items', 'is_active' => true],
            ['unit_name' => 'Packs', 'unit_code' => 'packs', 'description' => 'Packaged items', 'is_active' => true],
            
            // Area units
            ['unit_name' => 'Square Meters', 'unit_code' => 'sqm', 'description' => 'Square meters', 'is_active' => true],
            ['unit_name' => 'Square Feet', 'unit_code' => 'sqft', 'description' => 'Square feet', 'is_active' => true],
            ['unit_name' => 'Square Inches', 'unit_code' => 'sqin', 'description' => 'Square inches', 'is_active' => true],
            ['unit_name' => 'Square Centimeters', 'unit_code' => 'sqcm', 'description' => 'Square centimeters', 'is_active' => true],
            
            // Length units
            ['unit_name' => 'Linear Feet', 'unit_code' => 'lf', 'description' => 'Linear feet', 'is_active' => true],
            ['unit_name' => 'Linear Meters', 'unit_code' => 'lm', 'description' => 'Linear meters', 'is_active' => true],
            ['unit_name' => 'Rolls', 'unit_code' => 'rolls', 'description' => 'Rolled materials', 'is_active' => true],
            ['unit_name' => 'Reams', 'unit_code' => 'reams', 'description' => 'Paper reams', 'is_active' => true],
            
            // Weight units
            ['unit_name' => 'Kilograms', 'unit_code' => 'kg', 'description' => 'Kilograms', 'is_active' => true],
            ['unit_name' => 'Pounds', 'unit_code' => 'lbs', 'description' => 'Pounds', 'is_active' => true],
            ['unit_name' => 'Grams', 'unit_code' => 'g', 'description' => 'Grams', 'is_active' => true],
        ];

        foreach ($units as $unit) {
            Unit::create($unit);
        }

        // Get the first unit for sizes (pieces unit)
        $piecesUnit = Unit::where('unit_name', 'Pieces')->first();
        $unitId = $piecesUnit ? $piecesUnit->unit_id : 1;

        // Create Sizes
        $sizes = [
            // Apparel sizes
            ['size_name' => 'XS', 'size_value' => 'Extra Small', 'unit_id' => $unitId, 'is_active' => true],
            ['size_name' => 'S', 'size_value' => 'Small', 'unit_id' => $unitId, 'is_active' => true],
            ['size_name' => 'M', 'size_value' => 'Medium', 'unit_id' => $unitId, 'is_active' => true],
            ['size_name' => 'L', 'size_value' => 'Large', 'unit_id' => $unitId, 'is_active' => true],
            ['size_name' => 'XL', 'size_value' => 'Extra Large', 'unit_id' => $unitId, 'is_active' => true],
            ['size_name' => 'XXL', 'size_value' => 'Double Extra Large', 'unit_id' => $unitId, 'is_active' => true],
            ['size_name' => 'XXXL', 'size_value' => 'Triple Extra Large', 'unit_id' => $unitId, 'is_active' => true],
            
            // Print sizes
            ['size_name' => 'A4', 'size_value' => '210 x 297 mm', 'unit_id' => $unitId, 'is_active' => true],
            ['size_name' => 'A3', 'size_value' => '297 x 420 mm', 'unit_id' => $unitId, 'is_active' => true],
            ['size_name' => 'A5', 'size_value' => '148 x 210 mm', 'unit_id' => $unitId, 'is_active' => true],
            ['size_name' => 'Letter', 'size_value' => '8.5 x 11 inches', 'unit_id' => $unitId, 'is_active' => true],
            ['size_name' => 'Legal', 'size_value' => '8.5 x 14 inches', 'unit_id' => $unitId, 'is_active' => true],
            ['size_name' => 'Tabloid', 'size_value' => '11 x 17 inches', 'unit_id' => $unitId, 'is_active' => true],
            
            // Other sizes
            ['size_name' => 'Small', 'size_value' => 'Small size items', 'unit_id' => $unitId, 'is_active' => true],
            ['size_name' => 'Medium', 'size_value' => 'Medium size items', 'unit_id' => $unitId, 'is_active' => true],
            ['size_name' => 'Large', 'size_value' => 'Large size items', 'unit_id' => $unitId, 'is_active' => true],
        ];

        foreach ($sizes as $size) {
            Size::create($size);
        }

        // Create Layout Fee Settings
        $layoutFees = [
            [
                'setting_name' => 'Standard Layout Fee',
                'layout_fee_amount' => 50.00,
                'layout_fee_type' => 'fixed',
                'description' => 'Standard layout design fee for all orders',
                'is_active' => true,
            ],
            [
                'setting_name' => 'Premium Layout Fee',
                'layout_fee_amount' => 100.00,
                'layout_fee_type' => 'fixed',
                'description' => 'Premium layout design fee for complex orders',
                'is_active' => false,
            ],
            [
                'setting_name' => 'Percentage Layout Fee',
                'layout_fee_amount' => 5.00,
                'layout_fee_type' => 'percentage',
                'description' => '5% of order total as layout fee',
                'is_active' => false,
            ],
        ];

        foreach ($layoutFees as $layoutFee) {
            LayoutFeeSetting::create($layoutFee);
        }
    }
}
