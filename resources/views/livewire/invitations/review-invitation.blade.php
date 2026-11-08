<div class="mx-auto w-full max-w-xl">
    @if ($invitation === null)
        <x-page-header :heading="__('Invitation not found')" />
        <flux:text>{{ __('This invitation link is invalid. Please check the link or ask the parent to send a new invitation.') }}</flux:text>
    @elseif (! $invitation->isAcceptable())
        <x-page-header :heading="__('Invitation no longer valid')" />
        <flux:text>{{ __('This invitation has been :status. Please ask the parent to send a new invitation.', ['status' => mb_strtolower($invitation->effectiveStatus()->label())]) }}</flux:text>
    @elseif (! $isForThisAccount)
        <x-page-header :heading="__('Different email address')" />
        <flux:text>{{ __('This invitation was sent to a different email address. Log out and sign in (or register) with the invited email address to accept it.') }}</flux:text>
    @elseif (! $canJoin)
        <x-page-header :heading="__('Account already linked')" />
        <flux:text>{{ __('Your account is already linked to a child. Each account can be linked to one child only. Use a different account to accept this invitation.') }}</flux:text>
    @else
        <x-page-header :heading="__('You have been invited')"
            :subheading="__(':parent invited you to contribute observations about :child.', ['parent' => $invitation->inviter->name, 'child' => $invitation->child->display_name])" />

        <flux:card class="space-y-5">
            <dl class="grid grid-cols-2 gap-3 text-sm">
                <dt class="text-zinc-500">{{ __('Role') }}</dt>
                <dd class="font-medium">{{ $invitation->role->label() }}</dd>
                @if ($invitation->relationship_label)
                    <dt class="text-zinc-500">{{ __('Relationship') }}</dt>
                    <dd class="font-medium">{{ $invitation->relationship_label }}</dd>
                @endif
                <dt class="text-zinc-500">{{ __('Expires') }}</dt>
                <dd class="font-medium">{{ $invitation->expires_at->format('j M Y, g:i a') }}</dd>
            </dl>

            <x-privacy-acknowledgement />

            <form wire:submit="accept" class="space-y-4">
                <flux:checkbox wire:model="acknowledged" :label="__('I have read and agree to the privacy acknowledgement.')" />
                <flux:error name="acknowledged" />
                <flux:error name="invitation" />

                <flux:button type="submit" variant="primary" class="w-full">{{ __('Accept invitation') }}</flux:button>
            </form>
        </flux:card>
    @endif
</div>
