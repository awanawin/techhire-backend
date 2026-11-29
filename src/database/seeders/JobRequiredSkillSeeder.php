<?php

namespace Database\Seeders;

use App\Models\Pekerjaan;
use App\Models\Skill;
use Illuminate\Database\Seeder;

class JobRequiredSkillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jobSkills = [
            'Senior Backend Laravel Engineer' => ['PHP', 'Laravel', 'MySQL', 'REST API', 'Docker'],
            'Fullstack Engineer (Laravel & React)' => ['PHP', 'Laravel', 'React', 'Tailwind CSS', 'Git'],
            'Junior QA Automation Engineer' => ['Software Testing', 'Git', 'REST API'],
        ];

        $skillsByName = Skill::pluck('id', 'name');

        foreach ($jobSkills as $title => $skillNames) {
            $job = Pekerjaan::where('title', $title)->first();
            if (! $job) {
                continue;
            }

            $skillIds = collect($skillNames)
                ->map(fn (string $name) => $skillsByName[$name] ?? null)
                ->filter()
                ->values()
                ->all();

            $job->requiredSkills()->syncWithoutDetaching($skillIds);
        }
    }
}
