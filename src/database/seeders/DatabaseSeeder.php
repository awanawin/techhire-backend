<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            CategorySeeder::class,
            ProvinceSeeder::class,
            JobTypeSeeder::class,
            SkillSeeder::class,
            RecruiterProfileSeeder::class,
            CompanyProfileSeeder::class,
            ApplicantProfileSeeder::class,
            ApplicantSkillSeeder::class,
            PekerjaanSeeder::class,
            JobRequiredSkillSeeder::class,
            ApplicationSeeder::class,
            ApplicationFileSeeder::class,
            InterviewInvitationSeeder::class,
            NotificationSeeder::class,
        ]);
    }
}
