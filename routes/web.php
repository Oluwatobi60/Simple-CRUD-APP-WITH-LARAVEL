<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TobesticController;
use Illuminate\Foundation\Console\AboutCommand;

// Home route
Route::get('/', function () {
    return view('index');
});

// Logout route
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Public routes for authentication and about page
Route::middleware('guest')->controller(AuthController::class)->group(function () {
Route::get('/register', 'showRegister')->name('register');
Route::get('/login', 'showLogin')->name('login');
Route::post('/register', 'register')->name('register');
Route::post('/login', 'login')->name('login');
Route::get('/tobestic/about', [TobesticController::class, 'about'])->name('about');
});


// Protected routes for Tobestic members
/* Route::middleware('auth')->group(function () {
Route::get('/tobestic/staff', [TobesticController::class, 'staff'])->name('staff');
Route::get('/tobestic/create', [TobesticController::class, 'create'])->name('create');
Route::post('/tobestic', [TobesticController::class, 'store'])->name('tobestic.store');
Route::get('/tobestic/{id}', [TobesticController::class, 'show'])->name('show');
Route::delete('/tobestic/{id}', [TobesticController::class, 'destroy'])->name('tobestic.destroy');
});
 */

// Using controller route group for TobesticController with auth middleware
Route::middleware('auth')->controller(TobesticController::class)->group(function () {
Route::get('/tobestic/staff', 'staff')->name('staff');
Route::get('/tobestic/create', 'create')->name('create');
Route::post('/tobestic', 'store')->name('tobestic.store');
Route::get('/tobestic/{id}', 'show')->name('show');
Route::delete('/tobestic/{id}', 'destroy')->name('tobestic.destroy');
});