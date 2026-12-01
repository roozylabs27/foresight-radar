<?php

namespace App\Services\Llm;

use Closure;

/**
 * Lets a queued AI job retry transient provider failures (2026-11-30). The services catch every
 * LlmException, record the run and mark the work failed. While a job still has attempts left it opens
 * this window, and a service rethrows a transient failure (after recording it) instead of marking the
 * work failed; the job then requeues itself. Outside the window (sync queue, last attempt, web
 * requests) nothing changes.
 */
final class LlmRetry
{
    private static bool $open = false;

    /**
     * @template T
     *
     * @param  Closure(): T  $work
     * @return T
     */
    public static function within(bool $open, Closure $work): mixed
    {
        $previous = self::$open;
        self::$open = $open;
        try {
            return $work();
        } finally {
            self::$open = $previous;
        }
    }

    /** @throws LlmException when a retry is possible and the failure is transient */
    public static function rethrowIfRetryable(LlmException $e): void
    {
        if (self::$open && $e->isTransient()) {
            throw $e;
        }
    }
}
