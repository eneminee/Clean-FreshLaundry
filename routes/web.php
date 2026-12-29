<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

Route::view('/login', 'login')->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');
Route::view('/dashboard', 'dashboard')->name('dashboard')->middleware('auth');

Route::resource('services', ServiceController::class)
    ->except(['show'])
    ->middleware('auth');
