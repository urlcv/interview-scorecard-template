<?php

declare(strict_types=1);

namespace URLCV\InterviewScorecardTemplate\Laravel;

use App\Tools\Contracts\ToolInterface;

class InterviewScorecardTemplateTool implements ToolInterface
{
    public function slug(): string
    {
        return 'interview-scorecard-template';
    }

    public function name(): string
    {
        return 'Interview Scorecard Template';
    }

    public function summary(): string
    {
        return 'Design structured interview scorecards with competency-based rating scales and shareable templates.';
    }

    public function descriptionMd(): ?string
    {
        return <<<'MD'
## Interview Scorecard Template

Create a clear, consistent interview scorecard in minutes. Define competencies, rating scales, and notes sections — then generate a shareable template you can paste into your ATS, Google Docs, Notion, or email.

### What you can customise
- **Role & stage** — e.g. “Senior Backend Engineer – Technical Screen”
- **Rating scale** — choose labels and numeric scale (e.g. 1–4 or 1–5)
- **Competencies** — behavioural, technical, culture-add, and more
- **Weighting** — emphasise what matters most for this role
- **Notes sections** — strengths, concerns, red flags, next steps, recommendation

### Typical use cases
- Standardise scorecards across a hiring panel
- Share a template with client hiring managers
- Prepare consistent feedback prompts for interviewers
MD;
    }

    public function categories(): array
    {
        return ['interviews', 'productivity'];
    }

    public function tags(): array
    {
        return ['interview', 'scorecard', 'template', 'hiring', 'feedback'];
    }

    public function inputSchema(): array
    {
        // Frontend-only tool — all configuration happens via Alpine.js in the Blade view.
        return [];
    }

    public function run(array $input): array
    {
        // Frontend-only mode — this is never called.
        return [];
    }

    public function mode(): string
    {
        return 'frontend';
    }

    public function isAsync(): bool
    {
        return false;
    }

    public function isPublic(): bool
    {
        return true;
    }

    public function frontendView(): ?string
    {
        return 'interview-scorecard-template::interview-scorecard-template';
    }

    public function rateLimitPerMinute(): int
    {
        return 30;
    }

    public function cacheTtlSeconds(): int
    {
        return 0;
    }

    public function sortWeight(): int
    {
        return 120;
    }
}

