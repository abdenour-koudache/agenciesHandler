<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $employees = [
            // Downtown Agency employees
            ['name' => 'Ahmed Benali', 'position' => 'Manager', 'agency_id' => 1, 'email' => 'ahmed.benali@agency.com', 'phone' => '+213-555-1001', 'created_at' => now()],
            ['name' => 'Fatima Zohra', 'position' => 'Customer Service Rep', 'agency_id' => 1, 'email' => 'fatima.zohra@agency.com', 'phone' => '+213-555-1002', 'created_at' => now()],
            ['name' => 'Karim Messaoud', 'position' => 'Sales Agent', 'agency_id' => 1, 'email' => 'karim.messaoud@agency.com', 'phone' => '+213-555-1003', 'created_at' => now()],
            
            // North Branch employees
            ['name' => 'Amina Kaddour', 'position' => 'Manager', 'agency_id' => 2, 'email' => 'amina.kaddour@agency.com', 'phone' => '+213-555-2001', 'created_at' => now()],
            ['name' => 'Youcef Brahimi', 'position' => 'Customer Service Rep', 'agency_id' => 2, 'email' => 'youcef.brahimi@agency.com', 'phone' => '+213-555-2002', 'created_at' => now()],
            ['name' => 'Samira Belkacem', 'position' => 'Sales Agent', 'agency_id' => 2, 'email' => 'samira.belkacem@agency.com', 'phone' => '+213-555-2003', 'created_at' => now()],
            
            // South Regional Office employees
            ['name' => 'Malik Ouali', 'position' => 'Manager', 'agency_id' => 3, 'email' => 'malik.ouali@agency.com', 'phone' => '+213-555-3001', 'created_at' => now()],
            ['name' => 'Nadia Hamdi', 'position' => 'Customer Service Rep', 'agency_id' => 3, 'email' => 'nadia.hamdi@agency.com', 'phone' => '+213-555-3002', 'created_at' => now()],
            
            // East District Center employees
            ['name' => 'Rachid Saidi', 'position' => 'Manager', 'agency_id' => 4, 'email' => 'rachid.saidi@agency.com', 'phone' => '+213-555-4001', 'created_at' => now()],
            ['name' => 'Leila Mansouri', 'position' => 'Sales Agent', 'agency_id' => 4, 'email' => 'leila.mansouri@agency.com', 'phone' => '+213-555-4002', 'created_at' => now()],
            
            // West Side Agency employees
            ['name' => 'Omar Cherif', 'position' => 'Manager', 'agency_id' => 5, 'email' => 'omar.cherif@agency.com', 'phone' => '+213-555-5001', 'created_at' => now()],
            ['name' => 'Salma Boudiaf', 'position' => 'Customer Service Rep', 'agency_id' => 5, 'email' => 'salma.boudiaf@agency.com', 'phone' => '+213-555-5002', 'created_at' => now()],
        ];

        DB::table('employees')->insert($employees);
    }
}