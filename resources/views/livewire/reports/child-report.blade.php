<div class="mx-auto w-full max-w-4xl animate-enter">
    <x-page-header :heading="__('Report for professionals')"
        :subheading="__('Download a printable PDF summary of :name\'s records to give to a doctor, therapist or other professional.', ['name' => $child->display_name])" />

    <div class="grid gap-6 lg:grid-cols-5">
        <flux:card class="space-y-5 lg:col-span-2">
            <flux:heading>{{ __('What to include') }}</flux:heading>

            <flux:select wire:model.live="period" :label="__('Observations from')">
                <flux:select.option value="90">{{ __('The last 3 months') }}</flux:select.option>
                <flux:select.option value="180">{{ __('The last 6 months') }}</flux:select.option>
                <flux:select.option value="365">{{ __('The last 12 months') }}</flux:select.option>
                <flux:select.option value="all">{{ __('All time') }}</flux:select.option>
            </flux:select>

            <flux:switch wire:model.live="withObservations" :label="__('Include observations')" align="left" />
            <flux:switch wire:model.live="withAnswers" :label="__('Include M-CHAT-R answers')" align="left" />

            <flux:separator />

            <flux:button :href="$downloadUrl" variant="primary" icon="document-arrow-down" class="w-full" data-test="download-report-button">{{ __('Download PDF') }}</flux:button>
            <flux:text class="text-xs">{{ __('The report includes only information you, the parent, are allowed to see. Downloads are recorded in the audit log.') }}</flux:text>
        </flux:card>

        <flux:card class="space-y-4 lg:col-span-3">
            <flux:heading>{{ __('The report will contain') }}</flux:heading>

            <div class="space-y-3 text-sm">
                <div class="flex gap-3">
                    <flux:icon.user class="size-5 shrink-0 text-zinc-400" />
                    <div><p class="font-medium">{{ __('Child details') }}</p><flux:text class="text-sm">{{ $child->display_name }} · {{ __('born :date (:age months)', ['date' => $child->date_of_birth->format('j M Y'), 'age' => $ageInMonths]) }}</flux:text></div>
                </div>
                <div class="flex gap-3">
                    <flux:icon.clipboard-document-check class="size-5 shrink-0 text-zinc-400" />
                    <div>
                        <p class="font-medium">{{ trans_choice(':count M-CHAT-R screening|:count M-CHAT-R screenings', $assessments->count()) }}</p>
                        <flux:text class="text-sm">{{ __('Labelled "Official M-CHAT-R · parent report", with score, interpretation, rules applied, Follow-Up results and follow-up status') }}{{ $includeAnswers ? __(', plus the answers to every question') : '' }}.</flux:text>
                    </div>
                </div>
                <div class="flex gap-3">
                    <flux:icon.calendar class="size-5 shrink-0 text-zinc-400" />
                    <div><p class="font-medium">{{ trans_choice(':count appointment|:count appointments', $appointments->count()) }}</p><flux:text class="text-sm">{{ __('Labelled "Recorded by the parent", with status and outcome notes.') }}</flux:text></div>
                </div>
                @if ($includeObservations)
                    <div class="flex gap-3">
                        <flux:icon.document-text class="size-5 shrink-0 text-zinc-400" />
                        <div>
                            <p class="font-medium">{{ trans_choice(':count observation|:count observations', $observations->count()) }}</p>
                            <flux:text class="text-sm">{{ __('Each labelled with the observer\'s name and role, environment and date, exactly as submitted, and marked as not part of the M-CHAT-R score.') }}</flux:text>
                        </div>
                    </div>
                @endif
                <div class="flex gap-3">
                    <flux:icon.shield-check class="size-5 shrink-0 text-zinc-400" />
                    <div><p class="font-medium">{{ __('Disclaimer and copyright') }}</p><flux:text class="text-sm">{{ __('A note for the professional that this is screening support, not a diagnosis, and the M-CHAT-R/F copyright notice.') }}</flux:text></div>
                </div>
            </div>
        </flux:card>
    </div>
</div>
