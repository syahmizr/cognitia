{{-- The administrator shell. Parents and observers use layouts/app/header. --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-canvas text-ink">
        <flux:sidebar sticky collapsible class="border-e border-line bg-surface-muted">
            <flux:sidebar.header>
                <x-app-logo :sidebar="true" href="{{ route('admin.dashboard') }}" wire:navigate />
                <flux:sidebar.collapse class="in-data-flux-sidebar-on-desktop:not-in-data-flux-sidebar-collapsed-desktop:-me-2" :tooltip="__('Collapse sidebar')" />
            </flux:sidebar.header>

            <div class="mx-1 flex items-center gap-2 rounded-lg border border-line px-3 py-2 text-sm text-ink-soft in-data-flux-sidebar-collapsed-desktop:hidden">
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

                <flux:sidebar.group :heading="__('Family support content')" class="grid">
                    <flux:sidebar.item icon="map-pin" :href="route('admin.support-directory')" :current="request()->routeIs('admin.support-directory')" wire:navigate>
                        {{ __('Support directory') }}
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="book-open" :href="route('admin.library')" :current="request()->routeIs('admin.library')" wire:navigate>
                        {{ __('Resources and activities') }}
                    </flux:sidebar.item>
                </flux:sidebar.group>
            </flux:sidebar.nav>

            <flux:spacer />

            <flux:sidebar.nav>
                <flux:sidebar.item icon="book-open" :href="route('learn.index')">
                    {{ __('Learning Hub') }}
                </flux:sidebar.item>
                <flux:sidebar.item icon="cog-6-tooth" :href="route('profile.edit')" :current="request()->routeIs('profile.edit', 'security.edit', 'appearance.edit')" wire:navigate>
                    {{ __('Settings') }}
                </flux:sidebar.item>
            </flux:sidebar.nav>
        </flux:sidebar>

        <flux:header sticky class="gap-2 border-b border-line bg-canvas !px-4 sm:!px-6 lg:!px-8">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" :aria-label="__('Open navigation')" />

            <x-app-breadcrumbs :title="$title ?? null" class="flex-1" />

            <div class="flex shrink-0 items-center gap-1">
                <x-language-switch />
                <x-theme-switcher />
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
