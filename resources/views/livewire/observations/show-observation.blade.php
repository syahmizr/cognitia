<div class="mx-auto w-full max-w-3xl animate-enter">
    <x-page-header :eyebrow="__('Observation')" :heading="__('Observation of :name', ['name' => $report->child->display_name])">
        <x-slot:actions>
            <flux:button icon="printer" onclick="window.print()" class="print:hidden">{{ __('Print') }}</flux:button>
            @if ($canAmend)
                <flux:button :href="route('observations.create', ['amend' => $report->id])" icon="pencil" wire:navigate class="print:hidden">{{ __('Submit amendment') }}</flux:button>
            @endif
        </x-slot:actions>
    </x-page-header>

    <article class="c-card overflow-hidden">
        <header class="flex flex-wrap items-center gap-3 border-b border-line bg-surface-muted px-6 py-4">
            <flux:avatar size="sm" circle :name="$report->observer_name" />
            <div class="min-w-0 flex-1">
                <div class="font-medium text-ink">{{ $report->observer_name }}@if ($report->relationship_label) <span class="font-normal text-ink-muted">({{ $report->relationship_label }})</span>@endif</div>
                <div class="text-xs text-ink-muted">{{ __('Submitted :date', ['date' => $report->submitted_at->format('j M Y, g:i a')]) }}</div>
            </div>
            <x-source-badge :role="$report->observer_role" />
        </header>

        <dl class="grid gap-px bg-line sm:grid-cols-2">
            <div class="bg-surface px-6 py-4">
                <dt class="c-eyebrow">{{ __('Environment') }}</dt>
                <dd class="mt-1 flex items-center gap-2 font-medium text-ink"><flux:icon :name="$report->environment->icon()" variant="mini" class="text-accent-content" />{{ $report->environment->label() }}@if ($report->environment_detail) · {{ $report->environment_detail }}@endif</dd>
            </div>
            <div class="bg-surface px-6 py-4">
                <dt class="c-eyebrow">{{ __('Date observed') }}</dt>
                <dd class="mt-1 flex items-center gap-2 font-medium text-ink"><flux:icon.calendar variant="mini" class="text-accent-content" />{{ $report->observed_on->format('j M Y') }}</dd>
            </div>
        </dl>

        <div class="divide-y divide-line border-t border-line">
            @foreach ($report->responses as $response)
                <section class="px-6 py-5">
                    <h2 class="font-display text-base font-semibold text-ink">{{ $response->area_snapshot }}</h2>
                    <p class="mt-0.5 text-xs text-ink-muted">{{ $response->prompt_snapshot }}</p>
                    <p class="mt-3 whitespace-pre-line leading-relaxed text-ink-soft">{{ $response->response }}</p>
                </section>
            @endforeach

            @if ($report->content)
                <section class="px-6 py-5">
                    <h2 class="font-display text-base font-semibold text-ink">{{ __('General notes') }}</h2>
                    <p class="mt-3 whitespace-pre-line leading-relaxed text-ink-soft">{{ $report->content }}</p>
                </section>
            @endif
        </div>
    </article>

    <p class="mt-3 flex items-center gap-1.5 text-xs text-ink-muted"><flux:icon.information-circle variant="micro" />{{ __('Supplementary observation. Not part of the M-CHAT-R and not used in screening scores.') }}</p>

    @if ($report->supersedes)
        <flux:callout icon="arrow-uturn-left" class="mt-6">
            <flux:callout.text>
                {{ __('This is an amendment of an observation submitted on :date.', ['date' => $report->supersedes->submitted_at->format('j M Y')]) }}
                <flux:link :href="route('observations.show', $report->supersedes)" wire:navigate>{{ __('View original') }}</flux:link>
            </flux:callout.text>
        </flux:callout>
    @endif

    @if ($report->amendments->isNotEmpty())
        <flux:callout icon="arrow-path" variant="warning" class="mt-6">
            <flux:callout.text>
                {{ __('This observation has been amended.') }}
                @foreach ($report->amendments as $amendment)
                    <flux:link :href="route('observations.show', $amendment)" wire:navigate>{{ __('View amendment of :date', ['date' => $amendment->submitted_at->format('j M Y')]) }}</flux:link>
                @endforeach
            </flux:callout.text>
        </flux:callout>
    @endif
</div>
