<?php

namespace App\Livewire\Invitations;

use App\Actions\Children\SwitchChild;
use App\Actions\Invitations\AcceptInvitation;
use App\Livewire\Concerns\Celebrates;
use App\Livewire\Concerns\ResolvesLinkedChild;
use App\Models\ChildInvitation;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Invitation')]
class ReviewInvitation extends Component
{
    use Celebrates;
    use ResolvesLinkedChild;

    #[Locked]
    public string $token = '';

    public bool $acknowledged = false;

    /**
     * Receive the plain token from the emailed link.
     */
    public function mount(string $token): void
    {
        $this->token = $token;
    }

    /**
     * Accept the invitation identified by the token.
     */
    public function accept(AcceptInvitation $acceptInvitation): void
    {
        $this->validate(['acknowledged' => ['accepted']], [
            'acknowledged.accepted' => __('Please confirm the privacy acknowledgement.'),
        ]);

        $membership = $acceptInvitation->handle($this->user(), $this->invitation() ?? abort(404));
        app(SwitchChild::class)->handle($this->user(), $membership->child);

        $this->celebrate(__('You\'re in! Thank you for helping this family.'), redirecting: true);

        $this->redirectRoute('dashboard', navigate: true);
    }

    /**
     * Find the invitation by the hash of its token.
     */
    private function invitation(): ?ChildInvitation
    {
        return ChildInvitation::query()
            ->with(['child', 'inviter'])
            ->where('token_hash', ChildInvitation::hashToken($this->token))
            ->first();
    }

    /**
     * Render the component.
     */
    public function render(): View
    {
        $invitation = $this->invitation();
        $user = $this->user();

        return view('livewire.invitations.review-invitation', [
            'invitation' => $invitation,
            'isForThisAccount' => $invitation !== null && mb_strtolower($user->email) === $invitation->email,
            'canJoin' => $invitation === null || $user->canJoinChild($invitation->child),
        ]);
    }
}
