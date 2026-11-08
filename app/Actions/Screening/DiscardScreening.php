<?php

namespace App\Actions\Screening;

use App\Models\Assessment;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class DiscardScreening
{
    /**
     * Delete an unfinished draft screening and its saved answers.
     *
     * @throws ValidationException
     */
    public function handle(Assessment $assessment, User $parent): void
    {
        if ($assessment->isCompleted()) {
            throw ValidationException::withMessages(['screening' => __('A submitted screening cannot be discarded.')]);
        }

        AuditLog::record('assessment.discarded', $assessment, $assessment->child_profile_id, actor: $parent);

        $assessment->delete();
    }
}
