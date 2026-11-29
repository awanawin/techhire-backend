<?php

namespace Database\Seeders;

use App\Models\CompanyProfile;
use App\Models\User;
use Illuminate\Database\Seeder;

class CompanyProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $recruiterId = User::where('email', 'recruiter@techhire.test')
            ->first()?->recruiterProfile?->id;

        if (! $recruiterId) {
            return;
        }

        CompanyProfile::updateOrCreate(
            ['recruiter_id' => $recruiterId],
            [
                'company_name' => 'PT Nusantara Digital',
                'description' => 'Perusahaan teknologi yang membangun produk digital dan layanan cloud.',
                'website' => 'https://nusantaradigital.example.com',
                'location' => 'Jakarta Selatan',
            ]
        );
    }
}
