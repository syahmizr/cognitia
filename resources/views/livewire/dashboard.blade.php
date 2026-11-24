@php
    $firstName = auth()->user()->name;
    $greeting = match (true) {
        now()->hour < 12 => __('Good morning'),
        now()->hour < 18 => __('Good afternoon'),
        default => __('Good evening'),
    };
@endphp

<div class="w-full">
    @if ($child === null)
        {{-- ─── Onboarding: the account is not linked to a child yet ─── --}}
        <header class="flex items-center gap-5">
            <x-icon-circle icon="hand-raised" tone="teal" size="xl" class="max-sm:hidden" />
            <div class="min-w-0">
                <h1 class="font-display text-3xl font-bold tracking-[-0.03em] text-ink sm:text-4xl">{{ __('Welcome to Cognitia, :name', ['name' => $firstName]) }}</h1>
                <p class="mt-2 text-lg leading-relaxed text-ink-soft">{{ __('Let\'s get you set up. How will you be using Cognitia?') }}</p>
            </div>
        </header>

        @if ($pendingInvitations->isNotEmpty())
            <section class="mt-10 max-w-3xl" aria-labelledby="invitations-heading">
                <h2 id="invitations-heading" class="flex items-center gap-3 font-display text-xl font-bold text-ink">
                    <x-icon-circle icon="envelope-open" tone="sky" size="sm" />{{ __('Invitations for you') }}
                </h2>

                <div class="c-ruled mt-4">
                    @foreach ($pendingInvitations as $invitation)
                        <div wire:key="invitation-{{ $invitation->id }}" class="space-y-5 py-6">
                            <div>
                                <h3 class="font-display text-lg font-bold text-ink">{{ __(':parent invited you to observe :child', ['parent' => $invitation->inviter->name, 'child' => $invitation->child->display_name]) }}</h3>
                                <div class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-2 text-sm text-ink-muted">
                                    <x-source-badge :role="$invitation->role" />
                                    @if ($invitation->relationship_label)<span>{{ $invitation->relationship_label }}</span>@endif
                                    <span class="flex items-center gap-1.5"><flux:icon.clock variant="micro" aria-hidden="true" />{{ __('Expires :date', ['date' => $invitation->expires_at->format('j M Y')]) }}</span>
                                </div>
                            </div>

                            <x-privacy-acknowledgement />

                            <form wire:submit="acceptInvitation({{ $invitation->id }})" class="space-y-4">
                                <flux:checkbox wire:model="acknowledged" :label="__('I have read and agree to the privacy acknowledgement.')" />
                                <flux:error name="acknowledged" />
                                <flux:error name="invitation" />
                                <flux:button type="submit" variant="primary" icon="check">{{ __('Accept invitation') }}</flux:button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        <section class="mt-10 grid gap-6 md:grid-cols-2">
            <div class="c-card flex flex-col bg-surface-muted p-6 sm:p-8">
                <x-icon-circle icon="user-plus" tone="teal" size="lg" />
                <h2 class="mt-5 font-display text-xl font-bold text-ink">{{ __('I am the parent') }}</h2>
                <p class="mt-2 text-base leading-relaxed text-ink-soft">{{ __('Create your child\'s profile. You decide who can contribute observations, and you complete the M-CHAT-R screening.') }}</p>
                <ul class="mt-5 space-y-3 text-base text-ink-soft">
                    @foreach ([['clipboard-document-check', 'teal', __('Guided screening, one question at a time')], ['user-group', 'sand', __('Invite caregivers and educators')], ['document-arrow-down', 'sky', __('A shareable report for professionals')]] as [$icon, $tone, $point])
                        <li class="flex items-center gap-3"><x-icon-circle :icon="$icon" :tone="$tone" size="sm" />{{ $point }}</li>
                    @endforeach
                </ul>
                <p class="mt-5 text-sm text-ink-muted">{{ __('Each account is linked to one child. If you have more than one child, use a separate account for each.') }}</p>
                <div class="mt-auto pt-6">
                    <flux:button :href="route('child.create')" variant="primary" icon="plus" wire:navigate>{{ __('Create child profile') }}</flux:button>
                </div>
            </div>

            <div class="c-card flex flex-col p-6 sm:p-8">
                <x-icon-circle icon="envelope" tone="sky" size="lg" />
                <h2 class="mt-5 font-display text-xl font-bold text-ink">{{ __('I am a caregiver, educator or other observer') }}</h2>
                <p class="mt-2 text-base leading-relaxed text-ink-soft">{{ __('You need an invitation from the child\'s parent. Ask the parent to invite this email address:') }}</p>
                <p class="mt-4 flex w-fit items-center gap-2 rounded-lg border border-line bg-surface-muted px-3 py-2 text-base font-semibold break-all text-ink">
                    <flux:icon.at-symbol variant="mini" class="size-4 shrink-0 text-ink-muted" aria-hidden="true" />{{ auth()->user()->email }}
                </p>
                <p class="mt-auto flex items-center gap-2 pt-6 text-sm text-ink-muted"><flux:icon.bell variant="micro" aria-hidden="true" />{{ __('Invitations sent to this address appear on this page automatically.') }}</p>
            </div>
        </section>
    @else
        {{-- ─── Greeting ─── --}}
        <header class="flex flex-wrap items-center justify-between gap-x-8 gap-y-5">
            <div class="flex min-w-0 items-center gap-5">
                <flux:avatar size="xl" circle :name="$child->display_name" class="max-sm:hidden" />
                <div class="min-w-0">
                    <h1 class="font-display text-3xl font-bold tracking-[-0.03em] text-ink sm:text-4xl">{{ $greeting }}, {{ $firstName }}</h1>
                    <p class="mt-2 max-w-xl text-lg leading-relaxed text-ink-soft">
                        {{ $membership->isParent() ? __('Here is an overview of :name\'s screening and observations.', ['name' => $child->display_name]) : __('Thank you for helping :name\'s family see the bigger picture.', ['name' => $child->display_name]) }}
                    </p>
                </div>
            </div>
            @if ($membership->isParent())
                <flux:button :href="route('observations.create')" icon="pencil-square" wire:navigate>{{ __('New observation') }}</flux:button>
            @endif
        </header>

        @if ($membership->isParent())
            @php
                // The unfinished-screening notice repeats the card below it; every other notice stays.
                $draftUrl = $draft !== null ? route('screening.show', $draft) : null;
                $otherNotices = collect($notifications)->reject(fn (array $notice): bool => $draftUrl !== null && $notice['url'] === $draftUrl)->values();

                $journey = [
                    ['label' => __('Child profile'), 'detail' => __(':name, :age months old', ['name' => $child->display_name, 'age' => $ageInMonths]), 'icon' => 'user', 'state' => 'done', 'url' => route('child.show')],
                    match (true) {
                        $draft !== null => ['label' => __('M-CHAT-R screening'), 'detail' => __(':done of :total answered', ['done' => $draft->responses_count, 'total' => $itemCount]), 'icon' => 'clipboard-document-check', 'state' => 'current', 'url' => route('screening.show', $draft)],
                        $latestAssessment !== null => ['label' => __('M-CHAT-R screening'), 'detail' => __('Completed :date', ['date' => $latestAssessment->completed_at?->format('j M Y')]), 'icon' => 'clipboard-document-check', 'state' => 'done', 'url' => route('assessments.index')],
                        $isEligible => ['label' => __('M-CHAT-R screening'), 'detail' => __('Ready to start. It takes about 5 minutes.'), 'icon' => 'clipboard-document-check', 'state' => 'current', 'url' => route('screening.create')],
                        default => ['label' => __('M-CHAT-R screening'), 'detail' => __('Not available at this age'), 'icon' => 'clipboard-document-check', 'state' => 'upcoming', 'url' => route('screening.create')],
                    },
                    $latestAssessment !== null
                        ? ['label' => __('Result'), 'detail' => $latestAssessment->risk_level?->label() ?? (string) $latestAssessment->finalOutcome()?->label(), 'icon' => 'chart-bar', 'state' => 'done', 'url' => route('assessments.show', $latestAssessment)]
                        : ['label' => __('Result'), 'detail' => __('Shown as soon as the screening is finished'), 'icon' => 'chart-bar', 'state' => 'upcoming', 'url' => null],
                    $followupStatus !== null
                        ? ['label' => __('Follow-up'), 'detail' => $followupStatus['label'], 'icon' => 'calendar-days', 'state' => match ($followupStatus['tone']) { 'green' => 'done', 'amber' => 'attention', default => 'current' }, 'url' => route('appointments.index')]
                        : ['label' => __('Follow-up'), 'detail' => __('Depends on the result'), 'icon' => 'calendar-days', 'state' => 'upcoming', 'url' => null],
                ];

                $storyKinds = $timeline->groupBy(fn (array $entry): string => in_array($entry['kind'], ['screening', 'followup'], true) ? 'screening' : $entry['kind'])->map->count();
            @endphp

            <x-journey :steps="$journey" :heading="__(':name\'s screening journey', ['name' => $child->display_name])" class="mt-10" />

            <div class="mt-12 grid gap-x-12 gap-y-12 lg:grid-cols-[minmax(0,1fr)_20rem]">
                <div class="min-w-0 space-y-12">
                    {{-- ─── The one next step ─── --}}
                    <section class="rounded-xl border border-line bg-surface-muted p-6 sm:p-8" aria-labelledby="next-step-heading">
                        @if ($draft)
                            <div class="flex flex-col gap-6 sm:flex-row sm:items-center">
                                <x-progress-ring :value="$draft->responses_count" :max="$itemCount" :label="__(':done of :total answered', ['done' => $draft->responses_count, 'total' => $itemCount])">
                                    <span class="font-display text-2xl font-bold text-ink tabular-nums">{{ $draft->responses_count }}</span>
                                    <span class="text-xs text-ink-muted">{{ __('of :total', ['total' => $itemCount]) }}</span>
                                </x-progress-ring>
                                <div class="min-w-0">
                                    <h2 id="next-step-heading" class="font-display text-2xl font-bold tracking-[-0.02em] text-ink">{!! __('Continue the :name screening', ['name' => '<span class="whitespace-nowrap">M-CHAT-R</span>']) !!}</h2>
                                    <p class="mt-2 max-w-prose text-base leading-relaxed text-ink-soft">{{ __('Your answers are saved. Pick up exactly where you left off.') }}</p>
                                    <div class="mt-5">
                                        <flux:button :href="route('screening.show', $draft)" variant="primary" icon="play" wire:navigate>{{ __('Continue screening') }}</flux:button>
                                    </div>
                                </div>
                            </div>
                        @elseif ($latestAssessment)
                            <div class="flex flex-wrap items-start justify-between gap-4">
                                <h2 id="next-step-heading" class="flex items-center gap-3 font-display text-2xl font-bold tracking-[-0.02em] text-ink">
                                    <x-icon-circle icon="chart-bar" tone="teal" />{{ __('Latest screening result') }}
                                </h2>
                                <span class="flex items-center gap-1.5 pt-2 text-sm text-ink-muted"><flux:icon.calendar variant="micro" aria-hidden="true" />{{ $latestAssessment->completed_at?->format('j M Y') }}</span>
                            </div>
                            <div class="mt-6 flex flex-wrap items-end gap-x-6 gap-y-3">
                                <p class="font-display text-6xl leading-none font-bold tracking-[-0.03em] text-ink tabular-nums">{{ $latestAssessment->total_score }}<span class="ms-1 text-xl font-normal tracking-normal text-ink-muted">/ 20</span></p>
                                @if ($latestAssessment->risk_level)
                                    <span @class(['c-tag mb-1 px-3 py-1 text-sm', 'c-tag-in' => $latestAssessment->risk_level === \App\Enums\RiskLevel::Low, 'c-tag-out' => $latestAssessment->risk_level === \App\Enums\RiskLevel::Medium, 'c-tag-alert' => $latestAssessment->risk_level === \App\Enums\RiskLevel::High])>
                                        <flux:icon :name="$latestAssessment->risk_level->icon()" variant="micro" class="size-4" aria-hidden="true" />{{ $latestAssessment->risk_level->label() }}
                                    </span>
                                @endif
                            </div>
                            <x-score-gauge :score="$latestAssessment->total_score" class="mt-6 max-w-xl" />
                            @if ($latestAssessment->finalOutcome())
                                <div class="mt-6 flex gap-3 rounded-lg bg-surface p-4">
                                    <flux:icon.light-bulb variant="mini" class="mt-0.5 size-5 shrink-0 text-ink" aria-hidden="true" />
                                    <div>
                                        <p class="font-semibold text-ink">{{ $latestAssessment->finalOutcome()->label() }}</p>
                                        <p class="mt-1 max-w-prose text-base leading-relaxed text-ink-soft">{{ $latestAssessment->finalOutcome()->plainExplanation() }}</p>
                                    </div>
                                </div>
                            @endif
                            <div class="mt-6 flex flex-wrap gap-2">
                                <flux:button :href="route('assessments.show', $latestAssessment)" variant="primary" icon="eye" wire:navigate>{{ __('View result') }}</flux:button>
                                <flux:button :href="route('screening.create')" icon="arrow-path" wire:navigate>{{ __('Start new screening') }}</flux:button>
                            </div>
                        @else
                            <div class="flex flex-col gap-6 sm:flex-row sm:items-center">
                                <x-icon-circle icon="clipboard-document-check" tone="teal" size="xl" />
                                <div class="min-w-0">
                                    <h2 id="next-step-heading" class="font-display text-2xl font-bold tracking-[-0.02em] text-ink">{{ __('Not yet screened') }}</h2>
                                    <p class="mt-2 max-w-prose text-base leading-relaxed text-ink-soft">
                                        {{ $isEligible ? __('The M-CHAT-R takes about 5 minutes: 20 yes-or-no questions about everyday behaviour.') : __('The M-CHAT-R is not available at this age. You can still record observations.') }}
                                    </p>
                                    <div class="mt-5">
                                        <flux:button :href="route('screening.create')" :variant="$isEligible ? 'primary' : 'outline'" :icon="$isEligible ? 'play' : 'book-open'" wire:navigate>{{ $isEligible ? __('Begin screening') : __('About screening') }}</flux:button>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if ($instrument && $eligibilityWindow)
                            @php($position = max(0, min(100, ($ageInMonths - $instrument->min_age_months) / max(1, $instrument->max_age_months - $instrument->min_age_months) * 100)))
                            <div class="mt-8 border-t border-line pt-6">
                                <div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-2">
                                    <span class="flex items-center gap-2 font-semibold text-ink">
                                        <x-icon-circle icon="cake" :tone="$isEligible ? 'teal' : 'paper'" size="sm" />
                                        {{ $isEligible ? __('M-CHAT-R eligible') : __('Outside M-CHAT-R age range') }}
                                    </span>
                                    <span class="flex items-center gap-1.5 text-sm text-ink-muted"><flux:icon.calendar-days variant="micro" aria-hidden="true" />{{ __('Screening window: :from to :until', ['from' => $eligibilityWindow['from']->format('j M Y'), 'until' => $eligibilityWindow['until']->format('j M Y')]) }}</span>
                                </div>
                                <div class="relative mt-8 h-2 rounded-full bg-line" role="img" aria-label="{{ __('Age :age months within the :min to :max month screening window', ['age' => $ageInMonths, 'min' => $instrument->min_age_months, 'max' => $instrument->max_age_months]) }}">
                                    <div class="h-2 rounded-full bg-signal/60" style="width: {{ round($position, 1) }}%"></div>
                                    <span class="c-marker-in absolute top-1/2 size-4 -translate-x-1/2 -translate-y-1/2 rounded-full border-[3px] border-surface-muted bg-ink" style="left: {{ round($position, 1) }}%"></span>
                                    <span class="absolute bottom-full mb-2 -translate-x-1/2 rounded-md bg-ink px-2 py-0.5 text-xs font-semibold whitespace-nowrap text-canvas" style="left: {{ round($position, 1) }}%">{{ __(':age months', ['age' => $ageInMonths]) }}</span>
                                </div>
                                <div class="mt-2 flex justify-between text-sm text-ink-muted tabular-nums">
                                    <span>{{ __(':months months', ['months' => $instrument->min_age_months]) }}</span>
                                    <span>{{ __(':months months', ['months' => $instrument->max_age_months]) }}</span>
                                </div>
                            </div>
                        @endif
                    </section>

                    {{-- ─── Everything else that is waiting ─── --}}
                    @if ($otherNotices->isNotEmpty())
                        <section aria-labelledby="waiting-heading">
                            <h2 id="waiting-heading" class="flex items-center gap-3 font-display text-xl font-bold text-ink">
                                <x-icon-circle icon="bell-alert" tone="sand" size="sm" />{{ __('Also waiting for you') }}
                                <span class="c-tag c-tag-on tabular-nums">{{ $otherNotices->count() }}</span>
                            </h2>
                            <div class="c-ruled mt-4">
                                @foreach ($otherNotices as $notice)
                                    <x-notice :notice="$notice" wire:key="notice-{{ $loop->index }}" />
                                @endforeach
                            </div>
                        </section>
                    @endif

                    {{-- ─── The child's story ─── --}}
                    <section aria-labelledby="story-heading" x-data="{ kind: 'all' }">
                        <div class="flex flex-wrap items-baseline justify-between gap-4">
                            <h2 id="story-heading" class="flex items-center gap-3 font-display text-xl font-bold text-ink">
                                <x-icon-circle icon="clock" tone="sky" size="sm" />{{ __(':name\'s story so far', ['name' => $child->display_name]) }}
                            </h2>
                            <a href="{{ route('child.history') }}" wire:navigate class="shrink-0 text-sm font-semibold text-ink underline underline-offset-4">{{ __('Full timeline') }}</a>
                        </div>

                        @if ($timeline->isEmpty())
                            <x-empty-state class="mt-4" icon="clock" :heading="__('Nothing here yet')" :description="__('Screenings, observations and appointments will appear here.')" />
                        @else
                            <div class="mt-4 flex flex-wrap gap-2" role="group" aria-label="{{ __('Show') }}">
                                @foreach ([
                                    'all' => [__('All'), 'squares-2x2', $timeline->count()],
                                    'screening' => [__('Screenings'), 'clipboard-document-check', $storyKinds['screening'] ?? 0],
                                    'observation' => [__('Observations'), 'document-text', $storyKinds['observation'] ?? 0],
                                    'appointment' => [__('Appointments'), 'calendar-days', $storyKinds['appointment'] ?? 0],
                                ] as $key => [$label, $icon, $count])
                                    @if ($count > 0)
                                        <button type="button" x-on:click="kind = '{{ $key }}'" x-bind:aria-pressed="kind === '{{ $key }}' ? 'true' : 'false'"
                                            class="inline-flex min-h-10 items-center gap-2 rounded-full border border-line px-3.5 text-sm font-semibold text-ink-soft transition-colors"
                                            x-bind:class="kind === '{{ $key }}' ? '!border-ink bg-ink !text-canvas' : 'bg-surface hover:border-line-strong hover:text-ink'">
                                            <flux:icon :name="$icon" variant="micro" class="size-4" aria-hidden="true" />{{ $label }}
                                            <span class="tabular-nums opacity-70">{{ $count }}</span>
                                        </button>
                                    @endif
                                @endforeach
                            </div>

                            <ol class="c-ruled mt-4">
                                @foreach ($timeline as $entry)
                                    @php($group = in_array($entry['kind'], ['screening', 'followup'], true) ? 'screening' : $entry['kind'])
                                    <x-timeline-item :entry="$entry" compact x-show="kind === 'all' || kind === '{{ $group }}'" wire:key="tl-{{ $loop->index }}" />
                                @endforeach
                            </ol>
                        @endif
                    </section>

                    {{-- ─── Plain-language help ─── --}}
                    <section aria-labelledby="help-heading">
                        <h2 id="help-heading" class="flex items-center gap-3 font-display text-xl font-bold text-ink">
                            <x-icon-circle icon="question-mark-circle" tone="sky" size="sm" />{{ __('Questions parents often ask') }}
                        </h2>
                        <div class="mt-4 space-y-3">
                            <x-help :title="__('What is the M-CHAT-R?')" icon="clipboard-document-check" tone="teal">
                                <p>{{ __('Cognitia uses the Modified Checklist for Autism in Toddlers, Revised, with Follow-Up (M-CHAT-R/F), developed by Diana L. Robins, Deborah Fein and Marianne Barton (© 2009). It is a parent-report screening tool for children aged 16 to 30 months, with 20 Yes/No questions about the child\'s usual behaviour.') }}</p>
                                <p>{{ __('The M-CHAT-R takes about 5 minutes: 20 yes-or-no questions about everyday behaviour.') }}</p>
                            </x-help>
                            <x-help :title="__('What do the scores mean?')" icon="chart-bar" tone="sand">
                                <ul class="space-y-3">
                                    <li class="flex gap-3"><span class="c-tag c-tag-in mt-0.5 shrink-0 self-start tabular-nums">0 to 2</span><span>{{ __('No further action unless surveillance indicates risk. If the child is younger than 24 months, screen again after 24 months.') }}</span></li>
                                    <li class="flex gap-3"><span class="c-tag c-tag-out mt-0.5 shrink-0 self-start tabular-nums">3 to 7</span><span>{{ __('The M-CHAT-R/F Follow-Up interview is required. If 2 or more items are still failed, the child screens positive and should be referred for evaluation.') }}</span></li>
                                    <li class="flex gap-3"><span class="c-tag c-tag-alert mt-0.5 shrink-0 self-start tabular-nums">8 to 20</span><span>{{ __('Refer immediately for diagnostic evaluation and early-intervention eligibility. The Follow-Up may be bypassed.') }}</span></li>
                                </ul>
                                <p class="text-sm text-ink-muted">{{ __('Source: M-CHAT-R/F scoring algorithm (Robins, Fein & Barton, 2009).') }}</p>
                            </x-help>
                            <x-help :title="__('Who can see my child\'s information?')" icon="lock-closed" tone="paper">
                                <p>{{ __('Only you, the parent, can see and edit this profile.') }}</p>
                                <p>{{ __('Observers can only see the child\'s name and age, and only their own observations. They cannot see the screening results, your notes, or other observers\' reports.') }}</p>
                            </x-help>
                        </div>
                    </section>
                </div>

                {{-- ─── Shortcuts, the child and the people helping ─── --}}
                <aside class="min-w-0 space-y-12">
                    <section aria-labelledby="actions-heading">
                        <h2 id="actions-heading" class="font-display text-xl font-bold text-ink">{{ __('Things you can do') }}</h2>
                        <ul class="mt-4 space-y-2">
                            @foreach ([
                                [route('observations.create'), 'pencil-square', 'sand', __('New observation'), __('Write down something you noticed')],
                                [route('assessments.index'), 'chart-bar', 'teal', __('Results'), __('See every screening result')],
                                [route('appointments.index'), 'calendar-days', 'sky', __('Appointments'), __('Keep track of visits to professionals')],
                                [route('child.members'), 'user-plus', 'paper', __('Invite observer'), __('Ask a carer or teacher to add notes')],
                                [route('child.report'), 'document-arrow-down', 'paper', __('Report (PDF)'), __('A summary to show a doctor')],
                            ] as [$url, $icon, $tone, $title, $hint])
                                <li>
                                    <a href="{{ $url }}" wire:navigate class="group flex min-h-16 items-center gap-3 rounded-xl border border-line bg-surface px-3 py-2.5 transition-colors hover:border-line-strong hover:bg-surface-muted">
                                        <x-icon-circle :icon="$icon" :tone="$tone" />
                                        <span class="min-w-0 flex-1">
                                            <span class="block font-semibold text-ink">{{ $title }}</span>
                                            <span class="block text-sm leading-snug text-ink-muted">{{ $hint }}</span>
                                        </span>
                                        <flux:icon.chevron-right variant="mini" class="size-5 shrink-0 text-ink-muted transition-transform group-hover:translate-x-0.5" aria-hidden="true" />
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </section>

                    <section aria-labelledby="child-heading">
                        <div class="flex items-center gap-4">
                            <flux:avatar size="lg" circle :name="$child->display_name" />
                            <div class="min-w-0">
                                <h2 id="child-heading" class="font-display text-xl font-bold text-ink">{{ $child->display_name }}</h2>
                                <a href="{{ route('child.show') }}" wire:navigate class="text-sm font-semibold text-ink underline underline-offset-4">{{ __('View profile') }}</a>
                            </div>
                        </div>
                        <dl class="c-ruled mt-5 text-base">
                            @foreach (array_filter([
                                ['cake', __('Age'), __(':age months old', ['age' => $ageInMonths])],
                                ['calendar', __('Date of birth'), $child->date_of_birth->format('j M Y')],
                                $child->care_setting ? ['building-library', __('Care setting'), $child->care_setting] : null,
                            ]) as [$icon, $term, $value])
                                <div class="flex items-center justify-between gap-4 py-2.5">
                                    <dt class="flex items-center gap-2 text-ink-muted"><flux:icon :name="$icon" variant="micro" class="size-4" aria-hidden="true" />{{ $term }}</dt>
                                    <dd class="text-end font-semibold text-ink">{{ $value }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    </section>

                    <section aria-labelledby="people-heading">
                        <h2 id="people-heading" class="font-display text-xl font-bold text-ink">{{ __('Observers') }}</h2>
                        <p class="mt-1 text-sm text-ink-muted">{{ __('People you have invited to contribute') }}</p>
                        <ul class="c-ruled mt-4">
                            @forelse ($observers as $observer)
                                <li class="flex items-center gap-3 py-3" wire:key="observer-{{ $observer->id }}">
                                    <flux:avatar size="sm" circle :name="$observer->user->name" :initials="$observer->user->initials()" />
                                    <div class="min-w-0 flex-1">
                                        <div class="truncate font-semibold text-ink">{{ $observer->user->name }}</div>
                                        @if ($observer->relationship_label)
                                            <div class="truncate text-sm text-ink-muted">{{ $observer->relationship_label }}</div>
                                        @endif
                                    </div>
                                    <x-source-badge :role="$observer->role" />
                                </li>
                            @empty
                                <li class="py-3 text-sm text-ink-muted">{{ __('No observers yet. Invite a caregiver or educator to add observations from other settings.') }}</li>
                            @endforelse
                        </ul>
                        <p class="mt-3 flex items-center gap-2 text-sm text-ink-muted">
                            <flux:icon.shield-check variant="micro" aria-hidden="true" />
                            @if ($pendingInvitationCount > 0)
                                {{ trans_choice(':count pending invitation|:count pending invitations', $pendingInvitationCount) }}
                            @else
                                {{ __('You control who has access.') }}
                            @endif
                        </p>
                    </section>
                </aside>
            </div>
        @else
            {{-- ─── Caregiver / educator ─── --}}
            <div class="mt-10 grid gap-x-12 gap-y-12 lg:grid-cols-[minmax(0,1fr)_20rem]">
                <div class="min-w-0 space-y-12">
                    <section class="rounded-xl border border-line bg-surface-muted p-6 sm:p-8" aria-labelledby="observe-heading">
                        <div class="flex flex-col gap-6 sm:flex-row sm:items-center">
                            <x-icon-circle icon="pencil-square" tone="sand" size="xl" />
                            <div class="min-w-0">
                                <h2 id="observe-heading" class="font-display text-2xl font-bold tracking-[-0.02em] text-ink">{{ __('Record what you see') }}</h2>
                                <p class="mt-2 max-w-prose text-base leading-relaxed text-ink-soft">{{ $environmentHint }}</p>
                                <div class="mt-5">
                                    <flux:button :href="route('observations.create')" variant="primary" icon="pencil-square" wire:navigate>{{ __('New observation') }}</flux:button>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section aria-labelledby="tips-heading">
                        <h2 id="tips-heading" class="flex items-center gap-3 font-display text-xl font-bold text-ink">
                            <x-icon-circle icon="light-bulb" tone="sand" size="sm" />{{ __('Writing a useful observation') }}
                        </h2>
                        <ol class="mt-4 grid gap-3 sm:grid-cols-2">
                            @foreach ([
                                ['eye', __('Describe what you saw and heard, in the child\'s own actions.')],
                                ['users', __('Note the situation: who was there and what was happening.')],
                                ['scale', __('Avoid labels or conclusions. Professionals will interpret.')],
                                ['pencil', __('Short and specific is better than long and general.')],
                            ] as [$icon, $tip])
                                <li class="flex gap-3 rounded-xl border border-line bg-surface p-4">
                                    <x-icon-circle :icon="$icon" tone="sand" size="sm" />
                                    <span class="text-base leading-snug text-ink-soft"><span class="sr-only">{{ __('Tip :number:', ['number' => $loop->iteration]) }} </span>{{ $tip }}</span>
                                </li>
                            @endforeach
                        </ol>
                    </section>

                    @if ($notifications !== [])
                        <section aria-labelledby="waiting-heading">
                            <h2 id="waiting-heading" class="flex items-center gap-3 font-display text-xl font-bold text-ink">
                                <x-icon-circle icon="bell-alert" tone="sand" size="sm" />{{ __('Waiting for you') }}
                            </h2>
                            <div class="c-ruled mt-4">
                                @foreach ($notifications as $notice)
                                    <x-notice :notice="$notice" wire:key="notice-{{ $loop->index }}" />
                                @endforeach
                            </div>
                        </section>
                    @endif

                    <section aria-labelledby="mine-heading">
                        <div class="flex items-baseline justify-between gap-4">
                            <h2 id="mine-heading" class="flex items-center gap-3 font-display text-xl font-bold text-ink">
                                <x-icon-circle icon="document-text" tone="sand" size="sm" />{{ __('My recent observations') }}
                            </h2>
                            <a href="{{ route('observations.index') }}" wire:navigate class="shrink-0 text-sm font-semibold text-ink underline underline-offset-4">{{ __('View all') }}</a>
                        </div>

                        @if ($recentObservations->isEmpty())
                            <x-empty-state class="mt-4" icon="pencil-square" :heading="__('No observations yet')" :description="__('Describe what you see in everyday routines. Your notes help the parent and any professional they consult.')">
                                <flux:button :href="route('observations.create')" size="sm" icon="plus" wire:navigate>{{ __('Record an observation') }}</flux:button>
                            </x-empty-state>
                        @else
                            <ul class="c-ruled mt-4">
                                @foreach ($recentObservations as $report)
                                    <li wire:key="obs-{{ $report->id }}">
                                        <a href="{{ route('observations.show', $report) }}" wire:navigate class="group/row -mx-2 flex items-center gap-4 rounded-lg px-2 py-4 transition-colors hover:bg-surface-muted">
                                            <x-icon-circle :icon="$report->environment->icon()" tone="sand" />
                                            <span class="min-w-0 flex-1">
                                                <span class="block font-semibold text-ink">{{ $report->environment->label() }}</span>
                                                @if ($report->environment_detail)
                                                    <span class="block text-sm text-ink-muted">{{ $report->environment_detail }}</span>
                                                @endif
                                            </span>
                                            <time datetime="{{ $report->observed_on->toDateString() }}" class="shrink-0 text-sm text-ink-muted tabular-nums">{{ $report->observed_on->format('j M Y') }}</time>
                                            <flux:icon.chevron-right variant="mini" class="size-5 shrink-0 text-ink-muted transition-transform group-hover/row:translate-x-0.5" aria-hidden="true" />
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </section>
                </div>

                <aside class="min-w-0 space-y-12">
                    <section aria-labelledby="child-heading">
                        <div class="flex items-center gap-4">
                            <flux:avatar size="lg" circle :name="$child->display_name" />
                            <div class="min-w-0">
                                <h2 id="child-heading" class="font-display text-xl font-bold text-ink">{{ $child->display_name }}</h2>
                                <p class="flex items-center gap-1.5 text-sm text-ink-muted"><flux:icon.cake variant="micro" aria-hidden="true" />{{ __(':age months old', ['age' => $ageInMonths]) }}</p>
                            </div>
                        </div>
                        <dl class="c-ruled mt-5 text-base">
                            <div class="flex items-center justify-between gap-4 py-2.5">
                                <dt class="flex items-center gap-2 text-ink-muted"><flux:icon.identification variant="micro" class="size-4" aria-hidden="true" />{{ __('Your role') }}</dt>
                                <dd><x-source-badge :role="$membership->role" /></dd>
                            </div>
                            @if ($membership->relationship_label)
                                <div class="flex justify-between gap-4 py-2.5">
                                    <dt class="flex items-center gap-2 text-ink-muted"><flux:icon.heart variant="micro" class="size-4" aria-hidden="true" />{{ __('Relationship') }}</dt>
                                    <dd class="text-end font-semibold text-ink">{{ $membership->relationship_label }}</dd>
                                </div>
                            @endif
                            <div class="flex items-center justify-between gap-4 py-2.5">
                                <dt class="flex items-center gap-2 text-ink-muted"><flux:icon.key variant="micro" class="size-4" aria-hidden="true" />{{ __('Access status') }}</dt>
                                <dd><span class="c-tag c-tag-in"><flux:icon.check-circle variant="micro" class="size-3.5" aria-hidden="true" />{{ __('Active') }}</span></dd>
                            </div>
                        </dl>
                    </section>

                    <section aria-labelledby="privacy-heading">
                        <h2 id="privacy-heading" class="font-display text-xl font-bold text-ink">{{ __('What you can see') }}</h2>
                        <ul class="mt-4 space-y-3 text-base text-ink-soft">
                            <li class="flex gap-3"><x-icon-circle icon="eye" tone="teal" size="sm" /><span>{{ __('You can see :name\'s name and age, and your own observations.', ['name' => $child->display_name]) }}</span></li>
                            <li class="flex gap-3"><x-icon-circle icon="eye-slash" tone="paper" size="sm" /><span>{{ __('Screening results, the full profile and other observers\' notes stay private to the parent.') }}</span></li>
                        </ul>
                        <div class="mt-5">
                            <flux:modal.trigger name="leave-child">
                                <flux:button size="sm" variant="ghost" icon="arrow-left-start-on-rectangle">{{ __('Leave this child') }}</flux:button>
                            </flux:modal.trigger>
                        </div>
                    </section>
                </aside>
            </div>

            <flux:modal name="leave-child" class="md:w-96">
                <div class="space-y-6">
                    <div>
                        <flux:heading size="lg">{{ __('Leave :name?', ['name' => $child->display_name]) }}</flux:heading>
                        <flux:text class="mt-2">{{ __('You will lose access immediately. Your submitted observations stay in the parent\'s record. You would need a new invitation to regain access.') }}</flux:text>
                    </div>
                    <div class="flex justify-end gap-2">
                        <flux:modal.close><flux:button variant="ghost">{{ __('Cancel') }}</flux:button></flux:modal.close>
                        <flux:button wire:click="leaveChild" variant="danger">{{ __('Leave') }}</flux:button>
                    </div>
                </div>
            </flux:modal>
        @endif

        <x-screening-disclaimer class="mt-16" />
    @endif
</div>
