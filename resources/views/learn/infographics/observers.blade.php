{{--
    How several people contribute to Cognitia, and how the parent stays in control. Describes
    Cognitia's own rules: observations stay separate and are never added to the M-CHAT-R score.
--}}
<figure x-data="reveal" class="c-reveal overflow-hidden rounded-[1.75rem] bg-surface-muted p-5 sm:p-7" aria-labelledby="observers-caption">
    <div class="grid items-center gap-4 md:grid-cols-[1fr_auto_1fr]">
        {{-- Who writes --}}
        <ul class="c-stagger grid gap-2">
            @foreach ([
                ['heart', 'bg-child-soft', __('Parent'), __('Answers the screening questionnaire and writes observations')],
                ['smile', 'bg-obs-soft', __('Caregiver'), __('For example a grandparent')],
                ['graduation-cap', 'bg-screen-soft', __('Educator'), __('For example a taska teacher')],
            ] as [$art, $tint, $role, $text])
                <li class="flex items-center gap-3 rounded-2xl bg-surface p-3">
                    <span class="flex size-12 shrink-0 items-center justify-center rounded-xl {{ $tint }}"><x-illustration :name="$art" class="size-8" /></span>
                    <span class="min-w-0"><span class="block font-medium text-ink">{{ $role }}</span><span class="block text-sm text-ink-soft">{{ $text }}</span></span>
                </li>
            @endforeach
        </ul>

        <span class="flex justify-center text-ink-muted" aria-hidden="true"><flux:icon.arrow-right class="size-7 max-md:rotate-90" /></span>

        {{-- Where it goes --}}
        <div class="grid gap-3">
            <div class="rounded-2xl bg-surface p-4">
                <p class="flex items-center gap-2 font-display text-lg text-ink"><x-illustration name="file-text" class="size-8" />{{ __('Journey') }}</p>
                <p class="mt-1 text-[0.9375rem] text-ink-soft">{{ __('Every observation stays independent and labelled with who wrote it.') }}</p>
                <div class="mt-3 flex gap-1.5" aria-hidden="true">
                    <span class="h-2 flex-1 rounded-full bg-child"></span><span class="h-2 flex-1 rounded-full bg-obs"></span><span class="h-2 flex-1 rounded-full bg-screen"></span>
                </div>
            </div>
            <div class="rounded-2xl border-2 border-dashed border-line p-4">
                <p class="flex items-center gap-2 font-display text-lg text-ink"><x-illustration name="clipboard-check" class="size-8" />{{ __('Screening result') }}</p>
                <p class="mt-1 text-[0.9375rem] text-ink-soft">{{ __('From the parent\'s answers only. Observations are never added to its score.') }}</p>
            </div>
        </div>
    </div>

    {{-- What observers can and cannot see --}}
    <div class="mt-5 grid gap-3 sm:grid-cols-2">
        <div class="flex gap-3 rounded-2xl bg-signal-soft p-4">
            <flux:icon.eye variant="mini" class="mt-0.5 size-5 shrink-0 text-signal" aria-hidden="true" />
            <p class="text-[0.9375rem] text-ink"><span class="font-medium">{{ __('Observers can see') }}:</span> {{ __('the child\'s name and age, and their own observations.') }}</p>
        </div>
        <div class="flex gap-3 rounded-2xl bg-error-soft p-4">
            <flux:icon.eye-slash variant="mini" class="mt-0.5 size-5 shrink-0 text-error-ink" aria-hidden="true" />
            <p class="text-[0.9375rem] text-ink"><span class="font-medium">{{ __('Observers cannot see') }}:</span> {{ __('screening results, your notes or other observers\' reports.') }}</p>
        </div>
    </div>
    <figcaption id="observers-caption" class="mt-3 flex items-center gap-2 text-sm text-ink-muted">
        <flux:icon.key variant="micro" class="size-4" aria-hidden="true" />{{ __('The parent invites each observer and can remove their access at any time.') }}
    </figcaption>
</figure>
