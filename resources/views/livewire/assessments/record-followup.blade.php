<div class="mx-auto w-full max-w-3xl animate-enter">
    <flux:breadcrumbs class="mb-4">
        <flux:breadcrumbs.item :href="route('assessments.show', $assessment)" wire:navigate>{{ __('Screening result') }}</flux:breadcrumbs.item>
        <flux:breadcrumbs.item>{{ __('Follow-Up results') }}</flux:breadcrumbs.item>
    </flux:breadcrumbs>

    <x-page-header :heading="__('Record M-CHAT-R/F Follow-Up results')"
        :subheading="__('Screening of :date · score :score/20 (medium risk)', ['date' => $assessment->completed_at?->format('j M Y'), 'score' => $assessment->total_score])" />

    <flux:callout icon="information-circle" class="mb-6">
        <flux:callout.text>
            {{ __('The Follow-Up interview must be conducted by a trained professional using the official M-CHAT-R/F Follow-Up. Cognitia does not conduct the interview. Enter the PASS (LULUS) or FAIL (GAGAL) result the professional recorded for each item below. The result is then determined by the M-CHAT-R/F rule: two or more items still failed means the child screens positive.') }}
        </flux:callout.text>
    </flux:callout>

    <form wire:submit="save" class="space-y-6">
        <flux:error name="results" />

        <div class="space-y-3">
            @foreach ($responses as $response)
                <div wire:key="fu-{{ $response->checklist_item_id }}" class="rounded-xl border border-zinc-200 bg-white p-4 dark:border-zinc-700 dark:bg-zinc-900">
                    <div class="flex gap-3">
                        <span class="font-semibold text-zinc-400">{{ $response->checklistItem->item_number }}.</span>
                        <div class="flex-1 space-y-3">
                            <p class="text-sm text-zinc-800 dark:text-zinc-200">{{ $response->checklistItem->question_text }}</p>
                            <flux:radio.group wire:model="results.{{ $response->checklist_item_id }}" class="flex gap-6">
                                @foreach ($options as $option)
                                    <flux:radio :value="$option->value" :label="$option->label().' ('.$option->description().')'" />
                                @endforeach
                            </flux:radio.group>
                            <flux:error name="results.{{ $response->checklist_item_id }}" />
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <flux:input wire:model="interviewed_on" type="date" :label="__('Date of the Follow-Up interview')" max="{{ now()->toDateString() }}" required />
            <flux:input wire:model="interviewer_name" :label="__('Professional who conducted it (optional)')" />
        </div>

        <flux:checkbox wire:model="confirmed" :label="__('These results come from the M-CHAT-R/F Follow-Up interview conducted by a professional.')" />
        <flux:error name="confirmed" />

        <div class="flex justify-end gap-2">
            <flux:button :href="route('assessments.show', $assessment)" variant="ghost" wire:navigate>{{ __('Cancel') }}</flux:button>
            <flux:button type="submit" variant="primary" wire:loading.attr="disabled">{{ __('Save Follow-Up results') }}</flux:button>
        </div>
    </form>
</div>
