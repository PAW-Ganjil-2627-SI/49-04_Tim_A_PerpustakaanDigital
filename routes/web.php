
<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth', 'role:admin,pustakawan,anggota'])->group(function () {
    Route::get('/dashboard', fn () => view('perpusDigital.dashboard.index'))->name('dashboard');
});

require __DIR__ . '/fasilitas.php';
require __DIR__ . '/katalogBuku.php';
require __DIR__ . '/anggotaKartu.php';
require __DIR__ . '/penerbitSupplier.php';

// Public JSON API Endpoint
Route::get('/api/info', function () {
    return response()->json([
        'status' => 'success',
        'message' => 'API Perpustakaan Digital berhasil diakses',
        'application' => 'Perpustakaan Digital',
        'version' => '1.0.0'
    ]);
});
