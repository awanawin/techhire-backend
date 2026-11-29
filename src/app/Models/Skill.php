<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\ValidationException;

class Skill extends Model
{
    protected static function booted(): void
    {
        static::deleting(function ($item) {
            if ($item->pekerjaan()->exists() || $item->applicants()->exists()) {
                throw ValidationException::withMessages(['master' => 'Data sudah digunakan. Nonaktifkan, jangan hapus.']);
            }
        });
    }

    protected $fillable = [
        'name',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function applicants(): BelongsToMany
    {
        return $this->belongsToMany(
            ApplicantProfile::class,
            'applicant_skills',
            'skill_id',
            'applicant_id'
        )->withTimestamps();
    }

    public function pekerjaan(): BelongsToMany
    {
        return $this->belongsToMany(
            Pekerjaan::class,
            'job_required_skills',
            'skill_id',
            'job_id'
        )->withTimestamps();
    }

    public function applicantSkills(): HasMany
    {
        return $this->hasMany(ApplicantSkill::class);
    }

    public function jobRequiredSkills(): HasMany
    {
        return $this->hasMany(JobRequiredSkill::class);
    }
}
