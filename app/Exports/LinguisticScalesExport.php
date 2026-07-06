<?php

namespace App\Exports;

use App\Models\LinguisticScale;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LinguisticScalesExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return LinguisticScale::all();
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'No',
            'Nama',
            'Kode',
            'Batas Bawah',
            'Titik Tengah',
            'Batas Atas',
        ];
    }

    /**
     * @var int
     */
    protected $row = 0;

    /**
     * @param mixed $scale
     * @return array
     */
    public function map($scale): array
    {
        return [
            ++$this->row,
            $scale->name,
            $scale->code,
            $scale->lower_bound,
            $scale->middle_point,
            $scale->upper_bound,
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
            'B' => 30,
            'C' => 15,
            'D' => 20,
            'E' => 20,
            'F' => 20,
        ];
    }
}
