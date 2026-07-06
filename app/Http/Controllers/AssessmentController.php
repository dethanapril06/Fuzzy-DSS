<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Models\Alternative;
use App\Models\Criteria;
use App\Models\LinguisticScale;
use Illuminate\Http\Request;

class AssessmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $alternatives = Alternative::orderBy('id')->get();
        $criteria = Criteria::orderBy('id')->get();
        $scales = LinguisticScale::all();
        
        // Ambil semua assessment dan organisir dalam array untuk kemudahan akses
        $assessments = Assessment::all();
        $assessmentMatrix = [];
        foreach ($assessments as $assessment) {
            $key = $assessment->alternative_id . '_' . $assessment->criteria_id;
            $assessmentMatrix[$key] = $assessment->linguistic_scale_id;
        }
        
        return view('admin.penilaian.index', compact('alternatives', 'criteria', 'scales', 'assessmentMatrix'));
    }

    /**
     * Update assessment via AJAX (for matrix table)
     */
    public function updateMatrix(Request $request)
    {
        $validated = $request->validate([
            'alternative_id' => 'required|exists:alternatives,id',
            'criteria_id' => 'required|exists:criteria,id',
            'linguistic_scale_id' => 'required|exists:linguistic_scales,id',
        ]);

        $assessment = Assessment::where('alternative_id', $validated['alternative_id'])
            ->where('criteria_id', $validated['criteria_id'])
            ->first();

        if ($assessment) {
            $assessment->update(['linguistic_scale_id' => $validated['linguistic_scale_id']]);
        } else {
            Assessment::create($validated);
        }

        return response()->json([
            'success' => true,
            'message' => 'Penilaian berhasil disimpan'
        ]);
    }
}
