<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $password = Hash::make('password');

        $accounts = [
            [
                'email' => 'superadmin@techhire.test',
                'name' => 'Super Admin',
                'role' => 'SUPER_ADMIN',
                'spatie_role' => 'super_admin',
            ],
            [
                'email' => 'admin@techhire.test',
                'name' => 'Admin',
                'role' => 'ADMIN',
                'spatie_role' => 'user',
            ],
            [
                'email' => 'recruiter@techhire.test',
                'name' => 'Recruiter Demo',
                'role' => 'RECRUITER',
                'spatie_role' => 'user',
            ],
            [
                'email' => 'applicant@techhire.test',
                'name' => 'Applicant Demo',
                'role' => 'APPLICANT',
                'spatie_role' => 'user',
            ],
        ];

        foreach ($accounts as $account) {
            $user = User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => $password,
                    'role' => $account['role'],
                    'email_verified_at' => now(),
                ]
            );

            $user->syncRoles([$account['spatie_role']]);
        }
    }
}
