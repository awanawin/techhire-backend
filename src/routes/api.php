<?php

use App\Http\Controllers\Api\ApplicantApplicationController;
use App\Http\Controllers\Api\ApplicantCvController;
use App\Http\Controllers\Api\ApplicantInterviewController;
use App\Http\Controllers\Api\ApplicantPortfolioController;
use App\Http\Controllers\Api\ApplicantProfileController;
use App\Http\Controllers\Api\ApplicantSkillController;
use App\Http\Controllers\Api\ApplicationFileDownloadController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CompanyProfileController;
use App\Http\Controllers\Api\JobCatalogController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\RecruiterApplicationController;
use App\Http\Controllers\Api\RecruiterJobController;
use App\Http\Controllers\Api\RecruiterProfileController;
use App\Http\Controllers\Api\RecruiterScreeningController;
use App\Http\Controllers\Api\RecruiterVerificationController;
use App\Http\Controllers\Api\SkillController;
use Illuminate\Support\Facades\Route;

// Public authentication.
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:registration');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
});

// All authenticated endpoints.
Route::middleware('auth:sanctum')->group(function () {

    // Authentication.
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // Master data.
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/skills', [SkillController::class, 'index']);

    // Notifications (Applicant & Recruiter).
    Route::prefix('notifications')->group(function () {
        Route::get('/', [NotificationController::class, 'index']);
        Route::get('/{id}', [NotificationController::class, 'show']);
        Route::patch('/read-all', [NotificationController::class, 'markAllAsRead']);
        Route::patch('/{id}/read', [NotificationController::class, 'markAsRead']);
    });

    // Applicant endpoints.
    Route::middleware('role:APPLICANT')->group(function () {

        // Job catalog.
        Route::get('/jobs', [JobCatalogController::class, 'index']);
        Route::get('/jobs/{id}', [JobCatalogController::class, 'show']);

        // Application submission.
        Route::post(
            '/jobs/{jobId}/applications',
            [ApplicantApplicationController::class, 'store']
        );

        Route::prefix('applicant')->group(function () {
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

            // Application history.
            Route::get('/applications', [ApplicantApplicationController::class, 'index']);
            Route::get(
                '/applications/{applicationId}',
                [ApplicantApplicationController::class, 'show']
            );

            // Interview invitations.
            Route::get('/interviews', [ApplicantInterviewController::class, 'index']);
            Route::patch(
                '/interviews/{invitationId}/respond',
                [ApplicantInterviewController::class, 'respond']
            );
        });
    });

    // Recruiter endpoints.
    Route::middleware('role:RECRUITER')
        ->prefix('recruiter')
        ->group(function () {

            // Profile.
            Route::get('/profile', [RecruiterProfileController::class, 'show']);

            // Company.
            Route::get('/company', [CompanyProfileController::class, 'show']);
            Route::put('/company', [CompanyProfileController::class, 'update']);

            // Job management.
            Route::get('/jobs', [RecruiterJobController::class, 'index']);
            Route::post('/jobs', [RecruiterJobController::class, 'store']);
            Route::get('/jobs/{id}', [RecruiterJobController::class, 'show']);
            Route::put('/jobs/{id}', [RecruiterJobController::class, 'update']);
            Route::patch('/jobs/{id}/publish', [RecruiterJobController::class, 'publish']);
            Route::patch('/jobs/{id}/withdraw', [RecruiterJobController::class, 'withdraw']);

            // Application management.
            Route::get(
                '/jobs/{jobId}/applications',
                [RecruiterApplicationController::class, 'index']
            );

            Route::get(
                '/applications/{applicationId}',
                [RecruiterApplicationController::class, 'show']
            );

            // Screening.
            Route::patch(
                '/applications/{applicationId}/status',
                [RecruiterScreeningController::class, 'updateStatus']
            );

            // Interview invitation.
            Route::post(
                '/applications/{applicationId}/interviews',
                [RecruiterScreeningController::class, 'inviteInterview']
            );
        });

    // Admin verification endpoints.
    Route::middleware('role:ADMIN,SUPER_ADMIN')
        ->prefix('admin')
        ->group(function () {
            Route::get('/recruiters', [RecruiterVerificationController::class, 'index']);
            Route::patch('/recruiters/{id}/approve', [RecruiterVerificationController::class, 'approve']);
            Route::patch('/recruiters/{id}/reject', [RecruiterVerificationController::class, 'reject']);
        });
});

Route::middleware(['auth:sanctum', 'role:APPLICANT,RECRUITER'])->get('/application-files/{id}/download', ApplicationFileDownloadController::class);
Route::middleware(['auth:sanctum', 'role:RECRUITER'])->delete('/recruiter/jobs/{id}', [RecruiterJobController::class, 'destroy']);
