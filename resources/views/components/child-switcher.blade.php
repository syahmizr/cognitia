{{--
    Switches the current child for an account linked to one or more children, and is always the
    way to reach "Add a child" / "All children" from inside the app, even with only one child so
    far. Each choice posts to family.switch, which checks the account's membership of that child
    before switching.
--}}
@php
    $user = auth()->user();
    $memberships = $user->isAdmin()
        ? collect()
        : $user->activeMemberships()->with('child')->orderByRaw("CASE WHEN role = 'parent' THEN 0 ELSE 1 END")->orderBy('id')->get();
    $current = $user->activeMembership;
@endphp

@if ($current)
    <flux:dropdown position="bottom" align="end">
        <button type="button" data-test="child-switcher" class="flex min-h-11 items-center gap-2 rounded-full p-0.5 transition-colors hover:bg-surface-sunken sm:pe-3" aria-label="{{ __('Switch child. Current child: :name', ['name' => $current->child->display_name]) }}">
            <x-child-avatar :child="$current->child" size="sm" />
            <span class="hidden max-w-32 truncate text-sm font-semibold text-ink sm:block">{{ $current->child->display_name }}</span>
            <flux:icon.chevron-up-down variant="micro" class="hidden text-ink-muted sm:block" aria-hidden="true" />
        </button>

        <flux:menu class="min-w-64">
            @if ($memberships->count() > 1)
                <p class="px-2 py-1.5 text-sm text-ink-muted">{{ __('Switch child') }}</p>

                @foreach ($memberships as $membership)
                    <form method="POST" action="{{ route('family.switch', $membership->child) }}" class="w-full">
                        @csrf
                        <button type="submit" @if ($membership->child_profile_id === $current->child_profile_id) aria-current="true" @endif
                            class="flex w-full cursor-pointer items-center gap-3 rounded-lg px-2 py-1.5 text-start hover:bg-surface-muted focus-visible:bg-surface-muted focus-visible:outline-none">
                            <x-child-avatar :child="$membership->child" size="sm" />
                            <span class="grid min-w-0 flex-1 leading-tight">
                                <span class="truncate text-sm font-semibold text-ink">{{ $membership->child->display_name }}</span>
                                <span class="truncate text-xs text-ink-muted">{{ $membership->role->label() }}</span>
                            </span>
                            @if ($membership->child_profile_id === $current->child_profile_id)
                                <flux:icon.check variant="micro" class="text-child-ink" aria-hidden="true" />
                            @endif
                        </button>
                    </form>
                @endforeach

                <flux:menu.separator />
            @endif

            <flux:menu.item :href="route('family.index')" icon="squares-2x2" wire:navigate>{{ __('All children') }}</flux:menu.item>
            @if ($user->canJoinChild())
                <flux:menu.item :href="route('child.create')" icon="plus" wire:navigate>{{ __('Add a child') }}</flux:menu.item>
            @endif
        </flux:menu>
    </flux:dropdown>
@endif
