<?php

use App\Http\Controllers\Api\AudienceController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AvocatController;
use App\Http\Controllers\Api\DecisionController;
use App\Http\Controllers\Api\DossierController;
use App\Http\Controllers\Api\JurisprudenceController;
use App\Http\Controllers\Api\PartieController;
use App\Http\Controllers\Api\ProcedureController;
use App\Http\Controllers\Api\TribunalController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - محكمة النقض
|--------------------------------------------------------------------------
*/

/* ── Authentification ── */
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user',     [AuthController::class, 'me']);
    Route::post('/logout',  [AuthController::class, 'logout']);
});

/* ── البحث (SearchPage / SearchRefPage) ── */
Route::post('/dossiers/recherche',           [DossierController::class, 'rechercheParNumero']);
Route::post('/dossiers/recherche-reference', [DossierController::class, 'rechercheParReference']);

/* ── Dossiers ── */
Route::apiResource('dossiers', DossierController::class);

/* ── Parties d'un dossier ── */
Route::apiResource('parties', PartieController::class)->only(['store', 'show', 'update', 'destroy']);

/* ── Procédures ── */
Route::apiResource('procedures', ProcedureController::class);

/* ── Audiences (جداول الجلسات) ── */
Route::apiResource('audiences', AudienceController::class);

/* ── Décisions ── */
Route::apiResource('decisions', DecisionController::class);

/* ── Tribunaux ── */
Route::apiResource('tribunaux', TribunalController::class)->only(['index', 'show', 'store', 'update', 'destroy']);

/* ── Avocats ── */
Route::apiResource('avocats', AvocatController::class);

/* ── Jurisprudence (الاجتهادات القضائية) ── */
Route::get('/jurisprudences/total', [JurisprudenceController::class, 'total']);
Route::apiResource('jurisprudences', JurisprudenceController::class);
