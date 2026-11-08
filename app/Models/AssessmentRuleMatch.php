<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $assessment_id
 * @property int $rule_id
 * @property int $fired_order
 * @property array<string, int> $facts_snapshot
 * @property-read Rule $rule
 */
#[Fillable(['assessment_id', 'rule_id', 'fired_order', 'facts_snapshot'])]
class AssessmentRuleMatch extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'facts_snapshot' => 'array',
        ];
    }

    /**
     * Get the assessment the match belongs to.
     *
     * @return BelongsTo<Assessment, $this>
     */
    public function assessment(): BelongsTo
    {
        return $this->belongsTo(Assessment::class);
    }

    /**
     * Get the rule that fired.
     *
     * @return BelongsTo<Rule, $this>
     */
    public function rule(): BelongsTo
    {
        return $this->belongsTo(Rule::class);
    }
}
