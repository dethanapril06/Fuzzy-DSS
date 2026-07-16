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
        $criteria = Criteria::orderBy('code')->get();
        return view('kepala-desa.criteria.index', compact('criteria'));
    }

    /**
     * Display the specified criterion
     */
    public function show(string $id)
    {
        $criterion = Criteria::findOrFail($id);
        return view('kepala-desa.criteria.show', compact('criterion'));
    }
}
