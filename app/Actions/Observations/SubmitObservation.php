<?php

namespace App\Actions\Observations;

use App\Models\AuditLog;
use App\Models\ObservationReport;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;

class SubmitObservation
{
    /**
     * Store an independent, immutable observation for the user's linked child.
     *
     * @param  array{observed_on: string, environment: string, environment_detail?: string|null, content: string}  $attributes
     *
     * @throws AuthorizationException
     */
    public function handle(User $user, array $attributes, ?ObservationReport $amends = null): ObservationReport
    {
        $membership = $user->activeMembership;

        if ($membership === null) {
            throw new AuthorizationException(__('You are not linked to a child.'));
        }

        if ($amends !== null && ($amends->observer_user_id !== $user->id || $amends->child_profile_id !== $membership->child_profile_id)) {
            throw new AuthorizationException(__('You can only amend your own observations.'));
        }

        return DB::transaction(function () use ($user, $membership, $attributes, $amends): ObservationReport {
            $report = ObservationReport::create([
                ...$attributes,
                'child_profile_id' => $membership->child_profile_id,
                'child_member_id' => $membership->id,
                'observer_user_id' => $user->id,
                'observer_role' => $membership->role,
                'observer_name' => $user->name,
                'relationship_label' => $membership->relationship_label,
                'supersedes_id' => $amends?->id,
                'submitted_at' => now(),
            ]);

            AuditLog::record($amends ? 'observation.amended' : 'observation.submitted', $report, $membership->child_profile_id, actor: $user);

            return $report;
        });
    }
}
