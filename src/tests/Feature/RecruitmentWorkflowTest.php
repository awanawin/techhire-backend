<?php

use App\Filament\Admin\Resources\ApplicantProfileResource;
use App\Filament\Admin\Resources\ApplicationResource;
use App\Models\ApplicantProfile;
use App\Models\Application;
use App\Models\Category;
use App\Models\InterviewInvitation;
use App\Models\Notification;
use App\Models\Pekerjaan;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

function workflowUser(string $role): User
{
    $user = User::factory()->create(['role' => $role]);
    if ($role === 'APPLICANT') {
        $user->applicantProfile()->create(['full_name' => $user->name]);
    }
    if ($role === 'RECRUITER') {
        $profile = $user->recruiterProfile()->create(['verification_status' => 'VERIFIED']);
        $profile->company()->create(['company_name' => 'Tech Company']);
    }

    return $user->fresh();
}
function workflowJob(User $recruiter, string $status = 'PUBLISHED'): Pekerjaan
{
    $category = Category::firstOrCreate(['name' => 'Engineering'], ['is_active' => true]);
    $skill = Skill::firstOrCreate(['name' => 'PHP'], ['is_active' => true]);
    $job = $recruiter->recruiterProfile->pekerjaan()->create([
        'title' => 'Backend Engineer', 'category_id' => $category->id, 'description' => 'Build APIs',
        'requirements' => 'Experience in PHP', 'responsibilities' => 'Deliver APIs',
        'salary_min' => 5000000, 'salary_max' => 10000000, 'location' => 'Jakarta',
        'job_type' => 'Full-time', 'experience_level' => 'Junior', 'deadline' => now('Asia/Jakarta')->addDay()->toDateString(), 'status' => $status,
    ]);
    $job->requiredSkills()->attach($skill);

    return $job;
}
function workflowCv(User $applicant): void
{
    $path = UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf')->store('profile-cvs', 'local');
    $applicant->applicantProfile->update(['cv_file_path' => $path]);
}

it('renders real pages and saves profile and company forms', function () {
    Storage::fake('local');
    $applicant = workflowUser('APPLICANT');
    $recruiter = workflowUser('RECRUITER');
    $job = workflowJob($recruiter);
    $this->get('/')->assertOk()->assertSee('Backend Engineer');
    $this->get('/lowongan?search=nonexistent')->assertOk()->assertDontSee('Backend Engineer');
    $this->get('/lowongan/' . $job->id)->assertOk();
    $this->get('/lowongan/9999')->assertNotFound();
    $this->get('/masuk')->assertOk();
    $this->get('/register')->assertOk();
    $this->actingAs($applicant);
    foreach (['/pelamar/profil', '/pelamar/keahlian', '/pelamar/lamaran', '/pelamar/wawancara', '/notifikasi', '/pelamar/lowongan/' . $job->id . '/lamar'] as $path) {
        $this->get($path)->assertOk();
    }
    $this->put('/pelamar/profil', ['full_name' => 'Real Name', 'portfolio_url' => 'https://example.com'])->assertRedirect()->assertSessionHasNoErrors();
    expect($applicant->applicantProfile->fresh()->full_name)->toBe('Real Name');
    $this->post('/pelamar/keahlian', ['skill_id' => Skill::first()->id])->assertRedirect();
    $this->post('/pelamar/keahlian', ['skill_id' => Skill::first()->id])->assertRedirect();
    expect($applicant->applicantProfile->skills()->count())->toBe(1);
    $this->post('/pelamar/cv', ['cv' => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf')])->assertRedirect()->assertSessionHasNoErrors();
    $this->get('/pelamar/cv/download')->assertOk();
    $this->get('/recruiter')->assertForbidden();
    $this->actingAs($recruiter);
    foreach (['/recruiter', '/recruiter/perusahaan', '/recruiter/lowongan/buat', '/recruiter/wawancara', '/notifikasi', '/recruiter/lowongan/' . $job->id . '/pelamar'] as $path) {
        $this->get($path)->assertOk();
    }
    $this->post('/recruiter/perusahaan', ['company_name' => 'Updated Company'])->assertRedirect()->assertSessionHasNoErrors();
    expect($recruiter->recruiterProfile->company->fresh()->company_name)->toBe('Updated Company');
});

it('stores a private application CV snapshot and rejects duplicate or unauthorized access', function () {
    Storage::fake('local');
    $applicant = workflowUser('APPLICANT');
    $recruiter = workflowUser('RECRUITER');
    $job = workflowJob($recruiter);
    workflowCv($applicant);
    $applicant->applicantProfile->skills()->attach(Skill::first());
    $this->actingAs($applicant)->post('/pelamar/lowongan/' . $job->id . '/lamar', ['cv_source' => 'profile'])->assertRedirect(route('applicant.applications.index'))->assertSessionHasNoErrors();
    $application = Application::firstOrFail();
    $file = $application->files()->firstOrFail();
    expect($application->match_score)->toBe(100)->and($file->stored_path)->not->toBe($applicant->applicantProfile->cv_file_path);
    Storage::disk('local')->assertExists($file->stored_path);
    $this->postJson('/api/jobs/' . $job->id . '/applications', ['cv_source' => 'profile'])->assertUnprocessable();
    $this->get('/pelamar/lamaran/' . $application->id)->assertOk()->assertSee('100%');
    $this->get('/berkas-lamaran/' . $file->id)->assertOk();
    $this->delete('/pelamar/cv')->assertRedirect();
    Storage::disk('local')->assertExists($file->stored_path);
    $this->actingAs($recruiter)->get('/recruiter/pelamar/' . $application->id)->assertOk();
    $this->get('/berkas-lamaran/' . $file->id)->assertOk();
    foreach (['APPLICANT', 'RECRUITER', 'ADMIN', 'SUPER_ADMIN'] as $role) {
        $this->actingAs(workflowUser($role))->get('/berkas-lamaran/' . $file->id)->assertForbidden();
        $this->getJson('/api/application-files/' . $file->id . '/download')->assertForbidden();
    }
    expect(Notification::where('type', 'APPLICATION_SUBMITTED')->count())->toBe(1);
});

it('keeps the old CV when the database update fails and cleans up the new file', function () {
    Storage::fake('local');
    $user = workflowUser('APPLICANT');
    workflowCv($user);
    $old = $user->applicantProfile->cv_file_path;
    Event::listen('eloquent.updating: ' . ApplicantProfile::class, function () {
        throw new RuntimeException('Simulated database failure');
    });
    $this->withoutExceptionHandling()->actingAs($user);
    try {
        $this->post('/pelamar/cv', ['cv' => UploadedFile::fake()->create('replacement.pdf', 100, 'application/pdf')]);
        $this->fail('Expected database failure');
    } catch (RuntimeException $error) {
        expect($error->getMessage())->toBe('Simulated database failure');
    } finally {
        Event::forget('eloquent.updating: ' . ApplicantProfile::class);
    }
    Storage::disk('local')->assertExists($old);
    expect(Storage::disk('local')->allFiles())->toHaveCount(1);
});

it('enforces draft publication ownership deadlines salary and final withdrawal', function () {
    $recruiter = workflowUser('RECRUITER');
    $job = workflowJob($recruiter, 'DRAFT');
    $this->actingAs($recruiter)->get('/recruiter/lowongan/' . $job->id . '/edit')->assertOk();
    $this->putJson('/api/recruiter/jobs/' . $job->id, ['salary_min' => 20000000])->assertUnprocessable();
    $this->actingAs(workflowUser('RECRUITER'))->patchJson('/api/recruiter/jobs/' . $job->id . '/publish')->assertNotFound();
    $this->actingAs($recruiter);
    $recruiter->recruiterProfile->update(['verification_status' => 'PENDING']);
    $this->patchJson('/api/recruiter/jobs/' . $job->id . '/publish')->assertUnprocessable();
    $recruiter->recruiterProfile->update(['verification_status' => 'VERIFIED']);
    $job->update(['salary_min' => null]);
    $this->patchJson('/api/recruiter/jobs/' . $job->id . '/publish')->assertUnprocessable();
    $job->update(['salary_min' => 5000000]);
    $this->patch('/recruiter/lowongan/' . $job->id . '/publish')->assertRedirect()->assertSessionHasNoErrors();
    expect($job->fresh()->status)->toBe('PUBLISHED');
    $this->get('/lowongan/' . $job->id)->assertOk();
    $this->patch('/recruiter/lowongan/' . $job->id . '/withdraw')->assertRedirect();
    $this->patchJson('/api/recruiter/jobs/' . $job->id . '/publish')->assertUnprocessable();
    $this->get('/lowongan/' . $job->id)->assertNotFound();
    $this->deleteJson('/api/recruiter/jobs/' . $job->id)->assertOk();
});

it('runs screening interview response and all five notification events with ownership guards', function () {
    Storage::fake('local');
    $applicant = workflowUser('APPLICANT');
    $recruiter = workflowUser('RECRUITER');
    $job = workflowJob($recruiter);
    workflowCv($applicant);
    $this->actingAs($applicant)->postJson('/api/jobs/' . $job->id . '/applications', ['cv_source' => 'profile'])->assertCreated();
    $application = Application::firstOrFail();
    $base = '/api/recruiter/applications/' . $application->id;
    $this->actingAs(workflowUser('RECRUITER'))->patchJson($base . '/status', ['status' => 'REVIEWED'])->assertNotFound();
    $this->actingAs($recruiter)->patchJson($base . '/status', ['status' => 'ACCEPTED'])->assertUnprocessable();
    foreach (['REVIEWED', 'SHORTLISTED'] as $status) {
        $this->patchJson($base . '/status', compact('status'))->assertOk();
    }
    $this->postJson($base . '/interviews', ['scheduled_at' => now()->subDay()->toDateTimeString(), 'location' => 'Office'])->assertUnprocessable();
    $this->postJson($base . '/interviews', ['scheduled_at' => now()->addDay()->toDateTimeString()])->assertUnprocessable();
    $time = now('Asia/Jakarta')->addDay()->format('Y-m-d H:i:s');
    $this->post('/recruiter/lamaran/' . $application->id . '/wawancara', ['scheduled_at' => $time, 'location' => 'Office'])->assertRedirect()->assertSessionHasNoErrors();
    $invitation = InterviewInvitation::firstOrFail();
    expect($invitation->local_schedule->format('Y-m-d H:i:s'))->toBe($time);
    $this->postJson($base . '/interviews', ['scheduled_at' => $time, 'location' => 'Office'])->assertUnprocessable();
    $this->deleteJson('/api/recruiter/jobs/' . $job->id)->assertUnprocessable();
    $this->get('/recruiter/wawancara')->assertOk();
    $this->get('/recruiter/pelamar/' . $application->id)->assertOk();
    $this->actingAs(workflowUser('APPLICANT'))->patchJson('/api/applicant/interviews/' . $invitation->id . '/respond', ['status' => 'CONFIRMED'])->assertNotFound();
    $this->actingAs($applicant)->get('/pelamar/wawancara')->assertOk();
    $this->patch('/pelamar/wawancara/' . $invitation->id, ['status' => 'CONFIRMED'])->assertRedirect()->assertSessionHasNoErrors();
    $this->patchJson('/api/applicant/interviews/' . $invitation->id . '/respond', ['status' => 'DECLINED'])->assertUnprocessable();
    expect($application->fresh()->status)->toBe('SHORTLISTED');
    $admin = workflowUser('ADMIN');
    $this->actingAs($admin)->patch('/admin/lowongan/' . $job->id . '/withdraw', ['reason' => 'Incorrect listing'])->assertRedirect()->assertSessionHasNoErrors();
    expect($job->fresh()->withdrawn_by)->toBe('ADMIN');
    foreach (['APPLICATION_SUBMITTED', 'APPLICATION_STATUS_UPDATED', 'INTERVIEW_INVITATION', 'INTERVIEW_RESPONSE', 'JOB_WITHDRAWN'] as $type) {
        expect(Notification::where('type', $type)->exists())->toBeTrue();
    }
    $this->actingAs($applicant)->get('/notifikasi')->assertOk();
    $otherNotice = Notification::where('user_id', $recruiter->id)->first();
    $this->getJson('/api/notifications/' . $otherNotice->id)->assertNotFound();
    $this->actingAs($recruiter)->patchJson($base . '/status', ['status' => 'ACCEPTED'])->assertOk();
    $this->patchJson($base . '/status', ['status' => 'REJECTED'])->assertUnprocessable();
});

it('protects admin actions and master data history', function () {
    $admin = workflowUser('ADMIN');
    $super = workflowUser('SUPER_ADMIN');
    $recruiter = workflowUser('RECRUITER');
    $job = workflowJob($recruiter);
    $this->actingAs($admin);
    foreach (['/admin/recruiter', '/admin/lowongan', '/admin/keahlian', '/admin/kategori'] as $path) {
        $this->get($path)->assertOk();
    }
    $this->get('/admin/admins')->assertForbidden();
    $this->post('/admin/akun', ['role' => 'SUPER_ADMIN'])->assertForbidden();
    $skill = Skill::first();
    $this->delete('/admin/master/skills/' . $skill->id)->assertSessionHasErrors();
    $this->post('/admin/master/skills/' . $skill->id, ['name' => 'PHP', 'is_active' => 0])->assertRedirect()->assertSessionHasNoErrors();
    expect($job->requiredSkills()->count())->toBe(1);
    $this->actingAs(workflowUser('APPLICANT'))->getJson('/api/skills')->assertJsonMissing(['name' => 'PHP']);
    $this->get('/admin/kategori')->assertForbidden();
    $this->actingAs($super)->get('/admin/admins')->assertOk();
    $this->post('/admin/akun/' . $super->id, ['role' => 'ADMIN'])->assertSessionHasErrors();
    $this->post('/admin/akun/' . $recruiter->id, ['role' => 'SUPER_ADMIN'])->assertNotFound();
    $this->post('/admin/akun', ['name' => 'New Admin', 'email' => 'admin-new@example.com', 'password' => 'password123', 'password_confirmation' => 'password123', 'role' => 'ADMIN'])->assertRedirect()->assertSessionHasNoErrors();
    $recruiter->recruiterProfile->update(['verification_status' => 'PENDING']);
    $this->patch('/admin/recruiter/' . $recruiter->recruiterProfile->id . '/approve')->assertRedirect()->assertSessionHasNoErrors();
    expect($recruiter->recruiterProfile->fresh()->verification_status)->toBe('VERIFIED');
    expect(ApplicationResource::canAccess())->toBeFalse();
    expect(ApplicantProfileResource::canAccess())->toBeFalse();
});

it('limits login attempts and rejects public admin registration', function () {
    $this->postJson('/api/auth/register', ['name' => 'Intruder', 'email' => 'intruder@example.com', 'password' => 'password123', 'password_confirmation' => 'password123', 'role' => 'ADMIN'])->assertUnprocessable();
    for ($i = 0; $i < 5; $i++) {
        $this->postJson('/api/auth/login', ['email' => 'missing@example.com', 'password' => 'wrong'])->assertUnauthorized();
    }
    $this->postJson('/api/auth/login', ['email' => 'missing@example.com', 'password' => 'wrong'])->assertStatus(429);
});

it('registers and authenticates web and API accounts with logout revocation', function () {
    $this->post('/register', ['name' => 'New Applicant', 'email' => 'new@example.com', 'password' => 'password123', 'password_confirmation' => 'password123', 'role' => 'APPLICANT'])->assertRedirect();
    $user = User::where('email', 'new@example.com')->firstOrFail();
    expect($user->applicantProfile)->not->toBeNull();
    $this->get('/pelamar/profil')->assertOk();
    $this->post('/logout')->assertRedirect('/');
    $this->assertGuest();
    $this->post('/masuk', ['email' => 'new@example.com', 'password' => 'password123'])->assertRedirect();
    $this->assertAuthenticatedAs($user);
    $this->post('/logout');
    $response = $this->postJson('/api/auth/register', ['name' => 'New Recruiter', 'email' => 'recruiter@example.com', 'password' => 'password123', 'password_confirmation' => 'password123', 'role' => 'RECRUITER'])->assertCreated();
    expect(User::where('email', 'recruiter@example.com')->first()->recruiterProfile->verification_status)->toBe('PENDING');
    $token = $response->json('data.token');
    $this->withToken($token)->getJson('/api/user')->assertOk();
    $this->withToken($token)->postJson('/api/auth/logout')->assertOk();
    $this->app['auth']->forgetGuards();
    $this->withToken($token)->getJson('/api/user')->assertUnauthorized();
});

it('renders Filament admin resources and blocks private scaffolds', function () {
    $admin = workflowUser('ADMIN');
    workflowJob(workflowUser('RECRUITER'));
    $this->actingAs($admin);
    foreach (['/admin', '/admin/categories', '/admin/skills', '/admin/pekerjaans', '/admin/recruiter-profiles'] as $path) {
        $this->get($path)->assertOk();
    }
    foreach (['/admin/applications', '/admin/application-files', '/admin/applicant-profiles', '/admin/users', '/admin/shield/roles'] as $path) {
        $this->get($path)->assertNotFound();
    }
    $this->actingAs(workflowUser('APPLICANT'))->get('/admin')->assertForbidden();
});

it('rejects missing oversized and invalid CV files and closed jobs', function () {
    Storage::fake('local');
    $user = workflowUser('APPLICANT');
    $job = workflowJob(workflowUser('RECRUITER'));
    $this->actingAs($user);
    $this->postJson('/api/jobs/' . $job->id . '/applications', ['cv_source' => 'profile'])->assertUnprocessable();
    $this->postJson('/api/jobs/' . $job->id . '/applications', ['cv_source' => 'upload', 'cv' => UploadedFile::fake()->create('bad.txt', 1, 'text/plain')])->assertUnprocessable();
    $this->postJson('/api/jobs/' . $job->id . '/applications', ['cv_source' => 'upload', 'cv' => UploadedFile::fake()->create('big.pdf', 5121, 'application/pdf')])->assertUnprocessable();
    workflowCv($user);
    $job->update(['deadline' => now('Asia/Jakarta')->subDay()->toDateString()]);
    $this->postJson('/api/jobs/' . $job->id . '/applications',['cv_source' => 'profile'])->assertUnprocessable();
    expect(Application::count())->toBe(0);
});
