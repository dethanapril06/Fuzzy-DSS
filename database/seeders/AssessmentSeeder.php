<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Assessment;
use App\Models\Alternative;
use App\Models\Criteria;
use App\Models\LinguisticScale;

class AssessmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Data penilaian dari tabel (A/C = Alternative/Criteria)
        // Format: [alternative_code] => [criteria_code => linguistic_code, ...]
        $assessmentData = [
            'A1' => ['C1' => 'T', 'C2' => 'S', 'C3' => 'ST', 'C4' => 'T', 'C5' => 'ST', 'C6' => 'S'],
            'A2' => ['C1' => 'T', 'C2' => 'T', 'C3' => 'ST', 'C4' => 'T', 'C5' => 'T', 'C6' => 'S'],
            'A3' => ['C1' => 'R', 'C2' => 'R', 'C3' => 'T', 'C4' => 'T', 'C5' => 'T', 'C6' => 'T'],
            'A4' => ['C1' => 'ST', 'C2' => 'T', 'C3' => 'T', 'C4' => 'T', 'C5' => 'T', 'C6' => 'T'],
            'A5' => ['C1' => 'ST', 'C2' => 'R', 'C3' => 'ST', 'C4' => 'ST', 'C5' => 'ST', 'C6' => 'ST'],
            'A6' => ['C1' => 'T', 'C2' => 'S', 'C3' => 'T', 'C4' => 'S', 'C5' => 'S', 'C6' => 'T'],
            'A7' => ['C1' => 'T', 'C2' => 'T', 'C3' => 'T', 'C4' => 'T', 'C5' => 'T', 'C6' => 'T'],
            'A8' => ['C1' => 'ST', 'C2' => 'T', 'C3' => 'ST', 'C4' => 'T', 'C5' => 'ST', 'C6' => 'T'],
            'A9' => ['C1' => 'T', 'C2' => 'ST', 'C3' => 'T', 'C4' => 'T', 'C5' => 'ST', 'C6' => 'T'],
            'A10' => ['C1' => 'S', 'C2' => 'R', 'C3' => 'S', 'C4' => 'S', 'C5' => 'S', 'C6' => 'S'],
            'A11' => ['C1' => 'T', 'C2' => 'S', 'C3' => 'T', 'C4' => 'T', 'C5' => 'T', 'C6' => 'T'],
        ];

        // Map linguistic code ke ID
        $linguisticMap = LinguisticScale::pluck('id', 'code')->toArray();

        // Iterasi untuk setiap alternatif dan kriteria
        foreach ($assessmentData as $altCode => $criteria) {
            $alternative = Alternative::where('code', $altCode)->firstOrFail();

            foreach ($criteria as $critCode => $linguisticCode) {
                $criterium = Criteria::where('code', $critCode)->firstOrFail();
                $linguisticScale = LinguisticScale::where('code', $linguisticCode)->firstOrFail();

                Assessment::create([
                    'alternative_id' => $alternative->id,
                    'criteria_id' => $criterium->id,
                    'linguistic_scale_id' => $linguisticScale->id,
                ]);
            }
        }
    }
}
