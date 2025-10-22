<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\ClientController;

// Routes publiques
Route::post('register', [AuthController::class, 'register'])->name('api.v1.register');
Route::post('login', [AuthController::class, 'login'])->name('api.v1.login');

// Routes protégées
Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('profile', [ClientController::class, 'profile'])->name('api.v1.profile');
    Route::patch('profile', [ClientController::class, 'updateProfile'])->name('api.v1.profile.update');
    Route::post('logout', [AuthController::class, 'logout'])->name('api.v1.logout');
});