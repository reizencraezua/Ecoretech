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
                'category_id' => 1, // Apparel
            ],
            [
                'product_name' => 'Standard Flyers',
                'base_price' => 2.50,
                'product_description' => 'Full-color flyers on bond paper',
                'category_id' => 2, // Print & Promotional
            ],
            [
                'product_name' => 'Tri-fold Brochures',
                'base_price' => 8.00,
                'product_description' => 'Professional tri-fold brochures on glossy paper',
                'category_id' => 2, // Print & Promotional
            ],
            [
                'product_name' => 'Vinyl Banners',
                'base_price' => 50.00,
                'product_description' => 'Durable outdoor vinyl banners per square foot',
                'category_id' => 2, // Print & Promotional
            ],
            [
                'product_name' => 'Custom Stickers',
                'base_price' => 3.00,
                'product_description' => 'Custom printed stickers various sizes',
                'category_id' => 2, // Print & Promotional
            ],
            [
                'product_name' => 'Wedding Invitations',
                'base_price' => 12.00,
                'product_description' => 'Elegant wedding invitations on specialty paper',
                'category_id' => 2, // Print & Promotional
            ],
            [
                'product_name' => 'Achievement Certificates',
                'base_price' => 15.00,
                'product_description' => 'Professional certificates with gold seal',
                'category_id' => 3, // Office Supplies
            ],
            [
                'product_name' => 'Employee ID Cards',
                'base_price' => 25.00,
                'product_description' => 'Professional PVC ID cards with photo and company branding',
                'category_id' => 3, // Office Supplies
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}