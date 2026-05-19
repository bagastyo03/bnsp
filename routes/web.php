<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\PesertaController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\UserController;

/* ─────────────────────────────────────────
   AUTH
───────────────────────────────────────── */
Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout',[AuthController::class, 'logout'])->name('logout')->middleware('auth');

/* ─────────────────────────────────────────
   ADMIN ROUTES (role: admin)
───────────────────────────────────────── */
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');

    Route::resource('jurusan',     JurusanController::class);
    Route::resource('peserta',     PesertaController::class);
    Route::resource('pendaftaran', PendaftaranController::class);

    // Manajemen akun user
    Route::get('/users',          [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create',   [UserController::class, 'create'])->name('users.create');
    Route::post('/users',         [UserController::class, 'store'])->name('users.store');
    Route::delete('/users/{id}',  [UserController::class, 'destroy'])->name('users.destroy');
});

/* ─────────────────────────────────────────
   PESERTA ROUTES (role: peserta)
───────────────────────────────────────── */
Route::middleware(['auth', 'role:peserta'])->group(function () {
    Route::get('/dashboard', [HomeController::class, 'pesertaDashboard'])->name('peserta.dashboard');
});
