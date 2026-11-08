<div class="mx-auto w-full max-w-5xl">
    <x-page-header :heading="__('Manage access')"
        :subheading="__('Invite caregivers, educators and other observers to contribute observations about :name.', ['name' => $child->display_name])">
        <x-slot:actions>
            <flux:modal.trigger name="invite-observer">
                <flux:button variant="primary" icon="user-plus">{{ __('Invite observer') }}</flux:button>
            </flux:modal.trigger>
        </x-slot:actions>
    </x-page-header>

    <flux:callout icon="shield-check" class="mb-8">
        <flux:callout.text>
            {{ __('Observers can only see the child\'s name and age, and only their own observations. They cannot see the screening results, your notes, or other observers\' reports. Each observer account can be linked to one child only.') }}
        </flux:callout.text>
    </flux:callout>

    <flux:heading size="lg" class="mb-3">{{ __('People with access') }}</flux:heading>

    <flux:table class="mb-10">
        <flux:table.columns>
            <flux:table.column>{{ __('Name') }}</flux:table.column>
            <flux:table.column>{{ __('Role') }}</flux:table.column>
            <flux:table.column>{{ __('Since') }}</flux:table.column>
            <flux:table.column></flux:table.column>
        </flux:table.columns>
        <flux:table.rows>
            <flux:table.row>
                <flux:table.cell variant="strong">{{ auth()->user()->name }} ({{ __('you') }})</flux:table.cell>
                <flux:table.cell><flux:badge size="sm" color="blue">{{ __('Parent') }}</flux:badge></flux:table.cell>
                <flux:table.cell>—</flux:table.cell>
                <flux:table.cell></flux:table.cell>
            </flux:table.row>

            @foreach ($activeObservers as $member)
                <flux:table.row :key="'member-'.$member->id">
                    <flux:table.cell variant="strong">
                        {{ $member->user->name }}
                        <div class="text-xs font-normal text-zinc-500">{{ $member->user->email }}</div>
                    </flux:table.cell>
                    <flux:table.cell>
                        <flux:badge size="sm">{{ $member->role->label() }}</flux:badge>
                        @if ($member->relationship_label)
                            <span class="ms-1 text-xs text-zinc-500">{{ $member->relationship_label }}</span>
                        @endif
                    </flux:table.cell>
                    <flux:table.cell>{{ $member->joined_at->format('j M Y') }}</flux:table.cell>
                    <flux:table.cell align="end">
                        <flux:button size="sm" variant="danger"
                            wire:click="revokeMember({{ $member->id }})"
                            wire:confirm="{{ __('Revoke :name\'s access? Their observations will be kept.', ['name' => $member->user->name]) }}">
                            {{ __('Revoke') }}
                        </flux:button>
                    </flux:table.cell>
                </flux:table.row>
            @endforeach
        </flux:table.rows>
    </flux:table>

    <flux:heading size="lg" class="mb-3">{{ __('Invitations') }}</flux:heading>

    @if ($invitations->isEmpty())
        <flux:text class="mb-10">{{ __('No invitations sent yet.') }}</flux:text>
    @else
        <flux:table class="mb-10">
            <flux:table.columns>
                <flux:table.column>{{ __('Email') }}</flux:table.column>
                <flux:table.column>{{ __('Role') }}</flux:table.column>
                <flux:table.column>{{ __('Status') }}</flux:table.column>
                <flux:table.column>{{ __('Expires') }}</flux:table.column>
                <flux:table.column></flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @foreach ($invitations as $invitation)
                    @php($status = $invitation->effectiveStatus())
                    <flux:table.row :key="'invitation-'.$invitation->id">
                        <flux:table.cell>{{ $invitation->email }}</flux:table.cell>
                        <flux:table.cell>{{ $invitation->role->label() }}</flux:table.cell>
                        <flux:table.cell>
                            <flux:badge size="sm" :color="match ($status) {
                                \App\Enums\InvitationStatus::Pending => 'amber',
                                \App\Enums\InvitationStatus::Accepted => 'green',
                                default => 'zinc',
                            }">{{ $status->label() }}</flux:badge>
                        </flux:table.cell>
                        <flux:table.cell>{{ $invitation->expires_at->format('j M Y') }}</flux:table.cell>
                        <flux:table.cell align="end">
                            @if ($status === \App\Enums\InvitationStatus::Pending)
                                <flux:button size="sm" variant="ghost" wire:click="cancelInvitation({{ $invitation->id }})">{{ __('Cancel') }}</flux:button>
                            @endif
                        </flux:table.cell>
                    </flux:table.row>
                @endforeach
            </flux:table.rows>
        </flux:table>
    @endif

    @if ($formerObservers->isNotEmpty())
        <flux:heading size="lg" class="mb-3">{{ __('Former observers') }}</flux:heading>
        <flux:table>
            <flux:table.columns>
                <flux:table.column>{{ __('Name') }}</flux:table.column>
                <flux:table.column>{{ __('Role') }}</flux:table.column>
                <flux:table.column>{{ __('Access ended') }}</flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @foreach ($formerObservers as $member)
                    <flux:table.row :key="'former-'.$member->id">
                        <flux:table.cell>{{ $member->user->name }}</flux:table.cell>
                        <flux:table.cell>{{ $member->role->label() }}</flux:table.cell>
                        <flux:table.cell>{{ $member->revoked_at?->format('j M Y') }}</flux:table.cell>
                    </flux:table.row>
                @endforeach
            </flux:table.rows>
        </flux:table>
    @endif

    <flux:modal name="invite-observer" class="md:w-[30rem]">
        <form wire:submit="invite" class="space-y-6">
            <div>
                <flux:heading size="lg">{{ __('Invite an observer') }}</flux:heading>
                <flux:text class="mt-2">{{ __('They will receive a secure link that expires in :days days. They must register or log in with this email address to accept.', ['days' => \App\Models\ChildInvitation::VALID_FOR_DAYS]) }}</flux:text>
            </div>

            <flux:input wire:model="email" type="email" :label="__('Email address')" required />

            <flux:select wire:model="role" :label="__('Role')" :placeholder="__('Choose a role')" required>
                @foreach ($roles as $role)
                    <flux:select.option :value="$role->value">{{ $role->label() }}</flux:select.option>
                @endforeach
            </flux:select>

            <flux:input wire:model="relationship_label" :label="__('Relationship (optional)')" :placeholder="__('e.g. Grandmother, Taska teacher')" />

            <div class="flex justify-end gap-2">
                <flux:modal.close>
                    <flux:button variant="ghost">{{ __('Cancel') }}</flux:button>
                </flux:modal.close>
                <flux:button type="submit" variant="primary">{{ __('Send invitation') }}</flux:button>
            </div>
        </form>
    </flux:modal>
</div>
