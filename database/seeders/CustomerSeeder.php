<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;

class CustomerSeeder extends Seeder
{
    public function run()
    {
        $customers = [
            [
                'customer_firstname' => 'John',
                'customer_middlename' => 'A',
                'customer_lastname' => 'Smith',
                'business_name' => 'Smith Marketing Solutions',
                'customer_address' => '123 Business District, Davao City, Davao del Sur',
                'customer_email' => 'john.smith@sms.com',
                'contact_person1' => 'John Smith',
                'contact_number1' => '09171234567',
                'contact_person2' => 'Jane Smith',
                'contact_number2' => '09181234567',
                'payment_terms' => '50% down payment, balance upon completion',
                'tin' => '123-456-789-000',
            ],
            [
                'customer_firstname' => 'Maria',
                'customer_middlename' => 'C',
                'customer_lastname' => 'Garcia',
                'business_name' => 'Garcia Enterprises',
                'customer_address' => '456 Commercial Avenue, Davao City, Davao del Sur',
                'customer_email' => 'maria@garcia-ent.com',
                'contact_person1' => 'Maria Garcia',
                'contact_number1' => '09191234567',
                'payment_terms' => 'Net 30 days',
                'tin' => '987-654-321-000',
            ],
            [
                'customer_firstname' => 'Roberto',
                'customer_middlename' => 'B',
                'customer_lastname' => 'Santos',
                'business_name' => null, // Individual customer
                'customer_address' => '789 Residential Street, Davao City, Davao del Sur',
                'customer_email' => 'roberto.santos@email.com',
                'contact_person1' => 'Roberto Santos',
                'contact_number1' => '09201234567',
                'payment_terms' => 'Cash on delivery',
            ],
            [
                'customer_firstname' => 'Ana',
                'customer_middlename' => 'D',
                'customer_lastname' => 'Reyes',
                'business_name' => 'Reyes Catering Services',
                'customer_address' => '321 Food Hub, Davao City, Davao del Sur',
                'customer_email' => 'ana@reyescatering.com',
                'contact_person1' => 'Ana Reyes',
                'contact_number1' => '09211234567',
                'contact_person2' => 'Carlos Reyes',
                'contact_number2' => '09221234567',
                'payment_terms' => '50% down payment, balance before delivery',
                'tin' => '456-789-123-000',
            ],
            [
                'customer_firstname' => 'Michael',
                'customer_middlename' => 'E',
                'customer_lastname' => 'Torres',
                'business_name' => 'Torres Law Firm',
                'customer_address' => '654 Professional Center, Davao City, Davao del Sur',
                'customer_email' => 'michael@torreslawfirm.com',
                'contact_person1' => 'Michael Torres',
                'contact_number1' => '09231234567',
                'payment_terms' => 'Net 15 days',
                'tin' => '789-123-456-000',
            ],
        ];

        foreach ($customers as $customer) {
            Customer::create($customer);
        }
    }
}