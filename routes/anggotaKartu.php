<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnggotaController;

Route::middleware(['auth', 'role:admin,pustakawan'])->group(function () {
    Route::resource('anggota', AnggotaController::class);

    Route::get('/anggota/{id}/kartu', [AnggotaController::class, 'cetakKartu'])
        ->name('anggota.kartu');
});