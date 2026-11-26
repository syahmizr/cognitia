<?php

namespace App\Actions\Children;

use App\Models\ChildProfile;
use App\Models\User;
use Symfony\Component\HttpKernel\Exception\HttpException;

class SwitchChild
{
    /**
     * Make the given child the one the user is working with in this session. Only a child the
     * user is an active member of can be chosen; anything else is refused.
     *
     * @throws HttpException
     */
    public function handle(User $user, ChildProfile $child): void
    {
        abort_unless($user->isMemberOf($child), 403);

        session([
            User::CURRENT_CHILD_SESSION_KEY => $child->id,
            User::CHILD_CHOSEN_SESSION_KEY => true,
        ]);

        $user->forgetCurrentMembership();
    }
}
