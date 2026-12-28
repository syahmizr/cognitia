@php
    // The age map runs from birth to 13 years. Positions are percentages of that span.
    $spanMonths = 156;
    $at = fn (int $months): float => round(min(max($months, 0), $spanMonths) / $spanMonths * 100, 2);
    $mchatFrom = $mchat?->min_age_months ?? 16;
    $mchatTo = $mchat?->max_age_months ?? 30;
    $isAq = $code === \App\Models\InstrumentVersion::AQ_CHILD;
    $draftInstrument = $draft?->instrumentVersion;
    $languageNames = ['ms' => __('Bahasa Melayu'), 'en' => __('English')];
    $mchatLanguages = $mchatVersions->map(fn ($version) => $languageNames[$version->language] ?? strtoupper($version->language))->implode(', ');
    $aqLanguages = $aqVersions->map(fn ($version) => $languageNames[$version->language] ?? strtoupper($version->language))->implode(', ');
    $languageVersions = $isAq ? $aqVersions : $mchatVersions;

    $statusFor = function (bool $available, int $from, int $to) use ($ageInMonths): array {
        return match (true) {
            ! $available => ['none', __('Not available yet')],
            $ageInMonths >= $from && $ageInMonths <= $to => ['low', __('Eligible')],
            default => ['med', __('Not eligible')],
        };
    };
    [$mchatTone, $mchatStatus] = $statusFor($mchat !== null, $mchatFrom, $mchatTo);
    [$aqTone, $aqStatus] = $statusFor($aqChild !== null, $aqFrom, $aqTo);
@endphp

<div class="mx-auto w-full max-w-4xl space-y-10">
    {{-- Header --}}
    <section x-data="tilt(3)" aria-labelledby="screening-heading" class="c-tilt relative overflow-hidden rounded-[2rem] bg-screen-soft px-5 py-7 sm:px-10 sm:py-10">
        <x-illustration name="clipboard-check" class="c-bob pointer-events-none absolute -end-3 -bottom-4 hidden size-32 rotate-6 sm:block" aria-hidden="true" />
        <div class="relative flex flex-col items-start gap-4 sm:flex-row sm:items-center sm:gap-6 sm:pe-32">
            <x-child-avatar :child="$child" size="lg" class="ring-4 ring-surface max-sm:!size-14" />
            <div class="min-w-0">
                <h1 id="screening-heading" class="text-3xl text-ink sm:text-4xl">{{ __('Screening for :name', ['name' => $child->display_name]) }}</h1>
                <p class="mt-2 max-w-prose text-ink-soft">{{ __('A guided, parent-report screening checklist for :name.', ['name' => $child->display_name]) }} {{ __(':name is :age.', ['name' => $child->display_name, 'age' => \App\Models\ChildProfile::ageLabel($ageInMonths)]) }}</p>
            </div>
        </div>
    </section>

    <flux:error name="screening" />

    {{-- Which tool fits this age --}}
    <section aria-labelledby="tools-heading">
        <h2 id="tools-heading" class="text-xl text-ink">{{ __('Which screening fits :name\'s age', ['name' => $child->display_name]) }}</h2>
        <p class="mt-1 max-w-prose text-ink-soft">{{ __('Cognitia has two separate questionnaires for different ages. Each one is scored on its own and their results are never combined.') }}</p>

        <div class="mt-5 rounded-[1.5rem] border border-line bg-surface p-5 sm:p-6">
            <div class="relative pt-9 pb-7" role="img" aria-label="{{ __('Age map: the M-CHAT-R covers :from to :to months and the AQ-Child covers :aqFrom to :aqTo years; :name is :age.', ['from' => $mchatFrom, 'to' => $mchatTo, 'aqFrom' => intdiv($aqFrom, 12), 'aqTo' => intdiv($aqTo, 12), 'name' => $child->display_name, 'age' => \App\Models\ChildProfile::ageLabel($ageInMonths)]) }}">
                {{-- Child marker --}}
                <span class="absolute top-0 flex -translate-x-1/2 flex-col items-center" style="left: {{ $at($ageInMonths) }}%">
                    <span class="rounded-md bg-primary px-2 py-0.5 text-xs font-medium whitespace-nowrap text-on-primary">{{ $child->display_name }}</span>
                    <span class="h-3 w-0.5 bg-primary"></span>
                </span>
                <div class="relative h-4 rounded-full bg-surface-sunken">
                    <span class="absolute inset-y-0 rounded-full bg-screen" style="left: {{ $at($mchatFrom) }}%; width: {{ $at($mchatTo) - $at($mchatFrom) }}%"></span>
                    <span @class(['absolute inset-y-0 rounded-full', 'bg-child' => $aqChild, 'border-2 border-dashed border-child' => ! $aqChild]) style="left: {{ $at($aqFrom) }}%; width: {{ $at($aqTo) - $at($aqFrom) }}%"></span>
                    <span class="absolute top-1/2 size-5 -translate-x-1/2 -translate-y-1/2 rounded-full border-4 border-surface bg-primary" style="left: {{ $at($ageInMonths) }}%"></span>
                </div>
                <div class="absolute inset-x-0 bottom-0 flex justify-between text-xs text-ink-muted tabular-nums" aria-hidden="true">
                    <span>{{ __('Birth') }}</span><span>{{ __('2 yrs') }}</span><span class="max-sm:hidden">{{ __('4 yrs') }}</span><span>{{ __('6 yrs') }}</span><span class="max-sm:hidden">{{ __('8 yrs') }}</span><span>{{ __('10 yrs') }}</span><span>{{ __('12 yrs') }}</span>
                </div>
            </div>

            <ul class="mt-5 grid gap-3 sm:grid-cols-2">
                @foreach ([
                    [
                        'swatch' => 'bg-screen', 'tint' => 'bg-screen-soft', 'art' => 'baby', 'current' => ! $isAq,
                        'name' => 'M-CHAT-R/F', 'full' => $mchat?->name ?? __('Modified Checklist for Autism in Toddlers, Revised'),
                        'age' => __(':min to :max months', ['min' => $mchatFrom, 'max' => $mchatTo]),
                        'facts' => [trans_choice(':count question|:count questions', 20), __('Yes or no'), $mchatLanguages ?: __('Bahasa Melayu'), __('About 5 minutes')],
                        'about' => __('For toddlers. A parent answers yes or no about how the child usually behaves. Some results need a short Follow-Up interview with a professional.'),
                        'tone' => $mchatTone, 'status' => $mchatStatus,
                    ],
                    [
                        'swatch' => $aqChild ? 'bg-child' : 'border-2 border-dashed border-child', 'tint' => 'bg-child-soft', 'art' => 'book-open', 'current' => $isAq,
                        'name' => 'AQ-Child', 'full' => __('Autism Spectrum Quotient: Children\'s Version, 41-item version'),
                        'age' => __(':min to :max years', ['min' => intdiv($aqFrom, 12), 'max' => intdiv($aqTo, 12)]),
                        'facts' => [trans_choice(':count question|:count questions', $aqItemCount), __('Four answer choices'), $aqLanguages ?: __('Bahasa Melayu')],
                        'about' => $aqChild
                            ? __('For school-age children. A parent chooses how much they agree with each statement about the child.')
                            : __('For school-age children. The questions are ready; it will open once its scoring has been confirmed.'),
                        'tone' => $aqTone, 'status' => $aqStatus,
                    ],
                ] as $card)
                    <li @class(['flex gap-4 rounded-2xl p-4', $card['tint'] => $card['current'], 'bg-surface-muted' => ! $card['current']])>
                        <span class="flex size-12 shrink-0 items-center justify-center rounded-2xl bg-surface"><x-illustration :name="$card['art']" class="size-8" /></span>
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-x-2">
                                <span class="h-2.5 w-6 shrink-0 rounded-full {{ $card['swatch'] }}" aria-hidden="true"></span>
                                <h3 class="font-medium text-ink">{{ $card['name'] }}</h3>
                            </div>
                            <p class="text-sm text-ink-muted">{{ $card['full'] }}</p>
                            <p class="mt-1 text-sm font-medium text-ink">{{ __('Ages :range', ['range' => $card['age']]) }}</p>
                            <ul class="mt-2 flex flex-wrap gap-1.5">
                                @foreach ($card['facts'] as $fact)
                                    <li><x-meta>{{ $fact }}</x-meta></li>
                                @endforeach
                            </ul>
                            <p class="mt-2 text-sm text-ink-soft">{{ $card['about'] }}</p>
                            <p class="mt-2 text-sm font-medium">
                                @if ($card['tone'] === 'none')
                                    <span class="text-ink-muted">{{ $card['status'] }}</span>
                                @else
                                    <x-status :tone="$card['tone']" :label="$card['status']" />
                                @endif
                            </p>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- What happens now --}}
    @if ($draft)
        <section aria-labelledby="draft-heading" class="grid items-center gap-6 rounded-[1.5rem] border border-line bg-surface p-5 sm:grid-cols-[auto_1fr] sm:p-8">
            <x-progress-ring :value="$draft->responses_count" :max="max($itemCount, 1)" size="size-24" :label="__(':done of :total', ['done' => $draft->responses_count, 'total' => $itemCount])"><span class="font-display text-2xl text-ink tabular-nums">{{ $draft->responses_count }}</span><span class="text-xs text-ink-muted">{{ __('of :total', ['total' => $itemCount]) }}</span></x-progress-ring>
            <div>
                <h2 id="draft-heading" class="text-xl text-ink">{{ __('You have an unfinished screening') }}</h2>
                <p class="mt-1 text-ink-soft">{{ __('Started :date. Your answers have been saved.', ['date' => $draft->started_at?->translatedFormat('j M Y, g:i a')]) }}</p>
                <p class="mt-1 text-sm text-ink-muted">{{ __(':instrument in :language', ['instrument' => $draftInstrument->shortName(), 'language' => $draftInstrument->languageName()]) }}, {{ __(':done of :total answered', ['done' => $draft->responses_count, 'total' => $itemCount]) }}</p>
                <div class="mt-5 flex flex-wrap gap-2">
                    <flux:button wire:click="start" variant="primary" icon="play">{{ __('Continue screening') }}</flux:button>
                    <flux:modal.trigger name="discard-draft">
                        <flux:button variant="ghost" icon="trash">{{ __('Discard and start again') }}</flux:button>
                    </flux:modal.trigger>
                </div>
            </div>
        </section>

        <flux:modal name="discard-draft" class="md:w-96">
            <div class="space-y-6">
                <div>
                    <flux:heading size="lg">{{ __('Discard the unfinished screening?') }}</flux:heading>
                    <flux:text class="mt-2">{{ __('Your saved answers will be deleted. You can start a new screening afterwards.') }}</flux:text>
                </div>
                <div class="flex flex-wrap justify-end gap-2">
                    <flux:modal.close><flux:button variant="ghost">{{ __('Keep it') }}</flux:button></flux:modal.close>
                    <flux:button wire:click="discard" variant="danger">{{ __('Discard') }}</flux:button>
                </div>
            </div>
        </flux:modal>
    @elseif ($isAq && ! $aqChild)
        <section class="grid items-center gap-6 rounded-[1.5rem] bg-surface-muted p-5 sm:grid-cols-[auto_1fr] sm:p-8" role="status">
            <span class="flex size-20 items-center justify-center rounded-3xl bg-surface"><x-illustration name="book-open" class="size-14" /></span>
            <div>
                <h2 class="text-xl text-ink">{{ __('The AQ-Child is not available yet') }}</h2>
                <p class="mt-2 max-w-prose text-ink-soft">{{ __('The AQ-Child questionnaire for children aged :min to :max years is being prepared and will open once its scoring has been confirmed. You can still record observations, and if you are concerned about your child\'s development please speak to a qualified healthcare professional.', ['min' => intdiv($aqFrom, 12), 'max' => intdiv($aqTo, 12)]) }}</p>
                <flux:button :href="route('observations.create')" variant="primary" icon="pencil-square" class="mt-5" wire:navigate>{{ __('Record an observation') }}</flux:button>
            </div>
        </section>
    @elseif (! $isAvailable)
        <section class="flex items-start gap-4 rounded-[1.5rem] bg-watch-soft p-5 sm:p-6" role="status">
            <x-icon-circle icon="exclamation-triangle" tone="watch" />
            <div>
                <h2 class="text-xl text-ink">{{ __('Screening is not available') }}</h2>
                <p class="mt-1 text-ink-soft">{{ __('The administrator has not published an active screening instrument and rule set yet.') }}</p>
            </div>
        </section>
    @elseif (! $isEligible)
        <section class="grid items-center gap-6 rounded-[1.5rem] bg-surface-muted p-5 sm:grid-cols-[auto_1fr] sm:p-8">
            <span class="flex size-20 items-center justify-center rounded-3xl bg-surface"><x-illustration :name="$ageInMonths < $mchatFrom ? 'sprout' : 'file-text'" class="size-14" /></span>
            <div>
                @if ($ageInMonths < $mchatFrom)
                    <h2 class="text-xl text-ink">{{ __(':name is not old enough for the M-CHAT-R yet', ['name' => $child->display_name]) }}</h2>
                    <p class="mt-2 max-w-prose text-ink-soft">{{ __('The M-CHAT-R is validated from :min months. :name can be screened from :date. Until then you can record observations, and if you are concerned please speak to a qualified healthcare professional.', ['min' => $mchatFrom, 'name' => $child->display_name, 'date' => $mchatWindow['from']->translatedFormat('j M Y')]) }}</p>
                @elseif ($ageInMonths > $aqTo)
                    <h2 class="text-xl text-ink">{{ __('No screening questionnaire in Cognitia fits this age') }}</h2>
                    <p class="mt-2 max-w-prose text-ink-soft">{{ __('Cognitia\'s questionnaires cover :mchatFrom to :mchatTo months (M-CHAT-R) and :aqFrom to :aqTo years (AQ-Child). :name is :age. You can still record observations, and if you are concerned about your child\'s development please seek guidance from a qualified healthcare professional.', ['mchatFrom' => $mchatFrom, 'mchatTo' => $mchatTo, 'aqFrom' => intdiv($aqFrom, 12), 'aqTo' => intdiv($aqTo, 12), 'name' => $child->display_name, 'age' => \App\Models\ChildProfile::ageLabel($ageInMonths)]) }}</p>
                @else
                    <h2 class="text-xl text-ink">{{ __('The M-CHAT-R is not appropriate at this age') }}</h2>
                    <p class="mt-2 max-w-prose text-ink-soft">{{ __('The M-CHAT-R is validated only for children aged :min to :max months. :name is :age, so an official M-CHAT-R result cannot be produced. You can still record observations, and if you are concerned about your child\'s development please seek guidance from a qualified healthcare professional.', ['min' => $mchatFrom, 'max' => $mchatTo, 'name' => $child->display_name, 'age' => \App\Models\ChildProfile::ageLabel($ageInMonths)]) }}</p>
                    <p class="mt-2 max-w-prose text-sm text-ink-muted">{{ __('The AQ-Child can be used from age :min.', ['min' => intdiv($aqFrom, 12)]) }}</p>
                @endif
                <flux:button :href="route('observations.create')" variant="primary" icon="pencil-square" class="mt-5" wire:navigate>{{ __('Record an observation') }}</flux:button>
            </div>
        </section>
    @else
        <section aria-labelledby="start-heading" class="overflow-hidden rounded-[1.5rem] border border-line bg-surface">
            <div class="p-5 sm:p-8">
                <h2 id="start-heading" class="text-xl text-ink">{{ __('Before you start the :instrument', ['instrument' => $instrument->shortName()]) }}</h2>
                <ul class="mt-3 flex flex-wrap gap-2">
                    <li><x-meta>{{ trans_choice(':count question|:count questions', $itemCount) }}</x-meta></li>
                    @unless ($isAq)
                        <li><x-meta>{{ __('About 5 minutes') }}</x-meta></li>
                    @endunless
                    <li><x-meta>{{ __('Saved as you go') }}</x-meta></li>
                    <li><x-meta>{{ __('Version :version', ['version' => $instrument->version_label]) }}</x-meta></li>
                </ul>

                <ol class="mt-6 grid gap-4 sm:grid-cols-3">
                    @foreach ([
                        ['smile', $isAq ? __('For each statement, choose how much you agree, thinking about how your child usually is.') : __('Answer each question about how your child usually behaves.')],
                        ['blocks', __('Move back and forward freely; you can stop and resume later.')],
                        ['clipboard-check', __('Review your answers, then submit for an explained preliminary result.')],
                    ] as [$art, $step])
                        <li class="flex gap-3 sm:flex-col">
                            <span @class(['relative flex size-14 shrink-0 items-center justify-center rounded-2xl', 'bg-child-soft' => $isAq, 'bg-screen-soft' => ! $isAq])>
                                <x-illustration :name="$art" class="size-9" />
                                <span class="absolute -end-1.5 -top-1.5 flex size-6 items-center justify-center rounded-full bg-primary font-display text-sm text-on-primary">{{ $loop->iteration }}</span>
                            </span>
                            <span class="text-[0.9375rem] text-ink-soft">{{ $step }}</span>
                        </li>
                    @endforeach
                </ol>

                @if ($instrument->instructions)
                    <x-help :title="__('Official instructions')" icon="book-open" tone="screening" class="mt-6">
                        <div class="whitespace-pre-line" lang="{{ $instrument->language }}">{{ $instrument->instructions }}</div>
                    </x-help>
                @endif

                @if ($daysSinceLast !== null && $daysSinceLast < 30)
                    <p class="mt-6 flex gap-3 rounded-2xl bg-watch-soft p-4 text-[0.9375rem] text-ink-soft">
                        <flux:icon.information-circle variant="mini" class="mt-0.5 size-5 shrink-0 text-watch-ink" aria-hidden="true" />
                        {{ trans_choice(':name was last screened :count day ago. Check the previous result and its follow-up before screening again.|:name was last screened :count days ago. Check the previous result and its follow-up before screening again.', $daysSinceLast, ['name' => $child->display_name]) }}
                    </p>
                @endif
            </div>

            <form wire:submit="start" class="space-y-5 border-t border-line bg-surface-muted p-5 sm:p-8">
                @if ($languageVersions->count() > 1)
                    <fieldset>
                        <legend class="font-medium text-ink">{{ __('Questionnaire language') }}</legend>
                        <p class="mt-1 text-sm text-ink-muted">{{ $isAq ? __('Both have the same 41 statements and are scored the same way. The language stays the same until you submit.') : __('Both are the official M-CHAT-R and are scored the same way. The language stays the same until you submit.') }}</p>
                        <div class="mt-3 grid gap-2 sm:grid-cols-2">
                            @foreach ($languageVersions as $version)
                                <label class="flex min-h-14 cursor-pointer items-center gap-3 rounded-2xl border-2 border-line bg-surface px-4 transition-colors has-checked:border-primary has-focus-visible:outline-3 has-focus-visible:outline-offset-2 has-focus-visible:outline-focus">
                                    <input type="radio" wire:model.live="language" value="{{ $version->language }}" class="size-4 accent-[var(--color-primary)]">
                                    <span class="font-medium text-ink">{{ $languageNames[$version->language] ?? strtoupper($version->language) }}</span>
                                </label>
                            @endforeach
                        </div>
                        <flux:error name="language" />
                    </fieldset>
                @elseif ($isAq)
                    <p class="flex items-center gap-2 text-sm text-ink-muted"><flux:icon.language variant="micro" class="size-4" aria-hidden="true" />{{ __('The AQ-Child questions are in :language.', ['language' => $aqLanguages]) }}</p>
                @endif
                <flux:checkbox wire:model="confirmed" :label="__('I am :name\'s parent and I will answer about my child\'s usual behaviour.', ['name' => $child->display_name])" />
                <flux:button type="submit" variant="primary" icon="play">{{ __('Start screening') }}</flux:button>
            </form>
        </section>
    @endif

    @if ($previous->isNotEmpty())
        <section aria-labelledby="previous-heading">
            <div class="flex flex-wrap items-baseline justify-between gap-x-6 gap-y-2">
                <h2 id="previous-heading" class="text-xl text-ink">{{ __('Previous screenings') }}</h2>
                <a href="{{ route('assessments.index') }}" wire:navigate class="inline-flex min-h-11 items-center gap-1 font-medium text-ink underline underline-offset-4 hover:decoration-transparent">{{ __('All results') }}</a>
            </div>
            <ul class="c-ruled mt-2">
                @foreach ($previous->take(5) as $assessment)
                    <li wire:key="previous-{{ $assessment->id }}">
                        <a href="{{ route('assessments.show', $assessment) }}" wire:navigate class="group -mx-2 flex flex-wrap items-center gap-x-5 gap-y-1 rounded-xl px-2 py-4 transition-colors hover:bg-surface-muted">
                            <span class="w-16 font-display text-2xl text-ink tabular-nums">{{ $assessment->total_score }}<span class="text-sm text-ink-muted">/{{ $assessment->maxScore() }}</span></span>
                            <span class="min-w-0 flex-1">
                                <span class="flex flex-wrap items-center gap-x-3">
                                    <span class="font-medium text-ink">{{ $assessment->completed_at?->translatedFormat('j M Y') }}</span>
                                    <x-assessment-status :assessment="$assessment" class="text-sm" />
                                </span>
                                <span class="block text-sm text-ink-muted">{{ $assessment->instrumentVersion->shortName() }}, {{ __('Age :age months', ['age' => $assessment->child_age_months]) }}@if ($assessment->finalOutcome()), {{ $assessment->finalOutcome()->label() }}@endif</span>
                            </span>
                            <flux:icon.chevron-right variant="mini" class="size-5 text-ink-muted transition-transform group-hover:translate-x-0.5" aria-hidden="true" />
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    <x-screening-disclaimer />
</div>
