{{--
    The parent and observer shell: a top bar with at most four sections, section tabs under it,
    and a bottom bar on phones. Administrators keep the sidebar shell (layouts/app/sidebar).
--}}
@php
    $user = auth()->user();
    $membership = $user->activeMembership?->loadMissing('child');

    /** @var array<int, array{label: string, icon: string, url: string, active: bool, tabs: array<int, array{label: string, icon: string, url: string, active: bool}>}> $sections */
    $sections = [];

    if ($membership?->isParent()) {
        $sections = [
            ['label' => __('Home'), 'icon' => 'home', 'url' => route('dashboard'), 'active' => request()->routeIs('dashboard'), 'tabs' => []],
            ['label' => __('Screening'), 'icon' => 'clipboard-document-check', 'url' => route('screening.create'), 'active' => request()->routeIs('screening.*', 'assessments.*'), 'tabs' => [
                ['label' => __('M-CHAT-R screening'), 'icon' => 'clipboard-document-check', 'url' => route('screening.create'), 'active' => request()->routeIs('screening.*')],
                ['label' => __('Results'), 'icon' => 'chart-bar', 'url' => route('assessments.index'), 'active' => request()->routeIs('assessments.*')],
            ]],
            ['label' => __('Observations'), 'icon' => 'document-text', 'url' => route('observations.index'), 'active' => request()->routeIs('observations.*'), 'tabs' => [
                ['label' => __('All observations'), 'icon' => 'document-text', 'url' => route('observations.index'), 'active' => request()->routeIs('observations.index', 'observations.create', 'observations.show')],
                ['label' => __('Compare observers'), 'icon' => 'arrows-right-left', 'url' => route('observations.compare'), 'active' => request()->routeIs('observations.compare')],
            ]],
            ['label' => __('My child'), 'icon' => 'user', 'url' => route('child.show'), 'active' => request()->routeIs('child.show', 'child.edit', 'child.history', 'child.members', 'child.report', 'appointments.*'), 'tabs' => [
                ['label' => __('Overview'), 'icon' => 'user', 'url' => route('child.show'), 'active' => request()->routeIs('child.show', 'child.edit')],
                ['label' => __('Timeline'), 'icon' => 'clock', 'url' => route('child.history'), 'active' => request()->routeIs('child.history')],
                ['label' => __('Appointments'), 'icon' => 'calendar-days', 'url' => route('appointments.index'), 'active' => request()->routeIs('appointments.*')],
                ['label' => __('Observers & access'), 'icon' => 'user-group', 'url' => route('child.members'), 'active' => request()->routeIs('child.members')],
                ['label' => __('Report'), 'icon' => 'document-arrow-down', 'url' => route('child.report'), 'active' => request()->routeIs('child.report')],
            ]],
        ];
    } elseif ($membership) {
        $sections = [
            ['label' => __('Home'), 'icon' => 'home', 'url' => route('dashboard'), 'active' => request()->routeIs('dashboard'), 'tabs' => []],
            ['label' => __('My observations'), 'icon' => 'document-text', 'url' => route('observations.index'), 'active' => request()->routeIs('observations.*'), 'tabs' => []],
        ];
    }

    $current = collect($sections)->firstWhere('active', true);
    $tabs = $current['tabs'] ?? [];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-canvas text-ink">
        <a href="#main" class="sr-only z-50 rounded-lg bg-ink px-4 py-2 font-semibold text-canvas focus:not-sr-only focus:fixed focus:start-4 focus:top-4">{{ __('Skip to content') }}</a>

        <header data-app-chrome class="sticky top-0 z-30 border-b border-line bg-canvas">
            <div class="mx-auto flex h-16 w-full max-w-6xl items-center gap-8 px-4 sm:px-6 lg:px-8">
                <x-app-logo href="{{ route('dashboard') }}" wire:navigate :aria-label="__('Cognitia home')" />

                @if (count($sections) > 1)
                    <nav aria-label="{{ __('Main') }}" class="hidden h-full items-stretch gap-1 lg:flex">
                        @foreach ($sections as $section)
                            <a href="{{ $section['url'] }}" wire:navigate @if ($section['active']) aria-current="page" @endif
                                @class([
                                    'relative flex items-center gap-2 px-3 text-[0.9375rem] font-semibold whitespace-nowrap transition-colors',
                                    'text-ink' => $section['active'],
                                    'text-ink-muted hover:text-ink' => ! $section['active'],
                                ])>
                                <flux:icon :name="$section['icon']" :variant="$section['active'] ? 'solid' : 'outline'" class="size-5" aria-hidden="true" />
                                {{ $section['label'] }}
                                @if ($section['active'])
                                    <span class="absolute inset-x-3 -bottom-px h-0.5 bg-signal" aria-hidden="true"></span>
                                @endif
                            </a>
                        @endforeach
                    </nav>
                @endif

                <div class="ms-auto flex items-center gap-1">
                    <livewire:notification-centre />
                    <x-theme-switcher />
                    <x-user-menu />
                </div>
            </div>

            @if ($tabs !== [])
                <div class="border-t border-line">
                    <nav aria-label="{{ $current['label'] }}" class="mx-auto flex w-full max-w-6xl gap-6 overflow-x-auto px-4 [scrollbar-width:none] sm:px-6 lg:px-8">
                        @foreach ($tabs as $tab)
                            <a href="{{ $tab['url'] }}" wire:navigate @if ($tab['active']) aria-current="page" @endif
                                @class([
                                    'relative flex h-12 shrink-0 items-center gap-1.5 text-sm font-semibold whitespace-nowrap transition-colors',
                                    'text-ink' => $tab['active'],
                                    'text-ink-muted hover:text-ink' => ! $tab['active'],
                                ])>
                                <flux:icon :name="$tab['icon']" variant="micro" class="size-4" aria-hidden="true" />
                                {{ $tab['label'] }}
                                @if ($tab['active'])
                                    <span class="absolute inset-x-0 -bottom-px h-0.5 bg-ink" aria-hidden="true"></span>
                                @endif
                            </a>
                        @endforeach
                    </nav>
                </div>
            @endif
        </header>

        <main id="main" class="mx-auto w-full max-w-6xl px-4 pt-8 pb-16 sm:px-6 sm:pt-10 lg:px-8">
            {{ $slot }}
        </main>

        <footer data-app-chrome @class(['mx-auto w-full max-w-6xl px-4 sm:px-6 lg:px-8', 'pb-28 lg:pb-12' => count($sections) > 1, 'pb-12' => count($sections) <= 1])>
            <div class="flex flex-wrap items-baseline justify-between gap-x-8 gap-y-3 border-t border-line pt-6 text-sm text-ink-muted">
                <p class="max-w-xl">{{ __('Screening support only. Cognitia does not diagnose. Talk to a professional about any concern.') }}</p>
                <a href="{{ route('about-screening') }}" class="font-semibold text-ink underline underline-offset-4">{{ __('About the screening') }}</a>
            </div>
        </footer>

        @if (count($sections) > 1)
            <nav data-app-chrome aria-label="{{ __('Main') }}" class="fixed inset-x-0 bottom-0 z-30 border-t border-line bg-canvas pb-[env(safe-area-inset-bottom)] lg:hidden">
                <div @class(['mx-auto grid max-w-lg', 'grid-cols-4' => count($sections) === 4, 'grid-cols-2' => count($sections) !== 4])>
                    @foreach ($sections as $section)
                        <a href="{{ $section['url'] }}" wire:navigate @if ($section['active']) aria-current="page" @endif
                            @class([
                                'relative flex min-h-16 flex-col items-center justify-center gap-1 px-1 text-xs font-semibold transition-colors',
                                'text-ink' => $section['active'],
                                'text-ink-muted hover:text-ink' => ! $section['active'],
                            ])>
                            @if ($section['active'])
                                <span class="absolute inset-x-6 top-0 h-0.5 bg-signal" aria-hidden="true"></span>
                            @endif
                            <flux:icon :name="$section['icon']" :variant="$section['active'] ? 'solid' : 'outline'" class="size-6" />
                            <span class="truncate">{{ $section['label'] }}</span>
                        </a>
                    @endforeach
                </div>
            </nav>
        @endif

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
