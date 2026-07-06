<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\LinguisticScale;

class LinguisticScaleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $scales = [
            [
                'name' => 'Sangat Rendah',
                'code' => 'SR',
                'lower_bound' => 0,
                'middle_point' => 0,
                'upper_bound' => 0.25,
            ],
            [
                'name' => 'Rendah',
                'code' => 'R',
                'lower_bound' => 0,
                'middle_point' => 0.25,
                'upper_bound' => 0.5,
            ],
            [
                'name' => 'Sedang',
                'code' => 'S',
                'lower_bound' => 0.25,
                'middle_point' => 0.5,
                'upper_bound' => 0.75,
            ],
            [
                'name' => 'Tinggi',
                'code' => 'T',
                'lower_bound' => 0.5,
                'middle_point' => 0.75,
                'upper_bound' => 1,
            ],
            [
                'name' => 'Sangat Tinggi',
                'code' => 'ST',
                'lower_bound' => 0.75,
                'middle_point' => 1,
                'upper_bound' => 1,
            ],
        ];

        foreach ($scales as $scale) {
            LinguisticScale::create($scale);
        }
    }
}
