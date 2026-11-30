<?php

namespace Tests\Feature\ScenarioPlanning;

use App\Enums\LlmJobStatus;
use App\Jobs\ExtractSignals;
use App\Jobs\SuggestFocalIssue;
use App\Models\AiGenerationRun;
use App\Models\ScenarioPlanningProject;
use App\Models\Source;
use App\Models\Tenant;
use App\Models\User;
use App\Services\FocalIssueSuggestionService;
use App\Services\Llm\LlmException;
use App\Services\SignalExtractionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Ramsey\Uuid\Uuid;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/**
 * 2026-11-30: an AI assist that met a busy or unreachable provider used to fail at once and kept
 * showing "Layanan AI sedang bermasalah" until someone asked again. A queued job now retries transient
 * failures (3 attempts, 30 s then 60 s apart) while the assist stays pending; permanent failures and
 * the last attempt fail as before. A failed assist can be dismissed, which clears the stored error.
 */
class AiTransientRetryTest extends TestCase
{
    use RefreshDatabase;

    private User $manager;

    private User $viewer;

    private ScenarioPlanningProject $project;

    protected function setUp(): void
    {
        parent::setUp();
        foreach (['view-scenario', 'manage-scenario'] as $name) {
            Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web'], ['uuid' => (string) Uuid::uuid4(), 'category' => 'scenario', 'description' => $name]);
        }
        Role::firstOrCreate(['name' => 'bod', 'guard_name' => 'web'], ['uuid' => (string) Uuid::uuid4(), 'display_name' => 'BOD'])->givePermissionTo('view-scenario');
        $this->manager = User::factory()->create();
        $this->manager->givePermissionTo(['view-scenario', 'manage-scenario']);
        $this->viewer = User::factory()->create();
        $this->viewer->assignRole('bod');

        $this->project = ScenarioPlanningProject::create([
            'uuid' => (string) Uuid::uuid4(), 'name' => 'Elektrifikasi 2030',
            'focal_question' => 'Seperti apa elektrifikasi kendaraan di Indonesia pada 2030?',
            'purpose' => 'Uji.', 'target_year' => now()->year + 4, 'status' => 'draft', 'created_by' => $this->manager->id,
            'focal_suggestion_status' => LlmJobStatus::QUEUED->value,
        ]);
    }

    private function focalJob(int $attempt = 1, int $tries = 3): SuggestFocalIssue
    {
        $job = (new SuggestFocalIssue($this->project, $this->manager->id))->withFakeQueueInteractions();
        $job->job->attempts = $attempt;
        $job->tries = $tries;

        return $job;
    }

    public function test_a_transient_failure_is_retried_later_and_the_assist_stays_pending(): void
    {
        $this->fakeLlm()->respond(new LlmException('overloaded', status: 503));

        $job = $this->focalJob();
        $job->handle(app(FocalIssueSuggestionService::class));

        $job->assertReleased(30);
        $project = $this->project->fresh();
        $this->assertSame(LlmJobStatus::QUEUED->value, $project->focal_suggestion_status);
        $this->assertNull($project->focal_suggestion_error);
        // Every call is still recorded (roadmap R1.12), the failed attempt included.
        $this->assertSame(1, AiGenerationRun::where('purpose', 'scenario_focal_issue')->where('status', AiGenerationRun::FAILED)->count());
    }

    public function test_the_second_retry_waits_longer(): void
    {
        $this->fakeLlm()->respond(new LlmException('timeout'));

        $job = $this->focalJob(attempt: 2);
        $job->handle(app(FocalIssueSuggestionService::class));

        $job->assertReleased(60);
    }

    public function test_the_retry_delays_come_from_the_configuration(): void
    {
        // Only the isolated browser E2E stack shortens them (docker/e2e/e2e.env); production keeps 30 and 60.
        config(['ops.ai_retry_delays' => [1, 2]]);
        $this->fakeLlm()->respond(new LlmException('overloaded', status: 503));

        $first = $this->focalJob();
        $first->handle(app(FocalIssueSuggestionService::class));
        $first->assertReleased(1);

        $this->fakeLlm()->respond(new LlmException('overloaded', status: 503));
        $second = $this->focalJob(attempt: 2);
        $second->handle(app(FocalIssueSuggestionService::class));
        $second->assertReleased(2);
    }

    public function test_the_last_attempt_fails_the_assist_with_the_reason(): void
    {
        $this->fakeLlm()->respond(new LlmException('overloaded', status: 503));

        $job = $this->focalJob(attempt: 3);
        $job->handle(app(FocalIssueSuggestionService::class));

        $job->assertNotReleased();
        $project = $this->project->fresh();
        $this->assertSame(LlmJobStatus::FAILED->value, $project->focal_suggestion_status);
        $this->assertSame('Layanan AI sedang sibuk. Coba lagi sebentar lagi.', $project->focal_suggestion_error);
    }

    public function test_a_permanent_failure_is_not_retried(): void
    {
        $this->fakeLlm()->respond(new LlmException('api_error', status: 401));

        $job = $this->focalJob();
        $job->handle(app(FocalIssueSuggestionService::class));

        $job->assertNotReleased();
        $this->assertSame(LlmJobStatus::FAILED->value, $this->project->fresh()->focal_suggestion_status);
    }

    public function test_the_sync_queue_never_retries(): void
    {
        $this->project->update(['focal_suggestion_status' => null]);
        $this->fakeLlm()->respond(new LlmException('overloaded', status: 503));

        $this->actingAs($this->manager)->post(route('scenario-planning.focal.suggest', $this->project))->assertSessionHasNoErrors();

        $this->assertSame(LlmJobStatus::FAILED->value, $this->project->fresh()->focal_suggestion_status);
    }

    public function test_signal_extraction_retries_a_transient_failure_and_requeues_the_source(): void
    {
        $this->fakeLlm()->respond(new LlmException('api_error', status: 502));
        $source = Source::create([
            'uuid' => (string) Uuid::uuid4(), 'title' => 'Artikel', 'raw_content' => 'Isi artikel tentang insentif kendaraan listrik.',
            'content_hash' => str_repeat('a', 64), 'extraction_status' => LlmJobStatus::QUEUED,
        ]);

        $job = (new ExtractSignals($source))->withFakeQueueInteractions();
        $job->handle(app(SignalExtractionService::class));

        $job->assertReleased(30);
        $this->assertSame(LlmJobStatus::QUEUED, $source->fresh()->extraction_status);
        $this->assertNull($source->fresh()->extraction_error);
    }

    public function test_a_failed_assist_can_be_dismissed(): void
    {
        $this->project->update(['focal_suggestion_status' => LlmJobStatus::FAILED->value, 'focal_suggestion_error' => 'Layanan AI sedang bermasalah.']);

        $this->actingAs($this->manager)->post(route('scenario-planning.ai-status.dismiss', [$this->project, 'focal']))->assertRedirect();

        $project = $this->project->fresh();
        $this->assertNull($project->focal_suggestion_status);
        $this->assertNull($project->focal_suggestion_error);
    }

    public function test_dismiss_leaves_a_running_assist_alone(): void
    {
        $this->actingAs($this->manager)->post(route('scenario-planning.ai-status.dismiss', [$this->project, 'focal']))->assertRedirect();

        $this->assertSame(LlmJobStatus::QUEUED->value, $this->project->fresh()->focal_suggestion_status);
    }

    public function test_dismiss_rejects_an_unknown_kind(): void
    {
        $this->actingAs($this->manager)->post(route('scenario-planning.ai-status.dismiss', [$this->project, 'narrative']))->assertNotFound();
    }

    public function test_a_viewer_cannot_dismiss(): void
    {
        $this->project->update(['focal_suggestion_status' => LlmJobStatus::FAILED->value, 'focal_suggestion_error' => 'x']);

        $this->actingAs($this->viewer)->post(route('scenario-planning.ai-status.dismiss', [$this->project, 'focal']))->assertForbidden();
        $this->assertSame(LlmJobStatus::FAILED->value, $this->project->fresh()->focal_suggestion_status);
    }

    public function test_another_organisation_cannot_dismiss(): void
    {
        $this->project->update(['focal_suggestion_status' => LlmJobStatus::FAILED->value, 'focal_suggestion_error' => 'x']);
        $other = Tenant::create(['uuid' => (string) Uuid::uuid4(), 'name' => 'Lain', 'slug' => 'lain', 'status' => 'active']);
        $outsider = User::factory()->create(['tenant_id' => $other->id]);
        $outsider->givePermissionTo(['view-scenario', 'manage-scenario']);

        $this->actingAs($outsider)->post(route('scenario-planning.ai-status.dismiss', [$this->project, 'focal']))->assertNotFound();
        $this->assertSame(LlmJobStatus::FAILED->value, $this->project->fresh()->focal_suggestion_status);
    }
}
