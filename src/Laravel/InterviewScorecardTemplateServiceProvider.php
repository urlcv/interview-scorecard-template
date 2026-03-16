<?php

declare(strict_types=1);

namespace URLCV\InterviewScorecardTemplate\Laravel;

use Illuminate\Support\ServiceProvider;

class InterviewScorecardTemplateServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../../resources/views', 'interview-scorecard-template');
    }
}

