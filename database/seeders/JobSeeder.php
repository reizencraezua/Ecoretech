<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Job;

class JobSeeder extends Seeder
{
    public function run()
    {
        $jobs = [
            [
                'job_title' => 'Shop Manager',
                'job_description' => 'Oversees daily operations, manages staff, and ensures quality service delivery.',
            ],
            [
                'job_title' => 'Cashier/Front Desk',
                'job_description' => 'Handles customer inquiries, processes orders, and manages payments.',
            ],
            [
                'job_title' => 'Printing Operator',
                'job_description' => 'Operates printing equipment and ensures quality of printed materials.',
            ],
            [
                'job_title' => 'Graphic Designer',
                'job_description' => 'Creates and modifies designs for customer projects.',
            ],
            [
                'job_title' => 'Production Assistant',
                'job_description' => 'Assists in production processes and quality control.',
            ],
        ];

        foreach ($jobs as $job) {
            Job::create($job);
        }
    }
}