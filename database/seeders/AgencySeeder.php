<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AgencySeeder extends Seeder
{
    public function run(): void
    {
        $agencies = [
            [
                'name' => 'Downtown Agency',
                'agency_code' => 'AG001',
                'qr_code_token' => Str::random(32),
                'address' => '123 Main Street, City Center',
                'phone' => '+213-555-0101',
                'email' => 'downtown@agency.com',
                'created_at' => now(),
            ],
            [
                'name' => 'North Branch',
                'agency_code' => 'AG002',
                'qr_code_token' => Str::random(32),
                'address' => '456 North Avenue, District 2',
                'phone' => '+213-555-0102',
                'email' => 'north@agency.com',
                'created_at' => now(),
            ],
            [
                'name' => 'South Regional Office',
                'agency_code' => 'AG003',
                'qr_code_token' => Str::random(32),
                'address' => '789 South Boulevard, Zone 3',
                'phone' => '+213-555-0103',
                'email' => 'south@agency.com',
                'created_at' => now(),
            ],
            [
                'name' => 'East District Center',
                'agency_code' => 'AG004',
                'qr_code_token' => Str::random(32),
                'address' => '321 East Road, Sector 4',
                'phone' => '+213-555-0104',
                'email' => 'east@agency.com',
                'created_at' => now(),
            ],
            [
                'name' => 'West Side Agency',
                'agency_code' => 'AG005',
                'qr_code_token' => Str::random(32),
                'address' => '654 West Street, Area 5',
                'phone' => '+213-555-0105',
                'email' => 'west@agency.com',
                'created_at' => now(),
            ],
        ];

        DB::table('agencies')->insert($agencies);
    }
}