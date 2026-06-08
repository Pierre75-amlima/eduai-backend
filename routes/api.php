<?php

use App\Http\Controllers\API\AuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes API EduAI — préfixe /api/v1/
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {

    // Routes publiques — authentification
    Route::prefix('auth')->group(function () {
        Route::post('/inscription', [AuthController::class, 'inscription']);
        Route::post('/connexion',   [AuthController::class, 'connexion']);
    });

    // Routes protégées — nécessitent un token valide
    Route::middleware('auth:sanctum')->prefix('auth')->group(function () {
        Route::get('/moi',          [AuthController::class, 'moi']);
        Route::post('/deconnexion', [AuthController::class, 'deconnexion']);
    });

});