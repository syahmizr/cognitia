<?php

namespace App\Policies;

use App\Models\Assessment;
use App\Models\User;

class AssessmentPolicy
{
    /**
     * Only the child's primary parent may view screening results.
     */
    public function view(User $user, Assessment $assessment): bool
    {
        return $user->isParentOf($assessment->child);
    }

    /**
     * Only the parent may continue, answer or discard an unfinished draft.
     */
    public function continue(User $user, Assessment $assessment): bool
    {
        return $user->isParentOf($assessment->child) && ! $assessment->isCompleted();
    }

    /**
     * Only the parent may record the Follow-Up results, once, for a medium-risk screening.
     */
    public function recordFollowup(User $user, Assessment $assessment): bool
    {
        return $user->isParentOf($assessment->child) && $assessment->awaitsFollowup();
    }
}
