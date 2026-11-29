<?php

namespace App\Services;

use App\Models\Pekerjaan;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ModerationService
{
    public function withdraw(User $actor, int $id, string $reason): Pekerjaan
    {
        abort_unless(in_array($actor->role, ['ADMIN', 'SUPER_ADMIN']), 403);

        return DB::transaction(function () use ($actor, $id, $reason) {
            $job = Pekerjaan::whereKey($id)->lockForUpdate()->firstOrFail();
            if ($job->status !== 'PUBLISHED') {
                throw ValidationException::withMessages(['status' => 'Hanya lowongan terbit yang dapat ditarik.']);
            }
            $job->update(['status' => 'WITHDRAWN', 'withdrawn_by' => 'ADMIN']);
            activity()->causedBy($actor)->performedOn($job)->withProperties(['reason' => $reason])->log('JOB_WITHDRAWN');
            NotificationService::send($job->recruiter->user_id, 'JOB_WITHDRAWN', 'Lowongan ' . $job->title . ' ditarik oleh admin. Alasan: ' . $reason, 'JOB', $job->id);

            return $job;
        });
    }
}
