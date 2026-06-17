<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/dokter', [PublicController::class, 'daftarDokter'])->name('dokter.index');


/*
|--------------------------------------------------------------------------
| AUTH ROUTES (PASIEN)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');


/*
|--------------------------------------------------------------------------
| PASIEN DASHBOARD (LOGIN + ROLE PASIEN)
|--------------------------------------------------------------------------
*/
Route::prefix('pasien')
    ->name('pasien.')
    ->middleware(['auth', 'role:Pasien'])
    ->group(function () {

        // dashboard utama
        Route::get('/dashboard', [PasienController::class, 'dashboard'])->name('dashboard');

        // profil
        Route::get('/profil', [PasienController::class, 'profil'])->name('profil');
        Route::put('/profil', [PasienController::class, 'updateProfil'])->name('profil.update');

        // reservasi
        Route::get('/reservasi', [PasienController::class, 'reservasi'])->name('reservasi');
        Route::post('/reservasi', [PasienController::class, 'storeReservasi'])->name('reservasi.store');

        // histori
        Route::get('/histori', [PasienController::class, 'histori'])->name('histori');
    });


/*
|--------------------------------------------------------------------------
| REDIRECT SETELAH LOGIN (PENTING)
|--------------------------------------------------------------------------
*/
Route::get('/redirect', function () {
    $user = auth()->user();

    if ($user->hasRole('Pasien')) {
        return redirect()->route('pasien.dashboard');
    }

    return redirect('/admin'); // untuk admin & petugas
})->middleware('auth');