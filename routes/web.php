<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SeminarController;
use App\Http\Controllers\PesertaController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TiketController;
use App\Http\Controllers\PembiaraController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard')->middleware('auth');

// Auth routes
Route::get('login', [AuthController::class, 'showLogin'])->name('login');
Route::post('login', [AuthController::class, 'login'])->name('login.post');
Route::get('register', [AuthController::class, 'showRegister'])->name('register');
Route::post('register', [AuthController::class, 'register'])->name('register.post');
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

Route::get('password/forgot', [AuthController::class, 'showForgot'])->name('password.forgot');
Route::post('password/forgot', [AuthController::class, 'sendReset'])->name('password.forgot.post');
Route::get('password/reset', [AuthController::class, 'showReset'])->name('password.reset');
Route::post('password/reset', [AuthController::class, 'resetPassword'])->name('password.reset.post');

Route::middleware('auth')->group(function () {
	Route::resource('seminars', SeminarController::class);
	Route::resource('pesertas', PesertaController::class);
	Route::get('pembicaras', [PembiaraController::class, 'index'])->name('pembicaras.index');
	Route::get('pembicaras/create', [PembiaraController::class, 'createStandalone'])->name('pembicaras.create.standalone');
	Route::post('pembicaras', [PembiaraController::class, 'storeStandalone'])->name('pembicaras.store.standalone');
	Route::get('seminars/{seminar}/pendaftaran', [PendaftaranController::class, 'create'])->name('pendaftaran.create');
	Route::post('seminars/{seminar}/pendaftaran', [PendaftaranController::class, 'store'])->name('pendaftaran.store');
	Route::delete('seminars/{seminar}/pendaftaran/{peserta}', [PendaftaranController::class, 'destroy'])->name('pendaftaran.destroy');

	// Tiket routes
	Route::get('seminars/{seminar}/tikets/create', [TiketController::class, 'create'])->name('tikets.create');
	Route::post('seminars/{seminar}/tikets', [TiketController::class, 'store'])->name('tikets.store');
	Route::get('seminars/{seminar}/tikets/{tiket}/edit', [TiketController::class, 'edit'])->name('tikets.edit');
	Route::put('seminars/{seminar}/tikets/{tiket}', [TiketController::class, 'update'])->name('tikets.update');
	Route::delete('seminars/{seminar}/tikets/{tiket}', [TiketController::class, 'destroy'])->name('tikets.destroy');

	// Pembicara routes
	Route::get('seminars/{seminar}/pembicaras/create', [PembiaraController::class, 'create'])->name('pembicaras.create');
	Route::post('seminars/{seminar}/pembicaras', [PembiaraController::class, 'store'])->name('pembicaras.store');
	Route::get('seminars/{seminar}/pembicaras/{pembicara}/edit', [PembiaraController::class, 'edit'])->name('pembicaras.edit');
	Route::put('seminars/{seminar}/pembicaras/{pembicara}', [PembiaraController::class, 'update'])->name('pembicaras.update');
	Route::delete('seminars/{seminar}/pembicaras/{pembicara}', [PembiaraController::class, 'destroy'])->name('pembicaras.destroy');
});
