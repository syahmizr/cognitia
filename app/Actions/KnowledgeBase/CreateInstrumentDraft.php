<?php

namespace App\Actions\KnowledgeBase;

use App\Enums\VersionStatus;
use App\Models\AuditLog;
use App\Models\ChecklistItem;
use App\Models\InstrumentVersion;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CreateInstrumentDraft
{
    /**
     * Copy an existing instrument version into a new editable draft.
     */
    public function handle(InstrumentVersion $source, string $versionLabel, User $admin): InstrumentVersion
    {
        return DB::transaction(function () use ($source, $versionLabel, $admin): InstrumentVersion {
            $draft = $source->replicate(['status', 'activated_at', 'active_code']);
            $draft->fill(['version_label' => $versionLabel, 'status' => VersionStatus::Draft, 'activated_at' => null]);
            $draft->save();

            $source->items->each(fn (ChecklistItem $item) => $draft->items()->create(
                $item->only(['item_number', 'source_item_number', 'question_text', 'example_text', 'risk_answer', 'scoring_direction']),
            ));

            AuditLog::record('instrument.draft_created', $draft, metadata: ['source' => $source->version_label], actor: $admin);

            return $draft;
        });
    }
}
