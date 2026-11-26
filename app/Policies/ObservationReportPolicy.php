<?php

namespace App\Policies;

use App\Models\ObservationReport;
use App\Models\User;

class ObservationReportPolicy
{
    /**
     * The parent sees every observation of their child; observers see only their own,
     * and only while their access to the child is active.
     */
    public function view(User $user, ObservationReport $report): bool
    {
        if (! $user->isMemberOf($report->child)) {
            return false;
        }

        return $user->isParentOf($report->child) || $report->observer_user_id === $user->id;
    }

    /**
     * Only the author may submit an amendment to their own observation.
     */
    public function amend(User $user, ObservationReport $report): bool
    {
        return $user->isMemberOf($report->child) && $report->observer_user_id === $user->id;
    }
}
