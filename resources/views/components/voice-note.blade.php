{{--
    The voice-note way of recording an observation: the observer describes, in their own voice,
    what the child did. Recording starts only on request, stops after three minutes, and is attached to the
    observation only when the form is submitted. It is stored privately with the observation.
--}}
@php
    $maxSeconds = \App\Livewire\Observations\CreateObservation::VOICE_NOTE_MAX_SECONDS;
@endphp

<div x-data="voiceNote({{ $maxSeconds }})" {{ $attributes->class('rounded-[1.25rem] border border-line bg-surface p-4') }}>
    <p class="flex items-center gap-2 font-medium text-ink"><flux:icon.microphone variant="mini" class="size-5 text-ink-muted" aria-hidden="true" />{{ __('Your voice note') }}</p>
    <p class="mt-1 text-sm text-ink-soft">{{ __('Describe in your own voice what you saw the child do: what happened, where, and how the child responded. Up to three minutes. Record yourself, not the child.') }}</p>

    <template x-if="! supported">
        <p class="mt-3 text-sm text-ink-muted">{{ __('Voice notes are not available in this browser. Choose "Write it" instead.') }}</p>
    </template>

    <template x-if="supported">
        <div class="mt-3 space-y-3">
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" x-show="state === 'idle'" x-on:click="start()" class="inline-flex min-h-11 items-center gap-1.5 rounded-full bg-primary px-4 text-sm font-medium text-on-primary">
                    <flux:icon.microphone variant="micro" class="size-4" aria-hidden="true" />{{ __('Start recording') }}
                </button>
                <button type="button" x-show="state === 'recording'" x-cloak x-on:click="stop()" class="inline-flex min-h-11 items-center gap-2 rounded-full bg-primary px-4 text-sm font-medium text-on-primary">
                    <span class="size-2.5 animate-pulse rounded-full bg-red-400" aria-hidden="true"></span>{{ __('Stop recording') }}
                </button>
                <span x-show="state === 'recording'" x-cloak class="tabular-nums text-sm text-ink-soft" role="status">
                    {{ __('Recording') }} <span x-text="clock"></span> / {{ sprintf('%d:%02d', intdiv($maxSeconds, 60), $maxSeconds % 60) }}
                </span>
            </div>

            <label x-show="microphones.length > 1 && state !== 'recorded'" x-cloak class="flex flex-wrap items-center gap-2 text-sm text-ink-soft">
                <span>{{ __('Microphone') }}</span>
                <select x-model="microphoneId" x-on:change="switchMicrophone()" class="min-h-10 max-w-full rounded-full border border-line bg-surface px-3 text-ink">
                    <template x-for="microphone in microphones" :key="microphone.deviceId">
                        <option :value="microphone.deviceId" x-text="microphone.label || @js(__('Microphone'))"></option>
                    </template>
                </select>
                <span x-show="state === 'idle' && microphones.length > 1" class="basis-full text-xs text-ink-muted">{{ __('Changing the microphone stops the recording. Press Start recording again.') }}</span>
            </label>

            <div x-show="state === 'recording'" x-cloak class="rounded-2xl bg-obs-soft px-3 py-2">
                <canvas x-ref="wave" class="block h-14 w-full text-obs-ink" aria-hidden="true"></canvas>
                <p class="mt-1 flex items-center gap-1.5 text-sm" aria-live="polite">
                    <span x-show="hearing" class="flex items-center gap-1.5 text-ink-soft"><flux:icon.check-circle variant="micro" class="size-4 text-obs-ink" aria-hidden="true" />{{ __('We can hear you.') }}</span>
                    <span x-show="silent" class="flex items-center gap-1.5 text-ink"><flux:icon.exclamation-triangle variant="micro" class="size-4 text-watch-ink" aria-hidden="true" />{{ __('No sound is coming in. Check that the right microphone is on and not muted, then speak a little louder.') }}</span>
                    <span x-show="! hearing && ! silent" class="text-ink-muted">{{ __('Start speaking...') }}</span>
                </p>
            </div>

            <div x-show="state === 'recorded'" x-cloak class="flex flex-wrap items-center gap-3">
                <audio x-bind:src="preview" controls class="h-10 max-w-full"></audio>
                <span class="text-sm text-ink-muted" x-show="uploading" role="status">{{ __('Attaching...') }}</span>
                <span class="text-sm text-ink-soft" x-show="! uploading && ! error" role="status">{{ __('Ready. It is sent with the observation when you submit.') }}</span>
                <button type="button" x-on:click="discard()" class="inline-flex min-h-10 items-center gap-1.5 rounded-full bg-surface-muted px-3.5 text-sm font-medium text-ink">
                    <flux:icon.trash variant="micro" class="size-4" aria-hidden="true" />{{ __('Delete and record again') }}
                </button>
            </div>

            <p x-show="error === 'denied'" x-cloak class="text-sm text-ink-muted" role="status">{{ __('The microphone is blocked. You can allow it in your browser settings, or choose "Write it" instead.') }}</p>
            <p x-show="error === 'upload'" x-cloak class="text-sm text-ink-muted" role="status">{{ __('The voice note could not be attached. Please record it again.') }}</p>
            <flux:error name="voiceNote" />

            <p class="text-xs text-ink-muted">{{ __('The recording stays private: only the child\'s parent and you can play it. It is not used in any screening score.') }}</p>
        </div>
    </template>
</div>
