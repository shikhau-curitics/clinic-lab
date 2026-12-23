<?php

declare(strict_types=1);

namespace App\Contracts;

use App\Models\Member;

interface RiskScoreCalculator
{
    public function calculate(Member $member): float;
}
