<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $products = [
            [
                'product_name' => 'Premium Business Cards',
                'base_price' => 5.00,
                'product_description' => 'High-quality business cards with premium cardstock finish',
                'layout_price' => 0,
                'requires_layout' => false,
            ],
            [
                'product_name' => 'Standard Flyers',
                'base_price' => 2.50,
                'product_description' => 'Full-color flyers on bond paper',
                'layout_price' => 0,
                'requires_layout' => false,
            ],
            [
                'product_name' => 'Tri-fold Brochures',
                'base_price' => 8.00,
                'product_description' => 'Professional tri-fold brochures on glossy paper',
                'layout_price' => 50.00,
                'requires_layout' => true,
            ],
            [
                'product_name' => 'Vinyl Banners',
                'base_price' => 50.00,
                'product_description' => 'Durable outdoor vinyl banners per square foot',
                'layout_price' => 100.00,
                'requires_layout' => true,
            ],
            [
                'product_name' => 'Custom Stickers',
                'base_price' => 3.00,
                'product_description' => 'Custom printed stickers various sizes',
                'layout_price' => 25.00,
                'requires_layout' => true,
            ],
            [
                'product_name' => 'Wedding Invitations',
                'base_price' => 12.00,
                'product_description' => 'Elegant wedding invitations on specialty paper',
                'layout_price' => 75.00,
                'requires_layout' => true,
            ],
            [
                'product_name' => 'Achievement Certificates',
                'base_price' => 15.00,
                'product_description' => 'Professional certificates with gold seal',
                'layout_price' => 30.00,
                'requires_layout' => true,
            ],
            [
                'product_name' => 'Employee ID Cards',
                'base_price' => 25.00,
                'product_description' => 'Professional PVC ID cards with photo and company branding',
                'layout_price' => 40.00,
                'requires_layout' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}