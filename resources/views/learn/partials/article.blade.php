{{-- One Learning Hub guide: its heading, the one-line "in short", its content and a compact source line. --}}
@php
    $articleSources = collect($article['sources'])->map(fn (string $key): array => $sources[$key]);
@endphp

<div class="flex items-start gap-4">
    <span class="flex size-14 shrink-0 items-center justify-center rounded-2xl {{ $section['tint'] }} max-sm:hidden" aria-hidden="true">
        <x-illustration :name="$article['art'] ?? $section['art']" class="size-9" />
    </span>
    <div class="min-w-0 flex-1">
        @unless ($hideHeading ?? false)
            <h2 id="{{ $article['id'] }}-heading" class="text-2xl text-ink sm:text-3xl">{{ $article['title'] }}</h2>
        @endunless
        <p class="mt-3 border-s-4 border-primary/20 ps-4 font-display text-lg leading-snug text-ink sm:text-xl">
            <span class="sr-only">{{ __('In short:') }} </span>{{ $article['summary'] }}
        </p>
    </div>
</div>

<x-read-aloud :target="'#'.$article['id'].'-readable'" class="mt-5" />

<div id="{{ $article['id'] }}-readable" data-read-prefix="{{ $article['title'] }}. {{ $article['summary'] }}" class="mt-6 space-y-4 text-[1.0625rem] leading-relaxed text-ink-soft">
    @foreach ($article['blocks'] as $block)
        @include('learn.partials.block', ['block' => $block])
    @endforeach
</div>

{{-- Sources: always named on one line; the full titles, dates and review status open on request --}}
<div x-data="{ open: false }" class="mt-8 rounded-2xl bg-surface-muted text-sm">
    <button type="button" x-on:click="open = ! open" x-bind:aria-expanded="open" aria-controls="{{ $article['id'] }}-sources"
        class="flex min-h-11 w-full flex-wrap items-center gap-x-2 gap-y-1 rounded-2xl px-4 py-2 text-start text-ink-soft hover:text-ink">
        <flux:icon.book-open variant="micro" class="size-4 shrink-0" aria-hidden="true" />
        <span>{{ __('Source: :names', ['names' => $articleSources->pluck('short')->unique()->implode(', ')]) }}</span>
        <span class="text-ink-muted">· {{ __('Sources checked :date', ['date' => $checked]) }}</span>
        <span class="ms-auto inline-flex items-center gap-1 font-medium text-ink">
            <span x-text="open ? @js(__('Hide details')) : @js(__('Details'))">{{ __('Details') }}</span>
            <flux:icon.chevron-down variant="micro" class="size-4 transition" x-bind:class="open && 'rotate-180'" aria-hidden="true" />
        </span>
    </button>
    <div id="{{ $article['id'] }}-sources" x-show="open" x-cloak x-collapse class="px-4 pb-4">
        <ul class="space-y-1.5 text-ink-soft">
            @foreach ($articleSources as $source)
                <li>
                    {{ $source['publisher'] }}:
                    @if ($source['url'] !== '')
                        <a href="{{ $source['url'] }}" target="_blank" rel="noopener noreferrer" class="font-medium text-ink underline underline-offset-4 hover:decoration-transparent">{{ $source['title'] }}<span class="sr-only"> ({{ __('opens in a new tab') }})</span></a>
                    @else
                        <span class="font-medium text-ink">{{ $source['title'] }}</span>
                    @endif
                    <span class="text-ink-muted">· {{ \App\Support\LearningHub::sourceDate($source) }}</span>
                </li>
            @endforeach
        </ul>
        <p class="mt-2 text-xs text-ink-muted">
            {{ __('Written in plain words by the Cognitia team from the sources above. Sources checked :date.', ['date' => $checked]) }}
            {{ ($article['reviewer'] ?? null) ? __('Reviewed by :name.', ['name' => $article['reviewer']]) : __('Professional review: not yet reviewed.') }}
        </p>
    </div>
</div>
