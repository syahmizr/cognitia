<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

/**
 * An answer to one structured prompt within an observation report.
 * The area and prompt are copied so the report stays readable if the prompt changes.
 *
 * @property int $id
 * @property int $observation_report_id
 * @property int|null $observation_prompt_id
 * @property string $area_snapshot
 * @property string $prompt_snapshot
 * @property string $response
 */
#[Fillable(['observation_report_id', 'observation_prompt_id', 'area_snapshot', 'prompt_snapshot', 'response'])]
class ObservationResponse extends Model
{
    /**
     * Responses belong to a submitted (immutable) observation report.
     */
    protected static function booted(): void
    {
        static::updating(function (): never {
            throw new LogicException('Submitted observation responses cannot be modified.');
        });
    }

    /**
     * Get the report the response belongs to.
     *
     * @return BelongsTo<ObservationReport, $this>
     */
    public function report(): BelongsTo
    {
        return $this->belongsTo(ObservationReport::class, 'observation_report_id');
    }
}
