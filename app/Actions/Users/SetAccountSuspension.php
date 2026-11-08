<?php

namespace App\Actions\Users;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class SetAccountSuspension
{
    /**
     * Suspend or reactivate an account. A suspended account cannot sign in and any
     * open session is ended on its next request. Child data is left untouched.
     *
     * @throws ValidationException
     */
    public function handle(User $account, bool $suspend, User $admin): void
    {
        if ($account->is($admin)) {
            throw ValidationException::withMessages(['account' => __('You cannot suspend your own account.')]);
        }

        $account->forceFill(['suspended_at' => $suspend ? now() : null])->save();

        AuditLog::record($suspend ? 'user.suspended' : 'user.reactivated', $account, actor: $admin);
    }
}
