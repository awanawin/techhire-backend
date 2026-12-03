<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Pekerjaan;
use App\Models\User;
use App\Models\Province;
use App\Models\JobType;
use Illuminate\Database\Seeder;

class PekerjaanSeeder extends Seeder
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

        $categories = Category::pluck('id', 'name');
        $provinceIds = Province::pluck('id', 'name');
        $jobTypeIds = JobType::pluck('id', 'name');
        $today = now('Asia/Jakarta');

        $jobs = [
            [
                'title' => 'Senior Backend Laravel Engineer',
                'category' => 'Backend Developer',
                'status' => 'PUBLISHED',
                'withdrawn_by' => null,
                'description' => 'Merancang dan mengembangkan REST API berkinerja tinggi berbasis Laravel.',
                'requirements' => "Minimal 3 tahun pengalaman PHP & Laravel.\nMenguasai MySQL/MariaDB, REST API, dan Docker.",
                'responsibilities' => "Membangun API modular yang teruji.\nMelakukan code review dan menjaga stabilitas produksi.",
                'salary_min' => 14000000,
                'salary_max' => 22000000,
                'location' => 'Jakarta Selatan',
                'job_type' => 'Full-time',
                'experience_level' => 'Senior',
                'deadline' => $today->copy()->addDays(30)->toDateString(),
            ],
            [
                'title' => 'Fullstack Engineer (Laravel & React)',
                'category' => 'Fullstack Developer',
                'status' => 'PUBLISHED',
                'withdrawn_by' => null,
                'description' => 'Mengembangkan fitur end-to-end dari API Laravel hingga antarmuka React.',
                'requirements' => "Pengalaman membangun aplikasi web dengan Laravel dan React.\nTerbiasa menggunakan Git dan Tailwind CSS.",
                'responsibilities' => "Mengimplementasikan fitur produk dan automated test.\nMengoptimalkan performa API dan UI.",
                'salary_min' => 10000000,
                'salary_max' => 16000000,
                'location' => 'Remote',
                'job_type' => 'Full-time',
                'experience_level' => 'Mid-level',
                'deadline' => $today->copy()->addDays(25)->toDateString(),
            ],
            [
                'title' => 'Junior QA Automation Engineer',
                'category' => 'Quality Assurance',
                'status' => 'DRAFT',
                'withdrawn_by' => null,
                'description' => 'Menyusun skenario pengujian fungsional dan automasi API.',
                'requirements' => "Memahami dasar pengujian perangkat lunak, REST API, dan Git.",
                'responsibilities' => "Menulis test case dan menjalankan regression test sebelum rilis.",
                'salary_min' => 6000000,
                'salary_max' => 9000000,
                'location' => 'Jakarta Selatan',
                'job_type' => 'Full-time',
                'experience_level' => 'Junior',
                'deadline' => $today->copy()->addDays(35)->toDateString(),
            ],
        ];

        foreach ($jobs as $jobData) {
            $categoryId = $categories[$jobData['category']] ?? null;
            $provinceName = str_contains($jobData['location'] ?? '', 'Jakarta') ? 'DKI Jakarta' : null;
            $jobTypeId = $jobTypeIds[$jobData['job_type'] ?? ''] ?? null;
            $title = $jobData['title'];
            unset($jobData['category']);

            Pekerjaan::updateOrCreate(
                [
                    'recruiter_id' => $recruiterId,
                    'title' => $title,
                ],
                [
                    ...$jobData,
                    'category_id' => $categoryId,
                    'province_id' => $provinceName ? ($provinceIds[$provinceName] ?? null) : null,
                    'job_type_id' => $jobTypeId,
                ]
            );
        }
    }
}
