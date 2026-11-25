{{--
    One entry of the developmental timeline, as a row: the date, a tinted icon for the kind of record,
    what happened, and who recorded it. Extra attributes (for example an Alpine x-show) land on the row.
    $entry: array{kind: string, date: \Carbon\CarbonInterface, title: string, source: string, detail: string, tone: string, icon: string, url: string|null, role: string|null}
--}}
@props(['entry', 'compact' => false, 'on' => 'surface'])

@php
    $role = \App\Enums\ChildMemberRole::tryFrom((string) $entry['role']);

    $tone = match ($entry['kind']) {
        'screening', 'followup' => $entry['tone'] === 'red' ? 'rose' : 'teal',
        'observation' => 'sand',
        'appointment' => 'sky',
        default => 'paper',
    };

    $kindLabel = match ($entry['kind']) {
        'screening' => __('M-CHAT-R screening'),
        'followup' => __('Follow-Up interview'),
        'observation' => __('Observation'),
        'appointment' => __('Appointment'),
        default => __('Profile'),
    };

    // The timeline service joins its source parts with a middle dot; on screen they read as a sentence.
    $source = str_replace(' · ', ', ', $entry['source']);
    $detail = str_replace(' · ', ', ', (string) $entry['detail']);

    $tag = $entry['url'] ? 'a' : 'div';
@endphp

<li {{ $attributes->merge(['data-kind' => $entry['kind']]) }}>
    <{{ $tag }} @if ($entry['url']) href="{{ $entry['url'] }}" wire:navigate @endif
        @class([
            'group/row flex gap-4 py-4',
            '-mx-2 rounded-lg px-2 transition-colors hover:bg-surface-muted' => $entry['url'],
        ])>
        <x-icon-circle :icon="$entry['icon']" :tone="$tone" class="relative z-10" />

        <div class="min-w-0 flex-1">
            <div class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1">
                <span class="font-semibold text-ink">{{ $entry['title'] }}</span>
                <time datetime="{{ $entry['date']->toDateString() }}" class="shrink-0 text-sm text-ink-muted tabular-nums">{{ $entry['date']->translatedFormat('j M Y') }}</time>
            </div>
            <div class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1.5 text-sm text-ink-muted">
                @if ($entry['kind'] === 'observation')
                    <x-source-badge :role="$role" />
                    <span class="min-w-0">{{ $source }}</span>
                @else
                    <span class="min-w-0"><span class="sr-only">{{ $kindLabel }}. </span>{{ __('Source: :source', ['source' => $source]) }}</span>
                @endif
            </div>
            @if ($detail !== '' && ! $compact)
                <p class="mt-2 max-w-prose text-base leading-relaxed text-ink-soft">{{ $detail }}</p>
            @endif
        </div>

        @if ($entry['url'])
            <flux:icon.chevron-right variant="mini" class="mt-2.5 size-5 shrink-0 text-ink-muted transition-transform group-hover/row:translate-x-0.5" aria-hidden="true" />
        @endif
    </{{ $tag }}>
</li>
