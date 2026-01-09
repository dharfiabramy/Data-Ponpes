<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\SantriController;
use App\Http\Controllers\PimpinanController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\BiografiController;
use App\Http\Middleware\RoleMiddleware;

/*
|--------------------------------------------------------------------------
| LANDING & GUEST
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('landing');
})->name('landing');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.process');

    Route::get('/register', [LoginController::class, 'registerForm'])->name('register');
    Route::post('/register', [LoginController::class, 'register'])->name('register.process');
});

/*
|--------------------------------------------------------------------------
| AUTH (SEMUA YANG LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/galeri', [GaleriController::class, 'index'])->name('galeri.index');
});

/*
|--------------------------------------------------------------------------
| ADMIN ONLY
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', RoleMiddleware::class . ':admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'adminIndex'])->name('dashboard');

        // ✅ BIOGRAFI (FULL CRUD)
        Route::resource('biografi', BiografiController::class);

        // GALERI
        Route::post('/galeri', [GaleriController::class, 'store'])->name('galeri.store');
        Route::delete('/galeri/{id}', [GaleriController::class, 'destroy'])->name('galeri.destroy');

        // DATA MASTER
        Route::resource('guru', GuruController::class);
        Route::resource('santri', SantriController::class);
        Route::resource('pimpinan', PimpinanController::class);

        // SISTEM BELAJAR
        Route::get('/sistem', function () {
            return view('sistem.index');
        })->name('sistem.index');
});

/*
|--------------------------------------------------------------------------
| SANTRI
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', RoleMiddleware::class . ':santri'])->prefix('santri')->name('santri.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'santriIndex'])->name('dashboard');
});

/*
|--------------------------------------------------------------------------
| PENGUNJUNG
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', RoleMiddleware::class . ':pengunjung'])->prefix('pengunjung')->name('pengunjung.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'pengunjungIndex'])->name('dashboard');
});
