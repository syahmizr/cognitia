<?php

namespace App\Models;

use Database\Factories\RecommendationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

/**
 * @property int $id
 * @property int $rule_set_id
 * @property string $code
 * @property string $title
 * @property string $explanation
 * @property string $recommendation_text
 * @property-read RuleSet $ruleSet
 */
#[Fillable(['rule_set_id', 'code', 'title', 'explanation', 'recommendation_text'])]
class Recommendation extends Model
{
    /** @use HasFactory<RecommendationFactory> */
    use HasFactory;

    /**
     * Recommendations of a published rule set are frozen for reproducibility.
     */
    protected static function booted(): void
    {
        static::updating(function (Recommendation $recommendation): void {
            if (! $recommendation->ruleSet->isEditable()) {
                throw new LogicException('Recommendations of a published rule set cannot be modified.');
            }
        });
    }

    /**
     * Get the rule set the recommendation belongs to.
     *
     * @return BelongsTo<RuleSet, $this>
     */
    public function ruleSet(): BelongsTo
    {
        return $this->belongsTo(RuleSet::class);
    }
}
