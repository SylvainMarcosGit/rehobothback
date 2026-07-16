<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\FormationController;
use App\Http\Controllers\Api\PublicationController;
use App\Http\Controllers\Api\RegistrationController;
use App\Http\Controllers\Api\VideoController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API publique (site vitrine Rehoboth)
|--------------------------------------------------------------------------
*/

// Formations + contenu lié
Route::get('formations', [FormationController::class, 'index']);
Route::get('formations/{id}', [FormationController::class, 'show']);
Route::get('formations/{id}/videos', [FormationController::class, 'videos']);
Route::get('formations/{id}/publications', [FormationController::class, 'publications']);

// Vidéos & publications en lecture
Route::get('videos', [VideoController::class, 'index']);
// Compte une vue (appelé au lancement d'une vidéo ; limité contre le spam).
Route::post('videos/{video}/view', [VideoController::class, 'view'])
    ->middleware('throttle:60,1');
Route::get('publications', [PublicationController::class, 'index']);
// Likes : limité pour éviter le spam d'incrémentation (le garde-fou front est contournable).
Route::post('publications/{publication}/like', [PublicationController::class, 'like'])
    ->middleware('throttle:30,1');

// Inscription du public à une formation (limité contre les soumissions abusives).
Route::post('registrations', [RegistrationController::class, 'store'])
    ->middleware('throttle:10,1');

// Marque le badge comme généré (appelé publiquement après le téléchargement du badge).
Route::post('registrations/{registration}/badge', [RegistrationController::class, 'markBadge'])
    ->middleware('throttle:20,1');

// Authentification du back office (limité contre le brute-force du mot de passe admin).
Route::post('auth/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1');

/*
|--------------------------------------------------------------------------
| API protégée (back office — token Sanctum requis)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {
    Route::get('auth/me', [AuthController::class, 'me']);
    Route::put('auth/profile', [AuthController::class, 'updateProfile']);
    Route::post('auth/logout', [AuthController::class, 'logout']);

    Route::get('admin/dashboard', [DashboardController::class, 'index']);

    // Formations (CRUD — les couleurs restent figées par la charte côté serveur)
    Route::post('formations', [FormationController::class, 'store']);
    Route::put('formations/{id}', [FormationController::class, 'update']);
    Route::delete('formations/{id}', [FormationController::class, 'destroy']);

    // Inscriptions (gestion)
    Route::get('registrations', [RegistrationController::class, 'index']);
    Route::get('registrations/{registration}', [RegistrationController::class, 'show']);
    Route::put('registrations/{registration}', [RegistrationController::class, 'update']);
    Route::delete('registrations/{registration}', [RegistrationController::class, 'destroy']);

    // Vidéos (CRUD)
    Route::post('videos', [VideoController::class, 'store']);
    Route::put('videos/{video}', [VideoController::class, 'update']);
    Route::delete('videos/{video}', [VideoController::class, 'destroy']);

    // Publications (CRUD)
    Route::post('publications', [PublicationController::class, 'store']);
    Route::put('publications/{publication}', [PublicationController::class, 'update']);
    Route::delete('publications/{publication}', [PublicationController::class, 'destroy']);
});
