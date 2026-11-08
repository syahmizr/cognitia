<?php

namespace App\Models;

use App\Enums\AnswerValue;
use Database\Factories\ChecklistItemFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

/**
 * @property int $id
 * @property int $instrument_version_id
 * @property int $item_number
 * @property string $question_text
 * @property string|null $example_text
 * @property AnswerValue $risk_answer
 * @property-read InstrumentVersion $instrumentVersion
 */
#[Fillable(['instrument_version_id', 'item_number', 'question_text', 'example_text', 'risk_answer'])]
class ChecklistItem extends Model
{
    /** @use HasFactory<ChecklistItemFactory> */
    use HasFactory;

    /**
     * Items of an active or retired instrument version are frozen for reproducibility.
     */
    protected static function booted(): void
    {
        static::updating(function (ChecklistItem $item): void {
            if (! $item->instrumentVersion->isEditable()) {
                throw new LogicException('Checklist items of a published instrument version cannot be modified.');
            }
        });
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'risk_answer' => AnswerValue::class,
        ];
    }

    /**
     * Get the instrument version the item belongs to.
     *
     * @return BelongsTo<InstrumentVersion, $this>
     */
    public function instrumentVersion(): BelongsTo
    {
        return $this->belongsTo(InstrumentVersion::class);
    }
}
