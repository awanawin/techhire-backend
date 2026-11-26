<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\ApplicantProfile;
use App\Models\RecruiterProfile;
use App\Models\Pekerjaan;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RecruiterScreeningController extends Controller
{
    // Mengubah status screening lamaran.
    public function updateStatus(Request $request, int $applicationId)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'REVIEWED',
                    'SHORTLISTED',
                    'ACCEPTED',
                    'REJECTED',
                ]),
            ],
        ]);

        $recruiter = $request->user()
            ->recruiterProfile()
            ->firstOrFail();

        $application = DB::transaction(function () use (
            $applicationId,
            $recruiter,
            $validated
        ) {
            $application = Application::query()
                ->whereHas('pekerjaan', function ($query) use ($recruiter) {
                    $query->where('recruiter_id', $recruiter->id);
                })
                ->lockForUpdate()
                ->findOrFail($applicationId);

            $transitions = [
                'PENDING' => ['REVIEWED', 'REJECTED'],
                'REVIEWED' => ['SHORTLISTED', 'REJECTED'],
                'SHORTLISTED' => ['ACCEPTED', 'REJECTED'],
            ];

            $allowedStatuses = $transitions[$application->status] ?? [];

            if (!in_array($validated['status'], $allowedStatuses, true)) {
                abort(422, 'Perubahan status lamaran tidak diperbolehkan.');
            }

            $application->update([
                'status' => $validated['status'],
            ]);

            // Cari user Applicant penerima notifikasi.
            $applicantUserId = ApplicantProfile::query()
                ->whereKey($application->applicant_id)
                ->value('user_id');

            if ($applicantUserId) {
                NotificationService::send(
                    $applicantUserId,
                    'APPLICATION_STATUS_UPDATED',
                    'Status lamaran kamu diperbarui menjadi ' . $validated['status'] . '.',
                    'APPLICATION',
                    $application->id
                );
            }

            return $application->fresh();
        });

        return response()->json([
            'success' => true,
            'message' => 'Status lamaran berhasil diperbarui.',
            'data' => $application,
        ]);
    }

    // Recruiter mengirim undangan interview.
    public function inviteInterview(Request $request, int $applicationId)
    {
        $validated = $request->validate([
            'scheduled_at' => [
                'required',
                'date',
                'after:now',
            ],
            'note' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ]);

        $recruiter = $request->user()
            ->recruiterProfile()
            ->firstOrFail();

        $invitation = DB::transaction(function () use (
            $applicationId,
            $recruiter,
            $validated
        ) {
            $application = Application::query()
                ->whereHas('pekerjaan', function ($query) use ($recruiter) {
                    $query->where('recruiter_id', $recruiter->id);
                })
                ->lockForUpdate()
                ->findOrFail($applicationId);

            if ($application->status !== 'SHORTLISTED') {
                abort(422, 'Applicant harus berstatus SHORTLISTED sebelum diundang interview.');
            }

            $hasActiveInvitation = $application->interviewInvitations()
                ->whereIn('status', ['SENT', 'CONFIRMED'])
                ->exists();

            if ($hasActiveInvitation) {
                abort(422, 'Masih terdapat undangan interview yang aktif.');
            }

            $invitation = $application->interviewInvitations()->create([
                'scheduled_at' => $validated['scheduled_at'],
                'note' => $validated['note'] ?? null,
                'status' => 'SENT',
            ]);

            // Kirim notifikasi kepada Applicant.
            $applicantUserId = ApplicantProfile::query()
                ->whereKey($application->applicant_id)
                ->value('user_id');

            if ($applicantUserId) {
                NotificationService::send(
                    $applicantUserId,
                    'INTERVIEW_INVITATION',
                    'Kamu menerima undangan interview untuk lamaran #' . $application->id . '.',
                    'INTERVIEW',
                    $invitation->id
                );
            }

            return $invitation;
        });

        return response()->json([
            'success' => true,
            'message' => 'Undangan interview berhasil dikirim.',
            'data' => $invitation,
        ], 201);
    }
}
