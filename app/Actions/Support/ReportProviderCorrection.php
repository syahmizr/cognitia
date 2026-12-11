<?php

namespace App\Actions\Support;

use App\Enums\CorrectionIssue;
use App\Enums\CorrectionStatus;
use App\Models\AuditLog;
use App\Models\SupportProvider;
use App\Models\SupportProviderCorrection;
use App\Models\User;
use Illuminate\Validation\ValidationException;

/**
 * Records a family's report that a listing is wrong. The listing is left unchanged until an
 * administrator checks it. One open report per person and listing keeps the queue useful.
 */
class ReportProviderCorrection
{
    /**
     * Record the report.
     */
    public function handle(User $user, SupportProvider $provider, CorrectionIssue $issue, ?string $details): SupportProviderCorrection
    {
        $alreadyOpen = $provider->corrections()
            ->where('reported_by_user_id', $user->id)
            ->where('status', CorrectionStatus::Pending)
            ->exists();

        if ($alreadyOpen) {
            throw ValidationException::withMessages([
                'reportIssue' => __('You have already reported this listing. An administrator will check it soon.'),
            ]);
        }

        $correction = $provider->corrections()->create([
            'reported_by_user_id' => $user->id,
            'issue' => $issue,
            'details' => $details,
            'status' => CorrectionStatus::Pending,
        ]);

        AuditLog::record('support_correction.reported', $provider, null, ['issue' => $issue->value], $user);

        return $correction;
    }
}
