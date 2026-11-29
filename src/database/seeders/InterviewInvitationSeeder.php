<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\InterviewInvitation;
use App\Models\Pekerjaan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class InterviewInvitationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jobId = Pekerjaan::where('title', 'Senior Backend Laravel Engineer')->value('id');
        $applicantId = User::where('email', 'applicant@techhire.test')
            ->first()?->applicantProfile?->id;

        if (! $jobId || ! $applicantId) {
            return;
        }

        $application = Application::where('job_id', $jobId)
            ->where('applicant_id', $applicantId)
            ->first();

        if (! $application) {
            return;
        }

        InterviewInvitation::updateOrCreate(
            [
                'application_id' => $application->id,
                'status' => 'SENT',
            ],
            [
                'scheduled_at' => Carbon::now('Asia/Jakarta')->addDays(3)->setTime(10, 0)->utc()->format('Y-m-d H:i:s'),
                'timezone' => 'UTC',
                'location' => 'Kantor PT Nusantara Digital, Jakarta Selatan',
                'meeting_url' => 'https://meet.google.com/techhire-demo',
                'note' => 'Wawancara teknis bersama Engineering Lead.',
                'responded_at' => null,
            ]
        );
    }
}
