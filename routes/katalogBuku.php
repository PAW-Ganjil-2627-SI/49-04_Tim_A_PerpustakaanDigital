<?php

use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;

// Login/logout/dashboard sudah ada di routes/web.php, jadi tidak diulang di sini.

Route::middleware(['auth', 'role:admin,pustakawan,anggota'])->group(function () {
    // semua role boleh melihat daftar buku
    Route::get('/katalog', [BookController::class, 'index'])->name('books.index');
});

// hanya admin boleh kelola (Role-Based Authorization)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/katalog/create', [BookController::class, 'create'])->name('books.create');
    Route::post('/katalog', [BookController::class, 'store'])->name('books.store');
    Route::get('/katalog/{book}/edit', [BookController::class, 'edit'])->name('books.edit');
    Route::put('/katalog/{book}', [BookController::class, 'update'])->name('books.update');
    Route::delete('/katalog/{book}', [BookController::class, 'destroy'])->name('books.destroy');
});
