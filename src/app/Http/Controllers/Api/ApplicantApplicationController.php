<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Pekerjaan;
use App\Models\RecruiterProfile;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ApplicantApplicationController extends Controller
{
    /**
     * Applicant mengirim lamaran ke lowongan.
     */
    public function store(Request $request, int $jobId)
    {
        $validated = $request->validate([
            'cover_letter' => ['nullable', 'string', 'max:5000'],
            'portfolio_url' => ['nullable', 'url', 'max:2048'],
        ]);

        $applicant = $request->user()->applicantProfile;

        if (!$applicant) {
            return response()->json([
                'success' => false,
                'message' => 'Profil Applicant belum tersedia.',
            ], 404);
        }

        $application = DB::transaction(function () use (
            $jobId,
            $applicant,
            $validated
        ) {
            $job = Pekerjaan::query()
                ->whereKey($jobId)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $job->status !== 'PUBLISHED' ||
                !$job->deadline ||
                $job->deadline->lt(now('Asia/Jakarta')->startOfDay())
            ) {
                throw ValidationException::withMessages([
                    'job' => ['Lowongan tidak tersedia atau sudah melewati deadline.'],
                ]);
            }

            $alreadyApplied = Application::query()
                ->where('job_id', $job->id)
                ->where('applicant_id', $applicant->id)
                ->exists();

            if ($alreadyApplied) {
                throw ValidationException::withMessages([
                    'application' => ['Kamu sudah pernah melamar lowongan ini.'],
                ]);
            }

            $applicantSkills = $applicant->skills()
                ->get(['skills.id', 'skills.name'])
                ->keyBy('id');

            $requiredSkills = $job->requiredSkills()
                ->get(['skills.id', 'skills.name']);

            $matchedSkills = [];
            $missingSkills = [];

            foreach ($requiredSkills as $skill) {
                $snapshot = [
                    'id' => $skill->id,
                    'name' => $skill->name,
                ];

                if ($applicantSkills->has($skill->id)) {
                    $matchedSkills[] = $snapshot;
                } else {
                    $missingSkills[] = $snapshot;
                }
            }

            $totalRequired = $requiredSkills->count();
            $totalMatched = count($matchedSkills);

            $matchScore = $totalRequired > 0
                ? (int) round(
                    ($totalMatched / $totalRequired) * 100,
                    0,
                    PHP_ROUND_HALF_UP
                )
                : 0;

            $application = Application::create([
                'job_id' => $job->id,
                'applicant_id' => $applicant->id,
                'status' => 'PENDING',
                'match_score' => $matchScore,
                'cover_letter' => $validated['cover_letter'] ?? null,
                'portfolio_url' => $validated['portfolio_url']
                    ?? $applicant->portfolio_url,
                'matched_skills' => $matchedSkills,
                'missing_skills' => $missingSkills,
                'submitted_at' => now('Asia/Jakarta'),
            ]);

            // Cari user Recruiter pemilik lowongan.
            $recruiterUserId = RecruiterProfile::query()
                ->whereKey($job->recruiter_id)
                ->value('user_id');

            if ($recruiterUserId) {
                NotificationService::send(
                    $recruiterUserId,
                    'APPLICATION_SUBMITTED',
                    'Ada lamaran baru untuk lowongan ' . $job->title . '.',
                    'APPLICATION',
                    $application->id
                );
            }

            return $application;
        });

        $application->load([
            'pekerjaan:id,title,location,job_type',
            'files',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Lamaran berhasil dikirim.',
            'data' => $application,
        ], 201);
    }

    /**
     * Riwayat lamaran Applicant.
     */
    public function index(Request $request)
    {
        $applicant = $request->user()->applicantProfile;

        if (!$applicant) {
            return response()->json([
                'success' => false,
                'message' => 'Profil Applicant belum tersedia.',
            ], 404);
        }

        $applications = Application::query()
            ->where('applicant_id', $applicant->id)
            ->with([
                'pekerjaan:id,title,location,job_type,deadline,status',
                'pekerjaan.category:id,name',
            ])
            ->latest('submitted_at')
            ->paginate($request->integer('per_page', 10));

        return response()->json([
            'success' => true,
            'message' => 'Riwayat lamaran berhasil diambil.',
            'data' => $applications,
        ]);
    }

    /**
     * Detail lamaran Applicant.
     */
    public function show(Request $request, int $applicationId)
    {
        $applicant = $request->user()->applicantProfile;

        if (!$applicant) {
            return response()->json([
                'success' => false,
                'message' => 'Profil Applicant belum tersedia.',
            ], 404);
        }

        $application = Application::query()
            ->where('applicant_id', $applicant->id)
            ->with([
                'pekerjaan.category:id,name',
                'pekerjaan.requiredSkills:id,name',
                'pekerjaan.recruiter.company',
                'files',
            ])
            ->findOrFail($applicationId);

        return response()->json([
            'success' => true,
            'message' => 'Detail lamaran berhasil diambil.',
            'data' => $application,
        ]);
    }
}
