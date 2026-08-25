<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\LogRequestLifecycle;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/users', [UserController::class, 'index'])->middleware(LogRequestLifecycle::class);

Route::get('/checkout', [UserController::class, 'checkout']);