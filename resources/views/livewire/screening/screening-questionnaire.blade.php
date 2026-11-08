<div class="mx-auto w-full max-w-2xl">
    @php($total = $items->count())
    @php($percent = $total ? round($answeredCount / $total * 100) : 0)

    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <flux:heading size="lg">{{ __('M-CHAT-R screening for :name', ['name' => $child->display_name]) }}</flux:heading>
            <flux:text class="text-sm">{{ __('Answers are saved automatically. You can leave and resume at any time.') }}</flux:text>
        </div>
        <flux:button :href="route('screening.create')" variant="ghost" size="sm" icon="pause" wire:navigate>{{ __('Save & exit') }}</flux:button>
    </div>

    <div class="mb-6" aria-live="polite">
        <div class="mb-1.5 flex justify-between text-xs text-zinc-500">
            <span>{{ __(':done of :total answered', ['done' => $answeredCount, 'total' => $total]) }}</span>
            <span>{{ $percent }}%</span>
        </div>
        <div class="h-2 overflow-hidden rounded-full bg-zinc-200 dark:bg-zinc-800" role="progressbar" aria-valuemin="0" aria-valuemax="{{ $total }}" aria-valuenow="{{ $answeredCount }}">
            <div class="h-2 rounded-full bg-accent transition-all duration-300" style="width: {{ $percent }}%"></div>
        </div>
    </div>

    <flux:error name="answers" class="mb-4" />

    @if (! $reviewing && $current)
        <div wire:key="question-{{ $current->id }}" class="animate-enter rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm sm:p-8 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:text class="text-sm font-medium text-teal-700 dark:text-teal-300">{{ __('Question :number of :total', ['number' => $current->item_number, 'total' => $total]) }}</flux:text>

            <p class="mt-3 text-lg font-medium leading-relaxed text-zinc-900 sm:text-xl dark:text-white">{{ $current->question_text }}</p>

            @if ($current->example_text)
                <p class="mt-2 text-sm leading-relaxed text-zinc-500">{{ $current->example_text }}</p>
            @endif

            <div class="mt-8 grid grid-cols-2 gap-3" role="radiogroup" aria-label="{{ __('Answer') }}">
                @foreach ($answerOptions as $option)
                    @php($selected = ($answers[$current->id] ?? null) === $option)
                    <button type="button" role="radio" aria-checked="{{ $selected ? 'true' : 'false' }}"
                        wire:click="answer('{{ $option->value }}')" wire:loading.attr="disabled"
                        @class([
                            'flex min-h-16 items-center justify-center gap-2 rounded-xl border-2 text-lg font-semibold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 disabled:opacity-60',
                            'border-accent bg-teal-50 text-teal-800 dark:bg-teal-950 dark:text-teal-200' => $selected,
                            'border-zinc-200 bg-white text-zinc-800 hover:border-zinc-300 hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100 dark:hover:bg-zinc-800' => ! $selected,
                        ])>
                        @if ($selected)
                            <flux:icon.check-circle variant="mini" />
                        @endif
                        {{ $option->label() }}
                    </button>
                @endforeach
            </div>

            <div class="mt-8 flex items-center justify-between gap-2">
                <flux:button wire:click="previous" variant="ghost" icon="chevron-left" :disabled="$position === 0">{{ __('Previous') }}</flux:button>
                <flux:text class="hidden text-xs sm:block" wire:loading>{{ __('Saving…') }}</flux:text>
                @if ($answeredCount === $total)
                    <flux:button wire:click="review" variant="primary" icon-trailing="check">{{ __('Review answers') }}</flux:button>
                @else
                    <flux:button wire:click="next" variant="ghost" icon-trailing="chevron-right">{{ __('Next') }}</flux:button>
                @endif
            </div>
        </div>
    @else
        <div class="animate-enter space-y-4">
            <flux:card class="space-y-1">
                <flux:heading size="lg">{{ __('Review your answers') }}</flux:heading>
                <flux:text>{{ __('Select any question to change its answer. When you are ready, submit the screening. Submitted answers cannot be changed.') }}</flux:text>
            </flux:card>

            <div class="divide-y divide-zinc-200 overflow-hidden rounded-xl border border-zinc-200 bg-white dark:divide-zinc-700 dark:border-zinc-700 dark:bg-zinc-900">
                @foreach ($items as $index => $item)
                    <button type="button" wire:click="goTo({{ $index }})" wire:key="review-{{ $item->id }}"
                        class="flex w-full items-start gap-3 px-4 py-3 text-left transition hover:bg-zinc-50 focus:outline-none focus-visible:bg-zinc-50 dark:hover:bg-zinc-800 dark:focus-visible:bg-zinc-800">
                        <span class="w-6 shrink-0 text-sm font-semibold text-zinc-400">{{ $item->item_number }}.</span>
                        <span class="flex-1 text-sm text-zinc-800 dark:text-zinc-200">{{ $item->question_text }}</span>
                        @if (isset($answers[$item->id]))
                            <flux:badge size="sm" color="teal">{{ $answers[$item->id]->label() }}</flux:badge>
                        @else
                            <flux:badge size="sm" color="amber">{{ __('Unanswered') }}</flux:badge>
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
        </div>

        <flux:modal name="confirm-submit" class="md:w-96">
            <div class="space-y-6">
                <div>
                    <flux:heading size="lg">{{ __('Submit the screening?') }}</flux:heading>
                    <flux:text class="mt-2">{{ __('Your answers will be scored and you will see an explained preliminary result. Submitted answers cannot be changed.') }}</flux:text>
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

    <nav class="mt-8" aria-label="{{ __('Question navigator') }}">
        <flux:text class="mb-2 text-xs">{{ __('Jump to a question') }}</flux:text>
        <div class="grid grid-cols-10 gap-1.5">
            @foreach ($items as $index => $item)
                <button type="button" wire:click="goTo({{ $index }})" wire:key="nav-{{ $item->id }}"
                    aria-label="{{ __('Question :number', ['number' => $item->item_number]) }}{{ isset($answers[$item->id]) ? ', '.__('answered') : '' }}"
                    @class([
                        'aspect-square rounded-md text-xs font-medium transition focus:outline-none focus-visible:ring-2 focus-visible:ring-accent',
                        'ring-2 ring-accent' => ! $reviewing && $index === $position,
                        'bg-accent text-accent-foreground' => isset($answers[$item->id]),
                        'bg-zinc-200 text-zinc-600 hover:bg-zinc-300 dark:bg-zinc-800 dark:text-zinc-300' => ! isset($answers[$item->id]),
                    ])>{{ $item->item_number }}</button>
            @endforeach
        </div>
    </nav>

    <flux:text class="mt-8 text-center text-xs">{{ $instrument->copyright_notice }}</flux:text>
</div>
