<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ComplaintSeeder extends Seeder
{
    public function run(): void
    {
        $complaints = [];
        $severities = ['low', 'medium', 'high', 'critical'];
        $statuses = ['open', 'in_progress', 'resolved', 'closed'];
        
        $customers = [
            ['name' => 'Rabah Touati', 'email' => 'rabah.touati@email.com'],
            ['name' => 'Zineb Larbi', 'email' => 'zineb.larbi@email.com'],
            ['name' => 'Abdelkader Mahi', 'email' => 'abdelkader.mahi@email.com'],
        ];

        $descriptions = [
            'Long waiting time at the counter, over 45 minutes without assistance.',
            'Employee was rude and unhelpful when I asked for information.',
            'Incorrect information provided which caused me significant inconvenience.',
            'System was down and no alternative solution was offered.',
            'Poor communication regarding service availability and requirements.',
            'Promised callback never happened, had to visit agency multiple times.',
        ];

        for ($i = 0; $i < 30; $i++) {
            $customer = $customers[array_rand($customers)];
            $complaints[] = [
                'agency_id' => rand(1, 5),
                'employee_id' => rand(0, 1) ? rand(1, 12) : null,
                'customer_name' => $customer['name'],
                'customer_email' => $customer['email'],
                'severity' => $severities[array_rand($severities)],
                'description' => $descriptions[array_rand($descriptions)],
                'status' => $statuses[array_rand($statuses)],
                'created_at' => now()->subDays(rand(0, 45)),
            ];
        }

        DB::table('complaints')->insert($complaints);
    }
}