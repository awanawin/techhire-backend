<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\JobType;
use App\Models\Pekerjaan;
use App\Models\Province;
use App\Models\RecruiterProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class RecruiterJobController extends Controller
{
    /**
     * Ambil profil recruiter yang sedang login.
     */
    private function getRecruiter(): RecruiterProfile
    {
        return RecruiterProfile::where('user_id', auth()->id())
            ->firstOrFail();
    }

    /**
     * Relasi yang ditampilkan pada response.
     */
    private function jobRelations(): array
    {
        return [
            'category:id,name',
            'province:id,name',
            'jobType:id,name',
            'requiredSkills:id,name',
        ];
    }

    /**
     * Aturan validasi lowongan.
     *
     * Draft boleh dibuat dengan data belum lengkap.
     * Pada update, hanya field yang dikirim yang divalidasi.
     */
    private function jobRules(bool $isUpdate = false): array
    {
        // PENTING: sometimes harus menjadi rule tersendiri.
        $optional = $isUpdate ? ['sometimes'] : [];

        return [
            'title' => [
                ...$optional,
                'nullable',
                'string',
                'max:255',
            ],

            'category_id' => [
                ...$optional,
                'nullable',
                'integer',
                Rule::exists('categories', 'id')
                    ->where('is_active', true),
            ],

            'description' => [
                ...$optional,
                'nullable',
                'string',
            ],

            'requirements' => [
                ...$optional,
                'nullable',
                'string',
            ],

            'responsibilities' => [
                ...$optional,
                'nullable',
                'string',
            ],

            'salary_min' => [
                ...$optional,
                'nullable',
                'numeric',
                'min:0',
            ],

            'salary_max' => [
                ...$optional,
                'nullable',
                'numeric',
                'min:0',
            ],

            'location' => [
                ...$optional,
                'nullable',
                'string',
                'max:255',
            ],

            'job_type' => [
                ...$optional,
                'nullable',
                'string',
                'max:50',
            ],

            'province_id' => [
                ...$optional,
                'nullable',
                'integer',
                Rule::exists('provinces', 'id')->where('is_active', true),
            ],

            'job_type_id' => [
                ...$optional,
                'nullable',
                'integer',
                Rule::exists('job_types', 'id')->where('is_active', true),
            ],

            'experience_level' => [
                ...$optional,
                'nullable',
                'string',
                'max:50',
            ],

            'deadline' => [
                ...$optional,
                'nullable',
                'date',
            ],

            'required_skill_ids' => [
                ...$optional,
                'nullable',
                'array',
                'max:30',
            ],

            'required_skill_ids.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('skills', 'id')
                    ->where('is_active', true),
            ],
        ];
    }

    /**
     * Validasi rentang gaji.
     */
    private function validateSalaryRange(
        array $data,
        ?Pekerjaan $job = null
    ): void {
        $salaryMin = array_key_exists('salary_min', $data)
            ? $data['salary_min']
            : $job?->salary_min;

        $salaryMax = array_key_exists('salary_max', $data)
            ? $data['salary_max']
            : $job?->salary_max;

        if (
            $salaryMin !== null &&
            $salaryMax !== null &&
            (float) $salaryMin > (float) $salaryMax
        ) {
            throw ValidationException::withMessages([
                'salary_max' => [
                    'Gaji maksimal tidak boleh lebih kecil dari gaji minimal.',
                ],
            ]);
        }
    }

    /**
     * GET /api/recruiter/jobs
     * Daftar lowongan milik recruiter.
     */
    public function index(Request $request)
    {
        $request->validate([
            'status' => [
                'nullable',
                Rule::in(['DRAFT', 'PUBLISHED', 'WITHDRAWN']),
            ],
            'search' => ['nullable', 'string', 'max:255'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $recruiter = $this->getRecruiter();

        $query = $recruiter->pekerjaan()
            ->with($this->jobRelations())
            ->withCount('applications')
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where(
                'title',
                'like',
                '%' . $request->search . '%'
            );
        }

        $jobs = $query->paginate(
            $request->integer('per_page', 10)
        );

        return response()->json([
            'success' => true,
            'data' => $jobs,
        ]);
    }

    /**
     * POST /api/recruiter/jobs
     * Membuat draft lowongan.
     */
    public function store(Request $request)
    {
        $recruiter = $this->getRecruiter();

        $validated = $request->validate(
            $this->jobRules()
        );

        $this->validateSalaryRange($validated);

        $skillIds = $validated['required_skill_ids'] ?? [];

        unset($validated['required_skill_ids']);

        if (! empty($validated['job_type_id'])) {
            $validated['job_type'] = JobType::findOrFail($validated['job_type_id'])->name;
        }

        $job = DB::transaction(function () use (
            $recruiter,
            $validated,
            $skillIds
        ) {
            $job = $recruiter->pekerjaan()->create([
                ...$validated,
                'status' => 'DRAFT',
            ]);

            $job->requiredSkills()->sync($skillIds);

            return $job;
        });

        $job->load($this->jobRelations());

        return response()->json([
            'success' => true,
            'message' => 'Draft lowongan berhasil dibuat.',
            'data' => $job,
        ], 201);
    }

    /**
     * GET /api/recruiter/jobs/{id}
     * Detail lowongan.
     */
    public function show($id)
    {
        $recruiter = $this->getRecruiter();

        $job = $recruiter->pekerjaan()
            ->with($this->jobRelations())
            ->withCount('applications')
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $job,
        ]);
    }

    /**
     * PUT /api/recruiter/jobs/{id}
     * Update draft lowongan.
     */
    public function update(Request $request, $id)
    {
        if ($request->boolean('skills_present')) {
            $request->merge(['required_skill_ids' => $request->input('required_skill_ids', [])]);
        }
        $recruiter = $this->getRecruiter();

        $job = $recruiter->pekerjaan()->findOrFail($id);

        if ($job->status !== 'DRAFT') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya lowongan berstatus DRAFT yang dapat diedit.',
            ], 422);
        }

        $validated = $request->validate(
            $this->jobRules(true)
        );

        $this->validateSalaryRange($validated, $job);

        if (! empty($validated['job_type_id'])) {
            $validated['job_type'] = JobType::findOrFail($validated['job_type_id'])->name;
        }

        $skillIds = array_key_exists('required_skill_ids', $validated) ? ($validated['required_skill_ids'] ?? []) : null;

        unset($validated['required_skill_ids']);

        DB::transaction(function () use (
            $job,
            $validated,
            $skillIds
        ) {
            $job = $job->newQuery()->whereKey($job->id)->lockForUpdate()->firstOrFail();
            if ($job->status !== 'DRAFT') {
                throw ValidationException::withMessages(['status' => 'Hanya draft dapat diedit.']);
            }
            if ($skillIds !== null && $job->applications()->exists()) {
                throw ValidationException::withMessages(['required_skill_ids' => 'Skill terkunci setelah ada lamaran.']);
            }
            $job->update($validated);

            // Skill hanya diubah jika field dikirim.
            if ($skillIds !== null) {
                $job->requiredSkills()->sync($skillIds);
            }
        });

        $job->refresh();
        $job->load($this->jobRelations());

        return response()->json([
            'success' => true,
            'message' => 'Draft lowongan berhasil diperbarui.',
            'data' => $job,
        ]);
    }

    /**
     * PATCH /api/recruiter/jobs/{id}/publish
     * Publish lowongan.
     */
    public function publish($id)
    {
        $job = DB::transaction(function () use ($id) {
            $recruiter = RecruiterProfile::where(
                'user_id',
                auth()->id()
            )->lockForUpdate()->firstOrFail();

            if ($recruiter->verification_status !== 'VERIFIED') {
                throw ValidationException::withMessages([
                    'recruiter' => [
                        'Recruiter harus terverifikasi sebelum mempublikasikan lowongan.',
                    ],
                ]);
            }

            if (! $recruiter->company()->exists()) {
                throw ValidationException::withMessages([
                    'company' => [
                        'Profil perusahaan wajib dilengkapi sebelum publikasi.',
                    ],
                ]);
            }

            $job = $recruiter->pekerjaan()
                ->lockForUpdate()
                ->findOrFail($id);

            if ($job->status !== 'DRAFT') {
                throw ValidationException::withMessages([
                    'status' => [
                        'Hanya lowongan DRAFT yang dapat dipublikasikan.',
                    ],
                ]);
            }

            // Backward compatibility: tautkan data teks lama ke master aktif.
            $updates = [];

            if (! $job->province_id && filled($job->location)) {
                $provinceName = str_contains(strtolower($job->location), 'jakarta')
                    ? 'DKI Jakarta'
                    : null;

                if ($provinceName) {
                    $province = Province::firstOrCreate(
                        ['name' => $provinceName],
                        ['is_active' => true]
                    );

                    if ($province->is_active) {
                        $updates['province_id'] = $province->id;
                    }
                }
            }

            if (! $job->job_type_id && filled($job->job_type)) {
                $jobType = JobType::firstOrCreate(
                    ['name' => trim($job->job_type)],
                    ['is_active' => true]
                );

                if ($jobType->is_active) {
                    $updates['job_type_id'] = $jobType->id;
                }
            }

            if ($updates) {
                $job->update($updates);
            }

            $requiredFields = [
                'title',
                'category_id',
                'description',
                'requirements',
                'responsibilities',
                'location',
                'job_type',
                'experience_level',
                'deadline',
                'salary_min',
                'salary_max',
                'province_id',
                'job_type_id',
            ];

            $errors = [];

            foreach ($requiredFields as $field) {
                if (blank($job->{$field})) {
                    $errors[$field] = [
                        match ($field) {
                            'title' => 'Judul pekerjaan wajib diisi.',
                            'category_id' => 'Kategori pekerjaan wajib dipilih.',
                            'description' => 'Deskripsi pekerjaan wajib diisi.',
                            'requirements' => 'Persyaratan pekerjaan wajib diisi.',
                            'responsibilities' => 'Tanggung jawab pekerjaan wajib diisi.',
                            'location' => 'Lokasi pekerjaan wajib diisi.',
                            'job_type' => 'Jenis pekerjaan wajib diisi.',
                            'province_id' => 'Provinsi domisili kerja wajib dipilih.',
                            'job_type_id' => 'Tipe pekerjaan wajib dipilih.',
                            'deadline' => 'Deadline pekerjaan wajib diisi.',
                            default => 'Field wajib diisi.',
                        },
                    ];
                }
            }

            if (! empty($errors)) {
                throw ValidationException::withMessages($errors);
            }

            $categoryExists = Category::where('id', $job->category_id)
                ->where('is_active', true)
                ->exists();

            if (! $categoryExists) {
                throw ValidationException::withMessages([
                    'category_id' => [
                        'Kategori pekerjaan tidak aktif atau tidak ditemukan.',
                    ],
                ]);
            }

            if (
                $job->deadline <
                now('Asia/Jakarta')->toDateString()
            ) {
                throw ValidationException::withMessages([
                    'deadline' => [
                        'Deadline tidak boleh menggunakan tanggal yang sudah lewat.',
                    ],
                ]);
            }

            $this->validateSalaryRange([], $job);

            if ($job->requiredSkills()->where('skills.is_active', false)->exists()) {
                throw ValidationException::withMessages(['required_skill_ids' => 'Hapus skill nonaktif sebelum publikasi.']);
            }
            $hasRequiredSkills = $job->requiredSkills()
                ->where('skills.is_active', true)
                ->exists();

            if (! $hasRequiredSkills) {
                throw ValidationException::withMessages([
                    'required_skill_ids' => [
                        'Tambahkan minimal satu skill yang dibutuhkan.',
                    ],
                ]);
            }

            $job->update([
                'status' => 'PUBLISHED',
                'withdrawn_by' => null,
            ]);

            return $job;
        });

        $job->load($this->jobRelations());

        return response()->json([
            'success' => true,
            'message' => 'Lowongan berhasil dipublikasikan.',
            'data' => $job,
        ]);
    }

    /**
     * PATCH /api/recruiter/jobs/{id}/withdraw
     * Menarik lowongan yang sudah dipublikasikan.
     */
    public function withdraw($id)
    {
        $job = DB::transaction(function () use ($id) {
            $recruiter = RecruiterProfile::where(
                'user_id',
                auth()->id()
            )->lockForUpdate()->firstOrFail();

            $job = $recruiter->pekerjaan()
                ->lockForUpdate()
                ->findOrFail($id);

            if ($job->status !== 'PUBLISHED') {
                throw ValidationException::withMessages([
                    'status' => [
                        'Hanya lowongan PUBLISHED yang dapat ditarik.',
                    ],
                ]);
            }

            $job->update([
                'status' => 'WITHDRAWN',
                'withdrawn_by' => 'RECRUITER',
            ]);
            activity()->causedBy(auth()->user())->performedOn($job)->log('JOB_WITHDRAWN');

            return $job;
        });

        $job->load($this->jobRelations());

        return response()->json([
            'success' => true,
            'message' => 'Lowongan berhasil ditarik.',
            'data' => $job,
        ]);
    }

    public function destroy(int $id)
    {
        DB::transaction(function () use ($id) {
            $job = $this->getRecruiter()->pekerjaan()->whereKey($id)->lockForUpdate()->firstOrFail();
            if ($job->applications()->exists()) {
                throw ValidationException::withMessages(['job' => 'Lowongan dengan lamaran tidak dapat dihapus.']);
            }
            $job->requiredSkills()->detach();
            $job->delete();
        });

        return response()->json(['success' => true, 'message' => 'Lowongan dihapus.']);
    }
}
