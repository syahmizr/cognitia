<?php

namespace App\Livewire\Concerns;

use App\Models\ChildProfile;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

trait ResolvesLinkedChild
{
    /**
     * Get the authenticated user.
     */
    protected function user(): User
    {
        /** @var User $user */
        $user = Auth::user();

        return $user;
    }

    /**
     * Get the single child the authenticated user is linked to, or abort.
     */
    protected function linkedChild(): ChildProfile
    {
        $child = $this->user()->child();

        abort_if($child === null, Response::HTTP_FORBIDDEN, __('Your account is not linked to a child.'));

        return $child;
    }
}
