<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Visitor;
use Illuminate\Support\Facades\Route;

/* Halaman publik */
Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/profil-desa', 'profile')->name('profile');
    Route::get('/wisata', 'wisata')->name('wisata.index');
    Route::get('/umkm', 'umkm')->name('umkm');
});

/* Alamat lama diarahkan ke menu Wisata yang sudah terintegrasi. */
Route::redirect('/destinasi', '/wisata', 301);
Route::redirect('/layanan-wisata', '/wisata', 301);

/* Autentikasi */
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

// Area Admin
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        // Destinasi dan layanan dikelola dari satu menu dan satu kelompok halaman Wisata.
        Route::get('/wisata', [Admin\WisataController::class, 'index'])->name('wisata.index');
        Route::get('/wisata/create/{type}', [Admin\WisataController::class, 'create'])
            ->whereIn('type', ['destinasi', 'layanan'])
            ->name('wisata.create');
        Route::post('/wisata/{type}', [Admin\WisataController::class, 'store'])
            ->whereIn('type', ['destinasi', 'layanan'])
            ->name('wisata.store');
        Route::get('/wisata/{type}/{id}/edit', [Admin\WisataController::class, 'edit'])
            ->whereIn('type', ['destinasi', 'layanan'])
            ->whereNumber('id')
            ->name('wisata.edit');
        Route::put('/wisata/{type}/{id}', [Admin\WisataController::class, 'update'])
            ->whereIn('type', ['destinasi', 'layanan'])
            ->whereNumber('id')
            ->name('wisata.update');
        Route::delete('/wisata/{type}/{id}', [Admin\WisataController::class, 'destroy'])
            ->whereIn('type', ['destinasi', 'layanan'])
            ->whereNumber('id')
            ->name('wisata.destroy');

        Route::resource('umkm', Admin\UmkmController::class)->except('show');

        // Admin hanya melihat pengajuan dan memperbarui status reservasi.
        Route::get('/reservations', [Admin\ReservationController::class, 'index'])
            ->name('reservations.index');
        Route::patch('/reservations/{reservation}/status', [Admin\ReservationController::class, 'updateStatus'])
            ->name('reservations.update-status');

        // Tautan lama tetap diarahkan ke halaman Wisata terpadu.
        Route::redirect('/destinations', '/admin/wisata', 301);
        Route::redirect('/services', '/admin/wisata', 301);
    });

// Area Pengunjung
Route::middleware(['auth', 'role:pengunjung'])
    ->prefix('pengunjung')
    ->name('visitor.')
    ->group(function () {

        Route::get('/', [Visitor\DashboardController::class, 'index'])
            ->name('dashboard');

        // Reservasi
        Route::get('/reservasi', [Visitor\ReservationController::class, 'index'])
            ->name('reservations.index');

        Route::get('/reservasi/buat', [Visitor\ReservationController::class, 'create'])
            ->name('reservations.create');

        Route::post('/reservasi', [Visitor\ReservationController::class, 'store'])
            ->name('reservations.store');

        // Edit dan update reservasi
        Route::get('/reservasi/{reservation}/edit', [Visitor\ReservationController::class, 'edit'])
            ->name('reservations.edit');

        Route::put('/reservasi/{reservation}', [Visitor\ReservationController::class, 'update'])
            ->name('reservations.update');

        // Batalkan reservasi
        Route::delete('/reservasi/{reservation}', [Visitor\ReservationController::class, 'destroy'])
            ->name('reservations.destroy');

        // Profil
        Route::get('/profil', [Visitor\ProfileController::class, 'edit'])
            ->name('profile.edit');

        Route::put('/profil', [Visitor\ProfileController::class, 'update'])
            ->name('profile.update');
    });
