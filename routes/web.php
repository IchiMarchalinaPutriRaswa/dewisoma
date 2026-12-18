<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Visitor;
use Illuminate\Support\Facades\Route;

// Halaman publik
Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/profil-desa', 'profile')->name('profile');
    Route::get('/destinasi', 'destinations')->name('destinations');
    Route::get('/umkm', 'umkm')->name('umkm');
    Route::get('/layanan-wisata', 'services')->name('services');
});

// Autentikasi
Route::middleware('guest')->controller(AuthController::class)->group(function () {
    Route::get('/login', 'showLogin')->name('login');
    Route::post('/login', 'login')->middleware('throttle:10,1');

    Route::get('/register', 'showRegister')->name('register');
    Route::post('/register', 'register');

    Route::get('/lupa-password', 'showForgot')->name('password.request');
    Route::post('/lupa-password', 'sendResetLink')
        ->middleware('throttle:5,1')
        ->name('password.email');

    Route::get('/reset-password/{token}', 'showReset')->name('password.reset');
    Route::post('/reset-password', 'reset')->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

//Area admin
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::resource('destinations', Admin\DestinationController::class)->except('show');
        Route::resource('umkm', Admin\UmkmController::class)->except('show');
        Route::resource('services', Admin\ServiceController::class)->except('show');

        // Admin hanya dapat melihat pengajuan dan memperbarui status reservasi.
        Route::get('/reservations', [Admin\ReservationController::class, 'index'])
            ->name('reservations.index');
        Route::patch('/reservations/{reservation}/status', [Admin\ReservationController::class, 'updateStatus'])
            ->name('reservations.update-status');
    });

// Area pengunjung
Route::middleware(['auth', 'role:pengunjung'])
    ->prefix('pengunjung')
    ->name('visitor.')
    ->group(function () {
        Route::get('/', [Visitor\DashboardController::class, 'index'])->name('dashboard');

        Route::get('/reservasi', [Visitor\ReservationController::class, 'index'])
            ->name('reservations.index');
        Route::get('/reservasi/buat', [Visitor\ReservationController::class, 'create'])
            ->name('reservations.create');
        Route::post('/reservasi', [Visitor\ReservationController::class, 'store'])
            ->name('reservations.store');
        Route::delete('/reservasi/{reservation}', [Visitor\ReservationController::class, 'destroy'])
            ->name('reservations.destroy');

        Route::get('/profil', [Visitor\ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profil', [Visitor\ProfileController::class, 'update'])->name('profile.update');
    });
