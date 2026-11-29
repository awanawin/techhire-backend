<?php

namespace Database\Seeders;

use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Seeder;

class ApplicantSkillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $profile = User::where('email', 'applicant@techhire.test')
            ->first()?->applicantProfile;

        if (! $profile) {
            return;
        }

        $skillIds = Skill::whereIn('name', [
            'PHP',
            'Laravel',
            'MySQL',
            'REST API',
            'Git',
            'Docker',
        ])->pluck('id')->all();

        $profile->skills()->syncWithoutDetaching($skillIds);
    }
}
