<div class="mx-auto w-full max-w-6xl animate-enter">
    <x-page-header :heading="__('Users')"
        :subheading="__('Manage account status. Child details are not shown here; only whether an account is linked to a child.')" />

    <div class="mb-6 grid gap-4 sm:grid-cols-3">
        <x-stat-card :label="__('Accounts')" :value="$totals['all']" icon="users" />
        <x-stat-card :label="__('Suspended')" :value="$totals['suspended']" icon="no-symbol" />
        <x-stat-card :label="__('Email not verified')" :value="$totals['unverified']" icon="envelope" />
    </div>

    <flux:callout icon="key" class="mb-6">
        <flux:callout.text>{{ __('Administrator accounts cannot be created through registration. Create or promote one from the server with: php artisan cognitia:make-admin email@example.com') }}</flux:callout.text>
    </flux:callout>

    <flux:error name="account" class="mb-4" />

    <div class="mb-4 flex flex-wrap items-center gap-2">
        <div class="min-w-56 flex-1">
            <flux:input wire:model.live.debounce.400ms="search" icon="magnifying-glass" :placeholder="__('Search name or email…')" clearable />
        </div>
        <flux:select wire:model.live="role" class="w-48">
            <flux:select.option value="">{{ __('All roles') }}</flux:select.option>
            <flux:select.option value="admin">{{ __('Administrator') }}</flux:select.option>
            @foreach ($roles as $roleOption)
                <flux:select.option :value="$roleOption->value">{{ $roleOption->label() }}</flux:select.option>
            @endforeach
            <flux:select.option value="unlinked">{{ __('Not linked to a child') }}</flux:select.option>
        </flux:select>
        <flux:select wire:model.live="status" class="w-40">
            <flux:select.option value="">{{ __('Any status') }}</flux:select.option>
            <flux:select.option value="active">{{ __('Active') }}</flux:select.option>
            <flux:select.option value="suspended">{{ __('Suspended') }}</flux:select.option>
        </flux:select>
    </div>

    <div class="overflow-x-auto rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900" wire:loading.class="opacity-60">
        <flux:table :paginate="$users">
            <flux:table.columns>
                <flux:table.column class="ps-4">{{ __('Account') }}</flux:table.column>
                <flux:table.column>{{ __('Role') }}</flux:table.column>
                <flux:table.column>{{ __('Email') }}</flux:table.column>
                <flux:table.column>{{ __('Joined') }}</flux:table.column>
                <flux:table.column>{{ __('Status') }}</flux:table.column>
                <flux:table.column></flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @forelse ($users as $account)
                    <flux:table.row :key="'user-'.$account->id">
                        <flux:table.cell class="ps-4">
                            <div class="flex items-center gap-3">
                                <flux:avatar size="sm" :name="$account->name" :initials="$account->initials()" />
                                <div>
                                    <div class="font-medium text-zinc-900 dark:text-white">{{ $account->name }}</div>
                                    <div class="text-xs text-zinc-500">{{ $account->email }}</div>
                                </div>
                            </div>
                        </flux:table.cell>
                        <flux:table.cell>
                            <flux:badge size="sm" :color="$account->isAdmin() ? 'violet' : ($account->activeMembership ? 'teal' : 'zinc')">{{ $account->roleLabel() }}</flux:badge>
                        </flux:table.cell>
                        <flux:table.cell>
                            @if ($account->hasVerifiedEmail())
                                <flux:badge size="sm" color="green" icon="check">{{ __('Verified') }}</flux:badge>
                            @else
                                <flux:badge size="sm" color="amber">{{ __('Unverified') }}</flux:badge>
                            @endif
                        </flux:table.cell>
                        <flux:table.cell>{{ $account->created_at?->format('j M Y') }}</flux:table.cell>
                        <flux:table.cell>
                            @if ($account->isSuspended())
                                <flux:badge size="sm" color="red">{{ __('Suspended') }}</flux:badge>
                            @else
                                <flux:badge size="sm" color="green">{{ __('Active') }}</flux:badge>
                            @endif
                        </flux:table.cell>
                        <flux:table.cell align="end">
                            @unless ($account->is(auth()->user()))
                                <flux:button size="sm" :variant="$account->isSuspended() ? 'primary' : 'danger'"
                                    wire:click="toggleSuspension({{ $account->id }})"
                                    wire:confirm="{{ $account->isSuspended() ? __('Reactivate :name?', ['name' => $account->name]) : __('Suspend :name? They will be signed out and unable to log in.', ['name' => $account->name]) }}">
                                    {{ $account->isSuspended() ? __('Reactivate') : __('Suspend') }}
                                </flux:button>
                            @endunless
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="6" class="py-10 text-center text-zinc-500">{{ __('No accounts match your filters.') }}</flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </div>
</div>
