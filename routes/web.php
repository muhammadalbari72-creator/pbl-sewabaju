<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;

Route::get('/', function () {
    return view('welcome');
});

// LOGIN
Route::get('/login', [LoginController::class, 'index']);

// DASHBOARD
Route::get('/dashboard', [DashboardController::class, 'index']);

// ITEMS
Route::get('/items', [ItemController::class, 'index']);
