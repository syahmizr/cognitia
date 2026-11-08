<?php

namespace App\Models;

use App\Enums\FollowupItemResult as ItemResult;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $followup_result_id
 * @property int $checklist_item_id
 * @property ItemResult $result
 * @property-read ChecklistItem $checklistItem
 */
#[Fillable(['followup_result_id', 'checklist_item_id', 'result'])]
class FollowupItemResult extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'result' => ItemResult::class,
        ];
    }

    /**
     * Get the Follow-Up the result belongs to.
     *
     * @return BelongsTo<FollowupResult, $this>
     */
    public function followupResult(): BelongsTo
    {
        return $this->belongsTo(FollowupResult::class);
    }

    /**
     * Get the checklist item that was followed up.
     *
     * @return BelongsTo<ChecklistItem, $this>
     */
    public function checklistItem(): BelongsTo
    {
        return $this->belongsTo(ChecklistItem::class);
    }
}
