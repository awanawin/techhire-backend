<?php

namespace Database\Seeders;

use App\Models\RecruiterProfile;
use App\Models\User;
use Illuminate\Database\Seeder;

class RecruiterProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $recruiter = User::where('email', 'recruiter@techhire.test')->first();
        if (! $recruiter) {
            return;
        }

        $deciderId = User::where('email', 'admin@techhire.test')->value('id')
            ?? User::where('role', 'SUPER_ADMIN')->value('id');

        RecruiterProfile::updateOrCreate(
            ['user_id' => $recruiter->id],
            [
                'verification_status' => 'VERIFIED',
                'decided_by' => $deciderId,
                'decided_at' => now()->subDay(),
            ]
        );
    }
}
