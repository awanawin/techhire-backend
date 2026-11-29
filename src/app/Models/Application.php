<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Application extends Model
{
    protected $appends = ['assessment_status'];

    public function getAssessmentStatusAttribute(): string
    {
        return empty($this->matched_skills) && empty($this->missing_skills) ? 'NOT_ASSESSED' : 'ASSESSED';
    }

    protected $fillable = [
        'job_id',
        'applicant_id',
        'status',
        'match_score',
        'cover_letter',
        'portfolio_url',
        'matched_skills',
        'missing_skills',
        'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'match_score' => 'integer',
            'matched_skills' => 'array',
            'missing_skills' => 'array',
            'submitted_at' => 'datetime',
        ];
    }

    public function pekerjaan(): BelongsTo
    {
        return $this->belongsTo(Pekerjaan::class, 'job_id');
    }

    public function applicant(): BelongsTo
    {
        return $this->belongsTo(ApplicantProfile::class, 'applicant_id');
    }

    public function files(): HasMany
    {
        return $this->hasMany(ApplicationFile::class);
    }

    public function interviewInvitations(): HasMany
    {
        return $this->hasMany(InterviewInvitation::class);
    }
}
