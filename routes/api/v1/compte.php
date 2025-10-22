<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\CompteController;

// Routes des comptes (protégées et accessibles uniquement aux clients)
Route::middleware(['auth:sanctum'])->group(function () {
    Route::apiResource('comptes', CompteController::class)
        ->names([
            'index' => 'api.v1.comptes.index',
            'store' => 'api.v1.comptes.store',
            'show' => 'api.v1.comptes.show',
            'update' => 'api.v1.comptes.update',
            'destroy' => 'api.v1.comptes.destroy',
        ]);
});