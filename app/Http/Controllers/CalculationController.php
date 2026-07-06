<?php

namespace App\Http\Controllers;

use App\Models\Alternative;
use App\Models\Assessment;
use App\Models\Criteria;
use App\Models\Result;
use App\Models\ResultDetail;
use App\Models\CalculationHistory;
use App\Services\FuzzyCalculationService;
use Illuminate\Http\Request;
use App\Exports\RankingResultsExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class CalculationController extends Controller
{
    protected $fuzzyService;

    public function __construct(FuzzyCalculationService $fuzzyService)
    {
        $this->fuzzyService = $fuzzyService;
    }

    /**
     * Halaman untuk memulai perhitungan
     */
    public function index()
    {
        $alternatives = Alternative::all();
        $criteria = Criteria::all();
        $assessmentCount = Assessment::count();

        return view('calculations.index', compact('alternatives', 'criteria', 'assessmentCount'));
    }

    /**
     * Lakukan perhitungan fuzzy logic
     */
    public function calculate(Request $request)
    {
        try {
            // Validasi bahwa ada assessment data
            $assessmentCount = Assessment::count();
            if ($assessmentCount === 0) {
                return redirect()->back()->with('error', 'Tidak ada data penilaian. Silakan masukkan penilaian terlebih dahulu.');
            }

            // Jalankan perhitungan
            $calculation = $this->fuzzyService->calculate();

            // Simpan hasil
            $result = $this->fuzzyService->saveResults(
                $calculation,
                $request->input('name'),
                $request->input('description'),
                auth()->id()
            );

            return redirect()->route('admin.calculations.show', $result->id)
                ->with('success', 'Perhitungan berhasil dilakukan');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Tampilkan detail hasil perhitungan
     */
    public function show($resultId)
    {
        $result = Result::with(['details.alternative', 'calculations'])->findOrFail($resultId);
        
        // Ambil detail perhitungan step-by-step
        $calculations = CalculationHistory::where('result_id', $resultId)
            ->orderBy('step_number', 'asc')
            ->get();

        // Format data untuk ditampilkan
        $formattedData = $this->formatCalculationData($result, $calculations);

        return view('calculations.show', compact('result', 'calculations', 'formattedData'));
    }

    /**
     * Format data perhitungan untuk ditampilkan
     */
    private function formatCalculationData($result, $calculations)
    {
        $formatted = [];

        foreach ($calculations as $calc) {
            $data = json_decode($calc->calculation_data, true);
            
            $formatted[$calc->step_number] = [
                'step_name' => $calc->step_name,
                'description' => $calc->description,
                'data' => $data,
            ];
        }

        return $formatted;
    }


    /**
     * Daftar hasil perhitungan
     */
    public function results()
    {
        $results = Result::with(['createdBy', 'details'])
            ->orderBy('calculated_at', 'desc')
            ->paginate(10);

        return view('calculations.results', compact('results'));
    }

    /**
     * Hapus hasil perhitungan
     */
    public function destroy($resultId)
    {
        $result = Result::findOrFail($resultId);
        
        // Cek authorization
        if ($result->created_by !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $result->delete();

        return redirect()->route('admin.calculations.results')
            ->with('success', 'Hasil perhitungan berhasil dihapus');
    }

    /**
     * Export hasil perhitungan ke PDF/Excel (opsional)
     */
    public function export($resultId)
    {
        $result = Result::with(['details.alternative', 'calculations'])->findOrFail($resultId);
        
        return view('calculations.export', compact('result'));
    }

    /**
     * Export ranking results to Excel
     */
    public function exportExcel($resultId)
    {
        $result = Result::findOrFail($resultId);
        $filename = 'ranking-results-' . $result->name . '-' . date('Y-m-d-His') . '.xlsx';
        
        return Excel::download(new RankingResultsExport($resultId), $filename);
    }

    /**
     * Export ranking results to PDF
     */
    public function exportPdf($resultId)
    {
        $result = Result::with(['details.alternative'])->findOrFail($resultId);
        $rankings = $result->details->sortBy('ranking')->values();
        
        $pdf = Pdf::loadView('exports.ranking-results-pdf', compact('result', 'rankings'));
        return $pdf->download('ranking-results-' . $result->name . '-' . date('Y-m-d-His') . '.pdf');
    }
}
