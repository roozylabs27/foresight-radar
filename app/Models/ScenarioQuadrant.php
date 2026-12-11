<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use App\Traits\HasComments;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Ramsey\Uuid\Uuid;

class ScenarioQuadrant extends Model
{
    use BelongsToTenant, HasComments;

    protected $fillable = [
        'tenant_id',
        'uuid',
        'scenario_id',
        'position',
        'title',
        'summary',
        'narrative',
        'narrative_statements',
        'implications',
        'early_indicators',
        'cited_signal_ids',
        'is_ai_generated',
        'origin',
        'provider',
        'generation_run_id',
        'review_status',
        'reviewed_by',
        'reviewed_at',
        'stale_since',
        'stale_reason',
        'edited_by',
        'edited_at',
    ];

    protected $casts = [
        'early_indicators' => 'array',
        'cited_signal_ids' => 'array',
        'narrative_statements' => 'array',
        'is_ai_generated' => 'boolean',
        'edited_at' => 'datetime',
        'reviewed_at' => 'datetime',
        'stale_since' => 'datetime',
        'consistency_reviewed_at' => 'datetime',
    ];

    /** Narrative review states; `approved` is gate G6 (roadmap R1.6). */
    public const REVIEW_STATUSES = ['draft', 'reviewed', 'approved'];

    protected static function booted()
    {
        static::creating(function ($quadrant) {
            if (empty($quadrant->uuid)) {
                $quadrant->uuid = (string) Uuid::uuid4();
            }
        });
    }

    /**
     * Who last signed off the quadrant's consistency (roadmap R2.8).
     *
     * @return BelongsTo<User, $this>
     */
    public function consistencyReviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'consistency_reviewed_by');
    }

    /**
     * Signals this narrative cites, one row per citation (roadmap R2.7).
     *
     * @return HasMany<ScenarioCitation, $this>
     */
    public function citations(): HasMany
    {
        return $this->hasMany(ScenarioCitation::class)->orderBy('statement_index')->orderBy('id');
    }

    /**
     * Earlier versions of the narrative (audit U3).
     *
     * @return HasMany<ScenarioNarrativeRevision, $this>
     */
    public function revisions(): HasMany
    {
        return $this->hasMany(ScenarioNarrativeRevision::class);
    }

    /**
     * @return BelongsTo<Scenario, $this>
     */
    public function scenario(): BelongsTo
    {
        return $this->belongsTo(Scenario::class);
    }

    /**
     * Step 5 conditions, in the team's order (roadmap R1.5).
     *
     * @return HasMany<ScenarioCondition, $this>
     */
    public function conditions(): HasMany
    {
        return $this->hasMany(ScenarioCondition::class)->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Step 7 opportunities and challenges (roadmap R1.7): by priority, then entry order.
     *
     * @return HasMany<ScenarioImplication, $this>
     */
    public function implicationItems(): HasMany
    {
        return $this->hasMany(ScenarioImplication::class)->orderByRaw('priority IS NULL')->orderBy('priority')->orderBy('id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /** Reviewed or approved: a regeneration would throw that review away. */
    public function isReviewed(): bool
    {
        return in_array($this->review_status, ['reviewed', 'approved'], true);
    }

    public function isEdited(): bool
    {
        return $this->edited_at !== null;
    }

    public function getRouteKeyName()
    {
        return 'uuid';
    }
}
