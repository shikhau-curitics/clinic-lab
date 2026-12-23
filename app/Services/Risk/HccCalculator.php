<?php

declare(strict_types=1);

namespace App\Services\Risk;

use App\Contracts\RiskScoreCalculator;
use App\Models\Member;

/**
 * Stub HCC risk model. Real HCC scoring comes later in the course;
 * for now every member gets the base score.
 */
final class HccCalculator implements RiskScoreCalculator
{
    public const BASE_SCORE = 0.35;

    public function calculate(Member $member): float
    {
        return self::BASE_SCORE;
    }
}
