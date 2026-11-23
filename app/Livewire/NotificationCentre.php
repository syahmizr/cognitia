<?php

namespace App\Livewire;

use App\Models\User;
use App\Services\Notifications\NextStepNotices;
use Illuminate\Contracts\View\View;
use Livewire\Component;

/**
 * Header bell listing the signed-in user's current next-step notices.
 */
class NotificationCentre extends Component
{
    /**
     * Render the component.
     */
    public function render(NextStepNotices $notices): View
    {
        /** @var User $user */
        $user = auth()->user();

        $items = $notices->forUser($user);

        return view('livewire.notification-centre', [
            'notices' => $items,
            'urgentCount' => count(array_filter($items, fn (array $notice): bool => in_array($notice['tone'], ['amber', 'rose'], true))),
        ]);
    }
}
