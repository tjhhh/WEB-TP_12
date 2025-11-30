<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PegawaiController;

Route::get('/list_pegawai', [PegawaiController::class, 'index']);

Route::get('/add_pegawai', [PegawaiController::class, 'createView']);

Route::post('/add_pegawai', [PegawaiController::class, 'store']);
