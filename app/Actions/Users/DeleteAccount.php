<?php

namespace App\Actions\Users;

use App\Actions\Children\DeleteChildProfile;
use App\Enums\ChildMemberRole;
use App\Models\AuditLog;
use App\Models\ChildMember;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DeleteAccount
{
    public function __construct(private DeleteChildProfile $deleteChildProfile) {}

    /**
     * Permanently delete the user's account.
     *
     * A parent's child profile and all of its records are deleted with the account.
     * An observer's submitted observations are kept (attributed by name snapshot)
     * so the parent's record of the child stays complete.
     */
    public function handle(User $user): void
    {
        DB::transaction(function () use ($user): void {
            // Every child this user is the primary parent of is deleted with all of its records.
            $user->activeMemberships()
                ->where('role', ChildMemberRole::Parent)
                ->with('child')
                ->get()
                ->each(fn (ChildMember $membership) => $this->deleteChildProfile->handle($membership->child, $user));

            AuditLog::record('account.deleted', $user, actor: $user);

            $user->memberships()->delete();
            $user->delete();
        });
    }
}
