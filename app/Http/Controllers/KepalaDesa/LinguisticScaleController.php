<?php

namespace App\Http\Controllers\KepalaDesa;

use App\Http\Controllers\Controller;
use App\Models\LinguisticScale;

class LinguisticScaleController extends Controller
{
    /**
     * Display a listing of linguistic scales
     */
    public function index()
    {
        $scales = LinguisticScale::orderBy('lower_bound')->get();
        return view('kepala-desa.linguistic-scales.index', compact('scales'));
    }

    /**
     * Display the specified linguistic scale
     */
    public function show(string $id)
    {
        $linguisticScale = LinguisticScale::findOrFail($id);
        return view('kepala-desa.linguistic-scales.show', compact('linguisticScale'));
    }
}
