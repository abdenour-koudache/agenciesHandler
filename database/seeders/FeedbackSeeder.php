<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FeedbackSeeder extends Seeder
{
    public function run(): void
    {
        $feedbacks = [];
        $statuses = ['pending', 'reviewed', 'resolved'];
        $customers = [
            ['name' => 'Hassan Alami', 'email' => 'hassan.alami@email.com'],
            ['name' => 'Meriem Bouzid', 'email' => 'meriem.bouzid@email.com'],
            ['name' => 'Said Bencherif', 'email' => 'said.bencherif@email.com'],
            ['name' => 'Houria Mansour', 'email' => 'houria.mansour@email.com'],
            ['name' => 'Nassim Belaidi', 'email' => 'nassim.belaidi@email.com'],
        ];

        $comments = [
            'Excellent service! The staff was very helpful and professional.',
            'Good experience overall, but waiting time was a bit long.',
            'Very satisfied with the quality of service provided.',
            'The employee was knowledgeable and answered all my questions.',
            'Quick and efficient service. Highly recommend!',
            'Could improve on response time, but staff was friendly.',
            'Outstanding customer service. Will definitely return.',
            'Average experience. Nothing special but got the job done.',
        ];

        for ($i = 0; $i < 50; $i++) {
            $customer = $customers[array_rand($customers)];
            $feedbacks[] = [
                'agency_id' => rand(1, 5),
                'employee_id' => rand(1, 12),
                'customer_name' => $customer['name'],
                'customer_email' => $customer['email'],
                'rating' => rand(1, 5),
                'comments' => $comments[array_rand($comments)],
                'status' => $statuses[array_rand($statuses)],
                'created_at' => now()->subDays(rand(0, 60)),
            ];
        }

        DB::table('feedbacks')->insert($feedbacks);
    }
}