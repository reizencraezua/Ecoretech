<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            AdminSeeder::class,
            JobSeeder::class,
            EmployeeSeeder::class,
            ModuleDataSeeder::class,
            ProductSeeder::class,
            ServiceSeeder::class,
            CustomerSeeder::class,
            DiscountRuleSeeder::class,
        ]);
    }
}
