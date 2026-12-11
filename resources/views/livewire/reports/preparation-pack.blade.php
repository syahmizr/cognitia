<div class="mx-auto w-full max-w-5xl space-y-8">
    <x-page-header :heading="__('Prepare for your appointment')"
        :subheading="__('Choose exactly what to take to the professional, check the preview, then download a PDF. Nothing is sent to anyone.')" />

    @if ($appointment)
        <p class="rounded-2xl bg-child-soft p-4 text-ink">
            {{ __('For :type on :date', ['type' => $appointment->type->label(), 'date' => $appointment->scheduled_at->translatedFormat('j M Y, g:i a')]) }}@if ($appointment->provider), {{ $appointment->provider }}@endif
        </p>
    @endif

    <div class="grid gap-8 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.1fr)] lg:items-start">
        <form wire:submit="download" class="space-y-6">
            <fieldset class="space-y-3 rounded-[1.5rem] border border-line bg-surface p-5">
                <legend class="px-1 font-display text-lg text-ink">{{ __('About your child') }}</legend>
                <flux:checkbox wire:model.live="includeProfile" :label="__('Name, date of birth, care setting and your notes')" />
                <flux:checkbox wire:model.live="includeHistory" :label="__('Developmental history (the Journey timeline)')" />
            </fieldset>

            <fieldset class="space-y-3 rounded-[1.5rem] border border-line bg-surface p-5">
                <legend class="px-1 font-display text-lg text-ink">{{ __('Screening summaries') }}</legend>
                @forelse ($allAssessments as $assessment)
                    <flux:checkbox wire:model.live="assessmentIds" :value="$assessment->id"
                        :label="$assessment->instrumentVersion->shortName().', '.$assessment->completed_at?->translatedFormat('j M Y')" />
                @empty
                    <flux:text>{{ __('No completed screenings yet.') }}</flux:text>
                @endforelse
            </fieldset>

            <fieldset class="space-y-3 rounded-[1.5rem] border border-line bg-surface p-5">
                <legend class="px-1 font-display text-lg text-ink">{{ __('Observations') }}</legend>
                @forelse ($allObservations as $observation)
                    <flux:checkbox wire:model.live="observationIds" :value="$observation->id"
                        :label="$observation->observed_on->translatedFormat('j M Y').', '.$observation->observer_role->label().', '.$observation->environment->label()" />
                @empty
                    <flux:text>{{ __('No observations yet.') }}</flux:text>
                @endforelse
            </fieldset>

            <fieldset class="space-y-3 rounded-[1.5rem] border border-line bg-surface p-5">
                <legend class="px-1 font-display text-lg text-ink">{{ __('Previous appointments') }}</legend>
                @forelse ($allAppointments as $past)
                    <flux:checkbox wire:model.live="appointmentIds" :value="$past->id"
                        :label="$past->type->label().', '.$past->scheduled_at->translatedFormat('j M Y')" />
                @empty
                    <flux:text>{{ __('No past appointments recorded.') }}</flux:text>
                @endforelse
            </fieldset>

            <flux:textarea wire:model.live.debounce.500ms="questions" :label="__('Questions for the professional (one per line)')" rows="4" />
            <flux:textarea wire:model.live.debounce.500ms="notes" :label="__('Anything else you want them to know')" rows="4" />

            <flux:button type="submit" variant="primary" icon="arrow-down-tray" wire:loading.attr="disabled">{{ __('Download PDF') }}</flux:button>
        </form>

        <section aria-labelledby="preview-heading" class="rounded-[1.5rem] border border-line bg-white p-6 text-sm text-zinc-900 shadow-xs lg:sticky lg:top-24 [&_h2]:mt-5 [&_h2]:border-b [&_h2]:border-zinc-400 [&_h2]:pb-1 [&_h2]:font-semibold [&_h2]:uppercase [&_h2]:tracking-wide [&_ol]:list-decimal [&_ol]:ps-5 [&_p]:mt-1.5 [&_table]:mt-2 [&_table]:w-full [&_td]:border [&_td]:border-zinc-300 [&_td]:p-1.5 [&_th]:border [&_th]:border-zinc-300 [&_th]:p-1.5 [&_th]:text-start [&_.pp-notice]:rounded-md [&_.pp-notice]:border [&_.pp-notice]:border-zinc-900 [&_.pp-notice]:p-3 [&_.pp-record]:mt-2 [&_.pp-record]:border [&_.pp-record]:border-zinc-300 [&_.pp-record]:p-2 [&_.pp-source]:text-xs [&_.pp-source]:italic [&_.pp-source]:text-zinc-600">
            <h2 id="preview-heading" class="!mt-0 !border-0 font-display text-lg !normal-case !tracking-normal">{{ __('Preview') }}</h2>
            @include('reports.partials.preparation-body', $preview)
        </section>
    </div>
</div>
