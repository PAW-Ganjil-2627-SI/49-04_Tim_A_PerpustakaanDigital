<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TipeKeanggotaan;

class TipeKeanggotaanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama_tipe' => 'Reguler',
                'biaya' => 15000,
                'durasi_bulan' => 1,
            ],
            [
                'nama_tipe' => 'Premium',
                'biaya' => 50000,
                'durasi_bulan' => 6,
            ],
            [
                'nama_tipe' => 'Tahunan',
                'biaya' => 90000,
                'durasi_bulan' => 12,
            ],
        ];

        foreach ($data as $item) {
            TipeKeanggotaan::updateOrCreate(
                ['nama_tipe' => $item['nama_tipe']],
                $item
            );
        }
    }
}