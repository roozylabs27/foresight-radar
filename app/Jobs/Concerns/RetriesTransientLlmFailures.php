<?php

namespace App\Jobs\Concerns;

use App\Services\Llm\LlmException;
use App\Services\Llm\LlmRetry;
use Closure;
use Illuminate\Queue\Jobs\SyncJob;

/**
 * Three attempts for an AI job; a transient provider failure (busy, slow, unreachable) puts the work
 * back in the queue and releases the job, 30 s and then 60 s later (`ops.ai_retry_delays`). The
 * ShouldBeUnique lock stays held while the job waits, so a second request cannot slip in. Needs
 * InteractsWithQueue.
 */
trait RetriesTransientLlmFailures
{
    public int $tries = 3;

    /**
     * @param  Closure(): mixed  $work  the AI call through its service
     * @param  Closure(): mixed  $requeue  puts the work's status back to queued
     */
    protected function retryingTransientFailures(Closure $work, Closure $requeue): void
    {
        $canRetry = $this->job !== null && ! $this->job instanceof SyncJob && $this->attempts() < $this->tries;

        try {
            LlmRetry::within($canRetry, $work);
        } catch (LlmException $e) {
            if (! $canRetry || ! $e->isTransient()) {
                throw $e;
            }
            $requeue();
            /** @var array<int, int> $delays */
            $delays = array_values(config('ops.ai_retry_delays', [30, 60]));
            $this->release($delays[min($this->attempts(), count($delays)) - 1]);
        }
    }
}
