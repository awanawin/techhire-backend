<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\InterviewInvitation;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Seeder;

class NotificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $recruiter = User::where('email', 'recruiter@techhire.test')->first();
        $applicant = User::where('email', 'applicant@techhire.test')->first();
        $application = Application::first();
        $invitation = InterviewInvitation::first();

        $notifications = [
            $recruiter && $application ? [
                'user_id' => $recruiter->id,
                'type' => 'APPLICATION_SUBMITTED',
                'message' => 'Lamaran baru masuk untuk Senior Backend Laravel Engineer.',
                'ref_type' => 'APPLICATION',
                'ref_id' => $application->id,
                'read_at' => null,
            ] : null,
            $applicant && $invitation ? [
                'user_id' => $applicant->id,
                'type' => 'INTERVIEW_INVITATION',
                'message' => 'Kamu menerima undangan interview untuk posisi Senior Backend Laravel Engineer.',
                'ref_type' => 'INTERVIEW',
                'ref_id' => $invitation->id,
                'read_at' => null,
            ] : null,
        ];

        foreach (array_filter($notifications) as $item) {
            Notification::updateOrCreate(
                [
                    'user_id' => $item['user_id'],
                    'type' => $item['type'],
                    'message' => $item['message'],
                ],
                [
                    'ref_type' => $item['ref_type'],
                    'ref_id' => $item['ref_id'],
                    'read_at' => $item['read_at'],
                ]
            );
        }
    }
}
