# urlcv/interview-scorecard-template

[![PHP](https://img.shields.io/badge/PHP-8.2%2B-blue)](https://www.php.net)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

Interactive, frontend-only interview scorecard template creator for recruiters and hiring managers.

> **Live tool (once wired):** `https://urlcv.com/tools/interview-scorecard-template`  
> This package powers the free Interview Scorecard Template tool on **[URLCV](https://urlcv.com)** — the recruitment platform that helps agencies present candidates professionally.

---

## Features

- **Customisable role & stage** — title your scorecard for a specific profile and interview round.
- **Configurable rating scale** — choose min/max and labels (e.g. Strong no → Strong yes).
- **Competency library** — define behavioural, technical, and culture-add competencies with weights.
- **Evidence-first layout** — prompts interviewers to record concrete examples, not just gut feel.
- **Client-friendly output** — copy a clean, text-based template into Google Docs, Notion, ATS notes, or email.
- **Frontend-only** — all logic runs in the browser via Alpine.js; no server round-trip required.

---

## Requirements

- PHP **8.2** or higher (for the Laravel integration)
- Laravel 12.x (via the host application)

---

## Installation

In a Laravel app that uses the URLCV tools system:

```bash
composer require urlcv/interview-scorecard-template
```

The service provider auto-registers via Laravel package discovery.

---

## Usage

Once installed and registered with the tools hub, the tool is available at:

- `/tools/interview-scorecard-template` in your app
- `https://urlcv.com/tools/interview-scorecard-template` on URLCV

The tool runs entirely in the browser:

- Adjust role, stage, rating scale and competencies on the left.
- Copy the generated scorecard template from the live preview on the right.
- Paste it into any document, email, or ATS field where your hiring panel records feedback.

---

## Free online tool

If you just need a quick scorecard template, use the free hosted version:

**`https://urlcv.com/tools/interview-scorecard-template`**

---

## About URLCV

[URLCV](https://urlcv.com) is a recruitment platform for agencies. It helps recruiters present candidates professionally with branded shortlists, structured CV parsing, and candidate tracking.

Explore more free tools at **`https://urlcv.com/tools`**.

---

## License

MIT — see `LICENSE` in the host application or repository.

