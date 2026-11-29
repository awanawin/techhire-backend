<?php

use App\Services\SkillMatchingService;

it('calculates matching with stable snapshots and an explicit unassessed state', function ($applicant, $required, $score, $state) {
    $result = (new SkillMatchingService)->compare($applicant, array_map(fn ($id) => ['id' => $id, 'name' => 'Skill ' . $id], $required));
    expect($result['match_score'])->toBe($score)->and($result['assessment_status'])->toBe($state);
    expect(count($result['matched_skills']) + count($result['missing_skills']))->toBe(count(array_unique($required)));
})->with([
    [[], [], 0, 'NOT_ASSESSED'], [[1], [], 0, 'NOT_ASSESSED'], [[], [1], 0, 'ASSESSED'],
    [[1], [1], 100, 'ASSESSED'], [[1], [2], 0, 'ASSESSED'], [[1], [1, 2], 50, 'ASSESSED'],
    [[1], [1, 2, 3], 33, 'ASSESSED'], [[1, 2], [1, 2, 3], 67, 'ASSESSED'], [[1], [1, 2, 3, 4, 5, 6, 7, 8], 13, 'ASSESSED'],
    [[1, 1], [1, 2], 50, 'ASSESSED'], [[1], [1, 1, 2], 50, 'ASSESSED'], [[1, 2, 3, 4], [1, 2], 100, 'ASSESSED'],
]);
