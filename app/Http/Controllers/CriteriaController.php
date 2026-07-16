<?php

namespace App\Http\Controllers;

use App\Models\Criteria;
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
        $criteria = Criteria::orderBy('code')->get();
        return view('admin.kriteria.index', compact('criteria'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.kriteria.create');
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
            'weight' => 'required|numeric|min:0.001',
        ]);

        $validated = $this->prepareWeightData($validated);

        Criteria::create($validated);

        return redirect()->route('admin.criteria.index')->with('success', 'Kriteria berhasil dibuat');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $criteria = Criteria::find($id);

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

        return view('admin.kriteria.edit', compact('criteria'));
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
            'weight' => 'required|numeric|min:0.001',
        ]);

        $validated = $this->prepareWeightData($validated);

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
        $criteria = Criteria::orderBy('code')->get();
        $pdf = Pdf::loadView('exports.criteria-pdf', compact('criteria'));
        return $pdf->download('kriteria-' . date('Y-m-d-His') . '.pdf');
    }

    private function prepareWeightData(array $validated): array
    {
        return array_merge($validated, [
            'weight_linguistic_scale_id' => null,
            'weight_lower_bound' => null,
            'weight_middle_point' => null,
            'weight_upper_bound' => null,
        ]);
    }
}
