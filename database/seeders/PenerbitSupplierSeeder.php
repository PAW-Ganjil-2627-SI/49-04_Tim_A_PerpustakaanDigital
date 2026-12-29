<?php

namespace Database\Seeders;

use App\Models\PenerbitSupplier;
use Illuminate\Database\Seeder;

class PenerbitSupplierSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama_penerbit' => 'Gramedia Pustaka Utama',
                'nama_supplier' => 'PT Gramedia',
                'kontak_sales' => '081234567801',
                'alamat' => 'Jakarta Pusat',
                'status' => 'Berhasil',
            ],
            [
                'nama_penerbit' => 'Erlangga',
                'nama_supplier' => 'PT Penerbit Erlangga',
                'kontak_sales' => '081234567802',
                'alamat' => 'Jakarta Selatan',
                'status' => 'Berhasil',
            ],
            [
                'nama_penerbit' => 'Mizan',
                'nama_supplier' => 'PT Mizan Pustaka',
                'kontak_sales' => '081234567803',
                'alamat' => 'Bandung',
                'status' => 'Diproses',
            ],
            [
                'nama_penerbit' => 'Andi Publisher',
                'nama_supplier' => 'CV Andi Offset',
                'kontak_sales' => '081234567804',
                'alamat' => 'Yogyakarta',
                'status' => 'Berhasil',
            ],
            [
                'nama_penerbit' => 'Bentang Pustaka',
                'nama_supplier' => 'PT Bentang Pustaka',
                'kontak_sales' => '081234567805',
                'alamat' => 'Yogyakarta',
                'status' => 'Diproses',
            ],
        ];

        foreach ($data as $item) {
            PenerbitSupplier::updateOrCreate(
                [
                    'nama_penerbit' => $item['nama_penerbit'],
                    'nama_supplier' => $item['nama_supplier'],
                ],
                $item
            );
        }
    }
}
