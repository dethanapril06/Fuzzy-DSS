<?php

namespace App\Http\Controllers\KepalaDesa;

use App\Http\Controllers\Controller;
use App\Models\Result;
use App\Models\CalculationHistory;

class CalculationController extends Controller
{
    /**
     * Display list of calculation results
     */
    public function index()
    {
        $results = Result::with(['createdBy', 'details'])
            ->orderBy('calculated_at', 'desc')
            ->paginate(10);

        return view('kepala-desa.calculations.index', compact('results'));
    }

    /**
     * Display detailed calculation result
     */
    public function show($resultId)
    {
        $result = Result::with(['details.alternative', 'calculations'])->findOrFail($resultId);
        
        // Get calculation history step-by-step
        $calculations = CalculationHistory::where('result_id', $resultId)
            ->orderBy('step_number', 'asc')
            ->get();

        // Format data for display
        $formattedData = $this->formatCalculationData($result, $calculations);

        return view('kepala-desa.calculations.show', compact('result', 'calculations', 'formattedData'));
    }

    /**
     * Format calculation data for display
     */
    private function formatCalculationData($result, $calculations)
    {
        $formatted = [];

        foreach ($calculations as $calc) {
            $data = json_decode($calc->calculation_data, true);
            
            $formatted[$calc->step_number] = [
                'step_name' => $calc->step_name,
                'description' => $calc->description,
                'data' => $data,
            ];
        }

        return $formatted;
    }
}
