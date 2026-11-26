<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $skills = [
            'PHP',
            'Laravel',
            'JavaScript',
            'TypeScript',
            'Python',
            'Java',
            'Dart',
            'Flutter',
            'React',
            'Vue.js',
            'Node.js',
            'HTML',
            'CSS',
            'Tailwind CSS',
            'MySQL',
            'MariaDB',
            'PostgreSQL',
            'REST API',
            'Git',
            'Docker',
            'Linux',
            'Figma',
            'UI/UX Design',
            'Software Testing',
            'Cyber Security',
            'Data Analysis',
            'Machine Learning',
            'WordPress',
            'Filament',
            'Livewire',
        ];

        foreach ($skills as $skill) {
            Skill::updateOrCreate(
                ['name' => $skill],
                ['is_active' => true]
            );
        }
    }
}
