<?php

namespace App\Actions\KnowledgeBase;

use App\Enums\VersionStatus;
use App\Models\AuditLog;
use App\Models\InstrumentVersion;
use App\Models\User;
use App\Services\Screening\InstrumentVersionValidator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ActivateInstrumentVersion
{
    public function __construct(private InstrumentVersionValidator $validator) {}

    /**
     * Activate a draft version after validating it, retiring the version it replaces
     * (same instrument and language).
     */
    public function handle(InstrumentVersion $draft, User $admin): void
    {
        if (! $draft->isEditable()) {
            throw ValidationException::withMessages(['version' => __('Only draft versions can be activated.')]);
        }

        $problems = $this->validator->problems($draft);

        if ($problems !== []) {
            throw ValidationException::withMessages(['version' => $problems]);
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
