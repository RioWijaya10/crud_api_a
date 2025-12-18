<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\KelasController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    // Siswa
    Route::post('/siswa/create', [SiswaController::class, 'create']);
    Route::get('/siswa/read', [SiswaController::class, 'read']);
    Route::put('/siswa/update', [SiswaController::class, 'update']);
    Route::delete('/siswa/delete', [SiswaController::class, 'delete']);

    // Guru
    Route::post('/guru/create', [GuruController::class, 'create']);
    Route::get('/guru/read', [GuruController::class, 'read']);
    Route::put('/guru/update', [GuruController::class, 'update']);
    Route::delete('/guru/delete', [GuruController::class, 'delete']);

    // Kelas
    Route::post('/kelas/create', [KelasController::class, 'create']);
    Route::get('/kelas/read', [KelasController::class, 'read']);
    Route::put('/kelas/update', [KelasController::class, 'update']);
    Route::delete('/kelas/delete', [KelasController::class, 'delete']);

});
