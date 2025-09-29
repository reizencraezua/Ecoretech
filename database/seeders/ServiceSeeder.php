<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    public function run()
    {
        $services = [
            [
                'service_name' => 'Graphic Design',
                'description' => 'Custom graphic design services for logos, layouts, and marketing materials',
                'base_fee' => 400.00,
                'layout_price' => 0,
                'requires_layout' => false,
            ],
            [
                'service_name' => 'Layout Design',
                'description' => 'Professional layout design for brochures, flyers, and publications',
                'base_fee' => 400.00,
                'layout_price' => 0,
                'requires_layout' => false,
            ],
            [
                'service_name' => 'Photo Editing',
                'description' => 'Professional photo editing and retouching services',
                'base_fee' => 200.00,
                'layout_price' => 0,
                'requires_layout' => false,
            ],
            [
                'service_name' => 'Logo Design',
                'description' => 'Custom logo design with multiple concepts and revisions',
                'base_fee' => 800.00,
                'layout_price' => 0,
                'requires_layout' => false,
            ],
            [
                'service_name' => 'Lamination Service',
                'description' => 'Document lamination service for protection and durability',
                'base_fee' => 10.00,
                'layout_price' => 0,
                'requires_layout' => false,
            ],
            [
                'service_name' => 'Binding Service',
                'description' => 'Document binding services including spiral, perfect, and saddle stitch',
                'base_fee' => 50.00,
                'layout_price' => 0,
                'requires_layout' => false,
            ],
            [
                'service_name' => 'Large Format Printing',
                'description' => 'Wide format printing for banners, posters, and signage',
                'base_fee' => 100.00,
                'layout_price' => 0,
                'requires_layout' => false,
            ],
            [
                'service_name' => 'Rush Job Service',
                'description' => 'Express service for urgent printing needs (additional 50% fee)',
                'base_fee' => 0.00, // Calculated as percentage
                'layout_price' => 0,
                'requires_layout' => false,
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}