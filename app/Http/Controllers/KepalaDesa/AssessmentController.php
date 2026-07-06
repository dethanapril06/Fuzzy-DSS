<?php

namespace App\Http\Controllers\KepalaDesa;

use App\Http\Controllers\Controller;
use App\Models\Alternative;
use App\Models\Criteria;
use App\Models\Assessment;
use App\Models\LinguisticScale;

class AssessmentController extends Controller
{
    /**
     * Display assessment matrix (read-only)
     */
    public function index()
    {
        $alternatives = Alternative::orderBy('code')->get();
        $criteria = Criteria::orderBy('code')->get();
        $linguisticScales = LinguisticScale::orderBy('lower_bound')->get();
        
        // Get all assessments
        $assessments = Assessment::all()->keyBy(function ($item) {
            return $item->alternative_id . '-' . $item->criteria_id;
        });

        return view('kepala-desa.assessments.index', compact(
            'alternatives',
            'criteria',
            'linguisticScales',
            'assessments'
        ));
    }
}
