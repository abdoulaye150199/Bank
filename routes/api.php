<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group.
|
*/

Route::prefix('v1')->group(function () {
    // Routes utilisateur (authentification, profil)
    require __DIR__.'/api/v1/user.php';
    
    // Routes des comptes
    require __DIR__.'/api/v1/compte.php';
});
