<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TccController;
use App\Http\Controllers\BancaController;
use App\Http\Controllers\AuthController;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['check.session'])->group(function () {
    
    Route::get('/', function () {
        return view('home');
    })->name('home');

    Route::resource('tcc', TccController::class);
    Route::resource('banca', BancaController::class);
    Route::get('/tcc/{id}/pdf', [TccController::class, 'pdf'])->name('tcc.pdf');
});
