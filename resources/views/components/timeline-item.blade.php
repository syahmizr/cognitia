{{--
    One entry of the developmental timeline. Observations are marked with the observer's role colour,
    icon and name; screenings, Follow-Up results and appointments with their own source line.
    $entry: array{kind: string, date: \Carbon\CarbonInterface, title: string, source: string, detail: string, tone: string, icon: string, url: string|null, role: string|null}
--}}
@props(['entry', 'compact' => false, 'on' => 'surface'])

@php
    $role = \App\Enums\ChildMemberRole::tryFrom((string) $entry['role']);

    $dot = match ($entry['kind']) {
        'observation' => match ($role) {
            \App\Enums\ChildMemberRole::Educator => 'bg-lavender-100 text-lavender-700 dark:bg-lavender-400/15 dark:text-lavender-200',
            \App\Enums\ChildMemberRole::Caregiver => 'bg-peach-100 text-peach-700 dark:bg-peach-400/15 dark:text-peach-200',
            \App\Enums\ChildMemberRole::Parent => 'bg-teal-100 text-teal-700 dark:bg-teal-400/15 dark:text-teal-200',
            default => 'bg-sage-100 text-sage-700 dark:bg-sage-400/15 dark:text-sage-200',
        },
        'screening', 'followup' => match ($entry['tone']) {
            'red' => 'bg-danger-soft text-danger-ink',
            'amber' => 'bg-warning-soft text-warning-ink',
            'green' => 'bg-success-soft text-success-ink',
            default => 'bg-info-soft text-info-ink',
        },
        'appointment' => 'bg-info-soft text-info-ink',
        default => 'bg-surface-sunken text-ink-muted',
    };

    $kindLabel = match ($entry['kind']) {
        'screening' => __('M-CHAT-R screening'),
        'followup' => __('Follow-Up interview'),
        'observation' => __('Observation'),
        'appointment' => __('Appointment'),
        default => __('Profile'),
    };

    $tag = $entry['url'] ? 'a' : 'div';
@endphp

<li class="group/item relative flex gap-4 {{ $compact ? 'pb-5' : 'pb-6' }} last:pb-0">
    <span class="absolute start-[1.0625rem] top-10 bottom-1 w-px bg-line group-last/item:hidden" aria-hidden="true"></span>

    <span class="relative z-10 flex size-9 shrink-0 items-center justify-center rounded-full ring-4 {{ $on === 'canvas' ? 'ring-canvas' : 'ring-surface' }} {{ $dot }}">
        <flux:icon :name="$entry['icon']" variant="mini" class="size-4" />
    </span>

    <{{ $tag }} @if ($entry['url']) href="{{ $entry['url'] }}" wire:navigate @endif
        @class([
            'block min-w-0 flex-1',
            'rounded-xl border border-line bg-surface p-4 shadow-xs' => ! $compact,
            'transition hover:-translate-y-px hover:border-line-strong hover:shadow-md' => ! $compact && $entry['url'],
            'group/link -mt-0.5 rounded-lg' => $compact,
        ])>
        <div class="flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-ink-muted">
            <span class="font-semibold uppercase tracking-wide">{{ $kindLabel }}</span>
            <span aria-hidden="true">·</span>
            <time datetime="{{ $entry['date']->toDateString() }}">{{ $entry['date']->format('j M Y') }}</time>
        </div>

        <div @class(['mt-1 font-medium text-ink', 'text-sm group-hover/link:text-accent-content' => $compact])>{{ $entry['title'] }}</div>

        @if ($entry['kind'] === 'observation')
            <div class="mt-1.5 flex flex-wrap items-center gap-2">
                <x-source-badge :role="$role" />
                <span class="truncate text-xs text-ink-muted">{{ $entry['source'] }}</span>
            </div>
        @else
            <div class="mt-1 text-xs text-ink-muted">{{ __('Source: :source', ['source' => $entry['source']]) }}</div>
        @endif

        @if ($entry['detail'] && ! $compact)
            <p class="mt-2 text-sm leading-relaxed text-ink-soft">{{ $entry['detail'] }}</p>
        @endif
    </{{ $tag }}>
</li>
