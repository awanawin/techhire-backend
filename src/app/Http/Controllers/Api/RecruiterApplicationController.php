<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Pekerjaan;
use Illuminate\Http\Request;

class RecruiterApplicationController extends Controller
{
    /**
     * Menampilkan daftar pelamar pada lowongan milik Recruiter.
     */
    public function index(Request $request, int $jobId)
    {
        $request->validate(['status' => ['nullable', 'in:PENDING,REVIEWED,SHORTLISTED,ACCEPTED,REJECTED'], 'per_page' => ['nullable', 'integer', 'min:1', 'max:100']]);
        $recruiter = $request->user()->recruiterProfile;

        if (! $recruiter) {
            return response()->json([
                'success' => false,
                'message' => 'Profil Recruiter belum tersedia.',
            ], 404);
        }

        // Pastikan lowongan benar-benar milik Recruiter yang login.
        $job = Pekerjaan::query()
            ->where('recruiter_id', $recruiter->id)
            ->findOrFail($jobId);

        $applications = Application::query()->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->where('job_id', $job->id)
            ->with([
                'applicant.user:id,name,email',
                'applicant.skills:id,name',
            ])
            ->orderByDesc('match_score')
            ->orderBy('submitted_at')->orderBy('id')
            ->paginate($request->integer('per_page', 10));

        return response()->json([
            'success' => true,
            'message' => 'Daftar pelamar berhasil diambil.',
            'data' => [
                'job' => $job,
                'applications' => $applications,
            ],
        ]);
    }

    /**
     * Menampilkan detail pelamar.
     * Recruiter hanya dapat melihat pelamar pada lowongan miliknya.
     */
    public function show(Request $request, int $applicationId)
    {
        $recruiter = $request->user()->recruiterProfile;

        if (! $recruiter) {
            return response()->json([
                'success' => false,
                'message' => 'Profil Recruiter belum tersedia.',
            ], 404);
        }

        $application = Application::query()
            ->whereHas('pekerjaan', function ($query) use ($recruiter) {
                $query->where('recruiter_id', $recruiter->id);
            })
            ->with([
                'pekerjaan:id,title,recruiter_id',
                'applicant.user:id,name,email',
                'applicant.skills:id,name',
                'files',
            ])
            ->findOrFail($applicationId);

        return response()->json([
            'success' => true,
            'message' => 'Detail pelamar berhasil diambil.',
            'data' => $application,
        ]);
    }
}
