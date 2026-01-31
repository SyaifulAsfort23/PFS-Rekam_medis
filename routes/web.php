<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\MedicalRecordController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard Umum (Bisa diakses Superadmin & User setelah login)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Rute yang membutuhkan Login
Route::middleware('auth')->group(function () {
    
    // --- KHUSUS SUPERADMIN (Kelola User) ---
    Route::middleware('can:is-superadmin')->group(function () {
        Route::resource('users', UserController::class);
    });

    // --- KHUSUS USER (Kelola Data Medis) ---
    Route::middleware('can:is-user')->group(function () {
        Route::resource('pasien', PatientController::class);
        Route::resource('dokter', DoctorController::class);
        Route::resource('obat', MedicineController::class);
        Route::resource('rekam-medis', MedicalRecordController::class);
    });

    // Profile bawaan Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';