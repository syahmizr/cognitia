<div class="mx-auto w-full max-w-2xl">
    @php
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

    {{-- Header --}}
    <div class="mb-6 flex flex-wrap items-start justify-between gap-3">
        <div class="min-w-0">
            <h1 class="font-display text-2xl font-bold tracking-[-0.03em] text-ink sm:text-3xl">{{ __('M-CHAT-R screening for :name', ['name' => $child->display_name]) }}</h1>
            <p class="mt-1 text-sm text-ink-muted">{{ $instrument->name }}</p>
            <p class="mt-1 text-base text-ink-soft">{{ __('Answers are saved automatically. You can leave and resume at any time.') }}</p>
        </div>
        <flux:button :href="route('screening.create')" size="sm" icon="pause" wire:navigate>{{ __('Save & exit') }}</flux:button>
    </div>

    {{-- Progress --}}
    <div class="c-card mb-5 p-4">
        <div class="flex items-center justify-between gap-3 text-sm">
            <span class="font-medium text-ink">{{ __(':done of :total answered', ['done' => $answeredCount, 'total' => $total]) }}</span>
            <span class="font-display font-semibold text-accent-content">{{ $percent }}%</span>
        </div>
        <div class="mt-2.5 h-2.5 overflow-hidden rounded-full bg-surface-sunken" role="progressbar" aria-label="{{ __('Screening progress') }}" aria-valuemin="0" aria-valuemax="{{ $total }}" aria-valuenow="{{ $answeredCount }}">
            <div class="h-full rounded-full bg-linear-to-r from-teal-500 to-teal-700 transition-[width] duration-500 ease-out dark:from-teal-500 dark:to-teal-300" style="width: {{ $percent }}%"></div>
        </div>
        <p class="mt-2.5 flex items-center gap-1.5 text-xs text-ink-muted" aria-live="polite">
            <flux:icon :name="$answeredCount === $total ? 'check-circle' : 'sparkles'" variant="micro" class="text-accent-content" />{{ $encouragement }}
        </p>
    </div>

    <flux:error name="answers" class="mb-4" />

    @if (! $reviewing && $current)
        @php($optionKeys = collect($answerOptions)->values())
        <section wire:key="question-{{ $current->id }}" class="animate-enter c-card p-6 shadow-sm sm:p-8"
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
                <span class="inline-flex items-center gap-2 rounded-full bg-accent-soft px-3 py-1 text-xs font-semibold text-accent-content">
                    {{ __('Question :number of :total', ['number' => $current->item_number, 'total' => $total]) }}
                </span>
                <span class="text-xs text-ink-muted" wire:loading.delay>{{ __('Saving…') }}</span>
                <span class="flex items-center gap-1 text-xs text-ink-muted" wire:loading.remove>
                    @if (isset($answers[$current->id]))<flux:icon.cloud-arrow-up variant="micro" />{{ __('Saved') }}@endif
                </span>
            </div>

            <p id="question-text" class="mt-5 text-xl font-medium leading-relaxed text-ink sm:text-[1.375rem] sm:leading-relaxed">{{ $current->question_text }}</p>

            @if ($current->example_text)
                <p class="mt-3 rounded-xl bg-surface-muted p-4 text-sm leading-relaxed text-ink-muted">{{ $current->example_text }}</p>
            @endif

            <div class="mt-8 grid grid-cols-2 gap-3" role="radiogroup" aria-labelledby="question-text">
                @foreach ($answerOptions as $option)
                    @php($selected = ($answers[$current->id] ?? null) === $option)
                    <button type="button" role="radio" aria-checked="{{ $selected ? 'true' : 'false' }}"
                        wire:click="answer('{{ $option->value }}')" wire:loading.attr="disabled"
                        @class([
                            'group relative flex min-h-20 flex-col items-center justify-center gap-1 rounded-2xl border-2 px-4 py-4 text-lg font-semibold transition duration-150 disabled:opacity-60',
                            'border-accent bg-accent-soft text-accent-content shadow-sm animate-pop' => $selected,
                            'border-line bg-surface text-ink hover:-translate-y-px hover:border-line-strong hover:shadow-md' => ! $selected,
                        ])>
                        <span class="flex items-center gap-2">
                            @if ($selected)<flux:icon.check-circle variant="mini" />@endif
                            {{ $option->label() }}
                        </span>
                        <kbd class="hidden rounded border border-line bg-surface-muted px-1.5 text-[10px] font-medium text-ink-muted sm:inline">{{ $loop->iteration }}</kbd>
                    </button>
                @endforeach
            </div>

            <div class="mt-8 flex items-center justify-between gap-2 border-t border-line pt-5">
                <flux:button wire:click="previous" variant="ghost" icon="chevron-left" :disabled="$position === 0">{{ __('Previous') }}</flux:button>
                <span class="hidden text-xs text-ink-muted sm:block">{{ __('Keys: 1 or 2 to answer, ← → to move') }}</span>
                @if ($answeredCount === $total)
                    <flux:button wire:click="review" variant="primary" icon-trailing="check">{{ __('Review answers') }}</flux:button>
                @else
                    <flux:button wire:click="next" variant="ghost" icon-trailing="chevron-right">{{ __('Next') }}</flux:button>
                @endif
            </div>
        </section>
    @else
        <section class="animate-enter space-y-4">
            <div class="c-card flex gap-4 p-5">
                <x-notice-icon :tone="$answeredCount === $total ? 'green' : 'amber'" :icon="$answeredCount === $total ? 'check-circle' : 'exclamation-circle'" size="lg" />
                <div>
                    <h2 class="font-display text-lg font-semibold text-ink">{{ __('Review your answers') }}</h2>
                    <p class="mt-1 text-sm text-ink-muted">{{ __('Select any question to change its answer. When you are ready, submit the screening. Submitted answers cannot be changed.') }}</p>
                </div>
            </div>

            <div class="c-card divide-y divide-line overflow-hidden">
                @foreach ($items as $index => $item)
                    <button type="button" wire:click="goTo({{ $index }})" wire:key="review-{{ $item->id }}"
                        class="flex w-full items-start gap-3 px-4 py-3.5 text-left transition hover:bg-surface-muted focus-visible:bg-surface-muted">
                        <span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-surface-sunken text-xs font-semibold text-ink-muted">{{ $item->item_number }}</span>
                        <span class="flex-1 pt-0.5 text-sm leading-relaxed text-ink-soft">{{ $item->question_text }}</span>
                        @if (isset($answers[$item->id]))
                            <flux:badge size="sm" color="teal">{{ $answers[$item->id]->label() }}</flux:badge>
                        @else
                            <flux:badge size="sm" color="amber" icon="exclamation-circle">{{ __('Unanswered') }}</flux:badge>
                        @endif
                    </button>
                @endforeach
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3">
                <flux:button wire:click="goTo({{ max(0, $total - 1) }})" variant="ghost" icon="chevron-left">{{ __('Back to questions') }}</flux:button>
                <flux:modal.trigger name="confirm-submit">
                    <flux:button variant="primary" icon-trailing="paper-airplane" :disabled="$answeredCount < $total" data-test="submit-screening-button">{{ __('Submit screening') }}</flux:button>
                </flux:modal.trigger>
            </div>
        </section>

        <flux:modal name="confirm-submit" class="md:w-[26rem]">
            <div class="space-y-6">
                <div class="flex gap-4">
                    <x-notice-icon tone="teal" icon="paper-airplane" size="lg" />
                    <div>
                        <flux:heading size="lg">{{ __('Submit the screening?') }}</flux:heading>
                        <flux:text class="mt-2">{{ __('Your answers will be scored and you will see an explained preliminary result. Submitted answers cannot be changed.') }}</flux:text>
                    </div>
                </div>
                <div class="flex justify-end gap-2">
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
    <nav class="c-card mt-5 p-4" aria-label="{{ __('Question navigator') }}">
        <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
            <span class="text-xs font-medium text-ink-muted">{{ __('Jump to a question') }}</span>
            <span class="flex items-center gap-3 text-[11px] text-ink-muted">
                <span class="flex items-center gap-1"><span class="size-2.5 rounded-sm bg-accent"></span>{{ __('Answered') }}</span>
                <span class="flex items-center gap-1"><span class="size-2.5 rounded-sm bg-surface-sunken ring-1 ring-line"></span>{{ __('Not yet') }}</span>
            </span>
        </div>
        <div class="grid grid-cols-10 gap-1.5">
            @foreach ($items as $index => $item)
                <button type="button" wire:click="goTo({{ $index }})" wire:key="nav-{{ $item->id }}"
                    aria-label="{{ __('Question :number', ['number' => $item->item_number]) }}{{ isset($answers[$item->id]) ? ', '.__('answered') : '' }}"
                    @if (! $reviewing && $index === $position) aria-current="step" @endif
                    @class([
                        'h-9 rounded-lg text-xs font-semibold transition',
                        'ring-2 ring-accent ring-offset-2 ring-offset-surface' => ! $reviewing && $index === $position,
                        'bg-accent text-accent-foreground hover:opacity-90' => isset($answers[$item->id]),
                        'bg-surface-sunken text-ink-muted hover:bg-line' => ! isset($answers[$item->id]),
                    ])>{{ $item->item_number }}</button>
            @endforeach
        </div>
    </nav>

    <p class="mt-6 text-center text-xs text-ink-muted">{{ $instrument->copyright_notice }}</p>
</div>
