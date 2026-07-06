<?php

namespace App\Exports;

use App\Models\Result;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RankingResultsExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths, WithTitle
{
    protected $resultId;

    public function __construct($resultId)
    {
        $this->resultId = $resultId;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $result = Result::with(['details.alternative'])
            ->findOrFail($this->resultId);

        // Sort by ranking and format data
        $rankings = $result->details->sortBy('ranking')->values();
        
        // Map with row numbers
        return $rankings->map(function($detail, $index) {
            return [
                $index + 1,  // No (urut dari 1)
                $detail->ranking,
                $detail->alternative->code,
                $detail->alternative->name,
                number_format($detail->score, 4),
            ];
        });
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'No',
            'Peringkat',
            'Kode Alternatif',
            'Nama Alternatif',
            'Skor',
        ];
    }

    /**
     * @param Worksheet $sheet
     * @return array
     */
    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }

    /**
     * @return array
     */
    public function columnWidths(): array
    {
        return [
            'A' => 8,
            'B' => 15,
            'C' => 20,
            'D' => 40,
            'E' => 15,
        ];
    }

    /**
     * @return string
     */
    public function title(): string
    {
        return 'Hasil Ranking';
    }
}
