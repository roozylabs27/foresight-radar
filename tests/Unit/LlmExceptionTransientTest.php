<?php

namespace Tests\Unit;

use App\Services\Llm\LlmException;
use Illuminate\Http\Client\ConnectionException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Which AI failures a queued job may retry (2026-11-30). Transient: the provider was busy, slow or
 * unreachable. Permanent: retrying cannot help (no key, a rejected key, a refusal, an exhausted quota).
 */
class LlmExceptionTransientTest extends TestCase
{
    public static function transient(): array
    {
        return [
            'timeout' => [new LlmException('timeout')],
            'overloaded (502/503/529)' => [new LlmException('overloaded', status: 503)],
            'rate limited (429)' => [new LlmException('rate_limited', status: 429)],
            'server error' => [new LlmException('api_error', status: 500)],
            'connection lost' => [new LlmException('api_error', previous: new ConnectionException('cURL error 7: Failed to connect'))],
        ];
    }

    public static function permanent(): array
    {
        return [
            'not configured' => [new LlmException('unavailable')],
            'rejected key (401)' => [new LlmException('api_error', status: 401)],
            'forbidden (403)' => [new LlmException('api_error', status: 403)],
            'bad request (400)' => [new LlmException('api_error', status: 400)],
            'unsafe address' => [new LlmException('api_error', previous: new \RuntimeException('Alamat tidak diizinkan.'))],
            'organisation quota' => [new LlmException('quota_exceeded')],
            'refusal' => [new LlmException('refusal')],
            'truncated' => [new LlmException('max_tokens')],
            'unreadable answer' => [new LlmException('invalid_json')],
        ];
    }

    #[DataProvider('transient')]
    public function test_a_busy_slow_or_unreachable_provider_is_transient(LlmException $e): void
    {
        $this->assertTrue($e->isTransient());
    }

    #[DataProvider('permanent')]
    public function test_failures_a_retry_cannot_fix_are_permanent(LlmException $e): void
    {
        $this->assertFalse($e->isTransient());
    }
}
