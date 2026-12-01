<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('books.index'));

// Auth (tamu)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Harus login
Route::middleware('auth')->group(function () {
    // admin & user boleh melihat daftar buku
    Route::get('/books', [BookController::class, 'index'])->name('books.index');

    // hanya admin boleh kelola (Role-Based Authorization)
    Route::middleware('role:admin')->group(function () {
        Route::resource('books', BookController::class)->except(['index', 'show']);
    });
});
