<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AdminMiddleware;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/admin/dashboard', function () {
    return 'Welcome to BookNest Admin Dashboard';
})->middleware(AdminMiddleware::class)->name('admin.dashboard');