<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;


Route::middleware('guest')->group(function(){
    Route::get('/register',[AuthController::class,'createRegister'])->name('auth.register');
    Route::post('/register',[AuthController::class,'storeRegister'])->name('auth.register.store');
    Route::get('/login',[AuthController::class,'createLogin'])->name('auth.login');
    Route::post('/login',[AuthController::class,'storeLogin'])->name('auth.login.store');
});

Route::middleware('auth')->group(function(){
    Route::get('/',[DashboardController::class,'index'])->name('dashboard.index');
    Route::post('/logout',[AuthController::class,'logout'])->name('auth.logout');
});