<?php

namespace App\Http\Controllers\KepalaDesa;

use App\Http\Controllers\Controller;
use App\Models\Criteria;

class CriteriaController extends Controller
{
    /**
     * Display a listing of criteria
     */
    public function index()
    {
        $criteria = Criteria::with('weightLinguisticScale')->orderBy('code')->get();
        return view('kepala-desa.criteria.index', compact('criteria'));
    }

    /**
     * Display the specified criterion
     */
    public function show(string $id)
    {
        $criterion = Criteria::with('weightLinguisticScale')->findOrFail($id);
        return view('kepala-desa.criteria.show', compact('criterion'));
    }
}
