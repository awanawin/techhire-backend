<?php

namespace App\Services;

use App\Models\RecruiterProfile;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RecruiterVerificationService
{
    public function decide(User $actor, int $id, string $status, ?string $reason = null): RecruiterProfile
    {
        abort_unless(in_array($actor->role, ['ADMIN', 'SUPER_ADMIN']), 403);

        return DB::transaction(function () use ($actor, $id, $status, $reason) {
            $recruiter = RecruiterProfile::whereKey($id)->lockForUpdate()->firstOrFail();
            if ($recruiter->verification_status !== 'PENDING') {
                throw ValidationException::withMessages(['status' => 'Recruiter sudah memiliki keputusan.']);
            }
            if ($status === 'VERIFIED' && ! $recruiter->company()->exists()) {
                throw ValidationException::withMessages(['company' => 'Profil perusahaan belum lengkap.']);
            }
            $recruiter->update(['verification_status' => $status, 'decided_by' => $actor->id, 'decided_at' => now()]);
            activity()->causedBy($actor)->performedOn($recruiter)->withProperties(['status' => $status, 'reason' => $reason])->log('RECRUITER_VERIFICATION');

            return $recruiter;
        });
    }
}
