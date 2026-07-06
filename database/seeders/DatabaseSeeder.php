<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed users (admin & kepala desa)
        $this->call(UserSeeder::class);

        // Seed skala linguistik
        $this->call(LinguisticScaleSeeder::class);

        // Seed alternatif
        $this->call(AlternativeSeeder::class);

        // Seed kriteria
        $this->call(CriteriaSeeder::class);

        // Seed penilaian
        $this->call(AssessmentSeeder::class);
    }
}
