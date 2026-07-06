<?php

namespace App\Http\Controllers;

use App\Models\Criteria;
use App\Models\LinguisticScale;
use Illuminate\Http\Request;
use App\Exports\CriteriaExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class CriteriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $criteria = Criteria::with('weightLinguisticScale')->orderBy('code')->get();
        return view('admin.kriteria.index', compact('criteria'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $linguisticScales = LinguisticScale::orderBy('lower_bound')->orderBy('middle_point')->get();

        return view('admin.kriteria.create', compact('linguisticScales'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:criteria',
            'code' => 'required|string|unique:criteria',
            'type' => 'required|in:benefit,cost',
            'weight_linguistic_scale_id' => 'required|exists:linguistic_scales,id',
        ]);

        $validated = $this->applyLinguisticWeight($validated);

        Criteria::create($validated);

        return redirect()->route('admin.criteria.index')->with('success', 'Kriteria berhasil dibuat');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $criteria = Criteria::with('weightLinguisticScale')->find($id);

        if (!$criteria) {
            abort(404, 'Kriteria tidak ditemukan');
        }

        return view('admin.kriteria.show', compact('criteria'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $criteria = Criteria::find($id);

        if (!$criteria) {
            abort(404, 'Kriteria tidak ditemukan');
        }

        $linguisticScales = LinguisticScale::orderBy('lower_bound')->orderBy('middle_point')->get();

        return view('admin.kriteria.edit', compact('criteria', 'linguisticScales'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $criteria = Criteria::find($id);

        if (!$criteria) {
            abort(404, 'Kriteria tidak ditemukan');
        }

        $validated = $request->validate([
            'name' => 'required|string|unique:criteria,name,' . $id,
            'code' => 'required|string|unique:criteria,code,' . $id,
            'type' => 'required|in:benefit,cost',
            'weight_linguistic_scale_id' => 'required|exists:linguistic_scales,id',
        ]);

        $validated = $this->applyLinguisticWeight($validated);

        $criteria->update($validated);

        return redirect()->route('admin.criteria.index')->with('success', 'Kriteria berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $criteria = Criteria::find($id);

        if (!$criteria) {
            abort(404, 'Kriteria tidak ditemukan');
        }

        $criteria->delete();

        return redirect()->route('admin.criteria.index')->with('success', 'Kriteria berhasil dihapus');
    }

    /**
     * Export criteria to Excel
     */
    public function exportExcel()
    {
        return Excel::download(new CriteriaExport, 'kriteria-' . date('Y-m-d-His') . '.xlsx');
    }

    /**
     * Export criteria to PDF
     */
    public function exportPdf()
    {
        $criteria = Criteria::with('weightLinguisticScale')->orderBy('code')->get();
        $pdf = Pdf::loadView('exports.criteria-pdf', compact('criteria'));
        return $pdf->download('kriteria-' . date('Y-m-d-His') . '.pdf');
    }

    private function applyLinguisticWeight(array $validated): array
    {
        $scale = LinguisticScale::findOrFail($validated['weight_linguistic_scale_id']);

        $lower = (float) $scale->lower_bound;
        $middle = (float) $scale->middle_point;
        $upper = (float) $scale->upper_bound;

        return array_merge($validated, [
            'weight_lower_bound' => $lower,
            'weight_middle_point' => $middle,
            'weight_upper_bound' => $upper,
            'weight' => ($lower + $middle + $upper) / 3,
        ]);
    }
}
