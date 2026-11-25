<div class="mx-auto w-full max-w-2xl space-y-5">
    @php
        $isLikert = $instrument->usesLikert();
        $questionLanguage = $instrument->language;
        $labelFor = fn ($option): string => $option instanceof \App\Enums\AnswerValue ? $option->labelIn($questionLanguage) : $option->label();
        $total = $items->count();
        $percent = $total ? (int) round($answeredCount / $total * 100) : 0;
        $encouragement = match (true) {
            $answeredCount === $total => __('All questions answered. Review your answers before you submit.'),
            $percent >= 75 => __('Almost done. Thank you for your care.'),
            $percent >= 50 => __('Halfway there. Take your time.'),
            $percent >= 20 => __('Good progress. Your answers are saved as you go.'),
            default => __('There are no right or wrong answers. Think about how your child usually behaves.'),
        };
    @endphp

    {{-- Header and progress --}}
    <header class="rounded-[1.75rem] bg-screen-soft p-5 sm:p-6">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div class="flex min-w-0 flex-1 items-center gap-3">
                <x-child-avatar :child="$child" size="sm" class="ring-2 ring-surface" />
                <div class="min-w-0">
                    <h1 class="text-xl text-ink sm:text-2xl">{{ __(':instrument screening for :name', ['instrument' => $instrument->shortName(), 'name' => $child->display_name]) }}</h1>
                    <p class="text-sm text-ink-muted">{{ $instrument->name }}, {{ $instrument->languageName() }}</p>
                </div>
            </div>
            <flux:button :href="route('screening.create')" size="sm" icon="pause" wire:navigate>{{ __('Save & exit') }}</flux:button>
        </div>

        <div class="mt-5 flex items-center justify-between gap-3 text-sm">
            <span class="font-medium text-ink">{{ __(':done of :total answered', ['done' => $answeredCount, 'total' => $total]) }}</span>
            <span class="font-display text-base text-screen-ink tabular-nums">{{ $percent }}%</span>
        </div>
        <div class="mt-2 h-3 overflow-hidden rounded-full bg-surface" role="progressbar" aria-label="{{ __('Screening progress') }}" aria-valuemin="0" aria-valuemax="{{ $total }}" aria-valuenow="{{ $answeredCount }}">
            <div class="h-full rounded-full bg-screen transition-[width] duration-500 ease-out motion-reduce:transition-none" style="width: {{ $percent }}%"></div>
        </div>
        <p class="mt-2.5 flex items-center gap-2 text-sm text-ink-soft" aria-live="polite">
            <flux:icon :name="$answeredCount === $total ? 'check-circle' : 'sparkles'" variant="micro" class="size-4 shrink-0 text-screen-ink" aria-hidden="true" />{{ $encouragement }}
        </p>
        <p class="mt-1 text-sm text-ink-muted">{{ __('Answers are saved automatically. You can leave and resume at any time.') }}</p>
    </header>

    <flux:error name="answers" />

    @if (! $reviewing && $current)
        @php
            $optionKeys = collect($answerOptions)->values();
        @endphp
        <section wire:key="question-{{ $current->id }}" class="animate-enter rounded-[1.75rem] border border-line bg-surface p-5 shadow-sm sm:p-8"
            aria-labelledby="question-text"
            x-on:keydown.window="
                if ($event.target.closest('input, textarea, select, [contenteditable], dialog') || $event.metaKey || $event.ctrlKey || $event.altKey) return;
                @foreach ($optionKeys as $option)
                    if ($event.key === '{{ $loop->iteration }}') { $event.preventDefault(); $wire.answer('{{ $option->value }}'); }
                @endforeach
                if ($event.key === 'ArrowLeft') $wire.previous();
                if ($event.key === 'ArrowRight') $wire.next();
            ">
            <div class="flex items-center justify-between gap-3">
                <p class="flex items-baseline gap-2">
                    <span class="font-display text-3xl text-screen-ink tabular-nums">{{ $current->item_number }}</span>
                    <span class="text-sm text-ink-muted">{{ __('Question :number of :total', ['number' => $current->item_number, 'total' => $total]) }}</span>
                </p>
                <span class="text-sm text-ink-muted" wire:loading.delay>{{ __('Saving…') }}</span>
                <span class="flex items-center gap-1.5 text-sm text-ink-muted" wire:loading.remove>
                    @if (isset($answers[$current->id]))<flux:icon.check-circle variant="micro" class="size-4 text-signal" aria-hidden="true" />{{ __('Saved') }}@endif
                </span>
            </div>

            @if ($questionLanguage !== app()->getLocale())
                <p class="mt-3 flex items-center gap-2 text-sm text-ink-muted"><flux:icon.language variant="micro" class="size-4" aria-hidden="true" />{{ __('Questions are shown in the official :language version.', ['language' => $instrument->languageName()]) }}</p>
            @endif

            <p id="question-text" lang="{{ $questionLanguage }}" class="mt-4 text-xl leading-relaxed font-medium text-ink sm:text-[1.5rem] sm:leading-relaxed">{{ $current->question_text }}</p>

            @if ($current->example_text)
                <p class="mt-4 flex gap-3 rounded-2xl bg-surface-muted p-4 text-[0.9375rem] leading-relaxed text-ink-soft" lang="{{ $questionLanguage }}">
                    <x-illustration name="lightbulb" class="size-7 shrink-0" />
                    <span>{{ $current->example_text }}</span>
                </p>
            @endif

            <div @class(['mt-7 grid gap-3', 'grid-cols-2' => ! $isLikert, 'grid-cols-1 sm:grid-cols-2' => $isLikert]) role="radiogroup" aria-labelledby="question-text" lang="{{ $questionLanguage }}">
                @foreach ($answerOptions as $option)
                    @php
                        $selected = ($answers[$current->id] ?? null) === $option;
                    @endphp
                    <button type="button" role="radio" aria-checked="{{ $selected ? 'true' : 'false' }}"
                        wire:click="answer('{{ $option->value }}')" wire:loading.attr="disabled"
                        @class([
                            'relative flex items-center rounded-3xl border-2 px-4 transition duration-150 disabled:opacity-60',
                            'min-h-24 flex-col justify-center gap-1 py-4 font-display text-2xl' => ! $isLikert,
                            'min-h-16 justify-between gap-3 py-3 text-start font-display text-lg' => $isLikert,
                            'border-primary bg-primary text-on-primary shadow-md animate-pop' => $selected,
                            'border-line bg-surface text-ink hover:-translate-y-px hover:border-screen hover:bg-screen-soft' => ! $selected,
                        ])>
                        <span class="flex items-center gap-3">
                            @if ($isLikert)
                                {{-- How far along the scale this choice sits, so it reads at a glance. --}}
                                <span class="flex gap-1" aria-hidden="true">
                                    @foreach (range(0, 3) as $step)
                                        <span @class([
                                            'size-2.5 rounded-full',
                                            'bg-current' => $step === $option->position(),
                                            'bg-current/25' => $step !== $option->position(),
                                        ])></span>
                                    @endforeach
                                </span>
                            @elseif ($selected)
                                <flux:icon.check-circle variant="mini" class="size-6" aria-hidden="true" />
                            @endif
                            {{ $labelFor($option) }}
                        </span>
                        <kbd @class(['hidden rounded border px-1.5 font-sans text-[11px] font-medium sm:inline', 'border-on-primary/40 text-on-primary/80' => $selected, 'border-line bg-surface-muted text-ink-muted' => ! $selected])>{{ $loop->iteration }}</kbd>
                    </button>
                @endforeach
            </div>

            <div class="mt-7 flex items-center justify-between gap-2 border-t border-line pt-5">
                <flux:button wire:click="previous" variant="ghost" icon="chevron-left" :disabled="$position === 0">{{ __('Previous') }}</flux:button>
                <span class="hidden text-xs text-ink-muted sm:block">{{ __('Keys: 1 to :count to answer, ← → to move', ['count' => count($answerOptions)]) }}</span>
                @if ($answeredCount === $total)
                    <flux:button wire:click="review" variant="primary" icon-trailing="check">{{ __('Review answers') }}</flux:button>
                @else
                    <flux:button wire:click="next" variant="ghost" icon-trailing="chevron-right">{{ __('Next') }}</flux:button>
                @endif
            </div>
        </section>
    @else
        <section class="animate-enter space-y-4" aria-labelledby="review-heading">
            <div @class(['flex items-start gap-4 rounded-[1.5rem] p-5', 'bg-signal-soft' => $answeredCount === $total, 'bg-watch-soft' => $answeredCount !== $total])>
                <x-illustration :name="$answeredCount === $total ? 'clipboard-check' : 'search'" class="size-12 shrink-0" />
                <div>
                    <h2 id="review-heading" class="text-xl text-ink">{{ __('Review your answers') }}</h2>
                    <p class="mt-1 text-[0.9375rem] text-ink-soft">{{ __('Select any question to change its answer. When you are ready, submit the screening. Submitted answers cannot be changed.') }}</p>
                </div>
            </div>

            <ul class="divide-y divide-line overflow-hidden rounded-[1.5rem] border border-line bg-surface">
                @foreach ($items as $index => $item)
                    <li wire:key="review-{{ $item->id }}">
                        <button type="button" wire:click="goTo({{ $index }})"
                            class="flex w-full items-start gap-3 px-4 py-4 text-left transition-colors hover:bg-surface-muted focus-visible:bg-surface-muted sm:px-5">
                            <span class="w-7 shrink-0 pt-0.5 font-display text-lg text-screen-ink tabular-nums">{{ $item->item_number }}</span>
                            <span class="flex-1 text-[0.9375rem] leading-relaxed text-ink-soft" lang="{{ $questionLanguage }}">{{ $item->question_text }}</span>
                            @if (isset($answers[$item->id]))
                                <x-meta class="shrink-0">{{ $labelFor($answers[$item->id]) }}</x-meta>
                            @else
                                <x-status tone="med" :label="__('Unanswered')" class="shrink-0 text-sm" />
                            @endif
                        </button>
                    </li>
                @endforeach
            </ul>

            <div class="flex flex-wrap items-center justify-between gap-3">
                <flux:button wire:click="goTo({{ max(0, $total - 1) }})" variant="ghost" icon="chevron-left">{{ __('Back to questions') }}</flux:button>
                <flux:modal.trigger name="confirm-submit">
                    <flux:button variant="primary" icon-trailing="paper-airplane" :disabled="$answeredCount < $total" data-test="submit-screening-button">{{ __('Submit screening') }}</flux:button>
                </flux:modal.trigger>
            </div>
        </section>

        <flux:modal name="confirm-submit" class="md:w-[28rem]">
            <div class="space-y-6">
                <div class="flex gap-4">
                    <span class="flex size-14 shrink-0 items-center justify-center rounded-2xl bg-screen-soft"><x-illustration name="clipboard-check" class="size-9" /></span>
                    <div>
                        <flux:heading size="lg">{{ __('Submit the screening?') }}</flux:heading>
                        <flux:text class="mt-2">{{ __('Your answers will be scored and you will see an explained preliminary result. Submitted answers cannot be changed.') }}</flux:text>
                    </div>
                </div>
                <div class="flex flex-wrap justify-end gap-2">
                    <flux:modal.close><flux:button variant="ghost">{{ __('Cancel') }}</flux:button></flux:modal.close>
                    <flux:button wire:click="submit" variant="primary" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="submit">{{ __('Submit') }}</span>
                        <span wire:loading wire:target="submit">{{ __('Scoring…') }}</span>
                    </flux:button>
                </div>
            </div>
        </flux:modal>
    @endif

    {{-- Question navigator --}}
    <nav class="rounded-[1.5rem] border border-line bg-surface p-4 sm:p-5" aria-label="{{ __('Question navigator') }}">
        <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
            <span class="text-sm font-medium text-ink">{{ __('Jump to a question') }}</span>
            <span class="flex items-center gap-4 text-xs text-ink-muted">
                <span class="flex items-center gap-1.5"><span class="size-3 rounded-full bg-screen" aria-hidden="true"></span>{{ __('Answered') }}</span>
                <span class="flex items-center gap-1.5"><span class="size-3 rounded-full bg-surface-sunken ring-1 ring-line" aria-hidden="true"></span>{{ __('Not yet') }}</span>
            </span>
        </div>
        <div class="grid grid-cols-5 gap-2 sm:grid-cols-10">
            @foreach ($items as $index => $item)
                <button type="button" wire:click="goTo({{ $index }})" wire:key="nav-{{ $item->id }}"
                    aria-label="{{ __('Question :number', ['number' => $item->item_number]) }}{{ isset($answers[$item->id]) ? ', '.__('answered') : '' }}"
                    @if (! $reviewing && $index === $position) aria-current="step" @endif
                    @class([
                        'h-11 rounded-full text-sm font-semibold tabular-nums transition-colors',
                        'ring-3 ring-primary ring-offset-2 ring-offset-surface' => ! $reviewing && $index === $position,
                        'bg-screen text-ink hover:opacity-90' => isset($answers[$item->id]),
                        'bg-surface-sunken text-ink-muted hover:bg-line' => ! isset($answers[$item->id]),
                    ])>{{ $item->item_number }}</button>
            @endforeach
        </div>
    </nav>

    <p class="text-center text-xs text-ink-muted">{{ $instrument->copyright_notice }}</p>
</div>
