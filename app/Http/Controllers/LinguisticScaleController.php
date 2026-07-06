<?php

namespace App\Http\Controllers;

use App\Models\LinguisticScale;
use Illuminate\Http\Request;
use App\Exports\LinguisticScalesExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class LinguisticScaleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $scales = LinguisticScale::all();
        return view('admin.linguistik.index', compact('scales'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.linguistik.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:linguistic_scales',
            'code' => 'required|string|unique:linguistic_scales',
            'lower_bound' => 'required|numeric|min:0|max:1',
            'middle_point' => 'required|numeric|min:0|max:1',
            'upper_bound' => 'required|numeric|min:0|max:1',
        ]);

        $scale = LinguisticScale::create($validated);

        return redirect()->route('admin.linguistic-scales.index')->with('success', 'Skala linguistik berhasil dibuat');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $scale = LinguisticScale::find($id);

        if (!$scale) {
            abort(404, 'Skala linguistik tidak ditemukan');
        }

        return view('admin.linguistik.show', compact('scale'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $scale = LinguisticScale::find($id);

        if (!$scale) {
            abort(404, 'Skala linguistik tidak ditemukan');
        }

        return view('admin.linguistik.edit', compact('scale'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $scale = LinguisticScale::find($id);

        if (!$scale) {
            abort(404, 'Skala linguistik tidak ditemukan');
        }

        $validated = $request->validate([
            'name' => 'required|string|unique:linguistic_scales,name,' . $id,
            'code' => 'required|string|unique:linguistic_scales,code,' . $id,
            'lower_bound' => 'required|numeric|min:0|max:1',
            'middle_point' => 'required|numeric|min:0|max:1',
            'upper_bound' => 'required|numeric|min:0|max:1',
        ]);

        $scale->update($validated);

        return redirect()->route('admin.linguistic-scales.index')->with('success', 'Skala linguistik berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $scale = LinguisticScale::find($id);

        if (!$scale) {
            abort(404, 'Skala linguistik tidak ditemukan');
        }

        $scale->delete();

        return redirect()->route('admin.linguistic-scales.index')->with('success', 'Skala linguistik berhasil dihapus');
    }

    /**
     * Export linguistic scales to Excel
     */
    public function exportExcel()
    {
        return Excel::download(new LinguisticScalesExport, 'skala-linguistik-' . date('Y-m-d-His') . '.xlsx');
    }

    /**
     * Export linguistic scales to PDF
     */
    public function exportPdf()
    {
        $scales = LinguisticScale::all();
        $pdf = Pdf::loadView('exports.linguistic-scales-pdf', compact('scales'));
        return $pdf->download('skala-linguistik-' . date('Y-m-d-His') . '.pdf');
    }
}
