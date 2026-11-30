<?php

namespace App\Http\Controllers;

use App\Enums\LlmJobStatus;
use App\Http\Controllers\Concerns\HandlesApiErrors;
use App\Http\Requests\IngestSourceRequest;
use App\Http\Requests\ReviewSignalRequest;
use App\Models\Dimension;
use App\Models\DrivingForce;
use App\Models\DrivingForceRating;
use App\Models\ScenarioCitation;
use App\Models\Signal;
use App\Models\Source;
use App\Models\TimeHorizon;
use App\Models\User;
use App\Services\Llm\AiStatusStream;
use App\Services\SignalExtractionService;
use App\Support\EvidenceVerifier;
use App\Support\TableSort;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;
use Ramsey\Uuid\Uuid;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SignalIngestionController extends Controller
{
    use HandlesApiErrors;

    public function __construct(protected SignalExtractionService $extractionService) {}

    /**
     * Render the Signal Ingestion and Candidate Review workspace.
     */
    public function index(): InertiaResponse
    {
        // Archived dimensions stay in the filter; the review form leaves them out.
        $dimensions = Dimension::ordered()->get(['id', 'name', 'archived_at'])->map(fn ($d) => [
            'value' => $d->id,
            'label' => $d->name,
            'archived' => $d->isArchived(),
        ]);

        $timeHorizons = TimeHorizon::select('id', 'name', 'code')->get()->map(fn ($th) => [
            'value' => $th->id,
            'label' => $th->name,
        ]);

        $drivingForces = DrivingForce::select('id', 'keyword', 'dimension_id', 'status')
            ->with('dimension:id,name')
            ->orderBy('created_at', 'desc')
            ->take(50)
            ->get()
            ->map(fn ($df) => [
                'value' => $df->id,
                'label' => $df->keyword.' ('.($df->dimension->name ?? 'General').') ['.$df->status.']',
            ]);

        /** @var User|null $user */
        $user = Auth::user();

        return Inertia::render('Signals/Index', [
            'title' => 'Signal Ingestion & Review',
            'dimensions' => $dimensions,
            'timeHorizons' => $timeHorizons,
            'existingDrivingForces' => $drivingForces,
            'extractionMode' => $this->extractionService->mode($user),
            'extractionModel' => $this->extractionService->modelName($user),
            'extractionLabel' => $this->extractionService->modeLabel($user),
            'activeLlm' => [
                'mode' => $this->extractionService->mode($user),
                'model' => $this->extractionService->modelName($user),
                'label' => $this->extractionService->modeLabel($user),
                'isCustom' => (bool) $user?->llmSettings()->where('is_active', true)->exists(),
            ],
            'maxContentChars' => (int) config('services.signal_extraction.max_chars', 60000),
            // External sources are extracted by AI only: without a provider the ingest form is closed.
            'aiMissing' => $this->extractionService->aiMissing($user),
            // The analyst's extractions still in the queue, so the page resumes polling them.
            'pendingExtractions' => $this->recentSources($user, [LlmJobStatus::QUEUED, LlmJobStatus::PROCESSING]),
            // Failed AI extractions of the last day, which the analyst can retry.
            'failedExtractions' => $this->recentSources($user, [LlmJobStatus::FAILED]),
        ]);
    }

    /**
     * The analyst's sources of the last day in the given extraction states, as progress rows.
     *
     * @param  array<int, LlmJobStatus>  $statuses
     */
    private function recentSources(?User $user, array $statuses): Collection
    {
        return Source::whereIn('extraction_status', $statuses)
            ->where('created_at', '>=', now()->subDay())
            ->where(function ($q) use ($user) {
                $q->where('created_by', $user?->id ?? Auth::id());
                if ($user && method_exists($user, 'hasAnyRole') && $user->hasAnyRole(['developer', 'super-admin', 'admin'])) {
                    $q->orWhereNull('created_by');
                }
            })
            ->latest()
            ->get()
            ->map(fn ($source) => $this->extractionService->progress($source))
            ->values();
    }

    /**
     * Paginated fetch for candidate signals with filtering.
     */
    public function fetch_signals(Request $request): JsonResponse
    {
        try {
            $status = $request->query('status', 'PENDING');
            $dimension = $request->query('dimension');
            $search = $request->query('search');
            // Roadmap R4.2: likely / could / might / wild_card / none (unclassified); anything else is all.
            $sensing = $request->query('sensing');

            $rawPageSize = (int) $request->query('pageSize', $request->input('pagination.pageSize', 10));
            $pageSize = min(100, max(1, $rawPageSize > 0 ? $rawPageSize : 10));

            $signals = Signal::with(['source:id,uuid,title,url,publisher,published_at,content_hash', 'dimension', 'suggested_time_horizon', 'reviewer', 'created_driving_force', 'suggested_driving_force:id,uuid,keyword'])
                ->when($status && $status !== 'ALL', fn ($q) => $q->where('review_status', $status))
                ->when($dimension, fn ($q) => $q->where('dimension_id', $dimension))
                ->when(in_array($sensing, Signal::HORIZONS, true), fn ($q) => $q->where('horizon', $sensing))
                ->when($sensing === 'wild_card', fn ($q) => $q->where('wild_card', true))
                ->when($sensing === 'none', fn ($q) => $q->whereNull('horizon')->where('wild_card', false))
                ->when($search, function ($q) use ($search) {
                    $q->where(function ($sub) use ($search) {
                        $sub->where('title', 'LIKE', '%'.$search.'%')
                            ->orWhere('summary', 'LIKE', '%'.$search.'%')
                            ->orWhere('evidence_quote', 'LIKE', '%'.$search.'%');
                    });
                })
                ->tap(fn ($q) => TableSort::apply(
                    $q,
                    $request->query(),
                    [
                        'title' => 'title',
                        'taxonomy' => Dimension::select('name')->whereColumn('dimensions.id', 'signals.dimension_id'),
                        'assessment' => 'confidence_score',
                        'review_status' => 'review_status',
                    ],
                    fn ($q) => $q->orderBy('created_at', 'desc')
                ))
                ->paginate($pageSize);

            return response()->json($signals, Response::HTTP_OK);
        } catch (\Throwable $th) {
            $error = $this->handleError($th, 'fetching signals');

            return response()->json(['errors' => $error['message']], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Save the source and queue signal extraction. The client polls
     * `extraction` until the status is completed or failed.
     */
    public function ingest(IngestSourceRequest $request): JsonResponse
    {
        try {
            $source = $this->extractionService->ingest($request->validated(), (int) Auth::id());

            return response()->json([
                'message' => 'Sumber disimpan. Sinyal sedang diekstrak di latar belakang.',
                'source' => $this->extractionService->progress($source),
            ], Response::HTTP_ACCEPTED);
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $th) {
            $error = $this->handleError($th, 'ingesting source content');

            return response()->json(['errors' => $error['message']], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /** Queue a failed extraction again, through AI. Same access as its status. */
    public function retryExtraction(Source $source): JsonResponse
    {
        $this->authorizeSource($source);
        $source = $this->extractionService->retry($source);

        return response()->json([
            'message' => 'Ekstraksi diulang di latar belakang.',
            'source' => $this->extractionService->progress($source),
        ], Response::HTTP_ACCEPTED);
    }

    /** The analyst who ingested the source, or a developer / admin. */
    private function authorizeSource(Source $source): void
    {
        $user = Auth::user();
        $isOwnerOrAdmin = $user && (
            $source->created_by === $user->id
            || $user->hasAnyRole(['developer', 'super-admin', 'admin'])
        );

        if (! $isOwnerOrAdmin) {
            abort(Response::HTTP_FORBIDDEN, 'Anda tidak memiliki akses ke status ekstraksi sumber ini.');
        }
    }

    /**
     * Extraction status of an ingested source, with the result once it is done.
     */
    public function extraction(Source $source): JsonResponse
    {
        $this->authorizeSource($source);

        return response()->json($this->extractionService->progress($source), Response::HTTP_OK);
    }

    /**
     * Server-Sent Events with the progress of the extractions a page follows (`?ids=uuid,uuid`, at most
     * 20), replacing the 3-second polling (2026-11-30). Only sources the user may see are followed; the
     * stream ends when none is pending any more. Same short, capped streams as the AI status stream:
     * no free slot gives 503 and the page polls.
     */
    public function extractionStream(Request $request, AiStatusStream $streams): StreamedResponse|JsonResponse
    {
        $user = Auth::user();
        $uuids = collect(explode(',', (string) $request->query('ids', '')))
            ->map(fn (string $id) => trim($id))->filter(fn (string $id) => Uuid::isValid($id))->unique()->take(20)->values();
        $ids = Source::whereIn('uuid', $uuids)->get()
            ->filter(fn (Source $source) => $user && ($source->created_by === $user->id || $user->hasAnyRole(['developer', 'super-admin', 'admin'])))
            ->pluck('id');
        if ($ids->isEmpty()) {
            return response()->json(['message' => 'Tidak ada ekstraksi yang dapat diikuti.'], Response::HTTP_NOT_FOUND);
        }

        $slot = $streams->acquireSlot();
        if (! $slot) {
            return response()->json(['message' => 'Terlalu banyak koneksi status; halaman memakai pembaruan berkala.'], Response::HTTP_SERVICE_UNAVAILABLE, ['Retry-After' => '30']);
        }

        return response()->stream(function () use ($streams, $slot, $ids) {
            try {
                $streams->stream(
                    // The ids were checked above (tenant scope and owner), so the loop reads them directly.
                    fn () => Source::withoutGlobalScopes()->whereIn('id', $ids)->get()
                        ->map(fn (Source $source) => $this->extractionService->progress($source))->values()->all(),
                    function (string $chunk) {
                        echo $chunk;
                        if (ob_get_level() > 0) {
                            @ob_flush();
                        }
                        flush();
                    },
                    fn (array $progress) => collect($progress)->every(fn (array $row) => ! in_array($row['status'], [LlmJobStatus::QUEUED->value, LlmJobStatus::PROCESSING->value], true)),
                );
            } finally {
                $slot->release();
            }
        }, Response::HTTP_OK, [
            'Content-Type' => 'text/event-stream; charset=UTF-8',
            'Cache-Control' => 'no-cache, no-store',
            'X-Accel-Buffering' => 'no',
            'Connection' => 'keep-alive',
        ]);
    }

    /**
     * Active extractions currently queued or processing for the authenticated user.
     */
    public function activeExtractions(): JsonResponse
    {
        $user = Auth::user();
        if (! $user) {
            return response()->json([], Response::HTTP_OK);
        }

        $sources = Source::whereIn('extraction_status', [LlmJobStatus::QUEUED, LlmJobStatus::PROCESSING])
            ->where('created_at', '>=', now()->subHours(12))
            ->where(function ($q) use ($user) {
                $q->where('created_by', $user->id);
                if (method_exists($user, 'hasAnyRole') && $user->hasAnyRole(['developer', 'super-admin', 'admin'])) {
                    $q->orWhereNull('created_by');
                }
            })
            ->latest()
            ->get()
            ->map(fn ($source) => $this->extractionService->progress($source))
            ->values();

        return response()->json($sources, Response::HTTP_OK);
    }

    /**
     * Name, description and extra signals of a force created from a signal. A name equal to the signal
     * title cut to four words needs `confirm_signal_title`; attached signals must be accepted ones.
     *
     * @return array{0: string, 1: string, 2: Collection<int, int>}
     *
     * @throws ValidationException
     */
    private function forceFromSignal(Signal $signal, array $validated): array
    {
        $keyword = trim((string) ($validated['force_keyword'] ?? ''));
        $description = trim((string) ($validated['force_description'] ?? ''));
        if ($keyword === '' || $description === '') {
            throw ValidationException::withMessages(array_filter([
                'force_keyword' => $keyword === '' ? 'Beri nama driving force pada tingkat kekuatan perubahan, bukan judul sinyal.' : null,
                'force_description' => $description === '' ? 'Jelaskan driving force ini.' : null,
            ]));
        }

        $normalize = fn (string $text) => mb_strtolower(trim(preg_replace('/[\.\,\;\:\s]+/', ' ', $text)));
        $titleWords = array_slice(preg_split('/\s+/', $normalize((string) $signal->title)) ?: [], 0, 4);
        if ($normalize($keyword) === implode(' ', $titleWords) && empty($validated['confirm_signal_title'])) {
            throw ValidationException::withMessages([
                'force_keyword' => 'Nama ini sama dengan judul sinyal. Gunakan nama kekuatan perubahan yang lebih umum, atau konfirmasi bila memang sengaja.',
            ]);
        }

        $uuids = array_unique($validated['attach_signals'] ?? []);
        $attach = Signal::whereIn('uuid', $uuids)->where('review_status', 'ACCEPTED')->whereKeyNot($signal->id)->pluck('id');
        if ($attach->count() !== count($uuids)) {
            throw ValidationException::withMessages(['attach_signals' => 'Hanya sinyal yang sudah diterima yang bisa ikut dikaitkan.']);
        }

        return [$keyword, $description, $attach];
    }

    /**
     * Review, edit, accept, or reject candidate signal.
     */
    /** Roadmap R2.7: scenario quadrants that cite this signal, with the kind of the citing statement. */
    /** Roadmap R4.2: set or clear the horizon and wild card flag; allowed at any review status. */
    public function classify(Request $request, Signal $signal): JsonResponse
    {
        $validated = $request->validate([
            'horizon' => ['nullable', Rule::in(Signal::HORIZONS)],
            'wild_card' => ['boolean'],
        ], [], ['horizon' => 'horizon', 'wild_card' => 'wild card']);

        $signal->forceFill([
            'horizon' => $validated['horizon'] ?? null,
            'wild_card' => (bool) ($validated['wild_card'] ?? false),
            'classified_by' => $request->user()->id,
            'classified_at' => now(),
        ])->save();

        return response()->json(['message' => 'Klasifikasi sinyal disimpan.', 'signal' => $signal->only(['uuid', 'horizon', 'wild_card'])]);
    }

    public function citations(Signal $signal): JsonResponse
    {
        $rows = ScenarioCitation::where('signal_id', $signal->id)->with('quadrant.scenario:id,uuid,name,project_id')->orderBy('id')->get();

        return response()->json(['citations' => $rows->map(fn (ScenarioCitation $row) => [
            'scenario' => $row->quadrant?->scenario?->name,
            'scenario_id' => $row->quadrant?->scenario?->uuid,
            'position' => $row->quadrant?->position,
            'quadrant' => $row->quadrant?->title,
            'kind' => $row->statement_kind,
            'statement' => $row->statement_index === null ? null : ($row->quadrant?->narrative_statements[$row->statement_index]['text'] ?? null),
        ])->values()]);
    }

    public function review(ReviewSignalRequest $request, Signal $signal): JsonResponse
    {
        try {
            $validated = $request->validated();
            $action = $validated['action'];

            return DB::transaction(function () use ($validated, $action, $signal) {
                $signal = Signal::whereKey($signal->id)->lockForUpdate()->firstOrFail();

                if ($signal->review_status !== 'PENDING') {
                    return response()->json([
                        'errors' => 'Sinyal ini sudah direview ('.$signal->review_status.') dan tidak bisa diubah lagi.',
                    ], Response::HTTP_CONFLICT);
                }
                // Apply any edited fields
                if (! empty($validated['title'])) {
                    $signal->title = $validated['title'];
                }
                if (! empty($validated['summary'])) {
                    $signal->summary = $validated['summary'];
                }
                if (! empty($validated['evidence_quote']) && $validated['evidence_quote'] !== $signal->evidence_quote) {
                    // An edited quote must still be found verbatim in the source.
                    $signal->evidence_quote = $validated['evidence_quote'];
                    $signal->quote_verified = EvidenceVerifier::verify($validated['evidence_quote'], $signal->source?->raw_content);
                }
                if (! empty($validated['dimension_id'])) {
                    $signal->dimension_id = $validated['dimension_id'];
                }
                if (! empty($validated['suggested_time_horizon_id'])) {
                    $signal->suggested_time_horizon_id = $validated['suggested_time_horizon_id'];
                }
                if (isset($validated['preliminary_impact'])) {
                    $signal->preliminary_impact = $validated['preliminary_impact'];
                }
                if (isset($validated['preliminary_uncertainty'])) {
                    $signal->preliminary_uncertainty = $validated['preliminary_uncertainty'];
                }

                if ($action === 'reject') {
                    $signal->review_status = 'REJECTED';
                    $signal->rejection_reason = $validated['rejection_reason'] ?? 'Rejected by analyst';
                    $signal->reviewed_by = Auth::id();
                    $signal->reviewed_at = now();
                    $signal->save();

                    return response()->json([
                        'message' => 'Signal successfully rejected with feedback.',
                        'signal' => $signal->fresh(),
                    ], Response::HTTP_OK);
                }

                if (in_array($action, ['accept_link', 'accept_create'], true)
                    && (trim((string) $signal->evidence_quote) === '' || $signal->quote_verified === false)) {
                    throw ValidationException::withMessages([
                        'evidence_quote' => 'Kutipan bukti tidak ditemukan verbatim di dokumen sumber, jadi sinyal ini tidak bisa diterima. Perbaiki kutipannya atau tolak sinyal.',
                    ]);
                }

                if ($action === 'accept_link') {
                    $dfId = $validated['driving_force_id'];
                    $signal->review_status = 'ACCEPTED';
                    $signal->reviewed_by = Auth::id();
                    $signal->reviewed_at = now();
                    $signal->save();

                    $signal->driving_forces()->syncWithoutDetaching([
                        $dfId => ['notes' => 'Linked during analyst review from source #'.$signal->source_id],
                    ]);

                    return response()->json([
                        'message' => 'Signal accepted and linked to existing driving force.',
                        'signal' => $signal->fresh(['driving_forces']),
                    ], Response::HTTP_OK);
                }

                if ($action === 'accept_create') {
                    // A signal contributes to a force; it does not become one (roadmap R1.3). The force
                    // needs its own name and description, not the signal title cut to four words.
                    [$keyword, $description, $attach] = $this->forceFromSignal($signal, $validated);

                    $drivingForce = DrivingForce::create([
                        'uuid' => (string) Uuid::uuid4(),
                        'dimension_id' => $signal->dimension_id ?? Dimension::first()->id,
                        'created_by' => Auth::id(),
                        'pic' => Auth::id(),
                        'keyword' => $keyword,
                        'description' => $description,
                        'status' => 'PENDING',
                    ]);

                    // Carry the signal's horizon and preliminary scores into the
                    // rating; the status action is left for the analyst. A rating
                    // needs a horizon, so without one the Time Horizon stage starts it.
                    if ($signal->suggested_time_horizon_id) {
                        $rating = new DrivingForceRating([
                            'driving_force_id' => $drivingForce->id,
                            'time_horizon_id' => $signal->suggested_time_horizon_id,
                            'impact_analysis' => $signal->preliminary_impact,
                            'uncertainty_analysis' => $signal->preliminary_uncertainty,
                        ]);
                        $rating->priority_id = $rating->calculatePriority();
                        $rating->save();
                    }

                    $signal->review_status = 'ACCEPTED';
                    $signal->created_driving_force_id = $drivingForce->id;
                    $signal->reviewed_by = Auth::id();
                    $signal->reviewed_at = now();
                    $signal->save();

                    $signal->driving_forces()->attach($drivingForce->id, [
                        'notes' => 'Source signal originated this driving force',
                    ]);
                    $drivingForce->signals()->syncWithoutDetaching(
                        $attach->mapWithKeys(fn ($id) => [$id => ['notes' => 'Attached when the force was created from signal #'.$signal->id]])->all()
                    );

                    return response()->json([
                        'message' => 'Signal accepted and successfully converted to Driving Force in PENDING status.',
                        'signal' => $signal->fresh(['created_driving_force']),
                        'driving_force' => $drivingForce,
                    ], Response::HTTP_OK);
                }

                // If just updating metadata
                $signal->save();

                return response()->json([
                    'message' => 'Signal metadata updated successfully.',
                    'signal' => $signal->fresh(),
                ], Response::HTTP_OK);
            });
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $th) {
            $error = $this->handleError($th, 'reviewing signal');

            return response()->json(['errors' => $error['message']], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
