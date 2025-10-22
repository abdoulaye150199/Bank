<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::prefix('v1')->group(function () {

    Route::post('register', [App\Http\Controllers\Api\V1\AuthController::class, 'register'])->name('api.v1.register');
    Route::post('login', [App\Http\Controllers\Api\V1\AuthController::class, 'login'])->name('api.v1.login');

    Route::middleware(['auth:sanctum'])->group(function () {

        Route::get('clients', [App\Http\Controllers\Api\V1\ClientController::class, 'index'])->name('api.v1.clients.index');

        Route::apiResource('comptes', App\Http\Controllers\Api\V1\CompteController::class);

        Route::get('profile', [App\Http\Controllers\Api\V1\ClientController::class, 'profile']);
        Route::patch('profile', [App\Http\Controllers\Api\V1\ClientController::class, 'updateProfile']);

        Route::post('logout', [App\Http\Controllers\Api\V1\AuthController::class, 'logout']);
    });
});
