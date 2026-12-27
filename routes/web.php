<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;

Route::get('/halo', function () {
    return view('halo', ['nama' =>'Dheva']);
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::get('/test-admin', fn () => 'Halaman Admin')->middleware('role:admin');
    Route::get('/test-finance', fn () => 'Halaman Finance')->middleware('role:admin,finance');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::resource('users', UserController::class)
    ->except('show')
    ->middleware('role:admin');

    Route::resource('categories', CategoryController::class)
    ->except('show')
    ->middleware('role:admin,finance');

    Route::resource('transactions', TransactionController::class)->only('index');

Route::resource('transactions', TransactionController::class)
    ->except(['index', 'show'])
    ->middleware('role:admin,finance');
});