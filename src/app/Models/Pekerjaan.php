<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pekerjaan extends Model
{
    // Nama tabel karena tidak mengikuti pluralisasi Laravel.
    protected $table = 'pekerjaan';

    protected $fillable = [
        'recruiter_id',
        'status',
        'withdrawn_by',
        'title',
        'category_id',
        'description',
        'requirements',
        'responsibilities',
        'salary_min',
        'salary_max',
        'location',
        'job_type',
        'experience_level',
        'deadline',
        'province_id',
        'job_type_id',
    ];

    protected function casts(): array
    {
        return [
            'salary_min' => 'decimal:2',
            'salary_max' => 'decimal:2',
            'deadline' => 'date',
        ];
    }

    // Relasi ke profil Recruiter pemilik lowongan.
    public function recruiter(): BelongsTo
    {
        return $this->belongsTo(RecruiterProfile::class, 'recruiter_id');
    }

    // Relasi ke kategori pekerjaan.
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class, 'province_id');
    }

    public function jobType(): BelongsTo
    {
        return $this->belongsTo(JobType::class, 'job_type_id');
    }

    // Relasi many-to-many ke skill yang diwajibkan.
    public function requiredSkills(): BelongsToMany
    {
        return $this->belongsToMany(
            Skill::class,
            'job_required_skills',
            'job_id',
            'skill_id'
        )->withTimestamps();
    }

    // Relasi ke seluruh lamaran pada lowongan ini.
    public function applications(): HasMany
    {
        return $this->hasMany(Application::class, 'job_id');
    }
}
