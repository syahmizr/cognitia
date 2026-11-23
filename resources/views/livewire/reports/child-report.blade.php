<div class="mx-auto w-full max-w-5xl animate-enter">
    <x-page-header :eyebrow="__('Consolidated report')" :heading="__('Report for professionals')" icon="document-arrow-down"
        :subheading="__('Download a printable PDF summary of :name\'s records to give to a doctor, therapist or other professional.', ['name' => $child->display_name])" />

    <div class="grid gap-6 lg:grid-cols-5">
        <div class="c-card space-y-5 p-6 lg:col-span-2">
            <h2 class="font-display text-base font-semibold text-ink">{{ __('What to include') }}</h2>

            <flux:select wire:model.live="period" :label="__('Observations from')">
                <flux:select.option value="90">{{ __('The last 3 months') }}</flux:select.option>
                <flux:select.option value="180">{{ __('The last 6 months') }}</flux:select.option>
                <flux:select.option value="365">{{ __('The last 12 months') }}</flux:select.option>
                <flux:select.option value="all">{{ __('All time') }}</flux:select.option>
            </flux:select>

            <div class="space-y-3 rounded-xl border border-line bg-surface-muted p-4">
                <flux:switch wire:model.live="withObservations" :label="__('Include observations')" align="left" />
                <flux:switch wire:model.live="withAnswers" :label="__('Include M-CHAT-R answers')" align="left" />
            </div>

            <flux:button :href="$downloadUrl" variant="primary" icon="document-arrow-down" class="w-full" data-test="download-report-button">{{ __('Download PDF') }}</flux:button>
            <p class="flex gap-2 text-xs text-ink-muted"><flux:icon.lock-closed variant="micro" class="mt-0.5 shrink-0" />{{ __('The report includes only information you, the parent, are allowed to see. Downloads are recorded in the audit log.') }}</p>
        </div>

        <div class="c-card p-6 lg:col-span-3">
            <h2 class="font-display text-base font-semibold text-ink">{{ __('The report will contain') }}</h2>

            <ul class="mt-5 space-y-4 text-sm">
                <li class="flex gap-3">
                    <x-notice-icon tone="teal" icon="user" size="sm" />
                    <div><p class="font-medium text-ink">{{ __('Child details') }}</p><p class="text-ink-muted">{{ $child->display_name }} · {{ __('born :date (:age months)', ['date' => $child->date_of_birth->format('j M Y'), 'age' => $ageInMonths]) }}</p></div>
                </li>
                <li class="flex gap-3">
                    <x-notice-icon tone="info" icon="clipboard-document-check" size="sm" />
                    <div>
                        <p class="font-medium text-ink">{{ trans_choice(':count M-CHAT-R screening|:count M-CHAT-R screenings', $assessments->count()) }}</p>
                        <p class="text-ink-muted">{{ __('Labelled "Official M-CHAT-R · parent report", with score, interpretation, rules applied, Follow-Up results and follow-up status') }}{{ $includeAnswers ? __(', plus the answers to every question') : '' }}.</p>
                    </div>
                </li>
                <li class="flex gap-3">
                    <x-notice-icon tone="peach" icon="calendar" size="sm" />
                    <div><p class="font-medium text-ink">{{ trans_choice(':count appointment|:count appointments', $appointments->count()) }}</p><p class="text-ink-muted">{{ __('Labelled "Recorded by the parent", with status and outcome notes.') }}</p></div>
                </li>
                @if ($includeObservations)
                    <li class="flex gap-3">
                        <x-notice-icon tone="lavender" icon="document-text" size="sm" />
                        <div>
                            <p class="font-medium text-ink">{{ trans_choice(':count observation|:count observations', $observations->count()) }}</p>
                            <p class="text-ink-muted">{{ __('Each labelled with the observer\'s name and role, environment and date, exactly as submitted, and marked as not part of the M-CHAT-R score.') }}</p>
                        </div>
                    </li>
                @endif
                <li class="flex gap-3">
                    <x-notice-icon icon="shield-check" size="sm" />
                    <div><p class="font-medium text-ink">{{ __('Disclaimer and copyright') }}</p><p class="text-ink-muted">{{ __('A note for the professional that this is screening support, not a diagnosis, and the M-CHAT-R/F copyright notice.') }}</p></div>
                </li>
            </ul>

            <div class="mt-6 flex items-center gap-3 rounded-xl border border-dashed border-line-strong bg-surface-muted p-4 text-sm text-ink-soft">
                <flux:icon.printer class="shrink-0 text-ink-muted" />
                {{ __('Formal A4 layout in black and white, with a reference number, signature lines and space for the professional\'s notes.') }}
            </div>
        </div>
    </div>
</div>
