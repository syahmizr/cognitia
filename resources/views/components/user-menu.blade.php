@php
    $user = auth()->user();
    $membership = $user->isAdmin() ? null : $user->activeMembership;
    $roleLabel = $user->isAdmin() ? __('Administrator') : ($membership?->role->label() ?? __('Not linked to a child yet'));
@endphp

<flux:dropdown position="bottom" align="end">
    <button type="button" class="flex items-center gap-2 rounded-full p-0.5 transition-colors hover:bg-surface-sunken sm:pe-2" aria-label="{{ __('Account menu') }}" data-test="sidebar-menu-button">
        <flux:avatar size="sm" circle :name="$user->name" :initials="$user->initials()" />
        <span class="hidden max-w-36 truncate text-sm font-semibold text-ink md:block">{{ $user->name }}</span>
        <flux:icon.chevron-down variant="micro" class="hidden text-ink-muted sm:block" aria-hidden="true" />
    </button>

    <flux:menu class="min-w-64">
        <div class="flex items-center gap-3 px-2 py-2">
            <flux:avatar circle :name="$user->name" :initials="$user->initials()" />
            <div class="grid min-w-0 flex-1 leading-tight">
                <span class="truncate text-sm font-semibold text-ink">{{ $user->name }}</span>
                <span class="truncate text-sm text-ink-muted">{{ $user->email }}</span>
                <span class="mt-1 text-sm text-ink-soft">{{ $roleLabel }}</span>
            </div>
        </div>

        <flux:menu.separator />

        <flux:menu.item :href="$user->isAdmin() ? route('admin.dashboard') : route('dashboard')" icon="home" wire:navigate>{{ __('Dashboard') }}</flux:menu.item>
        <flux:menu.item :href="route('profile.edit')" icon="user-circle" wire:navigate>{{ __('Profile') }}</flux:menu.item>
        <flux:menu.item :href="route('security.edit')" icon="lock-closed" wire:navigate>{{ __('Security') }}</flux:menu.item>
        <flux:menu.item :href="route('appearance.edit')" icon="swatch" wire:navigate>{{ __('Appearance') }}</flux:menu.item>
        <flux:menu.item :href="route('help')" icon="question-mark-circle" wire:navigate>{{ __('Help centre') }}</flux:menu.item>

        <flux:menu.separator />

        <form method="POST" action="{{ route('logout') }}" class="w-full">
            @csrf
            <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full cursor-pointer" data-test="logout-button">
                {{ __('Log out') }}
            </flux:menu.item>
        </form>
    </flux:menu>
</flux:dropdown>
