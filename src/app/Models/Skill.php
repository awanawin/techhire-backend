<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Skill extends Model
{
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
