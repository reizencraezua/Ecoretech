<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Employee;
use Carbon\Carbon;

class EmployeeSeeder extends Seeder
{
    public function run()
    {
        $employees = [
            [
                'employee_firstname' => 'Maria',
                'employee_middlename' => 'Santos',
                'employee_lastname' => 'Cruz',
                'employee_email' => 'maria.cruz@ecoretech.com',
                'employee_contact' => '09171234567',
                'employee_address' => '123 Main Street, Davao City',
                'hire_date' => Carbon::now()->subYears(2),
                'job_id' => 1, // Shop Manager
            ],
            [
                'employee_firstname' => 'Juan',
                'employee_middlename' => 'Dela',
                'employee_lastname' => 'Rosa',
                'employee_email' => 'juan.rosa@ecoretech.com',
                'employee_contact' => '09181234567',
                'employee_address' => '456 Second Street, Davao City',
                'hire_date' => Carbon::now()->subYear(),
                'job_id' => 2, // Cashier/Front Desk
            ],
            [
                'employee_firstname' => 'Ana',
                'employee_middlename' => 'Mae',
                'employee_lastname' => 'Gonzales',
                'employee_email' => 'ana.gonzales@ecoretech.com',
                'employee_contact' => '09191234567',
                'employee_address' => '789 Third Avenue, Davao City',
                'hire_date' => Carbon::now()->subMonths(8),
                'job_id' => 3, // Printing Operator
            ],
            [
                'employee_firstname' => 'Roberto',
                'employee_middlename' => 'Jr',
                'employee_lastname' => 'Mendoza',
                'employee_email' => 'roberto.mendoza@ecoretech.com',
                'employee_contact' => '09201234567',
                'employee_address' => '321 Fourth Street, Davao City',
                'hire_date' => Carbon::now()->subMonths(6),
                'job_id' => 4, // Graphic Designer
            ],
        ];

        foreach ($employees as $employee) {
            Employee::updateOrCreate(
                ['employee_email' => $employee['employee_email']],
                $employee
            );
        }
    }
}