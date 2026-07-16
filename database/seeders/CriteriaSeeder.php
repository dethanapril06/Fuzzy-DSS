<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Criteria;

class CriteriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $criteria = [
            [
                'code' => 'C1',
                'name' => 'Relevansi',
                'type' => 'benefit',
                'weight' => 7,
            ],
            [
                'code' => 'C2',
                'name' => 'Efektivitas',
                'type' => 'benefit',
                'weight' => 6,
            ],
            [
                'code' => 'C3',
                'name' => 'Efesiensi',
                'type' => 'benefit',
                'weight' => 5,
            ],
            [
                'code' => 'C4',
                'name' => 'Dampak jangka panjang',
                'type' => 'benefit',
                'weight' => 4,
            ],
            [
                'code' => 'C5',
                'name' => 'Keberlanjutan',
                'type' => 'benefit',
                'weight' => 3,
            ],
            [
                'code' => 'C6',
                'name' => 'Kesetaraan',
                'type' => 'benefit',
                'weight' => 2,
            ],
            [
                'code' => 'C7',
                'name' => 'Ketepatan Waktu',
                'type' => 'benefit',
                'weight' => 1,
            ],
        ];

        foreach ($criteria as $criterion) {
            $criterion['weight_linguistic_scale_id'] = null;
            $criterion['weight_lower_bound'] = null;
            $criterion['weight_middle_point'] = null;
            $criterion['weight_upper_bound'] = null;

            Criteria::updateOrCreate(
                ['code' => $criterion['code']],
                $criterion
            );
        }
    }
}
