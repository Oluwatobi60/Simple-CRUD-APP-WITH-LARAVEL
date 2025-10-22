<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TobesticController;
use Illuminate\Foundation\Console\AboutCommand;

Route::get('/', function () {
    return view('index');
});

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/tobestic/about', [TobesticController::class, 'about'])->name('about');
Route::get('/tobestic/staff', [TobesticController::class, 'staff'])->name('staff');
Route::get('/tobestic/create', [TobesticController::class, 'create'])->name('create');
Route::post('/tobestic', [TobesticController::class, 'store'])->name('tobestic.store');
Route::get('/tobestic/{id}', [TobesticController::class, 'show'])->name('show');
Route::delete('/tobestic/{id}', [TobesticController::class, 'destroy'])->name('tobestic.destroy');
