<?php

namespace App\Livewire\Concerns;

/**
 * Marks a small, happy milestone (a profile created, a note saved, someone invited) with the
 * celebration shown by <x-celebration>. Never used for screening or Follow-Up results.
 */
trait Celebrates
{
    /**
     * Show the celebration now, or on the next page when the action redirects.
     */
    protected function celebrate(string $message, bool $redirecting = false): void
    {
        if ($redirecting) {
            session()->flash('celebrate', $message);

            return;
        }

        $this->dispatch('celebrate', message: $message);
    }
}
