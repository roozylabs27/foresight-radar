<?php

namespace Tests\Feature\Signals;

use App\Enums\LlmJobStatus;
use App\Models\Source;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Ramsey\Uuid\Uuid;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

/**
 * Signal extraction progress as Server-Sent Events (2026-11-30), replacing the 3-second polling of the
 * extraction widget and the Signals page. Same short, capped streams as the exercise AI status stream.
 */
class ExtractionStreamTest extends TestCase
{
    use RefreshDatabase;

    private User $analyst;

    private Source $source;

    protected function setUp(): void
    {
        parent::setUp();
        Permission::firstOrCreate(['name' => 'view-signal', 'guard_name' => 'web'], ['uuid' => (string) Uuid::uuid4(), 'category' => 'signal', 'description' => 'view-signal']);
        $this->analyst = User::factory()->create();
        $this->analyst->givePermissionTo('view-signal');
        $this->source = $this->source($this->analyst, LlmJobStatus::PROCESSING);
        config(['ops.sse.max_seconds' => 0, 'ops.sse.interval_ms' => 10]);
    }

    private function source(User $owner, LlmJobStatus $status, ?int $tenantId = null): Source
    {
        return Source::create(array_filter([
            'uuid' => (string) Uuid::uuid4(), 'title' => 'Artikel insentif EV', 'raw_content' => 'Isi.',
            'content_hash' => str_repeat('b', 64), 'extraction_status' => $status, 'created_by' => $owner->id,
            'tenant_id' => $tenantId,
        ]));
    }

    private function stream(?User $as = null, array $ids = [])
    {
        return $this->actingAs($as ?? $this->analyst)->get(route('signals.extractions.stream', ['ids' => implode(',', $ids ?: [$this->source->uuid])]));
    }

    public function test_it_streams_the_progress_of_the_followed_extractions(): void
    {
        $response = $this->stream();

        $response->assertOk();
        $this->assertStringStartsWith('text/event-stream', (string) $response->headers->get('Content-Type'));
        $body = $response->streamedContent();
        preg_match('/event: status\ndata: (\[.*\])\n\n/', $body, $match);
        $progress = json_decode($match[1], true);
        $this->assertSame($this->source->uuid, $progress[0]['id']);
        $this->assertSame('processing', $progress[0]['status']);
        $this->assertStringEndsWith("event: end\ndata: {}\n\n", $body);
    }

    public function test_the_stream_ends_at_once_when_nothing_is_pending(): void
    {
        config(['ops.sse.max_seconds' => 30]);
        $this->source->update(['extraction_status' => LlmJobStatus::COMPLETED]);

        $started = microtime(true);
        $body = $this->stream()->streamedContent();

        $this->assertLessThan(5, microtime(true) - $started);
        $this->assertStringContainsString('"status":"completed"', $body);
    }

    public function test_someone_elses_extraction_is_not_streamed(): void
    {
        $colleague = User::factory()->create();
        $colleague->givePermissionTo('view-signal');

        $this->stream($colleague)->assertNotFound();
    }

    public function test_another_organisations_extraction_is_not_streamed(): void
    {
        $other = Tenant::create(['uuid' => (string) Uuid::uuid4(), 'name' => 'Lain', 'slug' => 'lain', 'status' => 'active']);
        $outsider = User::factory()->create(['tenant_id' => $other->id]);
        $outsider->givePermissionTo('view-signal');

        $this->stream($outsider)->assertNotFound();
    }

    public function test_invalid_ids_are_ignored(): void
    {
        $this->stream(null, ['not-a-uuid', "1' OR '1'='1"])->assertNotFound();
    }

    public function test_when_every_slot_is_taken_it_answers_503(): void
    {
        config(['ops.sse.max_streams' => 1]);
        $held = Cache::lock('ai-sse-slot:0', 60);
        $this->assertTrue($held->get());

        $this->stream()->assertStatus(503)->assertHeader('Retry-After');

        $held->release();
    }
}
