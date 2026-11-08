<?php

namespace App\Actions\KnowledgeBase;

use App\Enums\VersionStatus;
use App\Models\AuditLog;
use App\Models\InstrumentVersion;
use App\Models\User;
use App\Support\Mchat;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ActivateInstrumentVersion
{
    /**
     * Publish a draft instrument version and retire the previously active one.
     *
     * @throws ValidationException
     */
    public function handle(InstrumentVersion $draft, User $admin): void
    {
        if (! $draft->isEditable()) {
            throw ValidationException::withMessages(['version' => __('Only draft versions can be activated.')]);
        }

        $itemNumbers = $draft->items()->pluck('item_number')->sort()->values()->all();

        if ($itemNumbers !== range(1, Mchat::ITEM_COUNT)) {
            throw ValidationException::withMessages([
                'version' => __('The instrument must contain items 1 to :count exactly once, in order.', ['count' => Mchat::ITEM_COUNT]),
            ]);
        }

        DB::transaction(function () use ($draft, $admin): void {
            InstrumentVersion::query()
                ->where('code', $draft->code)
                ->where('language', $draft->language)
                ->where('status', VersionStatus::Active)
                ->update(['status' => VersionStatus::Retired]);

            $draft->update(['status' => VersionStatus::Active, 'activated_at' => now()]);

            AuditLog::record('instrument.activated', $draft, actor: $admin);
        });
    }
}
