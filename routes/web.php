<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\DailyLogController;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/home', [AuthController::class, 'home']);
Route::post('/logout', [AuthController::class, 'logout']);

Route::get('/foods', [FoodController::class, 'show']);
Route::get('/api/foods', [FoodController::class, 'index']);
Route::post('/daily-log-items', [DailyLogController::class, 'store']);
