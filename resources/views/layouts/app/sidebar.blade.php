<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-canvas text-ink">
        @php
            $user = auth()->user();
            $navMembership = $user->isAdmin() ? null : $user->activeMembership?->loadMissing('child');
        @endphp

        <flux:sidebar sticky collapsible class="border-e border-line bg-surface">
            <flux:sidebar.header>
                <x-app-logo :sidebar="true" href="{{ $user->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" wire:navigate />
                <flux:sidebar.collapse class="in-data-flux-sidebar-on-desktop:not-in-data-flux-sidebar-collapsed-desktop:-me-2" :tooltip="__('Collapse sidebar')" />
            </flux:sidebar.header>

            @if ($user->isAdmin())
                <div class="mx-1 flex items-center gap-2 rounded-lg bg-pending-soft px-3 py-2 text-xs font-medium text-pending-ink in-data-flux-sidebar-collapsed-desktop:hidden">
                    <flux:icon.shield-check variant="micro" />{{ __('Administrator workspace') }}
                </div>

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
                @if ($navMembership)
                    @php($navChildUrl = $navMembership->isParent() ? route('child.show') : route('dashboard'))
                    <a href="{{ $navChildUrl }}" wire:navigate
                        class="group mx-1 flex items-center gap-3 rounded-xl border border-line bg-surface-muted px-3 py-2.5 transition hover:border-line-strong in-data-flux-sidebar-collapsed-desktop:hidden">
                        <flux:avatar size="sm" circle :name="$navMembership->child->display_name" color="teal" />
                        <div class="min-w-0 flex-1 leading-tight">
                            <div class="truncate text-sm font-semibold text-ink">{{ $navMembership->child->display_name }}</div>
                            <div class="truncate text-xs text-ink-muted">{{ __(':age months · :role', ['age' => $navMembership->child->ageInMonths(), 'role' => $navMembership->role->label()]) }}</div>
                        </div>
                        <flux:icon.chevron-right variant="micro" class="text-ink-muted transition group-hover:translate-x-0.5" />
                    </a>
                @endif

                <flux:sidebar.nav>
                    <flux:sidebar.group :heading="__('Overview')" class="grid">
                        <flux:sidebar.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>
                            {{ __('Dashboard') }}
                        </flux:sidebar.item>

                        @if ($navMembership)
                            <flux:sidebar.item icon="document-text" :href="route('observations.index')" :current="request()->routeIs('observations.index', 'observations.create', 'observations.show')" wire:navigate>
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
                                {{ __('Appointments') }}
                            </flux:sidebar.item>
                        </flux:sidebar.group>

                        <flux:sidebar.group :heading="__('Insights')" class="grid">
                            <flux:sidebar.item icon="clock" :href="route('child.history')" :current="request()->routeIs('child.history')" wire:navigate>
                                {{ __('Timeline') }}
                            </flux:sidebar.item>
                            <flux:sidebar.item icon="arrows-right-left" :href="route('observations.compare')" :current="request()->routeIs('observations.compare')" wire:navigate>
                                {{ __('Compare observers') }}
                            </flux:sidebar.item>
                            <flux:sidebar.item icon="document-arrow-down" :href="route('child.report')" :current="request()->routeIs('child.report')" wire:navigate>
                                {{ __('Report (PDF)') }}
                            </flux:sidebar.item>
                        </flux:sidebar.group>

                        <flux:sidebar.group :heading="__('My child')" class="grid">
                            <flux:sidebar.item icon="user" :href="route('child.show')" :current="request()->routeIs('child.show', 'child.edit')" wire:navigate>
                                {{ __('Child profile') }}
                            </flux:sidebar.item>
                            <flux:sidebar.item icon="user-group" :href="route('child.members')" :current="request()->routeIs('child.members')" wire:navigate>
                                {{ __('Observers & access') }}
                            </flux:sidebar.item>
                        </flux:sidebar.group>
                    @endif
                </flux:sidebar.nav>
            @endif

            <flux:spacer />

            <flux:sidebar.nav>
                <flux:sidebar.item icon="book-open" :href="route('about-screening')">
                    {{ __('About the screening') }}
                </flux:sidebar.item>
                <flux:sidebar.item icon="cog-6-tooth" :href="route('profile.edit')" :current="request()->routeIs('profile.edit', 'security.edit', 'appearance.edit')" wire:navigate>
                    {{ __('Settings') }}
                </flux:sidebar.item>
            </flux:sidebar.nav>

            <div class="mx-1 rounded-xl bg-sage-100/70 p-3 text-xs leading-relaxed text-sage-800 in-data-flux-sidebar-collapsed-desktop:hidden dark:bg-sage-950/60 dark:text-sage-200">
                <div class="flex items-center gap-1.5 font-semibold"><flux:icon.shield-check variant="micro" />{{ __('Screening support only') }}</div>
                <p class="mt-1 text-sage-700 dark:text-sage-300">{{ __('Cognitia does not diagnose. Talk to a professional about any concern.') }}</p>
            </div>
        </flux:sidebar>

        <flux:header sticky class="gap-2 border-b border-line bg-canvas/85 !px-4 backdrop-blur-md sm:!px-6 lg:!px-8">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" :aria-label="__('Open navigation')" />

            <x-app-breadcrumbs :title="$title ?? null" class="flex-1" />

            <div class="flex shrink-0 items-center gap-1">
                @unless ($user->isAdmin())
                    <livewire:notification-centre />
                @endunless
                <x-theme-switcher />
                <div class="ms-1 h-6 w-px bg-line" aria-hidden="true"></div>
                <x-user-menu />
            </div>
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
