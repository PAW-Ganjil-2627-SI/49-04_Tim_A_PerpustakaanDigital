<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\TipeKeanggotaan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AnggotaController extends Controller
{
    // Menampilkan daftar anggota
    public function index()
    {
        $anggota = Anggota::with('tipeKeanggotaan')
            ->latest()
            ->get();

        return view('perpusDigital.AnggotaKartu.index', compact('anggota'));
    }

    // Menampilkan form tambah anggota
    public function create()
    {
        $daftarTipe = TipeKeanggotaan::all();

        return view('perpusDigital.AnggotaKartu.create', compact('daftarTipe'));
    }

    // Menyimpan anggota baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:anggotas,email',
            'no_telepon' => 'required|digits_between:10,20',
            'alamat' => 'required|string',
            'tipe_keanggotaan_id' => 'required|exists:tipe_keanggotaans,id',
        ]);

        $tipe = TipeKeanggotaan::findOrFail(
            $request->tipe_keanggotaan_id
        );

        Anggota::create([
            'nomor_kartu' => 'LIB-' . date('Ymd') . '-' . strtoupper(Str::random(6)),
            'nama' => $request->nama,
            'email' => $request->email,
            'no_telepon' => $request->no_telepon,
            'alamat' => $request->alamat,
            'tanggal_daftar' => now()->toDateString(),
            'tanggal_berakhir' => now()
                ->addMonths($tipe->durasi_bulan)
                ->toDateString(),
            'tipe_keanggotaan_id' => $tipe->id,
        ]);

        return redirect()->route('anggota.index')
            ->with('success', 'Anggota berhasil ditambahkan.');
    }

    // Menampilkan detail anggota
    public function show(string $id)
    {
        return redirect()->route('anggota.index');
    }

    // Menampilkan form edit anggota
    public function edit(string $id)
    {
        $anggota = Anggota::findOrFail($id);
        $daftarTipe = TipeKeanggotaan::all();

        return view('perpusDigital.AnggotaKartu.edit', compact('anggota', 'daftarTipe'));
    }

    // Memperbarui data anggota
    public function update(Request $request, string $id)
    {
        $anggota = Anggota::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:anggotas,email,' . $id,
            'no_telepon' => 'required|digits_between:10,20',
            'alamat' => 'required|string',
            'tipe_keanggotaan_id' => 'required|exists:tipe_keanggotaans,id',
        ]);

        $tipe = TipeKeanggotaan::findOrFail(
            $request->tipe_keanggotaan_id
        );

        $anggota->update([
            'nama' => $request->nama,
            'email' => $request->email,
            'no_telepon' => $request->no_telepon,
            'alamat' => $request->alamat,
            'tipe_keanggotaan_id' => $tipe->id,
            'tanggal_berakhir' => now()
                ->addMonths($tipe->durasi_bulan)
                ->toDateString(),
        ]);

        return redirect()->route('anggota.index')
            ->with('success', 'Data anggota berhasil diperbarui.');
    }

    // Menghapus anggota
    public function destroy(string $id)
    {
        $anggota = Anggota::findOrFail($id);
        $anggota->delete();

        return redirect()->route('anggota.index')
            ->with('success', 'Anggota berhasil dihapus.');
    }

    // Menampilkan kartu anggota
    public function cetakKartu(string $id)
    {
        $anggota = Anggota::with('tipeKeanggotaan')
            ->findOrFail($id);

        return view('perpusDigital.AnggotaKartu.kartu', compact('anggota'));
    }

}
