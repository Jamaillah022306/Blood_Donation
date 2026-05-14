<?php

namespace Database\Seeders;

use Database\Seeders\BloodDonationSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            BloodDonationSeeder::class,
        ]);
    }
}