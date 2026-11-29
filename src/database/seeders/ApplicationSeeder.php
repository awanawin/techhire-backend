<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\Pekerjaan;
use App\Models\User;
use App\Services\SkillMatchingService;
use Illuminate\Database\Seeder;

class ApplicationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $job = Pekerjaan::where('title', 'Senior Backend Laravel Engineer')->first();
        $applicant = User::where('email', 'applicant@techhire.test')
            ->first()?->applicantProfile;

        if (! $job || ! $applicant) {
            return;
        }

        $snapshot = app(SkillMatchingService::class)->calculate($applicant, $job);

        Application::updateOrCreate(
            [
                'job_id' => $job->id,
                'applicant_id' => $applicant->id,
            ],
            [
                'status' => 'SHORTLISTED',
                'match_score' => $snapshot['match_score'],
                'matched_skills' => $snapshot['matched_skills'],
                'missing_skills' => $snapshot['missing_skills'],
                'cover_letter' => 'Saya berpengalaman membangun REST API dengan Laravel, MySQL, dan Docker serta siap bergabung di PT Nusantara Digital.',
                'portfolio_url' => $applicant->portfolio_url,
                'submitted_at' => now()->subDay(),
            ]
        );
    }
}
