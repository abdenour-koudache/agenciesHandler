<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FeedbackResponseSeeder extends Seeder
{
    public function run(): void
    {
        $responses = [];
        $statuses = ['draft', 'sent', 'acknowledged'];
        
        $responseTexts = [
            'Thank you for your feedback. We appreciate your comments and will work to improve our services.',
            'We are glad you had a positive experience with our agency. Thank you for choosing us.',
            'Your feedback is valuable to us. We will address the concerns you raised.',
            'Thank you for taking the time to share your thoughts. We are committed to excellence.',
            'We appreciate your input and will use it to enhance our customer service.',
        ];

        // Add responses to some feedbacks
        for ($i = 1; $i <= 30; $i++) {
            if (rand(0, 1)) { // 50% chance of having a response
                $responses[] = [
                    'feedback_id' => $i,
                    'user_id' => rand(1, 4),
                    'response' => $responseTexts[array_rand($responseTexts)],
                    'status' => $statuses[array_rand($statuses)],
                    'created_at' => now()->subDays(rand(0, 30)),
                ];
            }
        }

        if (!empty($responses)) {
            DB::table('feedback_responses')->insert($responses);
        }
    }
}