{{--
    How the M-CHAT-R/F works, from the published two-stage procedure (Robins, Fein & Barton,
    2009). The wording repeats the score table; nothing here is a new rule.
--}}
<figure x-data="reveal" class="c-reveal" aria-labelledby="mchat-flow-caption">
    <ol class="c-stagger space-y-3">
        <li class="flex items-center gap-4 rounded-[1.5rem] bg-screen-soft p-4">
            <span class="relative flex size-14 shrink-0 items-center justify-center rounded-2xl bg-surface"><x-illustration name="clipboard-check" class="size-9" /><span class="absolute -end-1.5 -top-1.5 flex size-6 items-center justify-center rounded-full bg-primary font-display text-xs text-on-primary">1</span></span>
            <span><span class="block font-display text-lg text-ink">{{ __('Parent answers 20 Yes/No questions') }}</span><span class="block text-[0.9375rem] text-ink-soft">{{ __('Each answer that indicates risk scores one point.') }}</span></span>
        </li>
        <li class="flex justify-center" aria-hidden="true"><flux:icon.arrow-down class="size-6 text-ink-muted" /></li>
        <li class="rounded-[1.5rem] border-2 border-dashed border-line p-4">
            <p class="flex items-center gap-2 font-display text-lg text-ink"><span class="flex size-6 items-center justify-center rounded-full bg-primary font-display text-xs text-on-primary">2</span>{{ __('The total score gives one of three results') }}</p>
            <ul class="mt-3 grid gap-3 md:grid-cols-3">
                <li class="flex flex-col rounded-[1.25rem] bg-signal-soft p-4">
                    <span class="flex items-center gap-2 font-medium text-ink"><span class="size-2.5 rounded-full bg-signal" aria-hidden="true"></span>{{ __('Low') }} · <span class="tabular-nums">0–2</span></span>
                    <span class="mt-2 text-[0.9375rem] text-ink">{{ __('No further action unless surveillance indicates risk. If the child is younger than 24 months, screen again after 24 months.') }}</span>
                </li>
                <li class="flex flex-col rounded-[1.25rem] bg-watch-soft p-4">
                    <span class="flex items-center gap-2 font-medium text-ink"><span class="size-2.5 rounded-full bg-watch" aria-hidden="true"></span>{{ __('Medium') }} · <span class="tabular-nums">3–7</span></span>
                    <span class="mt-2 flex items-center gap-2 rounded-xl bg-surface px-3 py-2 text-[0.9375rem] font-medium text-ink"><x-illustration name="message-circle-more" class="size-7 shrink-0" />{{ __('Follow-Up interview with a trained professional') }}</span>
                    <span class="mt-2 text-[0.9375rem] text-ink">{{ __('If 2 or more items are still failed, the child screens positive and should be referred for evaluation.') }}</span>
                </li>
                <li class="flex flex-col rounded-[1.25rem] bg-error-soft p-4">
                    <span class="flex items-center gap-2 font-medium text-ink"><span class="size-2.5 rounded-full bg-error" aria-hidden="true"></span>{{ __('High') }} · <span class="tabular-nums">8–20</span></span>
                    <span class="mt-2 text-[0.9375rem] text-ink">{{ __('Refer immediately for diagnostic evaluation and early-intervention eligibility. The Follow-Up may be bypassed.') }}</span>
                </li>
            </ul>
        </li>
    </ol>
    <figcaption id="mchat-flow-caption" class="mt-3 text-sm text-ink-muted">{{ __('The two stages of the M-CHAT-R/F. A result is never a diagnosis.') }} {{ __('Source: M-CHAT-R/F scoring algorithm (Robins, Fein & Barton, 2009).') }}</figcaption>
</figure>
