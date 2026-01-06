<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\PresensiController;
use App\Http\Controllers\RekapController;
use App\Http\Controllers\ValidasiController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| AUTH DASHBOARD
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->get('/dashboard', 
    [DashboardController::class, 'index']
)->name('dashboard');

/*
|--------------------------------------------------------------------------
| PROFILE (SEMUA USER)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| MAHASISWA MANAGEMENT
| - DOSEN: CRUD semua mahasiswa
| - MAHASISWA: hanya akses wajah milik sendiri (dibatasi di UI & controller)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:dosen'])->group(function () {
    Route::get('/mahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa.index');
    Route::get('/mahasiswa/create', [MahasiswaController::class, 'create'])->name('mahasiswa.create');
    Route::post('/mahasiswa', [MahasiswaController::class, 'store'])->name('mahasiswa.store');
    Route::get('/mahasiswa/{id}/edit', [MahasiswaController::class, 'edit'])->name('mahasiswa.edit');
    Route::put('/mahasiswa/{id}', [MahasiswaController::class, 'update'])->name('mahasiswa.update');
    Route::delete('/mahasiswa/{id}', [MahasiswaController::class, 'destroy'])->name('mahasiswa.destroy');
});

// MAHASISWA: registrasi wajah (DIRI SENDIRI)
Route::middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::get('/registrasi-wajah', [MahasiswaController::class, 'wajahSaya'])->name('mahasiswa.wajah');
    Route::post('/registrasi-wajah', [MahasiswaController::class, 'simpanWajahSaya'])->name('mahasiswa.wajah.simpan');
});

/*
|--------------------------------------------------------------------------
| PRESENSI (MAHASISWA)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::get('/presensi', [PresensiController::class, 'index'])->name('presensi.index');
    Route::post('/presensi', [PresensiController::class, 'store'])->name('presensi.store');
});

/*
|--------------------------------------------------------------------------
| REKAP PRESENSI
|--------------------------------------------------------------------------
*/

// DOSEN: rekap semua mahasiswa
Route::middleware(['auth', 'role:dosen'])->get('/rekap', 
    [RekapController::class, 'index']
)->name('rekap.index');
Route::middleware(['auth', 'role:dosen'])->put('/rekap/{id}', 
    [RekapController::class, 'updateStatus']
)->name('rekap.update');

// MAHASISWA: rekap milik sendiri
Route::middleware(['auth', 'role:mahasiswa'])->get('/rekap-saya', 
    [RekapController::class, 'rekapSaya']
)->name('rekap.saya');

/*
|--------------------------------------------------------------------------
| PROFIL MAHASISWA (OPSIONAL VIEW)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:mahasiswa'])->get('/profil', function () {
    return view('mahasiswa.profil');
})->name('profil');

require __DIR__.'/auth.php';