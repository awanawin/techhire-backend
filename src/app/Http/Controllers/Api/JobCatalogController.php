<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Pekerjaan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JobCatalogController extends Controller
{
    /**
     * Query dasar katalog lowongan.
     * Hanya menampilkan lowongan published yang deadline-nya belum lewat.
     */
    private function availableJobs()
    {
        return Pekerjaan::query()
            ->where('status', 'PUBLISHED')
            ->whereDate(
                'deadline',
                '>=',
                now('Asia/Jakarta')->toDateString()
            );
    }

    /**
     * GET /api/jobs
     * Daftar lowongan untuk Applicant.
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'category_id' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')
                    ->where('is_active', true),
            ],
            'location' => ['nullable', 'string', 'max:255'],
            'province_id' => ['nullable', 'integer', Rule::exists('provinces', 'id')->where('is_active', true)],
            'job_type' => ['nullable', 'string', 'max:50'],
            'job_type_id' => ['nullable', 'integer', Rule::exists('job_types', 'id')->where('is_active', true)],
            'experience_level' => ['nullable', 'string', 'max:50'],
            'sort' => [
                'nullable',
                Rule::in([
                    'latest',
                    'deadline_soon',
                    'salary_high',
                    'salary_low',
                ]),
            ],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $query = $this->availableJobs()
            ->with([
                'category:id,name',
                'province:id,name',
                'jobType:id,name',
                'requiredSkills:id,name',
                'recruiter.company',
            ]);

        // Search judul, deskripsi, dan lokasi.
        if (!empty($validated['search'])) {
            $search = $validated['search'];

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        // Filter kategori.
        if (!empty($validated['category_id'])) {
            $query->where(
                'category_id',
                $validated['category_id']
            );
        }

        // Filter lokasi.
        if (!empty($validated['location'])) {
            $query->where(
                'location',
                'like',
                '%' . $validated['location'] . '%'
            );
        }

        // Filter provinsi.
        if (!empty($validated['province_id'])) {
            $query->where('province_id', $validated['province_id']);
        }

        // Filter jenis pekerjaan.
        if (!empty($validated['job_type'])) {
            $query->where(
                'job_type',
                $validated['job_type']
            );
        }

        // Filter job_type_id.
        if (!empty($validated['job_type_id'])) {
            $query->where('job_type_id', $validated['job_type_id']);
        }

        // Filter tingkat pengalaman.
        if (!empty($validated['experience_level'])) {
            $query->where(
                'experience_level',
                $validated['experience_level']
            );
        }

        // Sorting.
        switch ($validated['sort'] ?? 'latest') {
            case 'deadline_soon':
                $query->orderBy('deadline', 'asc');
                break;

            case 'salary_high':
                $query->orderByRaw('salary_max IS NULL ASC')
                    ->orderBy('salary_max', 'desc');
                break;

            case 'salary_low':
                $query->orderByRaw('salary_min IS NULL ASC')
                    ->orderBy('salary_min', 'asc');
                break;

            default:
                $query->latest();
                break;
        }

        $jobs = $query->paginate(
            $validated['per_page'] ?? 10
        )->withQueryString();

        return response()->json([
            'success' => true,
            'message' => 'Daftar lowongan berhasil diambil.',
            'data' => $jobs,
        ]);
    }

    /**
     * GET /api/jobs/{id}
     * Detail lowongan.
     */
    public function show($id)
    {
        $job = $this->availableJobs()
            ->with([
                'category:id,name',
                'province:id,name',
                'jobType:id,name',
                'requiredSkills:id,name',
                'recruiter.company',
            ])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail lowongan berhasil diambil.',
            'data' => $job,
        ]);
    }
}
