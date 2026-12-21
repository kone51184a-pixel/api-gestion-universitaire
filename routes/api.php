<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CoursController;
use App\Http\Controllers\Api\EnseignantController;
use App\Http\Controllers\Api\EtudiantController;
use App\Http\Controllers\Api\FiliereController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

/*
| Toutes ces routes commencent par /api (ex. : http://127.0.0.1:8000/api/etudiants).
*/

Route::get('/', fn () => response()->json([
    'success' => true,
    'message' => 'API Gestion universitaire : en ligne',
    'data'    => ['ressources' => ['/api/filieres', '/api/etudiants', '/api/enseignants', '/api/cours']],
]));

// ----- Authentification -----
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protégées : il faut envoyer le jeton reçu au login (Authorization: Bearer <token>)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
});

// ----- Utilisateurs (pour l'application Android testApi) -----
Route::get('/users', [UserController::class, 'index']);

// ----- Ressources (CRUD) -----
// apiResource crée les 5 routes : index, store, show, update, destroy
Route::apiResource('filieres', FiliereController::class);
Route::apiResource('etudiants', EtudiantController::class);
Route::apiResource('enseignants', EnseignantController::class);
// "cours" ne change pas au singulier : on garde {cours} comme nom de paramètre
Route::apiResource('cours', CoursController::class)->parameters(['cours' => 'cours']);
