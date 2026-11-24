<div class="w-full">
    {{-- ─── Profile header ─── --}}
    <header class="flex flex-wrap items-end justify-between gap-x-8 gap-y-5">
        <div class="flex min-w-0 items-center gap-5">
            <flux:avatar size="xl" circle :name="$child->display_name" />
            <div class="min-w-0">
                <h1 class="font-display text-3xl font-bold tracking-[-0.03em] text-ink sm:text-4xl">{{ $child->display_name }}</h1>
                <ul class="mt-3 flex flex-wrap gap-2 text-sm">
                    <li class="c-tag c-tag-out px-3 py-1 text-sm font-medium"><flux:icon.cake variant="micro" class="size-4" aria-hidden="true" />{{ $ageLabel }}</li>
                    <li class="c-tag c-tag-out px-3 py-1 text-sm font-medium"><flux:icon.calendar variant="micro" class="size-4" aria-hidden="true" />{{ __('Born :date', ['date' => $child->date_of_birth->format('j M Y')]) }}</li>
                    @if ($child->care_setting)
                        <li class="c-tag c-tag-out px-3 py-1 text-sm font-medium"><flux:icon.building-library variant="micro" class="size-4" aria-hidden="true" />{{ $child->care_setting }}</li>
                    @endif
                </ul>
            </div>
        </div>
        <div class="flex flex-wrap gap-2">
            <flux:button :href="route('child.edit')" icon="pencil-square" wire:navigate>{{ __('Edit profile') }}</flux:button>
            <flux:button :href="route('child.report')" icon="document-arrow-down" variant="primary" wire:navigate>{{ __('Report (PDF)') }}</flux:button>
        </div>
    </header>
    <p class="mt-4 flex items-center gap-2 text-sm text-ink-muted"><flux:icon.lock-closed variant="micro" aria-hidden="true" />{{ __('Only you, the parent, can see and edit this profile.') }}</p>

    <div class="mt-10 grid gap-x-12 gap-y-12 lg:grid-cols-[minmax(0,1fr)_20rem]">
        {{-- ─── Main column ─── --}}
        <div class="min-w-0 space-y-12">
            {{-- Screening history --}}
            <section aria-labelledby="screenings-heading">
                <div class="flex flex-wrap items-baseline justify-between gap-4">
                    <h2 id="screenings-heading" class="flex items-center gap-3 font-display text-xl font-bold text-ink">
                        <x-icon-circle icon="clipboard-document-check" tone="teal" size="sm" />{{ __('Screening history') }}
                    </h2>
                    <a href="{{ route('assessments.index') }}" wire:navigate class="shrink-0 text-sm font-semibold text-ink underline underline-offset-4">{{ __('All results') }}</a>
                </div>
                <p class="mt-2 flex flex-wrap items-center gap-2 text-sm text-ink-muted">
                    <flux:icon.calendar-days variant="micro" aria-hidden="true" />
                    @if ($instrument && $window)
                        {{ $isEligible ? __('M-CHAT-R eligible until :date', ['date' => $window['until']->format('j M Y')]) : __('M-CHAT-R window: :from to :until', ['from' => $window['from']->format('j M Y'), 'until' => $window['until']->format('j M Y')]) }}
                    @else
                        {{ __('Official M-CHAT-R results, parent report') }}
                    @endif
                    @if ($draft)
                        <span class="c-tag c-tag-out"><flux:icon.pause variant="micro" class="size-3.5" aria-hidden="true" />{{ __('1 in progress') }}</span>
                    @endif
                </p>

                <ul class="c-ruled mt-4">
                    @forelse ($assessments as $assessment)
                        <li wire:key="a-{{ $assessment->id }}">
                            <a href="{{ route('assessments.show', $assessment) }}" wire:navigate class="group/row -mx-2 flex flex-wrap items-center gap-x-6 gap-y-3 rounded-lg px-2 py-4 transition-colors hover:bg-surface-muted">
                                <span class="w-20 shrink-0 font-display text-3xl font-bold tracking-[-0.02em] text-ink tabular-nums">{{ $assessment->total_score }}<span class="ms-0.5 text-sm font-normal tracking-normal text-ink-muted">/20</span></span>
                                <span class="min-w-48 flex-1">
                                    <span class="block font-semibold text-ink">{{ $assessment->completed_at?->format('j F Y') }}</span>
                                    <span class="block text-sm text-ink-muted">{{ __('Age :age months', ['age' => $assessment->child_age_months]) }}</span>
                                    <span class="block text-sm text-ink-muted">{{ $assessment->finalOutcome()?->label() }}</span>
                                    <x-score-gauge :score="$assessment->total_score" compact class="mt-3 max-w-56" />
                                </span>
                                @if ($assessment->risk_level)
                                    <span @class(['c-tag', 'c-tag-in' => $assessment->risk_level === \App\Enums\RiskLevel::Low, 'c-tag-out' => $assessment->risk_level === \App\Enums\RiskLevel::Medium, 'c-tag-alert' => $assessment->risk_level === \App\Enums\RiskLevel::High])>
                                        <flux:icon :name="$assessment->risk_level->icon()" variant="micro" class="size-3.5" aria-hidden="true" />{{ $assessment->risk_level->label() }}
                                    </span>
                                @endif
                                <flux:icon.chevron-right variant="mini" class="size-5 shrink-0 text-ink-muted transition-transform group-hover/row:translate-x-0.5" aria-hidden="true" />
                            </a>
                        </li>
                    @empty
                        <li class="flex flex-wrap items-center gap-3 py-6 text-base text-ink-muted">
                            <x-icon-circle icon="clipboard-document-check" tone="paper" />
                            {{ __('No completed screenings yet.') }}
                            @if ($isEligible)
                                <a href="{{ route('screening.create') }}" wire:navigate class="font-semibold text-ink underline underline-offset-4">{{ __('Begin the M-CHAT-R') }}</a>
                            @endif
                        </li>
                    @endforelse
                </ul>
            </section>

            {{-- Timeline preview --}}
            <section aria-labelledby="timeline-heading">
                <div class="flex flex-wrap items-baseline justify-between gap-4">
                    <h2 id="timeline-heading" class="flex items-center gap-3 font-display text-xl font-bold text-ink">
                        <x-icon-circle icon="clock" tone="sky" size="sm" />{{ __('Observation timeline') }}
                    </h2>
                    <a href="{{ route('child.history') }}" wire:navigate class="shrink-0 text-sm font-semibold text-ink underline underline-offset-4">{{ __('Full timeline') }}</a>
                </div>
                <p class="mt-2 text-sm text-ink-muted">{{ __('Every record keeps its own source') }}</p>
                <ol class="c-ruled mt-4">
                    @foreach ($timeline as $entry)
                        <x-timeline-item :entry="$entry" compact wire:key="tl-{{ $loop->index }}" />
                    @endforeach
                </ol>
            </section>

            {{-- Recent activity --}}
            <section aria-labelledby="activity-heading">
                <h2 id="activity-heading" class="flex items-center gap-3 font-display text-xl font-bold text-ink">
                    <x-icon-circle icon="bolt" tone="paper" size="sm" />{{ __('Recent activity') }}
                </h2>
                <ul class="c-ruled mt-4">
                    @forelse ($activity as $group)
                        @php($log = $group['log'])
                        <li class="flex items-center gap-3 py-3" wire:key="log-{{ $log->id }}">
                            <x-icon-circle :icon="$activityLabels[$log->action][1]" tone="paper" size="sm" />
                            <div class="min-w-0 flex-1 sm:flex sm:items-baseline sm:justify-between sm:gap-6">
                                <div class="text-base text-ink">{{ $activityLabels[$log->action][0] }}@if ($group['count'] > 1) <span class="text-ink-muted">× {{ $group['count'] }}</span>@endif</div>
                                <div class="shrink-0 text-sm text-ink-muted">{{ $log->actor?->name ?? __('System') }}, {{ $log->created_at->diffForHumans() }}</div>
                            </div>
                        </li>
                    @empty
                        <li class="py-3 text-base text-ink-muted">{{ __('No activity recorded yet.') }}</li>
                    @endforelse
                </ul>
            </section>
        </div>

        {{-- ─── Aside ─── --}}
        <aside class="min-w-0 space-y-12">
            <section aria-labelledby="summary-heading">
                <h2 id="summary-heading" class="font-display text-xl font-bold text-ink">{{ __('Profile summary') }}</h2>
                <dl class="c-ruled mt-4 text-base">
                    @foreach ([
                        ['user', __('Name'), $child->display_name],
                        ['calendar', __('Date of birth'), $child->date_of_birth->format('j F Y')],
                        ['cake', __('Age'), $ageLabel],
                        ['identification', __('Sex'), $child->sex?->label() ?? __('Not stated')],
                        ['building-library', __('Care setting'), $child->care_setting ?: __('Not stated')],
                    ] as [$icon, $term, $value])
                        <div class="flex items-center justify-between gap-4 py-2.5">
                            <dt class="flex items-center gap-2 text-ink-muted"><flux:icon :name="$icon" variant="micro" class="size-4" aria-hidden="true" />{{ $term }}</dt>
                            <dd class="text-end font-semibold text-ink">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
                @if ($child->developmental_notes)
                    <div class="mt-4 flex gap-3 rounded-xl bg-surface-muted p-4 text-base leading-relaxed text-ink-soft">
                        <flux:icon.chat-bubble-left-ellipsis variant="mini" class="mt-1 size-4 shrink-0 text-ink" aria-hidden="true" />
                        <div>
                            <div class="mb-1 text-sm font-semibold text-ink">{{ __('Developmental notes') }}</div>
                            {{ $child->developmental_notes }}
                        </div>
                    </div>
                @endif
            </section>

            <section aria-labelledby="observers-heading">
                <div class="flex items-baseline justify-between gap-4">
                    <h2 id="observers-heading" class="font-display text-xl font-bold text-ink">{{ __('Observers') }}</h2>
                    <a href="{{ route('child.members') }}" wire:navigate class="text-sm font-semibold text-ink underline underline-offset-4">{{ __('Manage') }}</a>
                </div>
                <ul class="c-ruled mt-4">
                    @forelse ($observers as $row)
                        <li class="flex items-start gap-3 py-3" wire:key="o-{{ $row['member']->id }}">
                            <flux:avatar size="sm" circle :name="$row['member']->user->name" :initials="$row['member']->user->initials()" />
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="min-w-0 truncate font-semibold text-ink">{{ $row['member']->user->name }}</span>
                                    <x-source-badge :role="$row['member']->role" />
                                </div>
                                <div class="mt-0.5 text-sm text-ink-muted">
                                    @if ($row['lastSubmittedAt'])
                                        <span class="block">{{ trans_choice(':count observation|:count observations', $row['reports']) }}</span>
                                        <span class="block">{{ __('last :time', ['time' => \Illuminate\Support\Carbon::parse($row['lastSubmittedAt'])->diffForHumans()]) }}</span>
                                    @else
                                        {{ __('No observations yet') }}
                                    @endif
                                </div>
                            </div>
                        </li>
                    @empty
                        <li class="py-3 text-base text-ink-muted">{{ __('Nobody else has access yet.') }}</li>
                    @endforelse
                </ul>
                @if ($pendingInvitations > 0)
                    <p class="mt-3 flex items-center gap-2 text-sm text-ink-muted"><flux:icon.envelope variant="micro" aria-hidden="true" />{{ trans_choice(':count pending invitation|:count pending invitations', $pendingInvitations) }}</p>
                @endif
                <div class="mt-4">
                    <flux:button :href="route('child.members')" size="sm" icon="user-plus" wire:navigate>{{ __('Invite observer') }}</flux:button>
                </div>
            </section>

            @if ($observationCount > 0)
                <section aria-labelledby="who-heading">
                    <h2 id="who-heading" class="font-display text-xl font-bold text-ink">{{ __('Who has observed') }}</h2>
                    <ul class="mt-4 space-y-4">
                        @foreach (\App\Enums\ChildMemberRole::cases() as $role)
                            @php($total = (int) ($observationsByRole[$role->value] ?? 0))
                            @if ($total > 0)
                                <li>
                                    <div class="flex items-center justify-between gap-3">
                                        <x-source-badge :role="$role" />
                                        <span class="font-display text-lg font-bold text-ink tabular-nums">{{ $total }}</span>
                                    </div>
                                    <div class="mt-2 h-2 rounded-full bg-surface-sunken" role="img" aria-label="{{ trans_choice(':count observation|:count observations', $total) }}">
                                        <div class="h-2 rounded-full bg-sand" style="width: {{ round($total / $observationCount * 100) }}%"></div>
                                    </div>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                    <p class="mt-4 flex gap-2 text-sm text-ink-muted"><flux:icon.information-circle variant="micro" class="mt-0.5 shrink-0" aria-hidden="true" />{{ __('Counts only. Observations are never scored or combined.') }}</p>
                </section>
            @endif
        </aside>
    </div>
</div>
