<?php

namespace App\Exports;

use App\Models\Criteria;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CriteriaExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Criteria::with('weightLinguisticScale')->orderBy('code')->get();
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
            'Tipe',
            'Linguistik',
            'Bobot',
        ];
    }

    /**
     * @var int
     */
    protected $row = 0;

    /**
     * @param mixed $criteria
     * @return array
     */
    public function map($criteria): array
    {
        return [
            ++$this->row,
            $criteria->name,
            $criteria->code,
            $criteria->type === 'benefit' ? 'Benefit' : 'Cost',
            $criteria->weightLinguisticScale->code ?? '-',
            $criteria->weight_tfn_text,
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
            'D' => 15,
            'E' => 15,
            'F' => 20,
        ];
    }
}
