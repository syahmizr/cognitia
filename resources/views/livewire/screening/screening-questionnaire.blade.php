<div class="mx-auto w-full max-w-3xl">
    <x-page-header :heading="__('M-CHAT-R screening')"
        :subheading="__('For :name, aged :age months.', ['name' => $child->display_name, 'age' => $ageInMonths])" />

    @if (! $isAvailable)
        <flux:callout variant="warning" icon="exclamation-triangle">
            <flux:callout.heading>{{ __('Screening is not available') }}</flux:callout.heading>
            <flux:callout.text>{{ __('No active screening instrument or rule set has been published by the administrator yet.') }}</flux:callout.text>
        </flux:callout>
    @elseif (! $isEligible)
        <flux:callout variant="warning" icon="exclamation-triangle">
            <flux:callout.heading>{{ __('Outside the validated age range') }}</flux:callout.heading>
            <flux:callout.text>
                {{ __('The M-CHAT-R is valid only for children aged :min to :max months. :name is :age months old, so it cannot be used now. If you are concerned about your child\'s development, please speak to a qualified healthcare professional.', ['min' => $instrument->min_age_months, 'max' => $instrument->max_age_months, 'name' => $child->display_name, 'age' => $ageInMonths]) }}
            </flux:callout.text>
        </flux:callout>
    @else
        <flux:card class="mb-6 space-y-2">
            <flux:heading>{{ $instrument->name }}</flux:heading>
            @if ($instrument->instructions)
                <flux:text class="whitespace-pre-line text-sm">{{ $instrument->instructions }}</flux:text>
            @endif
        </flux:card>

        <form wire:submit="submit" class="space-y-4">
            @foreach ($items as $item)
                <div wire:key="item-{{ $item->id }}" class="rounded-xl border border-zinc-200 p-5 dark:border-zinc-700">
                    <div class="flex gap-3">
                        <span class="font-semibold text-zinc-500">{{ $item->item_number }}.</span>
                        <div class="flex-1 space-y-3">
                            <p class="font-medium text-zinc-900 dark:text-white">{{ $item->question_text }}</p>
                            @if ($item->example_text)
                                <p class="text-sm text-zinc-500">{{ $item->example_text }}</p>
                            @endif

                            <flux:radio.group wire:model.live="answers.{{ $item->id }}" class="flex gap-6">
                                @foreach ($answerOptions as $option)
                                    <flux:radio :value="$option->value" :label="$option->label()" />
                                @endforeach
                            </flux:radio.group>
                            <flux:error name="answers.{{ $item->id }}" />
                        </div>
                    </div>
                </div>
            @endforeach

            <flux:error name="answers" />

            <div class="sticky bottom-0 flex flex-wrap items-center justify-between gap-4 border-t border-zinc-200 bg-white/95 py-4 backdrop-blur dark:border-zinc-700 dark:bg-zinc-800/95">
                <flux:text>{{ __(':answered of :total answered', ['answered' => $answeredCount, 'total' => $items->count()]) }}</flux:text>
                <flux:button type="submit" variant="primary" :disabled="$answeredCount < $items->count()" data-test="submit-screening-button">
                    {{ __('Submit screening') }}
                </flux:button>
            </div>
        </form>

        <flux:text class="mt-6 text-center text-xs">{{ $instrument->copyright_notice }}</flux:text>
    @endif
</div>
