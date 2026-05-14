<?php

namespace Database\Seeders;

use App\Models\BloodDonation;
use Illuminate\Database\Seeder;

class BloodDonationSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['donor_name' => 'Juan dela Cruz',  'blood_type' => 'A+',  'bags' => 2, 'status' => 'available', 'donation_date' => '2024-05-01'],
            ['donor_name' => 'Maria Santos',    'blood_type' => 'B+',  'bags' => 1, 'status' => 'used',      'donation_date' => '2024-05-03'],
            ['donor_name' => 'Pedro Reyes',     'blood_type' => 'O+',  'bags' => 3, 'status' => 'available', 'donation_date' => '2024-05-05'],
            ['donor_name' => 'Ana Gomez',       'blood_type' => 'AB-', 'bags' => 1, 'status' => 'expired',   'donation_date' => '2024-04-01'],
            ['donor_name' => 'Jose Rizal',      'blood_type' => 'O-',  'bags' => 2, 'status' => 'used',      'donation_date' => '2024-05-10'],
        ];

        foreach ($data as $item) {
            BloodDonation::create($item);
        }
    }
}