<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Contracts\RiskScoreCalculator;
use App\Models\Member;
use Illuminate\Http\JsonResponse;

final class MemberRiskScoreController extends Controller
{
    // Constructor injection, exactly like ASP.NET Core:
    // the container sees the interface type and passes in HccCalculator.
    public function __construct(
        private readonly RiskScoreCalculator $calculator,
    ) {}

    public function __invoke(Member $member): JsonResponse
    {
        return response()->json([
            'member_id' => $member->id,
            'risk_score' => $this->calculator->calculate($member),
        ]);
    }
}
