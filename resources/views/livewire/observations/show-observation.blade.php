<div class="mx-auto w-full max-w-3xl space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3 print:hidden">
        <a href="{{ route('observations.index') }}" wire:navigate class="inline-flex min-h-11 items-center gap-2 font-medium text-ink-soft hover:text-ink"><flux:icon.arrow-left variant="micro" class="size-4" aria-hidden="true" />{{ __('All observations') }}</a>
        <div class="flex flex-wrap gap-2">
            <flux:button icon="printer" size="sm" onclick="window.print()">{{ __('Print') }}</flux:button>
            @if ($canAmend)
                <flux:button :href="route('observations.create', ['amend' => $report->id])" size="sm" icon="pencil" wire:navigate>{{ __('Submit amendment') }}</flux:button>
            @endif
        </div>
    </div>

    <article class="overflow-hidden rounded-[2rem] border border-line bg-surface">
        <header class="bg-obs-soft px-5 py-6 sm:px-8">
            <h1 class="text-2xl text-ink sm:text-3xl">{{ __('Observation of :name', ['name' => $report->child->display_name]) }}</h1>
            <div class="mt-4 flex flex-wrap items-center gap-3">
                <flux:avatar size="sm" circle :name="$report->observer_name" class="ring-2 ring-surface" />
                <div class="min-w-0 flex-1">
                    <p class="font-medium text-ink">{{ $report->observer_name }}@if ($report->relationship_label) <span class="font-normal text-ink-muted">({{ $report->relationship_label }})</span>@endif</p>
                    <x-source-badge :role="$report->observer_role" class="text-sm" />
                </div>
            </div>
            <ul class="mt-4 flex flex-wrap gap-2">
                <li><x-meta>{{ $report->observed_on->translatedFormat('j M Y') }}</x-meta></li>
                <li><x-meta>{{ $report->environment->label() }}@if ($report->environment_detail), {{ $report->environment_detail }}@endif</x-meta></li>
                <li><x-meta>{{ __('Submitted :date', ['date' => $report->submitted_at->translatedFormat('j M Y, g:i a')]) }}</x-meta></li>
            </ul>
        </header>

        <div class="divide-y divide-line">
            @foreach ($report->responses as $response)
                <section class="px-5 py-5 sm:px-8">
                    <h2 class="font-display text-lg text-ink">{{ $response->area_snapshot }}</h2>
                    <p class="mt-0.5 text-sm text-ink-muted">{{ $response->prompt_snapshot }}</p>
                    <p class="mt-3 whitespace-pre-line leading-relaxed text-ink">{{ $response->response }}</p>
                </section>
            @endforeach

            @if ($report->content)
                <section class="px-5 py-5 sm:px-8">
                    <h2 class="font-display text-lg text-ink">{{ __('General notes') }}</h2>
                    <p class="mt-3 whitespace-pre-line leading-relaxed text-ink">{{ $report->content }}</p>
                </section>
            @endif

            @if ($report->hasVoiceNote())
                <section class="px-5 py-5 sm:px-8">
                    <h2 class="flex items-center gap-2 font-display text-lg text-ink"><flux:icon.microphone variant="mini" class="size-5 text-ink-muted" aria-hidden="true" />{{ __('Voice note') }}</h2>
                    <audio controls preload="none" class="mt-3 w-full max-w-md" src="{{ route('observations.voice-note', $report) }}">
                        {{ __('Your browser cannot play this voice note.') }}
                    </audio>
                    <p class="mt-2 text-sm text-ink-muted">{{ __(':length, recorded by :name. Private to the parent and the observer.', ['length' => $report->voiceNoteLength(), 'name' => $report->observer_name]) }}</p>
                </section>
            @endif
        </div>
    </article>

    <p class="flex items-center gap-2 text-sm text-ink-muted"><flux:icon.information-circle variant="micro" class="size-4 shrink-0" aria-hidden="true" />{{ __('Supplementary observation. Not part of the M-CHAT-R or the AQ-Child and not used in screening scores.') }}</p>

    @if ($report->supersedes)
        <p class="flex flex-wrap items-center gap-x-3 gap-y-1 rounded-2xl bg-surface-muted p-4 text-[0.9375rem] text-ink-soft">
            <flux:icon.arrow-uturn-left variant="mini" class="size-5 text-ink-muted" aria-hidden="true" />
            {{ __('This is an amendment of an observation submitted on :date.', ['date' => $report->supersedes->submitted_at->translatedFormat('j M Y')]) }}
            <a href="{{ route('observations.show', $report->supersedes) }}" wire:navigate class="font-medium text-ink underline underline-offset-4">{{ __('View original') }}</a>
        </p>
    @endif

    @if ($report->amendments->isNotEmpty())
        <p class="flex flex-wrap items-center gap-x-3 gap-y-1 rounded-2xl bg-watch-soft p-4 text-[0.9375rem] text-ink-soft">
            <flux:icon.arrow-path variant="mini" class="size-5 text-watch-ink" aria-hidden="true" />
            {{ __('This observation has been amended.') }}
            @foreach ($report->amendments as $amendment)
                <a href="{{ route('observations.show', $amendment) }}" wire:navigate class="font-medium text-ink underline underline-offset-4">{{ __('View amendment of :date', ['date' => $amendment->submitted_at->translatedFormat('j M Y')]) }}</a>
            @endforeach
        </p>
    @endif
</div>
