<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            ['9786020000011', 'Laskar Pelangi', 'Andrea Hirata', 'Novel', 2005],
            ['9786020000028', 'Bumi Manusia', 'Pramoedya Ananta Toer', 'Novel', 1980],
            ['9786020000035', 'Negeri 5 Menara', 'Ahmad Fuadi', 'Novel', 2009],
            ['9786020000042', 'Filosofi Teras', 'Henry Manampiring', 'Filsafat', 2018],
            ['9786020000059', 'Clean Code', 'Robert C. Martin', 'Teknologi', 2008],
        ];

        foreach ($books as [$isbn, $judul, $pengarang, $kategori, $tahun]) {
            DB::table('books')->updateOrInsert(
                ['isbn' => $isbn],
                [
                    'judul' => $judul,
                    'pengarang' => $pengarang,
                    'kategori' => $kategori,
                    'tahun_terbit' => $tahun,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}