<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Alternative;

class AlternativeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $alternatives = [
            [
                'code' => 'A1',
                'name' => 'Pemberian suplementasi gizi',
            ],
            [
                'code' => 'A2',
                'name' => 'Pelayanan imunisasi lengkap',
            ],
            [
                'code' => 'A3',
                'name' => 'PMT untuk Ibu hamil dan balita',
            ],
            [
                'code' => 'A4',
                'name' => 'Pemeriksaan Kesehatan',
            ],
            [
                'code' => 'A5',
                'name' => 'Posyandu',
            ],
            [
                'code' => 'A6',
                'name' => 'Kelas Ibu hamil',
            ],
            [
                'code' => 'A7',
                'name' => 'Program ketahanan pangan',
            ],
            [
                'code' => 'A8',
                'name' => 'Pembangunan fasilitas sanitasi',
            ],
            [
                'code' => 'A9',
                'name' => 'Penyediaan air bersih',
            ],
            [
                'code' => 'A10',
                'name' => 'Pengelolaan sampah dan kebersihan lingkungan',
            ],
            [
                'code' => 'A11',
                'name' => 'Pendidikan anak Paud dan TK',
            ],
        ];

        foreach ($alternatives as $alternative) {
            Alternative::create($alternative);
        }
    }
}
