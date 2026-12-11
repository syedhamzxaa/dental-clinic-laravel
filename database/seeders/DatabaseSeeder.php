<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with the Group 9 sample dataset
     * (mirrors the data in dental_clinic.sql).
     */
    public function run(): void
    {
        $this->call([
            DentalClinicSeeder::class,
        ]);
    }
}
