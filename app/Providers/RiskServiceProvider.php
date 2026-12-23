<?php

declare(strict_types=1);

namespace App\Providers;

use App\Contracts\RiskScoreCalculator;
use App\Services\Risk\HccCalculator;
use Illuminate\Support\ServiceProvider;

final class RiskServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // "Whenever someone asks for RiskScoreCalculator, give them an HccCalculator."
        $this->app->bind(RiskScoreCalculator::class, HccCalculator::class);
    }
}
