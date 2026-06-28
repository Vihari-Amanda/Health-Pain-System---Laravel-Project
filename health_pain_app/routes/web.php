<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PainController;
use App\Http\Controllers\HealthController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProgressController;

// --------------------
// Home / Landing Page
// --------------------
Route::get('/', function () {
    if (!auth()->check()) {
        // Guest නම් dashboard redirect
        return redirect()->route('dashboard');
    }
    // Logged-in user නම් home page
    return view('home');
})->name('home');

// --------------------
// Auth Routes
// --------------------
Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// --------------------
// Dashboard / Main page
// --------------------
Route::get('/dashboard', [PainController::class, 'home'])->name('dashboard');

// --------------------
// Protected Routes (auth middleware)
// --------------------
Route::middleware('auth')->group(function () {

    // -------------------- Pain Routes --------------------
    Route::get('/pain', [PainController::class, 'create'])->name('pains.add');
    Route::post('/pain/store', [PainController::class, 'store'])->name('pains.store');

    // -------------------- Health Routes --------------------
    Route::get('/health', [HealthController::class, 'create'])->name('healths.add');
    Route::post('/health/store', [HealthController::class, 'store'])->name('healths.store');

    // AJAX route for health chart data
    Route::get('/healths/data', [HealthController::class, 'getHealthData'])->name('healths.data');

    // -------------------- Progress Chart --------------------
    Route::get('/progress', [ProgressController::class, 'index'])->name('progress');

    // -------------------- About Page --------------------
    Route::get('/about', function () {
        return view('about');
    })->name('about');

});