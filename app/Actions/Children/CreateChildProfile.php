<?php

namespace App\Actions\Children;

use App\Enums\ChildMemberRole;
use App\Enums\ConsentType;
use App\Enums\MembershipStatus;
use App\Models\AuditLog;
use App\Models\ChildMember;
use App\Models\ChildProfile;
use App\Models\ConsentRecord;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CreateChildProfile
{
    /**
     * Create the child profile and make the user its primary parent. A parent may add several
     * children (twins included); each gets its own profile, consent record and membership.
     *
     * @param  array{display_name: string, date_of_birth: string, sex?: string|null, care_setting?: string|null, developmental_notes?: string|null}  $attributes
     *
     * @throws ValidationException
     */
    public function handle(User $user, array $attributes): ChildProfile
    {
        if (! $user->canJoinChild()) {
            throw ValidationException::withMessages([
                'display_name' => __('Administrator accounts cannot be linked to a child.'),
            ]);
        }

        try {
            return DB::transaction(function () use ($user, $attributes): ChildProfile {
                $child = ChildProfile::create($attributes);

                ChildMember::create([
                    'child_profile_id' => $child->id,
                    'user_id' => $user->id,
                    'role' => ChildMemberRole::Parent,
                    'status' => MembershipStatus::Active,
                    'joined_at' => now(),
                ]);

                ConsentRecord::record($user, ConsentType::ParentDataProcessing, $child);

                AuditLog::record('child.created', $child, $child->id, actor: $user);

                return $child;
            });
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages([
                'display_name' => __('The profile could not be created. Please try again.'),
            ]);
        }
    }
}
