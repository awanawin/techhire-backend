<?php

use App\Http\Controllers\Api;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\OperationsController;
use App\Http\Controllers\Web\PortalController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

Livewire::setUpdateRoute(fn ($handle) => Route::post(config('app.asset_prefix') . '/livewire/update', $handle));
Livewire::setScriptRoute(fn ($handle) => Route::get(config('app.asset_prefix') . '/livewire/livewire.js', $handle));

// HTML adapter: web forms reuse the API handlers and their validation/ownership rules.
$action = function ($verb, $path, $name, $controller, $method, $redirect = null) {
    Route::match([$verb], $path, function (Request $request) use ($controller, $method, $redirect) {
        try {
            $response = app()->call([app($controller), $method], ['request' => $request, ...$request->route()->parameters()]);
        } catch (HttpExceptionInterface $error) {
            if ($error->getStatusCode() !== 422) {
                throw $error;
            }

            return back()->withErrors(['form' => $error->getMessage()])->withInput();
        }
        $body = $response->getData(true);
        if ($response->getStatusCode() >= 400) {
            if ($response->getStatusCode() !== 422) {
                abort($response->getStatusCode(), $body['message'] ?? 'Permintaan gagal.');
            }

            return back()->withErrors(['form' => $body['message'] ?? 'Periksa data form.'])->withInput();
        }

        return ($redirect ? redirect()->route($redirect) : back())->with('status', $body['message'] ?? 'Perubahan disimpan.');
    })->name($name);
};
Route::get('/', [PortalController::class, 'catalog'])->name('home');
Route::get('/lowongan', [PortalController::class, 'catalog'])->name('jobs.index');
Route::get('/lowongan/{id}', [PortalController::class, 'job'])->whereNumber('id')->name('jobs.show');
Route::middleware('guest')->group(function () {
    Route::view('/masuk', 'pages.auth.login')->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->middleware('throttle:login')->name('login.store');
    Route::view('/register', 'pages.auth.register')->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:registration')->name('register.store');
});
Route::middleware('auth')->group(function () use ($action) {
    Route::get('/dashboard', fn (Request $request) => redirect()->route(match ($request->user()->role) {
        'APPLICANT' => 'applicant.profile', 'RECRUITER' => 'recruiter.dashboard', default => 'operations.recruiters.index',
    }))->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/berkas-lamaran/{id}', Api\ApplicationFileDownloadController::class)->middleware('role:APPLICANT,RECRUITER')->name('application.files.download');
    Route::get('/notifikasi', [PortalController::class, 'notifications'])->middleware('role:APPLICANT,RECRUITER')->name('notifications.index');
    $action('PATCH', '/notifikasi/{id}/baca', 'notifications.read', Api\NotificationController::class, 'markAsRead');

    Route::middleware('role:APPLICANT')->group(function () use ($action) {
        Route::get('/pelamar/profil', [PortalController::class, 'profile'])->name('applicant.profile');
        Route::get('/pelamar/keahlian', [PortalController::class, 'profile'])->name('applicant.skills');
        $action('PUT', '/pelamar/profil', 'applicant.profile.update', Api\ApplicantProfileController::class, 'update');
        $action('POST', '/pelamar/cv', 'applicant.cv.upload', Api\ApplicantCvController::class, 'upload');
        $action('DELETE', '/pelamar/cv', 'applicant.cv.delete', Api\ApplicantCvController::class, 'destroy');
        Route::get('/pelamar/cv/download', [Api\ApplicantCvController::class, 'download'])->name('applicant.cv.download');
        $action('POST', '/pelamar/keahlian', 'applicant.skills.store', Api\ApplicantSkillController::class, 'store');
        $action('DELETE', '/pelamar/keahlian/{id}', 'applicant.skills.delete', Api\ApplicantSkillController::class, 'destroy');
        Route::get('/pelamar/lowongan/{id}/lamar', [PortalController::class, 'job'])->name('applicant.jobs.apply');
        $action('POST', '/pelamar/lowongan/{jobId}/lamar', 'applicant.applications.store', Api\ApplicantApplicationController::class, 'store', 'applicant.applications.index');
        Route::get('/pelamar/lamaran', [PortalController::class, 'applications'])->name('applicant.applications.index');
        Route::get('/pelamar/lamaran/{id}', [PortalController::class, 'application'])->name('applicant.applications.show');
        Route::get('/pelamar/wawancara', [PortalController::class, 'interviews'])->name('applicant.interviews.index');
        $action('PATCH', '/pelamar/wawancara/{invitationId}', 'applicant.interviews.respond', Api\ApplicantInterviewController::class, 'respond');
    });
    Route::middleware('role:RECRUITER')->group(function () use ($action) {
        Route::get('/recruiter', [PortalController::class, 'jobs'])->name('recruiter.dashboard');
        Route::get('/recruiter/perusahaan', [PortalController::class, 'company'])->name('recruiter.company.edit');
        $action('POST', '/recruiter/perusahaan', 'recruiter.company.update', Api\CompanyProfileController::class, 'update');
        Route::get('/recruiter/lowongan', [PortalController::class, 'jobs'])->name('recruiter.jobs.index');
        Route::get('/recruiter/lowongan/buat', [PortalController::class, 'editor'])->name('recruiter.jobs.create');
        Route::get('/recruiter/lowongan/{id}/edit', [PortalController::class, 'editor'])->name('recruiter.jobs.edit');
        $action('POST', '/recruiter/lowongan', 'recruiter.jobs.store', Api\RecruiterJobController::class, 'store', 'recruiter.jobs.index');
        $action('PUT', '/recruiter/lowongan/{id}', 'recruiter.jobs.update', Api\RecruiterJobController::class, 'update', 'recruiter.jobs.index');
        $action('PATCH', '/recruiter/lowongan/{id}/publish', 'recruiter.jobs.publish', Api\RecruiterJobController::class, 'publish');
        $action('PATCH', '/recruiter/lowongan/{id}/withdraw', 'recruiter.jobs.withdraw', Api\RecruiterJobController::class, 'withdraw');
        $action('DELETE', '/recruiter/lowongan/{id}', 'recruiter.jobs.delete', Api\RecruiterJobController::class, 'destroy', 'recruiter.jobs.index');
        Route::get('/recruiter/lowongan/{jobId}/pelamar', [PortalController::class, 'applications'])->name('recruiter.jobs.applications');
        Route::get('/recruiter/pelamar/{id}', [PortalController::class, 'application'])->name('recruiter.applicants.show');
        $action('PATCH', '/recruiter/lamaran/{applicationId}/status', 'recruiter.applications.status', Api\RecruiterScreeningController::class, 'updateStatus');
        $action('POST', '/recruiter/lamaran/{applicationId}/wawancara', 'recruiter.interviews.store', Api\RecruiterScreeningController::class, 'inviteInterview');
        Route::get('/recruiter/wawancara', [PortalController::class, 'interviews'])->name('recruiter.interviews.index');
    });
    Route::middleware('role:ADMIN,SUPER_ADMIN')->group(function () use ($action) {
        foreach (['recruiters' => 'recruiter', 'jobs' => 'lowongan', 'skills' => 'keahlian', 'categories' => 'kategori', 'admins' => 'admins'] as $section => $slug) {
            Route::get('/admin/' . $slug, [OperationsController::class, 'index'])->defaults('section', $section)->name('operations.' . $section . '.index');
        }
        Route::post('/admin/master/{section}/{id?}', [OperationsController::class, 'master'])->name('operations.master.save');
        Route::delete('/admin/master/{section}/{id}', [OperationsController::class, 'deleteMaster'])->name('operations.master.delete');
        Route::patch('/admin/lowongan/{id}/withdraw', [OperationsController::class, 'withdraw'])->name('operations.jobs.withdraw');
        Route::post('/admin/akun/{id?}', [OperationsController::class, 'admin'])->name('operations.admins.save');
        Route::delete('/admin/akun/{id}', [OperationsController::class, 'deleteAdmin'])->name('operations.admins.delete');
        $action('PATCH', '/admin/recruiter/{id}/approve', 'operations.recruiters.approve', Api\RecruiterVerificationController::class, 'approve');
        $action('PATCH', '/admin/recruiter/{id}/reject', 'operations.recruiters.reject', Api\RecruiterVerificationController::class, 'reject');
    });
});
