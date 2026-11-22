<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ApplicantProfileController;
use App\Http\Controllers\Api\ApplicantCvController;
use App\Http\Controllers\Api\ApplicantPortfolioController;
use App\Http\Controllers\Api\ApplicantSkillController;
use Illuminate\Support\Facades\Route;

// Public authentication.
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

// Authenticated endpoints.
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // Applicant endpoints.
    Route::middleware('role:APPLICANT')
        ->prefix('applicant')
        ->group(function () {

            // Profile.
            Route::get('/profile', [ApplicantProfileController::class, 'show']);
            Route::put('/profile', [ApplicantProfileController::class, 'update']);

            // CV.
            Route::get('/cv', [ApplicantCvController::class, 'show']);
            Route::post('/cv', [ApplicantCvController::class, 'upload']);
            Route::get('/cv/download', [ApplicantCvController::class, 'download']);
            Route::delete('/cv', [ApplicantCvController::class, 'destroy']);

            // Portfolio.
            Route::get('/portfolio', [ApplicantPortfolioController::class, 'show']);
            Route::put('/portfolio', [ApplicantPortfolioController::class, 'update']);

            // Skills.
            Route::get('/skills', [ApplicantSkillController::class, 'index']);
            Route::post('/skills', [ApplicantSkillController::class, 'store']);
            Route::delete('/skills/{id}', [ApplicantSkillController::class, 'destroy']);
        });
});
