<?php

namespace App\Actions\KnowledgeBase;

use App\Enums\VersionStatus;
use App\Models\AuditLog;
use App\Models\RuleSet;
use App\Models\User;
use App\Services\Inference\RuleSetValidator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ActivateRuleSet
{
    public function __construct(private RuleSetValidator $validator) {}

    /**
     * Validate and publish a draft rule set, retiring the previously active one.
     *
     * @throws ValidationException
     */
    public function handle(RuleSet $draft, User $admin): void
    {
        if (! $draft->isEditable()) {
            throw ValidationException::withMessages(['rule_set' => __('Only draft rule sets can be activated.')]);
        }

        $errors = $this->validator->validate($draft);

        if ($errors !== []) {
            throw ValidationException::withMessages(['rule_set' => $errors]);
        }

        DB::transaction(function () use ($draft, $admin): void {
            RuleSet::query()
                ->where('instrument_code', $draft->instrument_code)
                ->where('status', VersionStatus::Active)
                ->update(['status' => VersionStatus::Retired]);

            $draft->update([
                'status' => VersionStatus::Active,
                'activated_at' => now(),
                'approved_by_user_id' => $admin->id,
            ]);

            AuditLog::record('rule_set.activated', $draft, actor: $admin);
        });
    }
}
