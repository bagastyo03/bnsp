<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\PesertaController;
use App\Http\Controllers\PendaftaranController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::resource('jurusan', JurusanController::class);
Route::resource('peserta', PesertaController::class);
Route::resource('pendaftaran', PendaftaranController::class);
