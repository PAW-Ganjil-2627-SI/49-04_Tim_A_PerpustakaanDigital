<?php

use App\Http\Controllers\PenerbitSupplierController;
use Illuminate\Support\Facades\Route;

// Lihat, tambah, ubah (termasuk ubah status): admin + pustakawan
Route::middleware(['auth', 'role:admin,pustakawan'])->group(function () {
    Route::resource('penerbit', PenerbitSupplierController::class)
        ->only(['index', 'create', 'store', 'edit', 'update']);

    Route::patch('penerbit/{penerbit}/status', [PenerbitSupplierController::class, 'updateStatus'])
        ->name('penerbit.status');
});

// Hapus: admin saja
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('penerbit', PenerbitSupplierController::class)->only(['destroy']);
});