<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\AbsensiGuruController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// Redirect root ke dashboard
Route::get('/', function () {
    return redirect()->route('absensis.index');
});

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth',  'role:admin,guru']) // Hanya admin dan guru yang bisa akses dashboard
    ->name('dashboard');

// Group route yang butuh login
Route::middleware(['auth'])->group(function () {
    Route::resource('siswa', SiswaController::class);
    Route::resource('guru', GuruController::class);
    Route::resource('absensis', AbsensiController::class);
    Route::resource('absensiguru', AbsensiGuruController::class);
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Route role-based
Route::get('/admin', function () {
    return "Halaman Admin";
})->middleware(['auth', 'role:admin']);

Route::get('/guru.index', function () {
    return "Halaman Guru";
})->middleware(['auth', 'role:admin,guru']);

require __DIR__ . '/auth.php';
