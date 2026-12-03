<?php

namespace Database\Seeders;

use App\Models\JobType;
use Illuminate\Database\Seeder;

class JobTypeSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Full-time', 'Part-time', 'Contract', 'Internship', 'Freelance', 'Remote'] as $name) {
            JobType::updateOrCreate(['name' => $name], ['is_active' => true]);
        }
    }
}
