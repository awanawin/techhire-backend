<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Services\ApplicationSubmissionService;
use Illuminate\Http\Request;

class ApplicantApplicationController extends Controller
{
    /**
     * Applicant mengirim lamaran ke lowongan.
     */
    public function store(Request $request, int $jobId)
    {
        $data = $request->validate([
            'cover_letter' => ['nullable', 'string', 'max:5000'],
            'portfolio_url' => ['nullable', 'url', 'max:255'],
            'cv_source' => ['required', 'in:profile,upload'],
            'cv' => ['required_if:cv_source,upload', 'nullable', 'file', 'mimes:pdf,docx', 'max:5120'],
        ]);
        $profile = $request->user()->applicantProfile()->firstOrFail();
        $application = app(ApplicationSubmissionService::class)->submit($profile, $jobId, $data, $request->file('cv'));

        return response()->json(['success' => true, 'message' => 'Lamaran berhasil dikirim.', 'data' => $application], 201);
    }

    /**
     * Riwayat lamaran Applicant.
     */
    public function index(Request $request)
    {
        $request->validate(['status' => ['nullable', 'in:PENDING,REVIEWED,SHORTLISTED,ACCEPTED,REJECTED'], 'per_page' => ['nullable', 'integer', 'min:1', 'max:100']]);
        $applicant = $request->user()->applicantProfile;

        if (! $applicant) {
            return response()->json([
                'success' => false,
                'message' => 'Profil Applicant belum tersedia.',
            ], 404);
        }

        $applications = Application::query()->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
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

        if (! $applicant) {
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
