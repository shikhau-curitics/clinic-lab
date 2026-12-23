<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Contracts\RiskScoreCalculator;
use App\Models\Member;
use App\Services\Risk\HccCalculator;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

final class MemberRiskScoreTest extends TestCase
{
    use DatabaseTransactions;

    public function test_it_uses_the_hcc_calculator_by_default(): void
    {
        $member = Member::create(['first_name' => 'Test', 'last_name' => 'Member']);

        $this->getJson(route('members.risk-score', $member))
            ->assertOk()
            ->assertJson(['member_id' => $member->id, 'risk_score' => HccCalculator::BASE_SCORE]);
    }

    public function test_it_returns_the_score_from_whatever_calculator_is_bound(): void
    {
        // Swap the binding for this test only, like replacing a service in
        // WebApplicationFactory.ConfigureTestServices(...) in .NET.
        $this->app->instance(RiskScoreCalculator::class, new class implements RiskScoreCalculator
        {
            public function calculate(Member $member): float
            {
                return 9.99;
            }
        });

        $member = Member::create(['first_name' => 'Test', 'last_name' => 'Member']);

        $this->getJson(route('members.risk-score', $member))
            ->assertOk()
            ->assertJson(['risk_score' => 9.99]);
    }
}
