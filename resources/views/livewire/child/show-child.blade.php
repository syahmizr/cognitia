@php
    $latest = $assessments->first();
    $observerCount = $observers->count();
@endphp

<div class="w-full space-y-10 sm:space-y-12">
    {{-- Profile hero --}}
    <section x-data="tilt(3)" aria-labelledby="child-heading" class="c-tilt relative overflow-hidden rounded-[2rem] bg-child-soft px-5 py-6 sm:px-10 sm:py-10">
        <div class="pointer-events-none absolute -end-3 -bottom-5 hidden items-end gap-2 md:flex" aria-hidden="true">
            <x-illustration name="book-open" class="c-bob size-20 -rotate-6" />
            <x-illustration name="blocks" class="c-bob size-24" />
        </div>
        <div class="relative flex flex-wrap items-center gap-5 sm:gap-7">
            <x-child-avatar :child="$child" size="xl" class="ring-4 ring-surface sm:!size-28" />
            <div class="min-w-0 flex-1">
                <h1 id="child-heading" class="text-3xl text-ink sm:text-5xl">{{ $child->display_name }}</h1>
                <ul class="mt-3 flex flex-wrap gap-2">
                    <li><x-meta>{{ $ageLabel }}</x-meta></li>
                    <li><x-meta>{{ __('Born :date', ['date' => $child->date_of_birth->translatedFormat('j M Y')]) }}</x-meta></li>
                    @if ($child->care_setting)
                        <li><x-meta>{{ $child->care_setting }}</x-meta></li>
                    @endif
                </ul>
                <p class="mt-3 flex items-center gap-2 text-sm text-child-ink"><flux:icon.lock-closed variant="micro" class="size-4 shrink-0" aria-hidden="true" />{{ __('Only you, the parent, can see and edit this profile.') }}</p>
            </div>
            <flux:button :href="route('child.edit')" icon="pencil-square" wire:navigate class="max-sm:w-full">{{ __('Edit profile') }}</flux:button>
        </div>
    </section>

    {{-- At a glance: one tile per area, each opening its page --}}
    <section aria-labelledby="glance-heading">
        <h2 id="glance-heading" class="text-xl text-ink">{{ __(':name at a glance', ['name' => $child->display_name]) }}</h2>
        <div class="mt-4 grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
            <a href="{{ $draft ? route('screening.show', $draft) : route('assessments.index') }}" wire:navigate class="c-card-link flex flex-col gap-2 p-4 sm:gap-3 sm:p-5">
                <span class="flex size-12 items-center justify-center rounded-2xl bg-screen-soft sm:size-14"><x-illustration name="clipboard-check" class="size-8 sm:size-9" /></span>
                <span class="font-display text-lg text-ink">{{ __('Screening') }}</span>
                <span class="flex flex-wrap items-center gap-2 text-sm text-ink-soft">
                    @if ($draft)
                        {{ __(':done of :total answered', ['done' => $draft->responses_count, 'total' => $draft->instrumentVersion->items()->count()]) }}
                    @elseif ($latest)
                        <x-status :risk="$latest->risk_level" class="text-sm" />
                        <span>{{ $latest->completed_at?->translatedFormat('j M Y') }}</span>
                    @else
                        {{ $isEligible ? __('Not screened yet') : __('Not available at this age') }}
                    @endif
                </span>
            </a>

            <a href="{{ route('observations.index') }}" wire:navigate class="c-card-link flex flex-col gap-2 p-4 sm:gap-3 sm:p-5">
                <span class="flex size-12 items-center justify-center rounded-2xl bg-obs-soft sm:size-14"><x-illustration name="file-text" class="size-8 sm:size-9" /></span>
                <span class="font-display text-lg text-ink">{{ __('Observations') }}</span>
                <span class="text-sm text-ink-soft">{{ trans_choice(':count note so far|:count notes so far', $observationCount) }}</span>
            </a>

            <a href="{{ route('child.members') }}" wire:navigate class="c-card-link flex flex-col gap-2 p-4 sm:gap-3 sm:p-5">
                <span class="flex size-12 items-center justify-center rounded-2xl bg-home-soft sm:size-14"><x-illustration name="users" class="size-8 sm:size-9" /></span>
                <span class="font-display text-lg text-ink">{{ __('People helping') }}</span>
                <span class="flex items-center gap-2 text-sm text-ink-soft">
                    @if ($observerCount > 0)
                        <span class="flex -space-x-2">
                            @foreach ($observers->take(3) as $row)
                                <flux:avatar size="xs" circle :name="$row['member']->user->name" :initials="$row['member']->user->initials()" class="ring-2 ring-surface" />
                            @endforeach
                        </span>
                    @endif
                    {{ trans_choice(':count observer|:count observers', $observerCount) }}
                </span>
            </a>

            <a href="{{ route('appointments.index') }}" wire:navigate class="c-card-link flex flex-col gap-2 p-4 sm:gap-3 sm:p-5">
                <span class="flex size-12 items-center justify-center rounded-2xl bg-child-soft sm:size-14"><x-illustration name="calendar" class="size-8 sm:size-9" /></span>
                <span class="font-display text-lg text-ink">{{ __('Appointments') }}</span>
                <span class="text-sm text-ink-soft">
                    {{ $nextAppointment ? __('Next: :type, :date', ['type' => $nextAppointment->type->label(), 'date' => $nextAppointment->scheduled_at->translatedFormat('j M')]) : __('Nothing booked') }}
                </span>
            </a>
        </div>

        <a href="{{ route('child.report') }}" wire:navigate class="mt-4 flex items-center gap-4 rounded-[1.5rem] bg-surface-muted p-4 transition-colors hover:bg-surface-sunken sm:p-5">
            <x-illustration name="shield-check" class="size-10" />
            <span class="min-w-0 flex-1">
                <span class="block font-medium text-ink">{{ __('Report (PDF)') }}</span>
                <span class="block text-sm text-ink-muted">{{ __('A summary to share with a doctor or therapist') }}</span>
            </span>
            <flux:icon.chevron-right variant="mini" class="size-5 text-ink-muted" aria-hidden="true" />
        </a>
    </section>

    <div class="grid gap-10 lg:grid-cols-[minmax(0,1.4fr)_minmax(0,1fr)] lg:gap-12">
        <div class="min-w-0 space-y-10">
            {{-- Journey preview --}}
            <section aria-labelledby="timeline-heading">
                <div class="flex flex-wrap items-baseline justify-between gap-x-6 gap-y-2">
                    <h2 id="timeline-heading" class="text-xl text-ink">{{ __(':name\'s Journey', ['name' => $child->display_name]) }}</h2>
                    <a href="{{ route('child.history') }}" wire:navigate class="inline-flex min-h-11 items-center gap-1 font-medium text-ink underline underline-offset-4 hover:decoration-transparent">{{ __('See the full journey') }}<flux:icon.chevron-right variant="micro" class="size-4" aria-hidden="true" /></a>
                </div>
                <ol class="c-timeline mt-4">
                    @foreach ($timeline as $entry)
                        <x-timeline-item :entry="$entry" compact wire:key="tl-{{ $loop->index }}" />
                    @endforeach
                </ol>
            </section>

            {{-- Screening history --}}
            <section aria-labelledby="screenings-heading">
                <div class="flex flex-wrap items-baseline justify-between gap-x-6 gap-y-2">
                    <h2 id="screenings-heading" class="text-xl text-ink">{{ __('Screening history') }}</h2>
                    <a href="{{ route('assessments.index') }}" wire:navigate class="inline-flex min-h-11 items-center gap-1 font-medium text-ink underline underline-offset-4 hover:decoration-transparent">{{ __('All results') }}<flux:icon.chevron-right variant="micro" class="size-4" aria-hidden="true" /></a>
                </div>
                @if ($instrument && $window)
                    <p class="mt-1 text-sm text-ink-muted">
                        {{ $isEligible ? __(':instrument eligible until :date', ['instrument' => $instrument->shortName(), 'date' => $window['until']->translatedFormat('j M Y')]) : __(':instrument window: :from to :until', ['instrument' => $instrument->shortName(), 'from' => $window['from']->translatedFormat('j M Y'), 'until' => $window['until']->translatedFormat('j M Y')]) }}
                    </p>
                @endif
                @if ($assessments->isEmpty())
                    <x-empty-state class="mt-4" illustration="clipboard-check" :heading="__('No completed screenings yet.')"
                        :description="! $isEligible ? __('No screening questionnaire is available at this age.') : ($instrument->usesLikert() ? __('The AQ-Child has :count statements, answered in Bahasa Melayu.', ['count' => $instrument->items()->count()]) : __('The M-CHAT-R takes about 5 minutes.'))">
                        @if ($isEligible)
                            <flux:button :href="route('screening.create')" size="sm" wire:navigate>{{ __('Begin the :instrument', ['instrument' => $instrument->shortName()]) }}</flux:button>
                        @endif
                    </x-empty-state>
                @else
                    <ul class="c-ruled mt-4">
                        @foreach ($assessments as $assessment)
                            <li wire:key="a-{{ $assessment->id }}">
                                <a href="{{ route('assessments.show', $assessment) }}" wire:navigate class="group -mx-2 flex items-center gap-5 rounded-xl px-2 py-4 transition-colors hover:bg-surface-muted">
                                    <span class="w-20 shrink-0 font-display text-3xl text-ink tabular-nums">{{ $assessment->total_score }}<span class="text-sm text-ink-muted">/{{ $assessment->maxScore() }}</span></span>
                                    <span class="min-w-0 flex-1">
                                        <span class="flex flex-wrap items-center gap-x-3 gap-y-1">
                                            <span class="font-medium text-ink">{{ $assessment->completed_at?->translatedFormat('j F Y') }}</span>
                                            <x-assessment-status :assessment="$assessment" class="text-sm" />
                                        </span>
                                        <span class="block text-sm text-ink-muted">{{ $assessment->instrumentVersion->shortName() }}, {{ __('Age :age months', ['age' => $assessment->child_age_months]) }}@if ($assessment->finalOutcome()), {{ $assessment->finalOutcome()->label() }}@endif</span>
                                        @unless ($assessment->isAqChild())
                                            <x-score-gauge :score="$assessment->total_score" compact class="mt-2 max-w-56" />
                                        @endunless
                                    </span>
                                    <flux:icon.chevron-right variant="mini" class="size-5 shrink-0 text-ink-muted transition-transform group-hover:translate-x-0.5" aria-hidden="true" />
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>

        <aside class="min-w-0 space-y-10">
            {{-- Observers --}}
            <section aria-labelledby="observers-heading">
                <div class="flex flex-wrap items-baseline justify-between gap-x-6 gap-y-2">
                    <h2 id="observers-heading" class="text-xl text-ink">{{ __('Observers') }}</h2>
                    <a href="{{ route('child.members') }}" wire:navigate class="inline-flex min-h-11 items-center gap-1 font-medium text-ink underline underline-offset-4 hover:decoration-transparent">{{ __('Manage') }}</a>
                </div>
                <ul class="mt-3 space-y-2">
                    @forelse ($observers as $row)
                        <li class="flex items-center gap-3 rounded-2xl bg-surface-muted p-3" wire:key="o-{{ $row['member']->id }}">
                            <flux:avatar size="sm" circle :name="$row['member']->user->name" :initials="$row['member']->user->initials()" />
                            <div class="min-w-0 flex-1">
                                <div class="truncate font-medium text-ink">{{ $row['member']->user->name }}</div>
                                <div class="flex flex-wrap items-center gap-x-3 text-sm text-ink-muted">
                                    <x-source-badge :role="$row['member']->role" class="text-sm" />
                                    @if ($row['lastSubmittedAt'])
                                        <span>{{ trans_choice(':count observation|:count observations', $row['reports']) }}</span>
                                    @else
                                        <span>{{ __('No observations yet') }}</span>
                                    @endif
                                </div>
                            </div>
                        </li>
                    @empty
                        <li><x-empty-state illustration="user-plus" :heading="__('Nobody else has access yet.')" :description="__('Invite a grandparent, carer or teacher to add what they see.')" /></li>
                    @endforelse
                </ul>
                @if ($pendingInvitations > 0)
                    <p class="mt-3 text-sm text-ink-muted">{{ trans_choice(':count pending invitation|:count pending invitations', $pendingInvitations) }}</p>
                @endif
                <flux:button :href="route('child.members')" size="sm" icon="user-plus" wire:navigate class="mt-4">{{ __('Invite observer') }}</flux:button>
            </section>

            {{-- Who has observed: counts only --}}
            @if ($observationCount > 0)
                <section aria-labelledby="who-heading">
                    <h2 id="who-heading" class="text-xl text-ink">{{ __('Who has observed') }}</h2>
                    <ul class="mt-4 space-y-4">
                        @foreach (\App\Enums\ChildMemberRole::cases() as $role)
                            @php($total = (int) ($observationsByRole[$role->value] ?? 0))
                            @if ($total > 0)
                                <li>
                                    <div class="flex items-center justify-between gap-3">
                                        <x-source-badge :role="$role" />
                                        <span class="font-display text-lg text-ink tabular-nums">{{ $total }}</span>
                                    </div>
                                    <div class="mt-2 h-2 rounded-full bg-surface-sunken" role="img" aria-label="{{ trans_choice(':count observation|:count observations', $total) }}">
                                        <div class="c-bar-grow h-2 rounded-full bg-obs" style="width: {{ round($total / $observationCount * 100) }}%"></div>
                                    </div>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                    <p class="mt-3 text-sm text-ink-muted">{{ __('Counts only. Observations are never scored or combined.') }}</p>
                </section>
            @endif

            {{-- Details and activity, on request --}}
            <section aria-label="{{ __('More details') }}" class="space-y-3">
                <x-help :title="__('Profile summary')" icon="user" tone="child">
                    <dl class="space-y-2">
                        @foreach ([
                            [__('Name'), $child->display_name],
                            [__('Date of birth'), $child->date_of_birth->translatedFormat('j F Y')],
                            [__('Age'), $ageLabel],
                            [__('Sex'), $child->sex?->label() ?? __('Not stated')],
                            [__('Care setting'), $child->care_setting ?: __('Not stated')],
                        ] as [$term, $value])
                            <div class="flex justify-between gap-4"><dt class="text-ink-muted">{{ $term }}</dt><dd class="text-end font-medium text-ink">{{ $value }}</dd></div>
                        @endforeach
                    </dl>
                    @if ($child->developmental_notes)
                        <p><span class="font-medium text-ink">{{ __('Developmental notes') }}:</span> {{ $child->developmental_notes }}</p>
                    @endif
                </x-help>
                <x-help :title="__('Recent activity')" icon="clock" tone="paper">
                    <ul class="space-y-2">
                        @forelse ($activity as $group)
                            @php($log = $group['log'])
                            <li class="flex flex-wrap justify-between gap-x-4 text-[0.9375rem]" wire:key="log-{{ $log->id }}">
                                <span class="text-ink">{{ $activityLabels[$log->action][0] }}@if ($group['count'] > 1) <span class="text-ink-muted">× {{ $group['count'] }}</span>@endif</span>
                                <span class="text-sm text-ink-muted">{{ $log->actor?->name ?? __('System') }}, {{ $log->created_at->diffForHumans() }}</span>
                            </li>
                        @empty
                            <li>{{ __('No activity recorded yet.') }}</li>
                        @endforelse
                    </ul>
                </x-help>
            </section>
        </aside>
    </div>
</div>
