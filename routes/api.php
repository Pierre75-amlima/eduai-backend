<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\CandidatureController;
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
    Route::middleware('auth:sanctum')->group(function () {

        // Authentification
        Route::prefix('auth')->group(function () {
            Route::get('/moi',          [AuthController::class, 'moi']);
            Route::post('/deconnexion', [AuthController::class, 'deconnexion']);
        });

        // Candidatures formateur
        Route::prefix('candidatures')->group(function () {
            // Étudiant — soumettre et voir sa candidature
            Route::post('/',        [CandidatureController::class, 'soumettre']);
            Route::get('/mon-statut', [CandidatureController::class, 'monStatut']);

            // Admin — gérer les candidatures
            Route::middleware('role:admin')->group(function () {
                Route::get('/',                    [CandidatureController::class, 'listerTout']);
                Route::patch('/{id}/approuver',    [CandidatureController::class, 'approuver']);
                Route::patch('/{id}/refuser',      [CandidatureController::class, 'refuser']);
            });
        });

    });

});