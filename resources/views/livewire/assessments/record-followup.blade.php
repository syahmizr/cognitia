<div class="mx-auto w-full max-w-3xl animate-enter">
    <x-page-header :eyebrow="__('M-CHAT-R/F Follow-Up')" :heading="__('Record M-CHAT-R/F Follow-Up results')"
        :subheading="__('Screening of :date, score :score/20 (medium risk)', ['date' => $assessment->completed_at?->translatedFormat('j M Y'), 'score' => $assessment->total_score])">
        <x-slot:actions>
            <flux:button :href="route('assessments.show', $assessment)" variant="ghost" icon="arrow-left" wire:navigate>{{ __('Screening result') }}</flux:button>
        </x-slot:actions>
    </x-page-header>

    <div class="c-card mb-6 flex gap-4 p-5">
        <x-notice-icon tone="info" icon="information-circle" />
        <p class="text-sm leading-relaxed text-ink-soft">
            {{ __('The Follow-Up interview must be conducted by a trained professional using the official M-CHAT-R/F Follow-Up. Cognitia does not conduct the interview. Enter the PASS (LULUS) or FAIL (GAGAL) result the professional recorded for each item below. The result is then determined by the M-CHAT-R/F rule: two or more items still failed means the child screens positive.') }}
        </p>
    </div>

    <form wire:submit="save" class="space-y-6">
        <flux:error name="results" />

        <div class="space-y-3">
            @foreach ($responses as $response)
                <fieldset wire:key="fu-{{ $response->checklist_item_id }}" class="c-card p-5">
                    <div class="flex gap-4">
                        <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-surface-sunken text-sm font-semibold text-ink-muted">{{ $response->checklistItem->item_number }}</span>
                        <div class="flex-1 space-y-3">
                            <legend class="text-sm leading-relaxed text-ink-soft">{{ $response->checklistItem->question_text }}</legend>
                            <flux:radio.group wire:model="results.{{ $response->checklist_item_id }}" class="flex flex-wrap gap-x-6 gap-y-2">
                                @foreach ($options as $option)
                                    <flux:radio :value="$option->value" :label="$option->label().' ('.$option->description().')'" />
                                @endforeach
                            </flux:radio.group>
                            <flux:error name="results.{{ $response->checklist_item_id }}" />
                        </div>
                    </div>
                </fieldset>
            @endforeach
        </div>

        <div class="c-card space-y-5 p-6">
            <div class="grid gap-4 sm:grid-cols-2">
                <flux:input wire:model="interviewed_on" type="date" :label="__('Date of the Follow-Up interview')" max="{{ now()->toDateString() }}" required />
                <flux:input wire:model="interviewer_name" :label="__('Professional who conducted it (optional)')" />
            </div>

            <flux:checkbox wire:model="confirmed" :label="__('These results come from the M-CHAT-R/F Follow-Up interview conducted by a professional.')" />
            <flux:error name="confirmed" />
        </div>

        <div class="flex justify-end gap-2">
            <flux:button :href="route('assessments.show', $assessment)" variant="ghost" wire:navigate>{{ __('Cancel') }}</flux:button>
            <flux:button type="submit" variant="primary" icon="check" wire:loading.attr="disabled">{{ __('Save Follow-Up results') }}</flux:button>
        </div>
    </form>
</div>
