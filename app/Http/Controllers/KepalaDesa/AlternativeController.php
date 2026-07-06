<?php

namespace App\Http\Controllers\KepalaDesa;

use App\Http\Controllers\Controller;
use App\Models\Alternative;

class AlternativeController extends Controller
{
    /**
     * Display a listing of alternatives
     */
    public function index()
    {
        $alternatives = Alternative::orderBy('code')->get();
        return view('kepala-desa.alternatives.index', compact('alternatives'));
    }

    /**
     * Display the specified alternative
     */
    public function show(string $id)
    {
        $alternative = Alternative::findOrFail($id);
        return view('kepala-desa.alternatives.show', compact('alternative'));
    }
}
