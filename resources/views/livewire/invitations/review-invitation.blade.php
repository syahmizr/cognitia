<div class="mx-auto w-full max-w-xl animate-enter">
    @php
        $problem = match (true) {
            $invitation === null => ['x-circle', 'rose', __('Invitation not found'), __('This invitation link is invalid. Please check the link or ask the parent to send a new invitation.')],
            ! $invitation->isAcceptable() => ['clock', 'amber', __('Invitation no longer valid'), __('This invitation has been :status. Please ask the parent to send a new invitation.', ['status' => mb_strtolower($invitation->effectiveStatus()->label())])],
            ! $isForThisAccount => ['envelope', 'amber', __('Different email address'), __('This invitation was sent to a different email address. Log out and sign in (or register) with the invited email address to accept it.')],
            ! $canJoin => ['link', 'zinc', __('Account already linked'), __('Your account is already linked to a child. Each account can be linked to one child only. Use a different account to accept this invitation.')],
            default => null,
        };
    @endphp

    @if ($problem)
        <div class="c-card p-8 text-center">
            <x-notice-icon :tone="$problem[1]" :icon="$problem[0]" size="lg" class="mx-auto" />
            <h1 class="mt-5 font-display text-xl font-semibold text-ink">{{ $problem[2] }}</h1>
            <p class="mx-auto mt-2 max-w-sm text-sm leading-relaxed text-ink-muted">{{ $problem[3] }}</p>
            <flux:button :href="route('dashboard')" class="mt-6" wire:navigate>{{ __('Go to dashboard') }}</flux:button>
        </div>
    @else
        <div class="c-card overflow-hidden">
            <div class="bg-home-soft border-b border-line p-6 text-center">
                <x-notice-icon tone="teal" icon="envelope-open" size="lg" class="mx-auto" />
                <h1 class="mt-4 font-display text-2xl font-semibold tracking-tight text-ink">{{ __('You have been invited') }}</h1>
                <p class="mt-2 text-ink-muted">{{ __(':parent invited you to contribute observations about :child.', ['parent' => $invitation->inviter->name, 'child' => $invitation->child->display_name]) }}</p>
            </div>

            <div class="space-y-5 p-6">
                <dl class="grid grid-cols-[auto_1fr] gap-x-6 gap-y-2 text-sm">
                    <dt class="text-ink-muted">{{ __('Role') }}</dt>
                    <dd><x-source-badge :role="$invitation->role" /></dd>
                    @if ($invitation->relationship_label)
                        <dt class="text-ink-muted">{{ __('Relationship') }}</dt>
                        <dd class="font-medium text-ink">{{ $invitation->relationship_label }}</dd>
                    @endif
                    <dt class="text-ink-muted">{{ __('Expires') }}</dt>
                    <dd class="font-medium text-ink">{{ $invitation->expires_at->translatedFormat('j M Y, g:i a') }}</dd>
                </dl>

                <x-privacy-acknowledgement />

                <form wire:submit="accept" class="space-y-4">
                    <flux:checkbox wire:model="acknowledged" :label="__('I have read and agree to the privacy acknowledgement.')" />
                    <flux:error name="acknowledged" />
                    <flux:error name="invitation" />

                    <flux:button type="submit" variant="primary" icon="check" class="w-full">{{ __('Accept invitation') }}</flux:button>
                </form>
            </div>
        </div>
    @endif
</div>
