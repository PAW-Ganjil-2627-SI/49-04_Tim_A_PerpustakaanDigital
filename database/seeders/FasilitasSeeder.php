<?php

namespace Database\Seeders;
use App\Models\FasilitasArea;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FasilitasSeeder extends Seeder
{
        public function run(): void
    {
        $data = [
            ['A-001', 'Meja Baca 1',  1, 'Meja',  true,  true,  'Tersedia'],
            ['A-002', 'Meja Baca 2',  1, 'Meja',  false, true,  'Tersedia'],
            ['B-001', 'Bilik Baca 1', 2, 'Bilik', true,  true,  'Tersedia'],
            ['B-002', 'Bilik Baca 2', 2, 'Bilik', true,  false, 'Tersedia'],
            ['C-001', 'Meja Baca 3',  3, 'Meja',  true,  true,  'Tersedia'],
        ];

        foreach ($data as [$kode, $nama, $lantai, $tipe, $stopkontak, $wifi, $status]) {
            FasilitasArea::create([
                'kode_area'    => $kode,
                'nama_area'    => $nama,
                'nomor_lantai' => $lantai,
                'tipe'         => $tipe,
                'stopkontak'   => $stopkontak,
                'wifi'         => $wifi,
                'status'       => $status,
            ]);
        }
    }
}
