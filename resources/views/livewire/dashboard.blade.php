@php
    $firstName = auth()->user()->name;
    $greeting = match (true) {
        now()->hour < 12 => __('Good morning'),
        now()->hour < 18 => __('Good afternoon'),
        default => __('Good evening'),
    };
@endphp

<div class="mx-auto w-full max-w-6xl animate-enter">
    @if ($child === null)
        {{-- ─── Onboarding: the account is not linked to a child yet ─── --}}
        <section class="c-hero-gradient relative overflow-hidden rounded-3xl border border-line px-6 py-10 sm:px-10 sm:py-12">
            <div class="c-dots pointer-events-none absolute inset-y-0 end-0 hidden w-1/3 opacity-40 [mask-image:linear-gradient(to_left,black,transparent)] md:block" aria-hidden="true"></div>
            <div class="relative max-w-2xl">
                <div class="c-eyebrow">{{ now()->translatedFormat('l, j F') }}</div>
                <h1 class="mt-2 font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">{{ __('Welcome to Cognitia, :name', ['name' => $firstName]) }}</h1>
                <p class="mt-3 text-lg leading-relaxed text-ink-muted">{{ __('Let\'s get you set up. How will you be using Cognitia?') }}</p>
            </div>
        </section>

        @if ($pendingInvitations->isNotEmpty())
            <section class="mt-8 space-y-4">
                <h2 class="font-display text-lg font-semibold text-ink">{{ __('Invitations for you') }}</h2>

                @foreach ($pendingInvitations as $invitation)
                    <div wire:key="invitation-{{ $invitation->id }}" class="c-card space-y-5 border-teal-200 p-6 ring-4 ring-accent-soft dark:border-teal-800">
                        <div class="flex items-start gap-4">
                            <x-notice-icon tone="teal" icon="envelope-open" size="lg" />
                            <div>
                                <h3 class="font-display text-base font-semibold text-ink">{{ __(':parent invited you to observe :child', ['parent' => $invitation->inviter->name, 'child' => $invitation->child->display_name]) }}</h3>
                                <div class="mt-2 flex flex-wrap items-center gap-2 text-sm text-ink-muted">
                                    <x-source-badge :role="$invitation->role" />
                                    @if ($invitation->relationship_label)<span>{{ $invitation->relationship_label }}</span>@endif
                                    <span aria-hidden="true">·</span>
                                    <span>{{ __('Expires :date', ['date' => $invitation->expires_at->format('j M Y')]) }}</span>
                                </div>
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
            </section>
        @endif

        <section class="mt-8 grid gap-5 md:grid-cols-2">
            <div class="c-card flex flex-col p-6 sm:p-7">
                <x-notice-icon tone="teal" icon="user-plus" size="lg" />
                <h2 class="mt-5 font-display text-xl font-semibold text-ink">{{ __('I am the parent') }}</h2>
                <p class="mt-2 leading-relaxed text-ink-muted">{{ __('Create your child\'s profile. You decide who can contribute observations, and you complete the M-CHAT-R screening.') }}</p>
                <ul class="mt-4 space-y-2 text-sm text-ink-soft">
                    @foreach ([__('Guided screening, one question at a time'), __('Invite caregivers and educators'), __('A shareable report for professionals')] as $point)
                        <li class="flex items-center gap-2"><flux:icon.check-circle variant="mini" class="text-accent-content" />{{ $point }}</li>
                    @endforeach
                </ul>
                <p class="mt-4 text-xs text-ink-muted">{{ __('Each account is linked to one child. If you have more than one child, use a separate account for each.') }}</p>
                <div class="mt-auto pt-6">
                    <flux:button :href="route('child.create')" variant="primary" icon-trailing="arrow-right" wire:navigate>{{ __('Create child profile') }}</flux:button>
                </div>
            </div>

            <div class="c-card flex flex-col p-6 sm:p-7">
                <x-notice-icon tone="lavender" icon="envelope" size="lg" />
                <h2 class="mt-5 font-display text-xl font-semibold text-ink">{{ __('I am a caregiver, educator or other observer') }}</h2>
                <p class="mt-2 leading-relaxed text-ink-muted">{{ __('You need an invitation from the child\'s parent. Ask the parent to invite this email address:') }}</p>
                <div class="mt-4 inline-flex w-fit items-center gap-2 rounded-lg border border-line bg-surface-muted px-3 py-2 font-mono text-sm text-ink">
                    <flux:icon.at-symbol variant="micro" class="text-ink-muted" />{{ auth()->user()->email }}
                </div>
                <p class="mt-auto pt-6 text-xs text-ink-muted">{{ __('Invitations sent to this address appear on this page automatically.') }}</p>
            </div>
        </section>
    @else
        {{-- ─── Greeting ─── --}}
        <header class="mb-6 flex flex-wrap items-end justify-between gap-4">
            <div>
                <div class="c-eyebrow">{{ now()->translatedFormat('l, j F') }}</div>
                <h1 class="mt-1.5 font-display text-2xl font-semibold tracking-tight text-ink sm:text-3xl">{{ $greeting }}, {{ $firstName }}</h1>
                <p class="mt-1 text-ink-muted">
                    {{ $membership->isParent() ? __('Here is an overview of :name\'s screening and observations.', ['name' => $child->display_name]) : __('Thank you for helping :name\'s family see the bigger picture.', ['name' => $child->display_name]) }}
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <flux:button :href="route('observations.create')" icon="pencil-square" :variant="$membership->isParent() ? 'outline' : 'primary'" wire:navigate>{{ __('New observation') }}</flux:button>
                @if ($membership->isParent())
                    @if ($draft)
                        <flux:button :href="route('screening.show', $draft)" variant="primary" icon="play" wire:navigate>{{ __('Continue screening') }}</flux:button>
                    @else
                        <flux:button :href="route('screening.create')" variant="primary" icon="clipboard-document-check" wire:navigate>{{ __('Start new screening') }}</flux:button>
                    @endif
                @endif
            </div>
        </header>

        @if ($membership->isParent())
            {{-- ─── Child summary and screening status ─── --}}
            <section class="grid gap-5 lg:grid-cols-3">
                <div class="c-hero-gradient relative overflow-hidden rounded-xl border border-line p-6 shadow-xs lg:col-span-2">
                    <div class="flex items-center gap-4 sm:gap-5">
                        <flux:avatar size="xl" circle :name="$child->display_name" color="teal" class="ring-4 ring-surface max-sm:!size-12" />
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="font-display text-2xl font-semibold tracking-tight text-ink">{{ $child->display_name }}</h2>
                                <x-source-badge :role="$membership->role" :label="$membership->relationship_label ?: null" />
                            </div>
                            <p class="mt-1 text-sm text-ink-muted">
                                {{ __(':age months old', ['age' => $ageInMonths]) }} · {{ __('Born :date', ['date' => $child->date_of_birth->format('j M Y')]) }}
                                @if ($child->care_setting) · {{ $child->care_setting }}@endif
                            </p>
                        </div>
                        <flux:button :href="route('child.show')" size="sm" variant="ghost" icon-trailing="arrow-right" wire:navigate class="max-sm:hidden">{{ __('Profile') }}</flux:button>
                    </div>

                    <dl class="mt-5 grid grid-cols-3 gap-2 sm:max-w-md sm:gap-3 sm:ps-[5.25rem]">
                        @foreach ([
                            [__('Screenings'), $assessmentCount, route('assessments.index')],
                            [__('Observations'), $observationCount, route('observations.index')],
                            [__('Observers'), $observers->count(), route('child.members')],
                        ] as [$label, $number, $url])
                            <a href="{{ $url }}" wire:navigate class="min-w-0 rounded-xl border border-line bg-surface/70 px-3 py-2.5 transition hover:border-line-strong hover:bg-surface">
                                <dt class="truncate text-xs text-ink-muted">{{ $label }}</dt>
                                <dd class="font-display text-xl font-semibold text-ink">{{ $number }}</dd>
                            </a>
                        @endforeach
                    </dl>

                    @if ($instrument && $eligibilityWindow)
                        @php($position = max(0, min(100, ($ageInMonths - $instrument->min_age_months) / max(1, $instrument->max_age_months - $instrument->min_age_months) * 100)))
                        <div class="mt-6 rounded-xl border border-line bg-surface/80 p-4">
                            <div class="flex flex-wrap items-center justify-between gap-2 text-sm">
                                <span class="flex items-center gap-2 font-medium text-ink">
                                    <flux:icon :name="$isEligible ? 'check-circle' : 'minus-circle'" variant="mini" @class(['text-success' => $isEligible, 'text-ink-muted' => ! $isEligible]) />
                                    {{ $isEligible ? __('M-CHAT-R eligible') : __('Outside M-CHAT-R age range') }}
                                </span>
                                <span class="text-xs text-ink-muted">{{ __('Screening window :from – :until', ['from' => $eligibilityWindow['from']->format('j M Y'), 'until' => $eligibilityWindow['until']->format('j M Y')]) }}</span>
                            </div>
                            <div class="relative mt-3 h-2 rounded-full bg-surface-sunken" role="img" aria-label="{{ __('Age :age months within the :min to :max month screening window', ['age' => $ageInMonths, 'min' => $instrument->min_age_months, 'max' => $instrument->max_age_months]) }}">
                                <div class="h-2 rounded-full bg-linear-to-r from-sage-300 to-teal-600 dark:from-teal-700 dark:to-teal-300" style="width: {{ round($position, 1) }}%"></div>
                                <span class="absolute top-1/2 size-4 -translate-x-1/2 -translate-y-1/2 rounded-full border-2 border-surface bg-accent shadow" style="left: {{ round($position, 1) }}%"></span>
                            </div>
                            <div class="mt-1.5 flex justify-between text-[11px] text-ink-muted">
                                <span>{{ __(':months mo', ['months' => $instrument->min_age_months]) }}</span>
                                <span>{{ __(':months mo', ['months' => $instrument->max_age_months]) }}</span>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Screening status --}}
                <div class="c-card flex flex-col p-6">
                    <div class="c-eyebrow">{{ __('Screening status') }}</div>

                    @if ($draft)
                        @php($percent = $itemCount > 0 ? (int) round($draft->responses_count / $itemCount * 100) : 0)
                        <div class="mt-4 flex items-center gap-4">
                            <div class="relative size-20 shrink-0">
                                <svg viewBox="0 0 36 36" class="size-20 -rotate-90" aria-hidden="true">
                                    <circle cx="18" cy="18" r="15.5" fill="none" class="stroke-surface-sunken" stroke-width="3.5" />
                                    <circle cx="18" cy="18" r="15.5" fill="none" class="stroke-accent transition-all duration-500" stroke-width="3.5" stroke-linecap="round" stroke-dasharray="{{ round($percent * 0.974, 2) }} 100" pathLength="97.4" />
                                </svg>
                                <span class="absolute inset-0 flex items-center justify-center font-display text-lg font-semibold text-ink">{{ $percent }}%</span>
                            </div>
                            <div>
                                <div class="font-display text-lg font-semibold text-ink">{{ __('In progress') }}</div>
                                <div class="text-sm text-ink-muted">{{ __(':done of :total answered', ['done' => $draft->responses_count, 'total' => $itemCount]) }}</div>
                            </div>
                        </div>
                        <p class="mt-4 text-sm text-ink-muted">{{ __('Your answers are saved. Pick up exactly where you left off.') }}</p>
                        <div class="mt-auto pt-5">
                            <flux:button :href="route('screening.show', $draft)" variant="primary" icon="play" class="w-full" wire:navigate>{{ __('Continue screening') }}</flux:button>
                        </div>
                    @elseif ($latestAssessment)
                        <div class="mt-4 flex items-end gap-1.5">
                            <span class="font-display text-5xl font-semibold leading-none tracking-tight text-ink">{{ $latestAssessment->total_score }}</span>
                            <span class="pb-1 text-ink-muted">/ 20</span>
                        </div>
                        <div class="mt-3 flex flex-wrap items-center gap-2">
                            @if ($latestAssessment->risk_level)
                                <flux:badge size="sm" :color="$latestAssessment->risk_level->color()" :icon="$latestAssessment->risk_level->icon()">{{ $latestAssessment->risk_level->label() }}</flux:badge>
                            @endif
                            <span class="text-xs text-ink-muted">{{ $latestAssessment->completed_at?->format('j M Y') }}</span>
                        </div>
                        <p class="mt-3 text-sm text-ink-muted">{{ $latestAssessment->finalOutcome()?->label() }}</p>
                        <div class="mt-auto flex gap-2 pt-5">
                            <flux:button :href="route('assessments.show', $latestAssessment)" variant="primary" class="flex-1" wire:navigate>{{ __('View result') }}</flux:button>
                            <flux:button :href="route('assessments.index')" variant="ghost" wire:navigate>{{ __('History') }}</flux:button>
                        </div>
                    @else
                        <div class="mt-4">
                            <x-notice-icon tone="teal" icon="clipboard-document-check" size="lg" />
                            <div class="mt-4 font-display text-lg font-semibold text-ink">{{ __('Not yet screened') }}</div>
                            <p class="mt-1 text-sm text-ink-muted">
                                {{ $isEligible ? __('The M-CHAT-R takes about 5 minutes: 20 yes-or-no questions about everyday behaviour.') : __('The M-CHAT-R is not available at this age. You can still record observations.') }}
                            </p>
                        </div>
                        <div class="mt-auto pt-5">
                            <flux:button :href="route('screening.create')" :variant="$isEligible ? 'primary' : 'outline'" class="w-full" wire:navigate>{{ $isEligible ? __('Begin screening') : __('About screening') }}</flux:button>
                        </div>
                    @endif
                </div>
            </section>

            {{-- ─── Next steps ─── --}}
            @if ($notifications !== [])
                <section class="mt-8">
                    <div class="mb-3 flex items-center gap-2">
                        <h2 class="font-display text-lg font-semibold text-ink">{{ __('What to do next') }}</h2>
                        <span class="rounded-full bg-surface-sunken px-2 py-0.5 text-xs font-medium text-ink-soft">{{ count($notifications) }}</span>
                    </div>
                    <div class="space-y-2.5">
                        @foreach ($notifications as $notice)
                            <x-notice :notice="$notice" wire:key="notice-{{ $loop->index }}" />
                        @endforeach
                    </div>
                </section>
            @endif

            {{-- ─── Score history and observers ─── --}}
            <section class="mt-8 grid gap-5 lg:grid-cols-5">
                <div class="c-card p-6 lg:col-span-3">
                    <div class="mb-5 flex items-start justify-between gap-4">
                        <div>
                            <h2 class="font-display text-base font-semibold text-ink">{{ __('Screening score history') }}</h2>
                            <p class="text-xs text-ink-muted">{{ __('M-CHAT-R total score (0–20) for the last six screenings') }}</p>
                        </div>
                        <flux:link :href="route('assessments.index')" wire:navigate class="shrink-0 text-sm">{{ __('All results') }}</flux:link>
                    </div>
                    @if ($scoreHistory === [])
                        <x-empty-state icon="chart-bar" :heading="__('No screenings yet')" :description="__('Scores appear here after each completed M-CHAT-R screening.')" class="border-0 py-8" />
                    @else
                        <x-bar-chart :items="$scoreHistory" :max="20" unit="/20" height="h-44" :label="__('Screening score history')"
                            :bands="[['value' => 2.5, 'label' => __('Low ≤ 2')], ['value' => 7.5, 'label' => __('Medium ≤ 7')]]" />
                    @endif
                </div>

                <div class="c-card flex flex-col p-6 lg:col-span-2">
                    <div class="mb-4 flex items-start justify-between gap-4">
                        <div>
                            <h2 class="font-display text-base font-semibold text-ink">{{ __('Observers') }}</h2>
                            <p class="text-xs text-ink-muted">{{ __('People you have invited to contribute') }}</p>
                        </div>
                        <flux:link :href="route('child.members')" wire:navigate class="shrink-0 text-sm">{{ __('Manage') }}</flux:link>
                    </div>
                    <div class="-mx-2 flex-1">
                        @forelse ($observers as $observer)
                            <div class="flex items-center gap-3 rounded-lg px-2 py-2" wire:key="observer-{{ $observer->id }}">
                                <flux:avatar size="sm" circle :name="$observer->user->name" :initials="$observer->user->initials()" />
                                <div class="min-w-0 flex-1">
                                    <div class="truncate text-sm font-medium text-ink">{{ $observer->user->name }}</div>
                                    <div class="truncate text-xs text-ink-muted">{{ $observer->relationship_label ?: __('Since :date', ['date' => $observer->created_at?->format('M Y')]) }}</div>
                                </div>
                                <x-source-badge :role="$observer->role" />
                            </div>
                        @empty
                            <p class="px-2 text-sm text-ink-muted">{{ __('No observers yet. Invite a caregiver or educator to add observations from other settings.') }}</p>
                        @endforelse
                    </div>
                    <div class="mt-4 flex items-center justify-between gap-2 border-t border-line pt-4">
                        <span class="text-xs text-ink-muted">
                            @if ($pendingInvitationCount > 0)
                                {{ trans_choice(':count pending invitation|:count pending invitations', $pendingInvitationCount) }}
                            @else
                                {{ __('You control who has access.') }}
                            @endif
                        </span>
                        <flux:button :href="route('child.members')" size="sm" icon="user-plus" wire:navigate>{{ __('Invite observer') }}</flux:button>
                    </div>
                </div>
            </section>

            {{-- ─── Timeline and recent observations ─── --}}
            <section class="mt-8 grid gap-5 lg:grid-cols-2">
                <div class="c-card p-6">
                    <div class="mb-5 flex items-start justify-between gap-4">
                        <div>
                            <h2 class="font-display text-base font-semibold text-ink">{{ __('Developmental timeline') }}</h2>
                            <p class="text-xs text-ink-muted">{{ __('The latest records from every source') }}</p>
                        </div>
                        <flux:link :href="route('child.history')" wire:navigate class="shrink-0 text-sm">{{ __('Full timeline') }}</flux:link>
                    </div>
                    @if ($timeline->isEmpty())
                        <p class="text-sm text-ink-muted">{{ __('Screenings, observations and appointments will appear here.') }}</p>
                    @else
                        <ol>
                            @foreach ($timeline as $entry)
                                <x-timeline-item :entry="$entry" compact wire:key="tl-{{ $loop->index }}" />
                            @endforeach
                        </ol>
                    @endif
                </div>

                <div class="c-card p-6">
                    <div class="mb-4 flex items-start justify-between gap-4">
                        <div>
                            <h2 class="font-display text-base font-semibold text-ink">{{ __('Recent observations') }}</h2>
                            <p class="text-xs text-ink-muted">{{ __('Written independently by each observer') }}</p>
                        </div>
                        <flux:link :href="route('observations.index')" wire:navigate class="shrink-0 text-sm">{{ __('View all') }}</flux:link>
                    </div>
                    <div class="-mx-2 space-y-1">
                        @forelse ($recentObservations as $report)
                            <a href="{{ route('observations.show', $report) }}" wire:navigate wire:key="obs-{{ $report->id }}"
                                class="flex items-center gap-3 rounded-lg px-2 py-2.5 transition hover:bg-surface-muted">
                                <x-notice-icon :tone="match ($report->observer_role) { \App\Enums\ChildMemberRole::Educator => 'lavender', \App\Enums\ChildMemberRole::Caregiver => 'peach', \App\Enums\ChildMemberRole::OtherObserver => 'sage', default => 'teal' }" :icon="$report->environment->icon()" size="sm" />
                                <div class="min-w-0 flex-1">
                                    <div class="truncate text-sm font-medium text-ink">{{ $report->observer_name }}</div>
                                    <div class="truncate text-xs text-ink-muted">{{ $report->observer_role->label() }} · {{ $report->environment->label() }}</div>
                                </div>
                                <span class="shrink-0 text-xs text-ink-muted">{{ $report->observed_on->format('j M') }}</span>
                            </a>
                        @empty
                            <x-empty-state icon="document-text" :heading="__('No observations yet')" :description="__('Observations from different settings build a fuller picture over time.')" class="border-0 py-6">
                                <flux:button :href="route('observations.create')" size="sm" variant="primary" wire:navigate>{{ __('Record an observation') }}</flux:button>
                            </x-empty-state>
                        @endforelse
                    </div>
                </div>
            </section>
        @else
            {{-- ─── Caregiver / educator ─── --}}
            <section class="grid gap-5 lg:grid-cols-3">
                <div class="c-hero-gradient rounded-xl border border-line p-6 shadow-xs lg:col-span-2">
                    <div class="flex flex-wrap items-center gap-5">
                        <flux:avatar size="xl" circle :name="$child->display_name" color="teal" class="ring-4 ring-surface" />
                        <div class="min-w-0 flex-1">
                            <div class="c-eyebrow">{{ __('Child you observe') }}</div>
                            <h2 class="mt-1 font-display text-2xl font-semibold tracking-tight text-ink">{{ $child->display_name }}</h2>
                            <div class="mt-2 flex flex-wrap items-center gap-2 text-sm text-ink-muted">
                                <span>{{ __(':age months old', ['age' => $ageInMonths]) }}</span>
                                <span aria-hidden="true">·</span>
                                <x-source-badge :role="$membership->role" :label="$membership->role->label().($membership->relationship_label ? ' · '.$membership->relationship_label : '')" />
                            </div>
                        </div>
                    </div>
                    <p class="mt-5 text-sm leading-relaxed text-ink-soft">{{ $environmentHint }}</p>
                </div>

                <div class="c-card flex flex-col p-6">
                    <div class="flex items-center justify-between">
                        <div class="c-eyebrow">{{ __('Access status') }}</div>
                        <flux:badge size="sm" color="green" icon="check-circle">{{ __('Active') }}</flux:badge>
                    </div>
                    <ul class="mt-4 space-y-2 text-sm text-ink-soft">
                        <li class="flex gap-2"><flux:icon.eye variant="mini" class="mt-0.5 shrink-0 text-accent-content" />{{ __('You can see :name\'s name and age, and your own observations.', ['name' => $child->display_name]) }}</li>
                        <li class="flex gap-2"><flux:icon.eye-slash variant="mini" class="mt-0.5 shrink-0 text-ink-muted" />{{ __('Screening results, the full profile and other observers\' notes stay private to the parent.') }}</li>
                    </ul>
                    <div class="mt-auto pt-5">
                        <flux:modal.trigger name="leave-child">
                            <flux:button size="sm" variant="ghost" icon="arrow-left-start-on-rectangle">{{ __('Leave this child') }}</flux:button>
                        </flux:modal.trigger>
                    </div>
                </div>
            </section>

            @if ($notifications !== [])
                <section class="mt-6 space-y-2.5">
                    @foreach ($notifications as $notice)
                        <x-notice :notice="$notice" wire:key="notice-{{ $loop->index }}" />
                    @endforeach
                </section>
            @endif

            <section class="mt-6 grid gap-4 sm:grid-cols-3">
                <x-stat-card :label="__('My observations')" :value="$observationCount" icon="document-text" :href="route('observations.index')" />
                <x-stat-card :label="__('Last observation')" :value="$lastReport ? $lastReport->submitted_at->format('j M') : '—'" icon="clock" tone="lavender">
                    {{ $lastReport ? $lastReport->submitted_at->diffForHumans() : __('Nothing recorded yet') }}
                </x-stat-card>
                <div class="c-card p-5">
                    <div class="flex items-start justify-between gap-3">
                        <span class="text-sm font-medium text-ink-muted">{{ __('Observation environments') }}</span>
                        <x-notice-icon tone="peach" icon="map-pin" size="sm" />
                    </div>
                    <div class="mt-3 flex flex-wrap gap-1.5">
                        @forelse ($environmentsUsed as $environment)
                            <span class="rounded-full bg-surface-sunken px-2.5 py-1 text-xs font-medium text-ink-soft">{{ $environment }}</span>
                        @empty
                            <span class="text-sm text-ink-muted">{{ __('None yet') }}</span>
                        @endforelse
                    </div>
                </div>
            </section>

            <section class="mt-8">
                <div class="mb-3 flex items-center justify-between">
                    <h2 class="font-display text-lg font-semibold text-ink">{{ __('My recent observations') }}</h2>
                    <flux:link :href="route('observations.index')" wire:navigate class="text-sm">{{ __('View all') }}</flux:link>
                </div>

                <div class="space-y-2">
                    @forelse ($recentObservations as $report)
                        <a href="{{ route('observations.show', $report) }}" wire:navigate wire:key="obs-{{ $report->id }}" class="c-card-link flex flex-wrap items-center gap-3 p-4">
                            <x-notice-icon tone="teal" :icon="$report->environment->icon()" size="sm" />
                            <div class="min-w-0 flex-1">
                                <div class="truncate text-sm font-medium text-ink">{{ $report->environment->label() }}@if ($report->environment_detail) · {{ $report->environment_detail }}@endif</div>
                                <div class="text-xs text-ink-muted">{{ __('Observed :date', ['date' => $report->observed_on->format('j M Y')]) }}</div>
                            </div>
                            <flux:icon.chevron-right variant="mini" class="text-ink-muted" />
                        </a>
                    @empty
                        <x-empty-state icon="pencil-square" :heading="__('No observations yet')" :description="__('Describe what you see in everyday routines. Your notes help the parent and any professional they consult.')">
                            <flux:button :href="route('observations.create')" size="sm" variant="primary" wire:navigate>{{ __('Record an observation') }}</flux:button>
                        </x-empty-state>
                    @endforelse
                </div>
            </section>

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

        <x-screening-disclaimer class="mt-10" />
    @endif
</div>
