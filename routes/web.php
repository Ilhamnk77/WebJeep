<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DAdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GaleryController;
use App\Http\Controllers\KonfigurasiController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::middleware('guest')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/admin/dashboard', [DAdminController::class, 'index'])->name('admin.dashboard');

    Route::get('/user', [UserController::class, 'index'])->name('user');
    Route::post('/user', [UserController::class, 'store'])->name('user.store');
    Route::delete('/user/{id}', [UserController::class, 'destroy'])->name('user.destroy');
    Route::put('/user/{id}', [UserController::class, 'update'])->name('user.update');

    Route::get('/konfigurasi', [KonfigurasiController::class, 'index'])->name('konfigurasi');
    Route::put('/konfigurasi/{id}', [KonfigurasiController::class, 'update'])->name('konfigurasi.update');

    Route::get('/galery', [GaleryController::class, 'index'])->name('galery');
    Route::post('/galery', [GaleryController::class, 'store'])->name('galery.store');
    Route::delete('/galery/{id}', [GaleryController::class, 'destroy'])->name('galery.destroy');
});
