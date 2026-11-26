<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Backend Developer',
            'Frontend Developer',
            'Fullstack Developer',
            'Mobile Developer',
            'UI/UX Designer',
            'Graphic Designer',
            'Data Analyst',
            'Data Scientist',
            'Machine Learning Engineer',
            'DevOps Engineer',
            'Cyber Security',
            'Quality Assurance',
            'Software Tester',
            'System Analyst',
            'IT Support',
            'Network Engineer',
            'Database Administrator',
            'Project Manager',
            'Product Manager',
            'Digital Marketing',
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category],
                ['is_active' => true]
            );
        }
    }
}
