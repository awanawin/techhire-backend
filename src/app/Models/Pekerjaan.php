<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pekerjaan extends Model
{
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
    ];

    protected function casts(): array
    {
        return [
            'salary_min' => 'decimal:2',
            'salary_max' => 'decimal:2',
            'deadline' => 'date',
        ];
    }

    public function recruiter(): BelongsTo
    {
        return $this->belongsTo(RecruiterProfile::class, 'recruiter_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function requiredSkills(): BelongsToMany
    {
        return $this->belongsToMany(
            Skill::class,
            'job_required_skills',
            'job_id',
            'skill_id'
        )->withTimestamps();
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class, 'job_id');
    }
}
