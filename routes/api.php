<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\CandidatureController;
use App\Http\Controllers\API\CourseController;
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

    // Routes publiques — cours
    Route::get('/courses',      [CourseController::class, 'index']);
    Route::get('/courses/{id}', [CourseController::class, 'show']);

    // Routes protégées — nécessitent un token valide
    Route::middleware('auth:sanctum')->group(function () {

        // Authentification
        Route::prefix('auth')->group(function () {
            Route::get('/moi',          [AuthController::class, 'moi']);
            Route::post('/deconnexion', [AuthController::class, 'deconnexion']);
        });

        // Candidatures formateur
        Route::prefix('candidatures')->group(function () {
            Route::post('/',            [CandidatureController::class, 'soumettre']);
            Route::get('/mon-statut',   [CandidatureController::class, 'monStatut']);

            Route::middleware('role:admin')->group(function () {
                Route::get('/',                  [CandidatureController::class, 'listerTout']);
                Route::patch('/{id}/approuver',  [CandidatureController::class, 'approuver']);
                Route::patch('/{id}/refuser',    [CandidatureController::class, 'refuser']);
            });
        });

        // Cours — formateur
        Route::middleware('role:formateur')->group(function () {
            Route::post('/courses',                  [CourseController::class, 'store']);
            Route::put('/courses/{id}',              [CourseController::class, 'update']);
            Route::delete('/courses/{id}',           [CourseController::class, 'destroy']);
            Route::patch('/courses/{id}/soumettre',  [CourseController::class, 'soumettre']);
            Route::get('/mes-cours',                 [CourseController::class, 'mesCours']);
        });

        // Cours — admin
        Route::middleware('role:admin')->group(function () {
            Route::patch('/courses/{id}/publier',  [CourseController::class, 'publier']);
            Route::patch('/courses/{id}/rejeter',  [CourseController::class, 'rejeter']);
        });

    });

});