<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-zinc-50 dark:bg-zinc-900">
        <flux:sidebar sticky collapsible="mobile" class="border-e border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-950">
            <flux:sidebar.header>
                <x-app-logo :sidebar="true" href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" wire:navigate />
                <flux:sidebar.collapse class="lg:hidden" />
            </flux:sidebar.header>

            @if (auth()->user()->isAdmin())
                <flux:sidebar.nav>
                    <flux:sidebar.group :heading="__('Administration')" class="grid">
                        <flux:sidebar.item icon="chart-bar-square" :href="route('admin.dashboard')" :current="request()->routeIs('admin.dashboard')" wire:navigate>
                            {{ __('Overview') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="users" :href="route('admin.users.index')" :current="request()->routeIs('admin.users.*')" wire:navigate>
                            {{ __('Users') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="shield-check" :href="route('admin.audit-log')" :current="request()->routeIs('admin.audit-log')" wire:navigate>
                            {{ __('Audit log') }}
                        </flux:sidebar.item>
                    </flux:sidebar.group>

                    <flux:sidebar.group :heading="__('Knowledge base')" class="grid">
                        <flux:sidebar.item icon="clipboard-document-list" :href="route('admin.instruments.index')" :current="request()->routeIs('admin.instruments.*')" wire:navigate>
                            {{ __('Instruments') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="scale" :href="route('admin.rule-sets.index')" :current="request()->routeIs('admin.rule-sets.*')" wire:navigate>
                            {{ __('Rule sets') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="chat-bubble-bottom-center-text" :href="route('admin.observation-prompts')" :current="request()->routeIs('admin.observation-prompts')" wire:navigate>
                            {{ __('Observation prompts') }}
                        </flux:sidebar.item>
                    </flux:sidebar.group>
                </flux:sidebar.nav>
            @else
                @php($navMembership = auth()->user()->activeMembership?->loadMissing('child'))

                @if ($navMembership)
                    <div class="mx-1 mb-2 flex items-center gap-3 rounded-lg border border-zinc-200 bg-zinc-50 px-3 py-2.5 dark:border-zinc-700 dark:bg-zinc-900">
                        <flux:avatar size="sm" :name="$navMembership->child->display_name" color="teal" />
                        <div class="min-w-0 leading-tight">
                            <div class="truncate text-sm font-medium text-zinc-900 dark:text-white">{{ $navMembership->child->display_name }}</div>
                            <div class="truncate text-xs text-zinc-500">{{ __('You are the :role', ['role' => mb_strtolower($navMembership->role->label())]) }}</div>
                        </div>
                    </div>
                @endif

                <flux:sidebar.nav>
                    <flux:sidebar.group :heading="__('Overview')" class="grid">
                        <flux:sidebar.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>
                            {{ __('Dashboard') }}
                        </flux:sidebar.item>

                        @if ($navMembership)
                            <flux:sidebar.item icon="document-text" :href="route('observations.index')" :current="request()->routeIs('observations.*')" wire:navigate>
                                {{ $navMembership->isParent() ? __('Observations') : __('My observations') }}
                            </flux:sidebar.item>
                        @endif
                    </flux:sidebar.group>

                    @if ($navMembership?->isParent())
                        <flux:sidebar.group :heading="__('Screening')" class="grid">
                            <flux:sidebar.item icon="clipboard-document-check" :href="route('screening.create')" :current="request()->routeIs('screening.*')" wire:navigate>
                                {{ __('M-CHAT-R screening') }}
                            </flux:sidebar.item>
                            <flux:sidebar.item icon="chart-bar" :href="route('assessments.index')" :current="request()->routeIs('assessments.*')" wire:navigate>
                                {{ __('Results') }}
                            </flux:sidebar.item>
                            <flux:sidebar.item icon="calendar-days" :href="route('appointments.index')" :current="request()->routeIs('appointments.*')" wire:navigate>
                                {{ __('Appointments & follow-up') }}
                            </flux:sidebar.item>
                        </flux:sidebar.group>

                        <flux:sidebar.group :heading="__('Records')" class="grid">
                            <flux:sidebar.item icon="clock" :href="route('child.history')" :current="request()->routeIs('child.history')" wire:navigate>
                                {{ __('Developmental history') }}
                            </flux:sidebar.item>
                            <flux:sidebar.item icon="scale" :href="route('observations.compare')" :current="request()->routeIs('observations.compare')" wire:navigate>
                                {{ __('Compare observations') }}
                            </flux:sidebar.item>
                            <flux:sidebar.item icon="document-arrow-down" :href="route('child.report')" :current="request()->routeIs('child.report')" wire:navigate>
                                {{ __('Report (PDF)') }}
                            </flux:sidebar.item>
                        </flux:sidebar.group>

                        <flux:sidebar.group :heading="__('My child')" class="grid">
                            <flux:sidebar.item icon="user" :href="route('child.edit')" :current="request()->routeIs('child.edit')" wire:navigate>
                                {{ __('Child profile') }}
                            </flux:sidebar.item>
                            <flux:sidebar.item icon="user-group" :href="route('child.members')" :current="request()->routeIs('child.members')" wire:navigate>
                                {{ __('Observers & invitations') }}
                            </flux:sidebar.item>
                        </flux:sidebar.group>
                    @endif
                </flux:sidebar.nav>
            @endif

            <flux:spacer />

            <flux:sidebar.nav>
                <flux:sidebar.item icon="information-circle" :href="route('about-screening')">
                    {{ __('About the screening') }}
                </flux:sidebar.item>
                <flux:sidebar.item icon="cog-6-tooth" :href="route('profile.edit')" :current="request()->routeIs('profile.edit', 'security.edit', 'appearance.edit')" wire:navigate>
                    {{ __('Settings') }}
                </flux:sidebar.item>
            </flux:sidebar.nav>

            <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" />
        </flux:sidebar>

        <!-- Mobile User Menu -->
        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <flux:avatar
                                    :name="auth()->user()->name"
                                    :initials="auth()->user()->initials()"
                                />

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <flux:heading class="truncate">{{ auth()->user()->name }}</flux:heading>
                                    <flux:text class="truncate">{{ auth()->user()->email }}</flux:text>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>
                            {{ __('Settings') }}
                        </flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item
                            as="button"
                            type="submit"
                            icon="arrow-right-start-on-rectangle"
                            class="w-full cursor-pointer"
                            data-test="logout-button"
                        >
                            {{ __('Log out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
