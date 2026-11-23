<div class="mx-auto w-full max-w-3xl animate-enter">
    <x-page-header :eyebrow="$instrument ? $instrument->name : __('Screening')" :heading="__('M-CHAT-R screening')" icon="clipboard-document-check"
        :subheading="__('A guided, parent-report screening checklist for :name.', ['name' => $child->display_name])" />

    <flux:error name="screening" class="mb-4" />

    {{-- Child, eligibility and last screening --}}
    <div class="grid gap-4 sm:grid-cols-3">
        <div class="c-card p-4">
            <div class="c-eyebrow">{{ __('Child') }}</div>
            <div class="mt-3 flex items-center gap-3">
                <flux:avatar size="sm" circle :name="$child->display_name" color="teal" />
                <div class="min-w-0">
                    <div class="truncate font-semibold text-ink">{{ $child->display_name }}</div>
                    <div class="text-sm text-ink-muted">{{ __(':age months old', ['age' => $ageInMonths]) }}</div>
                </div>
            </div>
        </div>

        <div class="c-card p-4">
            <div class="c-eyebrow">{{ __('Eligibility') }}</div>
            @if ($instrument)
                <div @class(['mt-3 flex items-center gap-1.5 font-semibold', 'text-success-ink' => $isEligible, 'text-warning-ink' => ! $isEligible])>
                    <flux:icon :name="$isEligible ? 'check-circle' : 'exclamation-triangle'" variant="mini" />
                    {{ $isEligible ? __('Eligible') : __('Not eligible') }}
                </div>
                <div class="text-sm text-ink-muted">{{ __('Valid for :min–:max months', ['min' => $instrument->min_age_months, 'max' => $instrument->max_age_months]) }}</div>
                @if ($window)
                    <div class="mt-1 text-xs text-ink-muted">
                        @if ($ageInMonths < $instrument->min_age_months)
                            {{ __('Eligible from :date', ['date' => $window['from']->format('j M Y')]) }}
                        @elseif ($isEligible)
                            {{ __('Eligible until :date', ['date' => $window['until']->format('j M Y')]) }}
                        @else
                            {{ __('Eligibility ended :date', ['date' => $window['until']->format('j M Y')]) }}
                        @endif
                    </div>
                @endif
            @else
                <div class="mt-3 font-semibold text-ink">—</div>
            @endif
        </div>

        <div class="c-card p-4">
            <div class="c-eyebrow">{{ __('Last screening') }}</div>
            @if ($lastCompleted)
                <div class="mt-3 flex items-center gap-2">
                    <span class="font-display text-xl font-semibold text-ink">{{ $lastCompleted->total_score }}<span class="text-sm font-normal text-ink-muted">/20</span></span>
                    @if ($lastCompleted->risk_level)
                        <flux:badge size="sm" :color="$lastCompleted->risk_level->color()" :icon="$lastCompleted->risk_level->icon()">{{ $lastCompleted->risk_level->label() }}</flux:badge>
                    @endif
                </div>
                <div class="text-sm text-ink-muted">{{ $lastCompleted->completed_at?->format('j M Y') }}</div>
            @else
                <div class="mt-3 font-semibold text-ink">{{ __('None yet') }}</div>
            @endif
        </div>
    </div>

    @if (! $isAvailable)
        <flux:callout variant="warning" icon="exclamation-triangle" class="mt-6">
            <flux:callout.heading>{{ __('Screening is not available') }}</flux:callout.heading>
            <flux:callout.text>{{ __('The administrator has not published an active screening instrument and rule set yet.') }}</flux:callout.text>
        </flux:callout>
    @elseif (! $isEligible && ! $draft && $ageInMonths < $instrument->min_age_months)
        <div class="c-card mt-6 p-6">
            <div class="flex gap-4">
                <x-notice-icon tone="info" icon="calendar" size="lg" />
                <div>
                    <h2 class="font-display text-lg font-semibold text-ink">{{ __(':name is not old enough for the M-CHAT-R yet', ['name' => $child->display_name]) }}</h2>
                    <p class="mt-2 text-sm leading-relaxed text-ink-soft">
                        {{ __('The M-CHAT-R is validated from :min months. :name can be screened from :date. Until then you can record observations, and if you are concerned please speak to a qualified healthcare professional.', ['min' => $instrument->min_age_months, 'name' => $child->display_name, 'date' => $window['from']->format('j M Y')]) }}
                    </p>
                    <flux:button :href="route('observations.create')" size="sm" icon="pencil-square" class="mt-4" wire:navigate>{{ __('Record an observation') }}</flux:button>
                </div>
            </div>
        </div>
    @elseif (! $isEligible && ! $draft)
        <div class="c-card mt-6 p-6">
            <div class="flex gap-4">
                <x-notice-icon tone="warning" icon="information-circle" size="lg" />
                <div>
                    <h2 class="font-display text-lg font-semibold text-ink">{{ __('The M-CHAT-R is not appropriate at this age') }}</h2>
                    <p class="mt-2 text-sm leading-relaxed text-ink-soft">
                        {{ __('The M-CHAT-R is validated only for children aged :min to :max months. :name is :age months old, so an official M-CHAT-R result cannot be produced. You can still record observations, and if you are concerned about your child\'s development please seek guidance from a qualified healthcare professional.', ['min' => $instrument->min_age_months, 'max' => $instrument->max_age_months, 'name' => $child->display_name, 'age' => $ageInMonths]) }}
                    </p>
                    <flux:button :href="route('observations.create')" size="sm" icon="pencil-square" class="mt-4" wire:navigate>{{ __('Record an observation') }}</flux:button>
                </div>
            </div>
        </div>
    @elseif ($draft)
        @php($draftPercent = $itemCount ? (int) round($draft->responses_count / $itemCount * 100) : 0)
        <div class="c-card mt-6 overflow-hidden">
            <div class="c-hero-gradient p-6">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="font-display text-lg font-semibold text-ink">{{ __('You have an unfinished screening') }}</h2>
                        <p class="text-sm text-ink-muted">{{ __('Started :date. Your answers have been saved.', ['date' => $draft->started_at?->format('j M Y, g:i a')]) }}</p>
                    </div>
                    <flux:badge color="amber" icon="pause-circle">{{ __(':done of :total answered', ['done' => $draft->responses_count, 'total' => $itemCount]) }}</flux:badge>
                </div>
                <div class="mt-5 h-2.5 overflow-hidden rounded-full bg-surface-sunken" role="progressbar" aria-valuemin="0" aria-valuemax="{{ $itemCount }}" aria-valuenow="{{ $draft->responses_count }}">
                    <div class="h-full rounded-full bg-linear-to-r from-teal-500 to-teal-700 transition-all duration-500 dark:from-teal-500 dark:to-teal-300" style="width: {{ $draftPercent }}%"></div>
                </div>
            </div>
            <div class="flex flex-wrap gap-2 border-t border-line p-4">
                <flux:button wire:click="start" variant="primary" icon="play">{{ __('Continue screening') }}</flux:button>
                <flux:modal.trigger name="discard-draft">
                    <flux:button variant="ghost" icon="trash">{{ __('Discard and start again') }}</flux:button>
                </flux:modal.trigger>
            </div>
        </div>

        <flux:modal name="discard-draft" class="md:w-96">
            <div class="space-y-6">
                <div>
                    <flux:heading size="lg">{{ __('Discard the unfinished screening?') }}</flux:heading>
                    <flux:text class="mt-2">{{ __('Your saved answers will be deleted. You can start a new screening afterwards.') }}</flux:text>
                </div>
                <div class="flex justify-end gap-2">
                    <flux:modal.close><flux:button variant="ghost">{{ __('Keep it') }}</flux:button></flux:modal.close>
                    <flux:button wire:click="discard" variant="danger">{{ __('Discard') }}</flux:button>
                </div>
            </div>
        </flux:modal>
    @else
        <div class="c-card mt-6 overflow-hidden">
            <div class="border-b border-line p-6">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="font-display text-lg font-semibold text-ink">{{ $instrument->name }}</h2>
                        <p class="text-sm text-ink-muted">{{ __('Version :version', ['version' => $instrument->version_label]) }}</p>
                    </div>
                    <div class="flex flex-wrap gap-1.5 text-xs">
                        @foreach ([['queue-list', trans_choice(':count question|:count questions', $itemCount)], ['clock', __('About 5 minutes')], ['cloud-arrow-up', __('Saved as you go')]] as [$icon, $label])
                            <span class="inline-flex items-center gap-1 rounded-full bg-surface-sunken px-2.5 py-1 font-medium text-ink-soft"><flux:icon :name="$icon" variant="micro" />{{ $label }}</span>
                        @endforeach
                    </div>
                </div>

                @if ($instrument->instructions)
                    <div class="mt-5 rounded-xl border border-line bg-surface-muted p-4">
                        <div class="mb-2 flex items-center gap-2 text-xs font-semibold uppercase tracking-wide text-ink-muted"><flux:icon.book-open variant="micro" />{{ __('Official instructions') }}</div>
                        <div class="whitespace-pre-line text-sm leading-relaxed text-ink-soft">{{ $instrument->instructions }}</div>
                    </div>
                @endif

                <ol class="mt-5 grid gap-3 text-sm sm:grid-cols-3">
                    @foreach ([__('Answer each question about how your child usually behaves.'), __('Move back and forward freely; you can stop and resume later.'), __('Review your answers, then submit for an explained preliminary result.')] as $step)
                        <li class="flex gap-3 rounded-xl border border-line p-3">
                            <span class="flex size-6 shrink-0 items-center justify-center rounded-full bg-accent-soft text-xs font-semibold text-accent-content">{{ $loop->iteration }}</span>
                            <span class="text-ink-soft">{{ $step }}</span>
                        </li>
                    @endforeach
                </ol>

                @if ($daysSinceLast !== null && $daysSinceLast < 30)
                    <flux:callout icon="information-circle" variant="secondary" class="mt-5">
                        <flux:callout.text>{{ trans_choice(':name was last screened :count day ago. Check the previous result and its follow-up before screening again.|:name was last screened :count days ago. Check the previous result and its follow-up before screening again.', $daysSinceLast, ['name' => $child->display_name]) }}</flux:callout.text>
                    </flux:callout>
                @endif
            </div>

            <form wire:submit="start" class="space-y-4 bg-surface-muted p-6">
                <flux:checkbox wire:model="confirmed" :label="__('I am :name\'s parent and I will answer about my child\'s usual behaviour.', ['name' => $child->display_name])" />
                <flux:error name="confirmed" />
                <flux:button type="submit" variant="primary" icon="play">{{ __('Start screening') }}</flux:button>
            </form>
        </div>
    @endif

    @if ($previous->isNotEmpty())
        <div class="mt-8">
            <div class="mb-3 flex items-center justify-between">
                <h2 class="font-display text-lg font-semibold text-ink">{{ __('Previous screenings') }}</h2>
                <flux:link :href="route('assessments.index')" wire:navigate class="text-sm">{{ __('All results') }}</flux:link>
            </div>
            <div class="c-card divide-y divide-line overflow-hidden">
                @foreach ($previous->take(5) as $assessment)
                    <a href="{{ route('assessments.show', $assessment) }}" wire:navigate wire:key="previous-{{ $assessment->id }}"
                        class="flex flex-wrap items-center gap-3 px-4 py-3 text-sm transition hover:bg-surface-muted">
                        <span class="w-24 text-ink-muted">{{ $assessment->completed_at?->format('j M Y') }}</span>
                        <span class="text-ink-muted">{{ __(':age mo', ['age' => $assessment->child_age_months]) }}</span>
                        @if ($assessment->risk_level)
                            <flux:badge size="sm" :color="$assessment->risk_level->color()" :icon="$assessment->risk_level->icon()">{{ $assessment->risk_level->label() }}</flux:badge>
                        @endif
                        <span class="font-medium text-ink">{{ $assessment->total_score }}/20</span>
                        <span class="ms-auto text-ink-soft">{{ $assessment->finalOutcome()?->label() }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    <x-screening-disclaimer class="mt-8" />
</div>
