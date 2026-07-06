<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Criteria;
use App\Models\LinguisticScale;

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
                'linguistic' => 'ST',
            ],
            [
                'code' => 'C2',
                'name' => 'Efektivitas',
                'type' => 'benefit',
                'linguistic' => 'ST',
            ],
            [
                'code' => 'C3',
                'name' => 'Efesiensi',
                'type' => 'benefit',
                'linguistic' => 'T',
            ],
            [
                'code' => 'C4',
                'name' => 'Dampak jangka panjang',
                'type' => 'benefit',
                'linguistic' => 'ST',
            ],
            [
                'code' => 'C5',
                'name' => 'Keberlanjutan',
                'type' => 'benefit',
                'linguistic' => 'T',
            ],
            [
                'code' => 'C6',
                'name' => 'Kesetaraan',
                'type' => 'benefit',
                'linguistic' => 'T',
            ],
            [
                'code' => 'C7',
                'name' => 'Ketepatan Waktu',
                'type' => 'benefit',
                'linguistic' => 'S',
            ],
        ];

        foreach ($criteria as $criterion) {
            $scale = LinguisticScale::where('code', $criterion['linguistic'])->firstOrFail();
            unset($criterion['linguistic']);

            $lower = (float) $scale->lower_bound;
            $middle = (float) $scale->middle_point;
            $upper = (float) $scale->upper_bound;

            $criterion['weight_linguistic_scale_id'] = $scale->id;
            $criterion['weight_lower_bound'] = $lower;
            $criterion['weight_middle_point'] = $middle;
            $criterion['weight_upper_bound'] = $upper;
            $criterion['weight'] = ($lower + $middle + $upper) / 3;

            Criteria::updateOrCreate(
                ['code' => $criterion['code']],
                $criterion
            );
        }
    }
}
