{{--
    The parent and observer shell: a top bar with at most four sections, section tabs under it,
    and a bottom bar on phones. Administrators keep the sidebar shell (layouts/app/sidebar).
--}}
@php
    $user = auth()->user();
    $membership = $user->activeMembership?->loadMissing('child');
    // The child switcher sits in the bar whenever there is a current child, so phones show only
    // the logo mark then (not the wordmark) so everything still fits.
    $hasActiveChild = ! $user->isAdmin() && $membership !== null;

    /** @var array<int, array{label: string, icon: string, tone: string, url: string, active: bool, tabs: array<int, array{label: string, icon: string, tone: string, url: string, active: bool}>}> $sections */
    $sections = [];

    if ($membership?->isParent()) {
        $sections = [
            ['label' => __('Home'), 'icon' => 'home', 'tone' => 'home', 'url' => route('dashboard'), 'active' => request()->routeIs('dashboard', 'family.*'), 'tabs' => []],
            ['label' => __('Screening'), 'tone' => 'screen', 'icon' => 'clipboard-document-check', 'url' => route('screening.create'), 'active' => request()->routeIs('screening.*', 'assessments.*', 'support.*'), 'tabs' => [
                ['label' => __('Start a screening'), 'icon' => 'clipboard-document-check', 'url' => route('screening.create'), 'active' => request()->routeIs('screening.*')],
                ['label' => __('Results'), 'icon' => 'chart-bar', 'url' => route('assessments.index'), 'active' => request()->routeIs('assessments.*')],
                ['label' => __('Find support'), 'icon' => 'map-pin', 'url' => route('support.index'), 'active' => request()->routeIs('support.*')],
            ]],
            ['label' => __('Observations'), 'tone' => 'obs', 'icon' => 'document-text', 'url' => route('observations.index'), 'active' => request()->routeIs('observations.*'), 'tabs' => [
                ['label' => __('All observations'), 'icon' => 'document-text', 'url' => route('observations.index'), 'active' => request()->routeIs('observations.index', 'observations.create', 'observations.show')],
                ['label' => __('Compare observers'), 'icon' => 'arrows-right-left', 'url' => route('observations.compare'), 'active' => request()->routeIs('observations.compare')],
            ]],
            ['label' => __('My child'), 'tone' => 'child', 'icon' => 'user', 'url' => route('child.show'), 'active' => request()->routeIs('child.show', 'child.edit', 'child.history', 'child.members', 'child.report', 'child.prepare', 'appointments.*'), 'tabs' => [
                ['label' => __('Overview'), 'icon' => 'user', 'url' => route('child.show'), 'active' => request()->routeIs('child.show', 'child.edit')],
                ['label' => __('Journey'), 'icon' => 'map', 'url' => route('child.history'), 'active' => request()->routeIs('child.history')],
                ['label' => __('Appointments'), 'icon' => 'calendar-days', 'url' => route('appointments.index'), 'active' => request()->routeIs('appointments.*', 'child.prepare')],
                ['label' => __('Observers & access'), 'icon' => 'user-group', 'url' => route('child.members'), 'active' => request()->routeIs('child.members')],
                ['label' => __('Report'), 'icon' => 'document-arrow-down', 'url' => route('child.report'), 'active' => request()->routeIs('child.report')],
            ]],
        ];
    } elseif ($membership) {
        $sections = [
            ['label' => __('Home'), 'icon' => 'home', 'tone' => 'home', 'url' => route('dashboard'), 'active' => request()->routeIs('dashboard', 'family.*'), 'tabs' => []],
            ['label' => __('My observations'), 'tone' => 'obs', 'icon' => 'document-text', 'url' => route('observations.index'), 'active' => request()->routeIs('observations.*'), 'tabs' => []],
        ];
    }

    $current = collect($sections)->firstWhere('active', true);

    // Each section's colour: a soft fill for the current item, and the matching underline for its tabs.
    $fill = fn (string $tone): string => match ($tone) {
        'screen' => 'bg-screen-soft text-screen-ink',
        'obs' => 'bg-obs-soft text-obs-ink',
        'child' => 'bg-child-soft text-child-ink',
        default => 'bg-home-soft text-home-ink',
    };
    $rule = match ($current['tone'] ?? 'home') {
        'screen' => 'bg-screen',
        'obs' => 'bg-obs',
        'child' => 'bg-child',
        default => 'bg-primary',
    };
    $tabs = $current['tabs'] ?? [];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="isolate min-h-screen bg-canvas text-ink">
        <x-ambient />
        <x-celebration />
        <a href="#main" class="sr-only z-50 rounded-full bg-primary px-5 py-2.5 font-medium text-on-primary focus:not-sr-only focus:fixed focus:start-4 focus:top-4">{{ __('Skip to content') }}</a>

        <header data-app-chrome class="sticky top-0 z-30 border-b border-line bg-canvas/90 backdrop-blur-md">
            <div class="mx-auto flex h-[4.5rem] w-full max-w-6xl items-center gap-3 px-4 sm:gap-6 sm:px-6 lg:px-8">
                <x-app-logo href="{{ route('dashboard') }}" wire:navigate :aria-label="__('Cognitia home')" @class(['max-sm:[&>div:last-child]:hidden' => $hasActiveChild]) />

                @if (count($sections) > 1)
                    <nav data-tour="nav" aria-label="{{ __('Main') }}" class="hidden items-center gap-1 lg:flex">
                        @foreach ($sections as $section)
                            <a href="{{ $section['url'] }}" wire:navigate @if ($section['active']) aria-current="page" @endif
                                @class([
                                    'flex min-h-11 items-center gap-2 rounded-full px-4 text-[0.9375rem] font-medium whitespace-nowrap transition-colors',
                                    $fill($section['tone']) => $section['active'],
                                    'text-ink-soft hover:bg-surface-muted hover:text-ink' => ! $section['active'],
                                ])>
                                <flux:icon :name="$section['icon']" :variant="$section['active'] ? 'solid' : 'outline'" class="size-5" aria-hidden="true" />
                                {{ $section['label'] }}
                            </a>
                        @endforeach
                    </nav>
                @endif

                <div class="ms-auto flex items-center gap-1">
                    <x-child-switcher />
                    <livewire:notification-centre />
                    <x-language-switch data-tour="language" />
                    {{-- On phones the theme choice stays under Settings, Appearance, so the bar fits. --}}
                    <div class="max-sm:hidden"><x-theme-switcher /></div>
                    <x-user-menu />
                </div>
            </div>

            @if ($tabs !== [])
                <div class="border-t border-line">
                    <nav aria-label="{{ $current['label'] }}" class="mx-auto flex w-full max-w-6xl gap-6 overflow-x-auto px-4 [scrollbar-width:none] sm:px-6 lg:px-8">
                        @foreach ($tabs as $tab)
                            <a href="{{ $tab['url'] }}" wire:navigate @if ($tab['active']) aria-current="page" @endif
                                @class([
                                    'relative flex h-12 shrink-0 items-center gap-1.5 text-[0.9375rem] font-medium whitespace-nowrap transition-colors',
                                    'text-ink' => $tab['active'],
                                    'text-ink-muted hover:text-ink' => ! $tab['active'],
                                ])>
                                <flux:icon :name="$tab['icon']" variant="micro" class="size-4" aria-hidden="true" />
                                {{ $tab['label'] }}
                                @if ($tab['active'])
                                    <span class="absolute inset-x-0 -bottom-px h-[3px] rounded-full {{ $rule }}" aria-hidden="true"></span>
                                @endif
                            </a>
                        @endforeach
                    </nav>
                </div>
            @endif
        </header>

        <div data-app-chrome x-data="connection" x-show="! online" x-cloak role="status" class="bg-watch-soft px-4 py-2 text-center text-sm text-ink">
            {{ __('You are offline. Your child\'s records need a connection; saved Learning Hub pages still open.') }}
        </div>

        <main id="main" wire:transition.navigate class="mx-auto w-full max-w-6xl px-4 pt-8 pb-16 sm:px-6 sm:pt-10 lg:px-8">
            {{ $slot }}
        </main>

        <footer data-app-chrome @class(['mx-auto w-full max-w-6xl px-4 sm:px-6 lg:px-8', 'pb-28 lg:pb-12' => count($sections) > 1, 'pb-12' => count($sections) <= 1])>
            <div class="relative overflow-hidden rounded-[2rem] bg-surface-muted px-6 py-6 sm:px-8">
                <div class="pointer-events-none absolute -right-6 -bottom-6 flex items-end gap-1 opacity-90" aria-hidden="true">
                    <x-illustration name="sprout" class="c-bob size-16" />
                    <x-illustration name="balloon" class="c-bob hidden size-20 sm:block [animation-delay:-3s]" style="--c-rot: 8deg" />
                </div>
                <div class="relative flex flex-wrap items-center justify-between gap-x-8 gap-y-4 sm:pe-40">
                    <div class="flex items-center gap-3">
                        <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-primary text-on-primary"><x-app-logo-icon class="size-6" /></span>
                        <p class="max-w-xl text-[0.9375rem] text-ink-soft">{{ __('Screening support only. Cognitia does not diagnose. Talk to a professional about any concern.') }}</p>
                    </div>
                    <nav aria-label="{{ __('Footer') }}" class="flex flex-wrap gap-x-5 gap-y-1">
                        <a href="{{ route('learn.index') }}" class="inline-flex min-h-11 items-center font-semibold text-ink underline underline-offset-4 hover:decoration-transparent">{{ __('Learning Hub') }}</a>
                        <a href="{{ route('help') }}" class="inline-flex min-h-11 items-center font-semibold text-ink underline underline-offset-4 hover:decoration-transparent">{{ __('Help centre') }}</a>
                    </nav>
                </div>
                <x-illustration-credit class="relative mt-3 text-ink-muted sm:pe-40" />
            </div>
        </footer>

        @if (count($sections) > 1)
            <nav data-app-chrome data-tour="nav" aria-label="{{ __('Main') }}" class="fixed inset-x-0 bottom-0 z-30 border-t border-line bg-surface pb-[env(safe-area-inset-bottom)] lg:hidden">
                <div @class(['mx-auto grid max-w-lg gap-1 px-2 pt-1.5 pb-2', 'grid-cols-4' => count($sections) === 4, 'grid-cols-2' => count($sections) !== 4])>
                    @foreach ($sections as $section)
                        <a href="{{ $section['url'] }}" wire:navigate @if ($section['active']) aria-current="page" @endif
                            @class([
                                'flex min-h-14 flex-col items-center justify-center gap-0.5 rounded-2xl px-1 text-xs font-medium transition-colors',
                                $fill($section['tone']) => $section['active'],
                                'text-ink-muted hover:text-ink' => ! $section['active'],
                            ])>
                            <flux:icon :name="$section['icon']" :variant="$section['active'] ? 'solid' : 'outline'" class="size-6" aria-hidden="true" />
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
