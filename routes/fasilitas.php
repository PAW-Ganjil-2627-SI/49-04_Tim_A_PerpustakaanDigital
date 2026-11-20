<?php

use App\Http\Controllers\FasilitasAreaController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin,pustakawan,anggota'])->group(function () {
    Route::resource('fasilitas', FasilitasAreaController::class)->only(['index']);
});

Route::middleware(['auth', 'role:admin,pustakawan'])->group(function () {
    Route::resource('fasilitas', FasilitasAreaController::class)->only(['store', 'edit', 'update']);
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('fasilitas', FasilitasAreaController::class)->only(['destroy']);
});