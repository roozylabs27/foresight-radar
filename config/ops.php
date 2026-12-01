<?php

return [
    // PRD-04: where the hourly failed-jobs check mails its summary; empty means log only.
    'alert_email' => env('OPS_ALERT_EMAIL'),

    // Requests per minute per signed-in user (RouteServiceProvider limiters `app` and `visualization`).
    // Production keeps the defaults; only the isolated browser E2E stack raises them, because its tests
    // click far faster than a person (found 2026-11-16: CI runs hit 429 mid-journey).
    'rate_limits' => [
        'app' => (int) env('RATE_LIMIT_APP_PER_MINUTE', 120),
        'visualization' => (int) env('RATE_LIMIT_VISUALIZATION_PER_MINUTE', 60),
    ],

    // Seconds before the second and the third attempt of an AI job after a transient provider failure
    // (RetriesTransientLlmFailures). Production keeps 30 and 60; only the isolated browser E2E stack
    // shortens them, so its failure path does not wait 90 s.
    'ai_retry_delays' => array_map('intval', explode(',', (string) env('AI_RETRY_DELAYS', '30,60'))),

    // Server-Sent Events with the AI job statuses (AiStatusStream). Each open stream holds a PHP-FPM
    // worker (pm.max_children = 20 in docker/php/zz-docker.conf), so streams are short and capped;
    // above the cap the page polls instead.
    'sse' => [
        'max_seconds' => (int) env('AI_SSE_MAX_SECONDS', 25),
        'interval_ms' => (int) env('AI_SSE_INTERVAL_MS', 1000),
        'max_streams' => (int) env('AI_SSE_MAX_STREAMS', 6),
    ],
];
