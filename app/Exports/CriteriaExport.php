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
        return Criteria::orderBy('code')->get();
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
            'Bobot',
            'Normalisasi Bobot',
        ];
    }

    /**
     * @var int
     */
    protected $row = 0;

    protected ?float $totalWeight = null;

    /**
     * @param mixed $criteria
     * @return array
     */
    public function map($criteria): array
    {
        if ($this->totalWeight === null) {
            $this->totalWeight = (float) Criteria::sum('weight');
        }

        return [
            ++$this->row,
            $criteria->name,
            $criteria->code,
            $criteria->type === 'benefit' ? 'Benefit' : 'Cost',
            $criteria->weight_text,
            number_format($this->totalWeight > 0 ? (float) $criteria->weight / $this->totalWeight : 0, 2),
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
