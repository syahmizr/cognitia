{{--
    The steps of a child's screening path as a row of clickable cards with a progress bar above.
    $steps: array<int, array{label: string, detail: string, icon: string, state: 'done'|'current'|'attention'|'upcoming', url: string|null}>
--}}
@props(['steps', 'heading' => null])

@php
    $done = collect($steps)->where('state', 'done')->count();
    $total = count($steps);
@endphp

<section {{ $attributes }} aria-labelledby="journey-heading">
    <div class="flex flex-wrap items-end justify-between gap-x-6 gap-y-2">
        <h2 id="journey-heading" class="flex items-center gap-3 font-display text-xl font-bold text-ink">
            <x-icon-circle icon="map" tone="teal" size="sm" />
            {{ $heading ?? __('Screening journey') }}
        </h2>
        <p class="text-sm font-semibold text-ink-soft tabular-nums">{{ __(':done of :total steps done', ['done' => $done, 'total' => $total]) }}</p>
    </div>

    <div class="mt-4 h-2 rounded-full bg-surface-sunken" role="progressbar" aria-valuemin="0" aria-valuemax="{{ $total }}" aria-valuenow="{{ $done }}" aria-label="{{ __('Steps done') }}">
        <div class="h-2 rounded-full bg-signal" style="width: {{ $total > 0 ? round($done / $total * 100) : 0 }}%"></div>
    </div>

    <ol class="mt-4 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($steps as $step)
            @php
                $tag = $step['url'] ? 'a' : 'div';
                [$circle, $stateLabel, $stateTag] = match ($step['state']) {
                    'done' => ['bg-signal text-canvas', __('Done'), 'c-tag-in'],
                    'current' => ['bg-ink text-canvas', __('You are here'), 'c-tag-on'],
                    'attention' => ['bg-sand-soft text-sand-ink ring-2 ring-sand', __('Needs attention'), 'c-tag-out'],
                    default => ['bg-surface-sunken text-ink-muted', __('Coming up'), 'c-tag-out'],
                };
            @endphp
            <li @if ($step['state'] === 'current') aria-current="step" @endif>
                <{{ $tag }} @if ($step['url']) href="{{ $step['url'] }}" wire:navigate @endif
                    @class([
                        'group flex h-full gap-3 rounded-xl border p-4 transition-colors',
                        'border-ink bg-surface' => $step['state'] === 'current',
                        'border-line bg-surface' => $step['state'] !== 'current',
                        'hover:border-line-strong hover:bg-surface-muted' => $step['url'],
                    ])>
                    <span class="flex size-11 shrink-0 items-center justify-center rounded-full {{ $circle }}" aria-hidden="true">
                        <flux:icon :name="$step['state'] === 'done' ? 'check' : $step['icon']" variant="mini" class="size-5" />
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="flex flex-wrap items-center gap-x-2 gap-y-1">
                            <span class="text-sm text-ink-muted tabular-nums">{{ __('Step :number', ['number' => $loop->iteration]) }}</span>
                            <span class="c-tag {{ $stateTag }}">{{ $stateLabel }}</span>
                        </span>
                        <span class="mt-1 block font-semibold text-ink">{{ $step['label'] }}</span>
                        <span class="mt-0.5 block text-sm leading-snug text-ink-soft">{{ $step['detail'] }}</span>
                        @if ($step['url'])
                            <span class="mt-2 inline-flex items-center gap-1 text-sm font-semibold text-ink underline decoration-transparent underline-offset-4 transition-colors group-hover:decoration-signal">
                                {{ __('Open') }}<flux:icon.chevron-right variant="micro" class="size-4 transition-transform group-hover:translate-x-0.5" aria-hidden="true" />
                            </span>
                        @endif
                    </span>
                </{{ $tag }}>
            </li>
        @endforeach
    </ol>
</section>
