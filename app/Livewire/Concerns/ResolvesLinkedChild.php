<?php

namespace App\Livewire\Concerns;

use App\Models\ChildMember;
use App\Models\ChildProfile;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Locked;
use Symfony\Component\HttpFoundation\Response;

/**
 * Gives a page the child it works with. The child is fixed the first time the page asks for it
 * (the user's current child at that moment) and kept for every later request from that page, so switching
 * child in another tab can never make this page read or save a sibling's record. Each request
 * re-checks that the user is still an active member of that child.
 */
trait ResolvesLinkedChild
{
    /**
     * The child this page was opened for.
     */
    #[Locked]
    public ?int $linkedChildId = null;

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
     * Get the child this page works with, or abort when the user is not (or no longer) linked to it.
     */
    protected function linkedChild(): ChildProfile
    {
        // The first call (while the page opens) fixes the page to the current child.
        $this->linkedChildId ??= $this->user()->activeMembership?->child_profile_id;

        $child = $this->linkedChildId !== null ? ChildProfile::query()->find($this->linkedChildId) : null;

        abort_if($child === null || ! $this->user()->isMemberOf($child), Response::HTTP_FORBIDDEN, __('Your account is not linked to a child.'));

        return $child;
    }

    /**
     * Get the user's membership of the child this page works with.
     */
    protected function linkedMembership(): ChildMember
    {
        $membership = $this->user()->membershipFor($this->linkedChild());

        abort_if($membership === null, Response::HTTP_FORBIDDEN);

        return $membership;
    }
}
