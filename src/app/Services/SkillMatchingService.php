<?php

namespace App\Services;

use App\Models\ApplicantProfile;
use App\Models\Pekerjaan;

class SkillMatchingService
{
    public function calculate(ApplicantProfile $applicant, Pekerjaan $job): array
    {
        return $this->compare($applicant->skills()->pluck('skills.id')->all(), $job->requiredSkills()->get(['skills.id', 'skills.name'])->toArray());
    }

    public function compare(array $applicantIds, array $required): array
    {
        $required = collect($required)->unique('id')->values();
        $matched = $required->filter(fn ($skill) => in_array($skill['id'], $applicantIds))->values()->all();
        $missing = $required->reject(fn ($skill) => in_array($skill['id'], $applicantIds))->values()->all();

        return [
            'match_score' => $required->isEmpty() ? 0 : (int) round(count($matched) / $required->count() * 100, 0, PHP_ROUND_HALF_UP),
            'assessment_status' => $required->isEmpty() ? 'NOT_ASSESSED' : 'ASSESSED',
            'matched_skills' => $matched,
            'missing_skills' => $missing,
        ];
    }
}
