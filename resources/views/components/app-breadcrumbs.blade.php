@props(['title' => null])

@php
    $isAdmin = auth()->user()->isAdmin();
    $home = $isAdmin ? route('admin.dashboard') : route('dashboard');

    // Section shown between "Home" and the page title, by route name. First match wins.
    $sections = [
        'child.create' => null,
        'child.*' => [__('My child'), 'child.show'],
        'observations.*' => [__('Observations'), 'observations.index'],
        'screening.*' => [__('Screening'), 'screening.create'],
        'assessments.*' => [__('Results'), 'assessments.index'],
        'appointments.*' => [__('Appointments'), 'appointments.index'],
        'admin.users.*' => [__('Administration'), 'admin.dashboard'],
        'admin.audit-log' => [__('Administration'), 'admin.dashboard'],
        'admin.instruments.*' => [__('Instruments'), 'admin.instruments.index'],
        'admin.rule-sets.*' => [__('Rule sets'), 'admin.rule-sets.index'],
        'admin.observation-prompts' => [__('Knowledge base'), 'admin.instruments.index'],
        'profile.edit' => [__('Settings'), 'profile.edit'],
        'security.edit' => [__('Settings'), 'profile.edit'],
        'appearance.edit' => [__('Settings'), 'profile.edit'],
    ];

    $section = null;

    foreach ($sections as $pattern => $candidate) {
        if (request()->routeIs($pattern)) {
            $section = $candidate;
            break;
        }
    }

    $isHome = request()->routeIs('dashboard', 'admin.dashboard');
    $current = filled($title) ? $title : null;
@endphp

<nav aria-label="{{ __('Breadcrumb') }}" {{ $attributes->class('min-w-0') }}>
    <ol class="flex min-w-0 items-center gap-1.5 text-sm">
        <li @class(['shrink-0', 'hidden sm:block' => ! $isHome])>
            <a href="{{ $home }}" wire:navigate class="flex items-center gap-1.5 rounded-md text-ink-muted transition hover:text-ink">
                <flux:icon.home variant="mini" class="size-4" />
                <span class="{{ $isHome ? '' : 'sr-only' }}">{{ $isAdmin ? __('Administration') : __('Home') }}</span>
            </a>
        </li>

        @if ($section && ! $isHome && $section[0] !== $current)
            <li class="hidden shrink-0 items-center gap-1.5 sm:flex" aria-hidden="false">
                <flux:icon.chevron-right variant="micro" class="text-ink-muted/60" />
                @if (Route::has($section[1]))
                    <a href="{{ route($section[1]) }}" wire:navigate class="text-ink-muted transition hover:text-ink">{{ $section[0] }}</a>
                @else
                    <span class="text-ink-muted">{{ $section[0] }}</span>
                @endif
            </li>
        @endif

        @if ($current && ! $isHome)
            <li class="flex min-w-0 items-center gap-1.5">
                <flux:icon.chevron-right variant="micro" class="hidden text-ink-muted/60 sm:block" />
                <span class="truncate font-medium text-ink" aria-current="page">{{ $current }}</span>
            </li>
        @endif
    </ol>
</nav>
