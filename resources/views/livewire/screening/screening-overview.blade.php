@php
    // The age map runs from birth to 12 years. Positions are percentages of that span.
    $spanMonths = 144;
    $at = fn (int $months): float => round(min(max($months, 0), $spanMonths) / $spanMonths * 100, 2);
    $mchatFrom = $instrument?->min_age_months ?? 16;
    $mchatTo = $instrument?->max_age_months ?? 30;
@endphp

<div class="mx-auto w-full max-w-4xl space-y-10">
    {{-- Header --}}
    <section x-data="tilt(3)" aria-labelledby="screening-heading" class="c-tilt relative overflow-hidden rounded-[2rem] bg-screen-soft px-5 py-7 sm:px-10 sm:py-10">
        <x-illustration name="clipboard-check" class="c-bob pointer-events-none absolute -end-3 -bottom-4 hidden size-32 rotate-6 sm:block" aria-hidden="true" />
        <div class="relative flex flex-col items-start gap-4 sm:flex-row sm:items-center sm:gap-6 sm:pe-32">
            <x-child-avatar :child="$child" size="lg" class="ring-4 ring-surface max-sm:!size-14" />
            <div class="min-w-0">
                <h1 id="screening-heading" class="text-3xl text-ink sm:text-4xl">{{ __('Screening for :name', ['name' => $child->display_name]) }}</h1>
                <p class="mt-2 max-w-prose text-ink-soft">{{ __('A guided, parent-report screening checklist for :name.', ['name' => $child->display_name]) }} {{ __(':name is :age months old.', ['name' => $child->display_name, 'age' => $ageInMonths]) }}</p>
            </div>
        </div>
    </section>

    <flux:error name="screening" />

    {{-- Which tool fits this age --}}
    <section aria-labelledby="tools-heading">
        <h2 id="tools-heading" class="text-xl text-ink">{{ __('Which screening fits :name\'s age', ['name' => $child->display_name]) }}</h2>

        <div class="mt-5 rounded-[1.5rem] border border-line bg-surface p-5 sm:p-6">
            <div class="relative pt-9 pb-7" role="img" aria-label="{{ __('Age map: the M-CHAT-R covers :from to :to months; :name is :age months old.', ['from' => $mchatFrom, 'to' => $mchatTo, 'name' => $child->display_name, 'age' => $ageInMonths]) }}">
                {{-- Child marker --}}
                <span class="absolute top-0 flex -translate-x-1/2 flex-col items-center" style="left: {{ $at($ageInMonths) }}%">
                    <span class="rounded-md bg-primary px-2 py-0.5 text-xs font-medium whitespace-nowrap text-on-primary">{{ $child->display_name }}</span>
                    <span class="h-3 w-0.5 bg-primary"></span>
                </span>
                <div class="relative h-4 rounded-full bg-surface-sunken">
                    <span class="absolute inset-y-0 rounded-full bg-screen" style="left: {{ $at($mchatFrom) }}%; width: {{ $at($mchatTo) - $at($mchatFrom) }}%"></span>
                    <span class="absolute inset-y-0 rounded-full border-2 border-dashed border-line-strong" style="left: {{ $at(48) }}%; width: {{ $at(143) - $at(48) }}%"></span>
                    <span class="absolute top-1/2 size-5 -translate-x-1/2 -translate-y-1/2 rounded-full border-4 border-surface bg-primary" style="left: {{ $at($ageInMonths) }}%"></span>
                </div>
                <div class="absolute inset-x-0 bottom-0 flex justify-between text-xs text-ink-muted tabular-nums" aria-hidden="true">
                    <span>{{ __('Birth') }}</span><span>{{ __('2 yrs') }}</span><span class="max-sm:hidden">{{ __('4 yrs') }}</span><span>{{ __('6 yrs') }}</span><span class="max-sm:hidden">{{ __('8 yrs') }}</span><span>{{ __('10 yrs') }}</span><span>{{ __('12 yrs') }}</span>
                </div>
            </div>

            <ul class="mt-5 grid gap-3 sm:grid-cols-2">
                <li @class(['flex gap-4 rounded-2xl p-4', 'bg-screen-soft' => $isEligible, 'bg-surface-muted' => ! $isEligible])>
                    <span class="mt-1 h-4 w-8 shrink-0 rounded-full bg-screen" aria-hidden="true"></span>
                    <div class="min-w-0">
                        <h3 class="font-medium text-ink">{{ $instrument?->name ?? __('M-CHAT-R/F') }}</h3>
                        <p class="text-sm text-ink-muted">{{ __('Valid for :min to :max months', ['min' => $mchatFrom, 'max' => $mchatTo]) }}</p>
                        <p class="mt-2 text-sm font-medium">
                            @if (! $instrument)
                                <span class="text-ink-muted">{{ __('Not published yet') }}</span>
                            @elseif ($isEligible)
                                <x-status tone="low" :label="__('Eligible')" />
                                @if ($window)<span class="block font-normal text-ink-muted">{{ __('Eligible until :date', ['date' => $window['until']->translatedFormat('j M Y')]) }}</span>@endif
                            @elseif ($ageInMonths < $mchatFrom)
                                <x-status tone="med" :label="__('Not eligible')" />
                                @if ($window)<span class="block font-normal text-ink-muted">{{ __('Eligible from :date', ['date' => $window['from']->translatedFormat('j M Y')]) }}</span>@endif
                            @else
                                <x-status tone="med" :label="__('Not eligible')" />
                                @if ($window)<span class="block font-normal text-ink-muted">{{ __('Eligibility ended :date', ['date' => $window['until']->translatedFormat('j M Y')]) }}</span>@endif
                            @endif
                        </p>
                    </div>
                </li>
                <li class="flex gap-4 rounded-2xl bg-surface-muted p-4">
                    <span class="mt-1 h-4 w-8 shrink-0 rounded-full border-2 border-dashed border-line-strong" aria-hidden="true"></span>
                    <div class="min-w-0">
                        <h3 class="font-medium text-ink">{{ __('AQ-Child') }}</h3>
                        <p class="text-sm text-ink-muted">{{ __('For children aged 4 to 11 years') }}</p>
                        <p class="mt-2 text-sm text-ink-muted">{{ __('Not available in Cognitia yet. It will be added only once its licensed questions and scoring have been provided.') }}</p>
                    </div>
                </li>
            </ul>
        </div>
    </section>

    {{-- What happens now --}}
    @if (! $isAvailable)
        <section class="flex items-start gap-4 rounded-[1.5rem] bg-watch-soft p-5 sm:p-6" role="status">
            <x-icon-circle icon="exclamation-triangle" tone="watch" />
            <div>
                <h2 class="text-xl text-ink">{{ __('Screening is not available') }}</h2>
                <p class="mt-1 text-ink-soft">{{ __('The administrator has not published an active screening instrument and rule set yet.') }}</p>
            </div>
        </section>
    @elseif (! $isEligible && ! $draft)
        <section class="grid items-center gap-6 rounded-[1.5rem] bg-surface-muted p-5 sm:grid-cols-[auto_1fr] sm:p-8">
            <span class="flex size-20 items-center justify-center rounded-3xl bg-surface"><x-illustration :name="$ageInMonths < $instrument->min_age_months ? 'sprout' : 'file-text'" class="size-14" /></span>
            <div>
                @if ($ageInMonths < $instrument->min_age_months)
                    <h2 class="text-xl text-ink">{{ __(':name is not old enough for the M-CHAT-R yet', ['name' => $child->display_name]) }}</h2>
                    <p class="mt-2 max-w-prose text-ink-soft">{{ __('The M-CHAT-R is validated from :min months. :name can be screened from :date. Until then you can record observations, and if you are concerned please speak to a qualified healthcare professional.', ['min' => $instrument->min_age_months, 'name' => $child->display_name, 'date' => $window['from']->translatedFormat('j M Y')]) }}</p>
                @else
                    <h2 class="text-xl text-ink">{{ __('The M-CHAT-R is not appropriate at this age') }}</h2>
                    <p class="mt-2 max-w-prose text-ink-soft">{{ __('The M-CHAT-R is validated only for children aged :min to :max months. :name is :age months old, so an official M-CHAT-R result cannot be produced. You can still record observations, and if you are concerned about your child\'s development please seek guidance from a qualified healthcare professional.', ['min' => $instrument->min_age_months, 'max' => $instrument->max_age_months, 'name' => $child->display_name, 'age' => $ageInMonths]) }}</p>
                @endif
                <flux:button :href="route('observations.create')" variant="primary" icon="pencil-square" class="mt-5" wire:navigate>{{ __('Record an observation') }}</flux:button>
            </div>
        </section>
    @elseif ($draft)
        <section aria-labelledby="draft-heading" class="grid items-center gap-6 rounded-[1.5rem] border border-line bg-surface p-5 sm:grid-cols-[auto_1fr] sm:p-8">
            <x-progress-ring :value="$draft->responses_count" :max="max($itemCount, 1)" size="size-24" :label="__(':done of :total', ['done' => $draft->responses_count, 'total' => $itemCount])"><span class="font-display text-2xl text-ink tabular-nums">{{ $draft->responses_count }}</span><span class="text-xs text-ink-muted">{{ __('of :total', ['total' => $itemCount]) }}</span></x-progress-ring>
            <div>
                <h2 id="draft-heading" class="text-xl text-ink">{{ __('You have an unfinished screening') }}</h2>
                <p class="mt-1 text-ink-soft">{{ __('Started :date. Your answers have been saved.', ['date' => $draft->started_at?->translatedFormat('j M Y, g:i a')]) }}</p>
                <p class="mt-1 text-sm text-ink-muted">{{ __(':done of :total answered', ['done' => $draft->responses_count, 'total' => $itemCount]) }}</p>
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
    @else
        <section aria-labelledby="start-heading" class="overflow-hidden rounded-[1.5rem] border border-line bg-surface">
            <div class="p-5 sm:p-8">
                <h2 id="start-heading" class="text-xl text-ink">{{ __('Before you start') }}</h2>
                <ul class="mt-3 flex flex-wrap gap-2">
                    <li><x-meta>{{ trans_choice(':count question|:count questions', $itemCount) }}</x-meta></li>
                    <li><x-meta>{{ __('About 5 minutes') }}</x-meta></li>
                    <li><x-meta>{{ __('Saved as you go') }}</x-meta></li>
                    <li><x-meta>{{ __('Version :version', ['version' => $instrument->version_label]) }}</x-meta></li>
                </ul>

                <ol class="mt-6 grid gap-4 sm:grid-cols-3">
                    @foreach ([
                        ['smile', __('Answer each question about how your child usually behaves.')],
                        ['blocks', __('Move back and forward freely; you can stop and resume later.')],
                        ['clipboard-check', __('Review your answers, then submit for an explained preliminary result.')],
                    ] as [$art, $step])
                        <li class="flex gap-3 sm:flex-col">
                            <span class="relative flex size-14 shrink-0 items-center justify-center rounded-2xl bg-screen-soft">
                                <x-illustration :name="$art" class="size-9" />
                                <span class="absolute -end-1.5 -top-1.5 flex size-6 items-center justify-center rounded-full bg-primary font-display text-sm text-on-primary">{{ $loop->iteration }}</span>
                            </span>
                            <span class="text-[0.9375rem] text-ink-soft">{{ $step }}</span>
                        </li>
                    @endforeach
                </ol>

                @if ($instrument->instructions)
                    <x-help :title="__('Official instructions')" icon="book-open" tone="screening" class="mt-6">
                        <div class="whitespace-pre-line">{{ $instrument->instructions }}</div>
                    </x-help>
                @endif

                @if ($daysSinceLast !== null && $daysSinceLast < 30)
                    <p class="mt-6 flex gap-3 rounded-2xl bg-watch-soft p-4 text-[0.9375rem] text-ink-soft">
                        <flux:icon.information-circle variant="mini" class="mt-0.5 size-5 shrink-0 text-watch-ink" aria-hidden="true" />
                        {{ trans_choice(':name was last screened :count day ago. Check the previous result and its follow-up before screening again.|:name was last screened :count days ago. Check the previous result and its follow-up before screening again.', $daysSinceLast, ['name' => $child->display_name]) }}
                    </p>
                @endif
            </div>

            <form wire:submit="start" class="space-y-4 border-t border-line bg-surface-muted p-5 sm:p-8">
                <flux:checkbox wire:model="confirmed" :label="__('I am :name\'s parent and I will answer about my child\'s usual behaviour.', ['name' => $child->display_name])" />
                <flux:error name="confirmed" />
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
                            <span class="w-14 font-display text-2xl text-ink tabular-nums">{{ $assessment->total_score }}<span class="text-sm text-ink-muted">/20</span></span>
                            <span class="min-w-0 flex-1">
                                <span class="flex flex-wrap items-center gap-x-3">
                                    <span class="font-medium text-ink">{{ $assessment->completed_at?->translatedFormat('j M Y') }}</span>
                                    @if ($assessment->risk_level)
                                        <x-status :risk="$assessment->risk_level" class="text-sm" />
                                    @endif
                                </span>
                                <span class="block text-sm text-ink-muted">{{ __('Age :age months', ['age' => $assessment->child_age_months]) }}, {{ $assessment->finalOutcome()?->label() }}</span>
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
