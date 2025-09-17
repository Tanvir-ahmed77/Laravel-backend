<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
//use Illuminate\Support\Facades\DB;
//
//Route::get('/check-db', function () {
//    return DB::connection()->getDatabaseName();
//});

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

 //Protected routes
Route::middleware('auth:api')->get('/dashboard', [AuthController::class, 'dashboard']);

// Public routes

