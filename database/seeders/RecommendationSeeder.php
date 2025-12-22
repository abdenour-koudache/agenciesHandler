<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RecommendationSeeder extends Seeder
{
    public function run(): void
    {
        $recommendations = [];
        $statuses = ['pending', 'approved', 'published'];
        
        $customers = [
            ['name' => 'Farida Boukhari', 'email' => 'farida.boukhari@email.com'],
            ['name' => 'Tarek Djelloul', 'email' => 'tarek.djelloul@email.com'],
            ['name' => 'Lina Meziane', 'email' => 'lina.meziane@email.com'],
        ];

        $recommendationTexts = [
            'I highly recommend this agency for their exceptional customer service and professionalism.',
            'The staff went above and beyond to help me. Definitely recommend to friends and family.',
            'Outstanding service! This agency sets the standard for customer care.',
            'Professional, efficient, and friendly. Could not ask for better service.',
            'I have been a customer for years and they never disappoint. Highly recommended!',
        ];

        for ($i = 0; $i < 25; $i++) {
            $customer = $customers[array_rand($customers)];
            $recommendations[] = [
                'agency_id' => rand(1, 5),
                'employee_id' => rand(1, 12),
                'customer_name' => $customer['name'],
                'customer_email' => $customer['email'],
                'rating' => rand(4, 5), // Recommendations usually have high ratings
                'recommendation' => $recommendationTexts[array_rand($recommendationTexts)],
                'status' => $statuses[array_rand($statuses)],
                'allow_publishing' => (bool)rand(0, 1),
                'created_at' => now()->subDays(rand(0, 30)),
            ];
        }

        DB::table('recommendations')->insert($recommendations);
    }
}