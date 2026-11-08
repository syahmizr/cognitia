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
}
