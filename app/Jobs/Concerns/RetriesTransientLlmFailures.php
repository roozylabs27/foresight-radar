<?php

namespace App\Jobs\Concerns;

use App\Services\Llm\LlmException;
use App\Services\Llm\LlmRetry;
use Closure;
use Illuminate\Queue\Jobs\SyncJob;

/**
 * Three attempts for an AI job; a transient provider failure (busy, slow, unreachable) puts the work
 * back in the queue and releases the job, 30 s and then 60 s later. The ShouldBeUnique lock stays held
 * while the job waits, so a second request cannot slip in. Needs InteractsWithQueue.
 */
trait RetriesTransientLlmFailures
{
    public int $tries = 3;

    /** @var array<int, int> seconds before the second and the third attempt */
    public array $retryDelays = [30, 60];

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
            $this->release($this->retryDelays[min($this->attempts(), count($this->retryDelays)) - 1]);
        }
    }
}
