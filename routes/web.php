<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\AdminMiddleware;

Route::get('/', function () {
    return view('welcome');
});

// Guest routes
Route::middleware('guest')->group(function () {

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:5,1')
        ->name('register.store');

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

// Authenticated user routes
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('reader.dashboard');
    })->name('dashboard');

    Route::get('/reader/dashboard', function () {
        return view('dashboard', ['role' => 'Reader']);
    })->name('reader.dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});

// Protected admin route
Route::get('/admin/dashboard', function () {
    return view('dashboard', ['role' => 'Admin']);
})->middleware(AdminMiddleware::class)->name('admin.dashboard');