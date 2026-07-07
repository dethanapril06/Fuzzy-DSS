<?php

namespace App\Services;

use App\Models\Alternative;
use App\Models\Assessment;
use App\Models\Criteria;
use App\Models\Result;
use App\Models\ResultDetail;
use App\Models\CalculationHistory;

class FuzzyCalculationService
{
    /**
     * Jalankan perhitungan fuzzy logic lengkap
     * Mengikuti metodologi Fuzzy DSS standar
     */
    public function calculate($assessmentCriteria = null)
    {
        // 1. Ambil semua data yang diperlukan
        $alternatives = Alternative::all();
        $criteria = Criteria::with('weightLinguisticScale')->get();
        $assessments = Assessment::with(['alternative', 'criteria', 'linguisticScale'])->get();

        // 2. Kelompokkan assessments berdasarkan alternative dan criteria
        $assessmentMatrix = $this->buildAssessmentMatrix($assessments);

        // 3. Fuzzifikasi: Konversi nilai linguistik ke nilai fuzzy
        $fuzzyMatrix = $this->fuzzifyAssessments($assessmentMatrix, $assessments);

        // 4. Fuzzy Weighted: Kalikan fuzzy value dengan bobot TFN criteria
        $weightedMatrix = $this->applyWeights($fuzzyMatrix, $criteria);

        // 5. Preferensi: Jumlahkan nilai fuzzy terbobot untuk setiap alternatif
        $preferences = $this->calculatePreferences($weightedMatrix, $alternatives);

        // 6. Defuzzifikasi: Konversi nilai fuzzy ke crisp score menggunakan Centroid Method
        $defuzzifiedScores = $this->defuzzify($preferences);

        // 7. Ranking: Urutkan alternatif berdasarkan skor
        $ranking = $this->ranking($defuzzifiedScores, $alternatives);

        return [
            'alternatives' => $alternatives,
            'criteria' => $criteria,
            'assessments' => $assessmentMatrix,
            'fuzzyMatrix' => $fuzzyMatrix,
            'weightedMatrix' => $weightedMatrix,
            'preferences' => $preferences,
            'finalAggregated' => $preferences,
            'defuzzifiedScores' => $defuzzifiedScores,
            'ranking' => $ranking,
        ];
    }

    /**
     * Bangun matriks penilaian (Assessment Matrix)
     */
    private function buildAssessmentMatrix($assessments)
    {
        $matrix = [];
        foreach ($assessments as $assessment) {
            $altId = $assessment->alternative_id;
            $critId = $assessment->criteria_id;
            $matrix[$altId][$critId] = [
                'alternative' => [
                    'id' => $assessment->alternative->id,
                    'name' => $assessment->alternative->name,
                    'code' => $assessment->alternative->code,
                ],
                'criteria' => [
                    'id' => $assessment->criteria->id,
                    'name' => $assessment->criteria->name,
                    'code' => $assessment->criteria->code,
                ],
                'linguisticScale' => [
                    'id' => $assessment->linguisticScale->id,
                    'name' => $assessment->linguisticScale->name,
                    'code' => $assessment->linguisticScale->code,
                    'lower_bound' => $assessment->linguisticScale->lower_bound,
                    'middle_point' => $assessment->linguisticScale->middle_point,
                    'upper_bound' => $assessment->linguisticScale->upper_bound,
                ],
            ];
        }
        return $matrix;
    }

    /**
     * Fuzzifikasi: Konversi nilai linguistik ke nilai fuzzy
     * Menggunakan Triangular Membership Function
     */
    private function fuzzifyAssessments($assessmentMatrix, $allAssessments)
    {
        $fuzzyMatrix = [];
        
        foreach ($assessmentMatrix as $altId => $criteriaData) {
            $fuzzyMatrix[$altId] = [];
            
            foreach ($criteriaData as $critId => $assessment) {
                $linguisticScale = $assessment['linguisticScale'];
                
                // Konversi nilai linguistik ke nilai fuzzy (triangular)
                // Format: [lower_bound, middle_point, upper_bound]
                $fuzzyMatrix[$altId][$critId] = [
                    'alternative' => $assessment['alternative'],
                    'criteria' => $assessment['criteria'],
                    'linguistic' => $linguisticScale['name'],
                    'name' => $linguisticScale['name'],
                    'code' => $linguisticScale['code'],
                    'lower_bound' => floatval($linguisticScale['lower_bound']),
                    'middle_point' => floatval($linguisticScale['middle_point']),
                    'upper_bound' => floatval($linguisticScale['upper_bound']),
                ];
            }
        }
        
        return $fuzzyMatrix;
    }



    /**
     * Fuzzy Weighted: Kalikan nilai fuzzy dengan bobot TFN criteria
     */
    private function applyWeights($fuzzyMatrix, $criteria)
    {
        $weightedMatrix = [];
        
        // Buat array bobot TFN berdasarkan criteria ID
        $weights = [];
        foreach ($criteria as $crit) {
            $weights[$crit->id] = [
                'linguistic' => $crit->weightLinguisticScale?->name,
                'code' => $crit->weightLinguisticScale?->code,
                'lower_bound' => (float) ($crit->weight_lower_bound ?? $crit->weight),
                'middle_point' => (float) ($crit->weight_middle_point ?? $crit->weight),
                'upper_bound' => (float) ($crit->weight_upper_bound ?? $crit->weight),
                'centroid' => (float) $crit->weight,
            ];
        }
        
        // Kalikan setiap fuzzy value dengan bobot TFN criteria-nya
        foreach ($fuzzyMatrix as $altId => $criteriaData) {
            $weightedMatrix[$altId] = [];
            
            foreach ($criteriaData as $critId => $fuzzyValue) {
                $weight = $weights[$critId] ?? [
                    'linguistic' => null,
                    'code' => null,
                    'lower_bound' => 1,
                    'middle_point' => 1,
                    'upper_bound' => 1,
                    'centroid' => 1,
                ];
                
                // Kalikan setiap elemen triangular (a, b, c) dengan bobot TFN (w1, w2, w3)
                $weightedMatrix[$altId][$critId] = [
                    'alternative' => $fuzzyValue['alternative'],
                    'criteria' => $fuzzyValue['criteria'],
                    'linguistic' => $fuzzyValue['linguistic'],
                    'name' => $fuzzyValue['name'],
                    'code' => $fuzzyValue['code'],
                    'lower_bound' => $fuzzyValue['lower_bound'] * $weight['lower_bound'],
                    'middle_point' => $fuzzyValue['middle_point'] * $weight['middle_point'],
                    'upper_bound' => $fuzzyValue['upper_bound'] * $weight['upper_bound'],
                    'weight' => $weight,
                ];
            }
        }
        
        return $weightedMatrix;
    }

    /**
     * Preferensi: Jumlahkan semua nilai fuzzy terbobot untuk setiap alternatif.
     * Formula: V = sum(Fuzzy_Value_i x Weight_i) untuk semua kriteria.
     */
    private function calculatePreferences($weightedMatrix, $alternatives)
    {
        $preferences = [];
        
        foreach ($alternatives as $alt) {
            if (!isset($weightedMatrix[$alt->id])) {
                continue;
            }
            
            $altData = $weightedMatrix[$alt->id];
            $lower = 0;
            $middle = 0;
            $upper = 0;
            
            // Jumlahkan nilai fuzzy terbobot dari semua kriteria
            foreach ($altData as $critId => $fuzzyValue) {
                $lower += $fuzzyValue['lower_bound'];
                $middle += $fuzzyValue['middle_point'];
                $upper += $fuzzyValue['upper_bound'];
            }
            
            $preferences[$alt->id] = [
                'alternative' => [
                    'id' => $alt->id,
                    'name' => $alt->name,
                    'code' => $alt->code,
                ],
                'preference_code' => 'V' . $alt->id,
                'lower_bound' => $lower,
                'middle_point' => $middle,
                'upper_bound' => $upper,
            ];
        }
        
        return $preferences;
    }

    /**
     * Defuzzifikasi menggunakan Centroid Method
     * Formula: Z = (a + b + c) / 3 untuk triangular
     */
    private function defuzzify($aggregatedScores)
    {
        $defuzzified = [];
        
        foreach ($aggregatedScores as $altId => $data) {
            // Centroid Method untuk Triangular Membership Function
            $centroid = ($data['lower_bound'] + $data['middle_point'] + $data['upper_bound']) / 3;
            
            // Normalisasi ke range 0-100
            $defuzzified[$altId] = [
                'alternative' => $data['alternative'],
                'lower_bound' => $data['lower_bound'],
                'middle_point' => $data['middle_point'],
                'upper_bound' => $data['upper_bound'],
                'centroid' => $centroid,
                'score' => $centroid, // Score akhir
            ];
        }
        
        return $defuzzified;
    }

    /**
     * Ranking hasil defuzzifikasi
     */
    private function ranking($defuzzifiedScores, $alternatives)
    {
        // Buat array untuk sorting
        $scores = [];
        foreach ($defuzzifiedScores as $altId => $item) {
            $scores[$altId] = $item;
        }
        
        // Urutkan berdasarkan score (descending)
        usort($scores, function ($a, $b) {
            return $b['score'] <=> $a['score'];
        });
        
        $ranking = [];
        foreach ($scores as $index => $item) {
            $ranking[] = [
                'alternative' => $item['alternative'],
                'score' => $item['score'],
                'centroid' => $item['centroid'],
                'lower_bound' => $item['lower_bound'],
                'middle_point' => $item['middle_point'],
                'upper_bound' => $item['upper_bound'],
                'ranking' => count($ranking) + 1,
            ];
        }
        
        return $ranking;
    }

    /**
     * Simpan hasil perhitungan ke database
     */
    public function saveResults($calculation, $name = null, $description = null, $userId = null)
    {
        // Buat record Result
        $result = Result::create([
            'created_by' => $userId ?? auth()->id(),
            'name' => $name ?? 'Perhitungan Fuzzy DSS - ' . now()->format('Y-m-d H:i:s'),
            'description' => $description,
            'calculated_at' => now(),
        ]);
        
        // Simpan hasil detail per alternatif
        foreach ($calculation['ranking'] as $rank) {
            ResultDetail::create([
                'result_id' => $result->id,
                'alternative_id' => $rank['alternative']['id'],
                'score' => $rank['score'],
                'ranking' => $rank['ranking'],
                'details' => json_encode([
                    'lower_bound' => $rank['lower_bound'],
                    'middle_point' => $rank['middle_point'],
                    'upper_bound' => $rank['upper_bound'],
                    'centroid' => $rank['centroid'],
                ]),
            ]);
        }
        
        // Simpan history perhitungan step-by-step
        $this->saveCalculationHistory($result->id, $calculation);
        
        return $result;
    }

    /**
     * Simpan history perhitungan untuk transparansi
     */
    private function saveCalculationHistory($resultId, $calculation)
    {
        // Step 1: Data Penilaian (Assessment)
        CalculationHistory::create([
            'result_id' => $resultId,
            'step_number' => 1,
            'step_name' => 'Data Penilaian',
            'description' => 'Mengumpulkan data penilaian dari assessments',
            'calculation_data' => json_encode($calculation['assessments']),
        ]);
        
        // Step 2: Fuzzifikasi
        CalculationHistory::create([
            'result_id' => $resultId,
            'step_number' => 2,
            'step_name' => 'Fuzzifikasi',
            'description' => 'Konversi nilai linguistik ke nilai fuzzy menggunakan Triangular Membership Function',
            'calculation_data' => json_encode($calculation['fuzzyMatrix']),
        ]);
        
        // Step 3: Fuzzy Weighted
        CalculationHistory::create([
            'result_id' => $resultId,
            'step_number' => 3,
            'step_name' => 'Fuzzy Terbobot',
            'description' => 'Mengalikan nilai fuzzy dengan bobot kriteria TFN: (a, b, c) x (w1, w2, w3) = (a x w1, b x w2, c x w3)',
            'calculation_data' => json_encode($calculation['weightedMatrix']),
        ]);
        
        // Step 4: Preferensi
        CalculationHistory::create([
            'result_id' => $resultId,
            'step_number' => 4,
            'step_name' => 'Preferensi',
            'description' => 'Menentukan nilai preferensi fuzzy setiap alternatif dengan menjumlahkan nilai fuzzy terbobot dari semua kriteria: V = sum(Fuzzy_i x Weight_i)',
            'calculation_data' => json_encode($calculation['preferences']),
        ]);
        
        // Step 5: Defuzzifikasi
        CalculationHistory::create([
            'result_id' => $resultId,
            'step_number' => 5,
            'step_name' => 'Defuzzifikasi',
            'description' => 'Mengkonversi nilai fuzzy ke crisp value menggunakan Centroid Method: Z = (a + b + c) / 3',
            'calculation_data' => json_encode($calculation['defuzzifiedScores']),
        ]);
        
        // Step 6: Ranking
        CalculationHistory::create([
            'result_id' => $resultId,
            'step_number' => 6,
            'step_name' => 'Ranking Hasil',
            'description' => 'Mengurutkan alternatif berdasarkan skor centroid secara menurun (descending)',
            'calculation_data' => json_encode(['ranking' => $calculation['ranking']]),
        ]);
    }
}
