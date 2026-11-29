<?php

namespace App\Services;

use App\Models\ApplicantProfile;
use App\Models\Application;
use App\Models\Pekerjaan;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class ApplicationSubmissionService
{
    public function submit(ApplicantProfile $applicant, int $jobId, array $data, ?UploadedFile $cv): Application
    {
        $path = null;
        try {
            return DB::transaction(function () use ($applicant, $jobId, $data, $cv, &$path) {
                $job = Pekerjaan::whereKey($jobId)->lockForUpdate()->firstOrFail();
                if ($job->status !== 'PUBLISHED' || ! $job->deadline || $job->deadline->toDateString() < now('Asia/Jakarta')->toDateString()) {
                    throw ValidationException::withMessages(['job' => 'Lowongan sudah ditutup.']);
                }
                if ($job->applications()->where('applicant_id', $applicant->id)->exists()) {
                    throw ValidationException::withMessages(['application' => 'Anda sudah melamar lowongan ini.']);
                }
                // Lock the profile while copying its CV so replacement cannot remove the source midway.
                $applicant = ApplicantProfile::whereKey($applicant->id)->lockForUpdate()->firstOrFail();
                $disk = Storage::disk('local');
                if (($data['cv_source'] ?? 'profile') === 'upload') {
                    if (! $cv) {
                        throw ValidationException::withMessages(['cv' => 'Unggah CV PDF/DOCX maksimal 5 MB.']);
                    }
                    $path = $cv->store('application-cvs', 'local');
                    $name = $cv->getClientOriginalName();
                } else {
                    $source = $applicant->cv_file_path;
                    if (! $source || ! $disk->exists($source) || ! in_array(strtolower(pathinfo($source, PATHINFO_EXTENSION)), ['pdf', 'docx']) || $disk->size($source) > 5 * 1024 * 1024) {
                        throw ValidationException::withMessages(['cv' => 'Lengkapi CV profil PDF/DOCX maksimal 5 MB atau unggah CV baru.']);
                    }
                    $path = 'application-cvs/' . Str::uuid() . '.' . pathinfo($source, PATHINFO_EXTENSION);
                    if (! $disk->copy($source, $path)) {
                        throw new RuntimeException('Gagal menyalin CV.');
                    }
                    $name = 'CV.' . pathinfo($source, PATHINFO_EXTENSION);
                }
                if (! $path) {
                    throw new RuntimeException('Gagal menyimpan CV.');
                }
                $snapshot = app(SkillMatchingService::class)->calculate($applicant, $job);
                unset($snapshot['assessment_status']);
                $application = $job->applications()->create([
                    ...$snapshot,
                    'applicant_id' => $applicant->id,
                    'status' => 'PENDING',
                    'cover_letter' => $data['cover_letter'] ?? null,
                    'portfolio_url' => $data['portfolio_url'] ?? $applicant->portfolio_url,
                    'submitted_at' => now(),
                ]);
                $application->files()->create([
                    'stored_path' => $path, 'original_name' => $name,
                    'mime' => $disk->mimeType($path), 'size_bytes' => $disk->size($path),
                ]);
                NotificationService::send($job->recruiter->user_id, 'APPLICATION_SUBMITTED', 'Lamaran baru untuk ' . $job->title, 'APPLICATION', $application->id);

                return $application->load('files', 'pekerjaan');
            });
        } catch (Throwable $error) {
            if ($path) {
                Storage::disk('local')->delete($path);
            }
            throw $error;
        }
    }
}
