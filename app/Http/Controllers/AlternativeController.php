<?php

namespace App\Http\Controllers;

use App\Models\Alternative;
use Illuminate\Http\Request;
use App\Exports\AlternativesExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class AlternativeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $alternatives = Alternative::orderBy('code')->get();
        return view('admin.alternatif.index', compact('alternatives'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.alternatif.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:alternatives',
            'code' => 'required|string|unique:alternatives',
            'description' => 'nullable|string',
        ]);

        Alternative::create($validated);

        return redirect()->route('admin.alternatives.index')->with('success', 'Alternatif berhasil dibuat');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $alternative = Alternative::find($id);

        if (!$alternative) {
            abort(404, 'Alternatif tidak ditemukan');
        }

        return view('admin.alternatif.show', compact('alternative'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $alternative = Alternative::find($id);

        if (!$alternative) {
            abort(404, 'Alternatif tidak ditemukan');
        }

        return view('admin.alternatif.edit', compact('alternative'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $alternative = Alternative::find($id);

        if (!$alternative) {
            abort(404, 'Alternatif tidak ditemukan');
        }

        $validated = $request->validate([
            'name' => 'required|string|unique:alternatives,name,' . $id,
            'code' => 'required|string|unique:alternatives,code,' . $id,
            'description' => 'nullable|string',
        ]);

        $alternative->update($validated);

        return redirect()->route('admin.alternatives.index')->with('success', 'Alternatif berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $alternative = Alternative::find($id);

        if (!$alternative) {
            abort(404, 'Alternatif tidak ditemukan');
        }

        $alternative->delete();

        return redirect()->route('admin.alternatives.index')->with('success', 'Alternatif berhasil dihapus');
    }

    /**
     * Export alternatives to Excel
     */
    public function exportExcel()
    {
        return Excel::download(new AlternativesExport, 'alternatif-' . date('Y-m-d-His') . '.xlsx');
    }

    /**
     * Export alternatives to PDF
     */
    public function exportPdf()
    {
        $alternatives = Alternative::orderBy('code')->get();
        $pdf = Pdf::loadView('exports.alternatives-pdf', compact('alternatives'));
        return $pdf->download('alternatif-' . date('Y-m-d-His') . '.pdf');
    }
}
