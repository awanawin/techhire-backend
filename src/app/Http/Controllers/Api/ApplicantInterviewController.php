<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\InterviewInvitation;
use App\Models\RecruiterProfile;
use App\Models\Pekerjaan;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ApplicantInterviewController extends Controller
{
    // Menampilkan seluruh undangan interview milik Applicant.
    public function index(Request $request)
    {
        $profile = $request->user()
            ->applicantProfile()
            ->firstOrFail();

        $invitations = InterviewInvitation::query()
            ->whereHas('application', function ($query) use ($profile) {
                $query->where('applicant_id', $profile->id);
            })
            ->with([
                'application.pekerjaan:id,title,location,job_type',
            ])
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Daftar undangan interview berhasil diambil.',
            'data' => $invitations,
        ]);
    }

    // Applicant menerima atau menolak undangan.
    public function respond(Request $request, int $invitationId)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['CONFIRMED', 'DECLINED']),
            ],
        ]);

        $profile = $request->user()
            ->applicantProfile()
            ->firstOrFail();

        $invitation = DB::transaction(function () use (
            $invitationId,
            $profile,
            $validated
        ) {
            $invitation = InterviewInvitation::query()
                ->whereHas('application', function ($query) use ($profile) {
                    $query->where('applicant_id', $profile->id);
                })
                ->lockForUpdate()
                ->findOrFail($invitationId);

            if ($invitation->status !== 'SENT') {
                abort(422, 'Undangan interview sudah memiliki keputusan.');
            }

            $invitation->update([
                'status' => $validated['status'],
                'responded_at' => now('Asia/Jakarta'),
            ]);

            // Ambil data lamaran dan pemilik lowongan.
            $application = $invitation->application()->firstOrFail();

            $recruiterProfileId = Pekerjaan::query()
                ->whereKey($application->job_id)
                ->value('recruiter_id');

            $recruiterUserId = RecruiterProfile::query()
                ->whereKey($recruiterProfileId)
                ->value('user_id');

            if ($recruiterUserId) {
                NotificationService::send(
                    $recruiterUserId,
                    'INTERVIEW_RESPONSE',
                    'Applicant memberikan respons ' . $validated['status']
                        . ' untuk undangan interview lamaran #'
                        . $application->id . '.',
                    'INTERVIEW',
                    $invitation->id
                );
            }

            return $invitation->fresh();
        });

        return response()->json([
            'success' => true,
            'message' => 'Respons undangan interview berhasil disimpan.',
            'data' => $invitation,
        ]);
    }
}
