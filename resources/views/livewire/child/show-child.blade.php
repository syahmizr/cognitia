<div class="mx-auto w-full max-w-6xl animate-enter">
    {{-- ─── Profile header ─── --}}
    <section class="c-hero-gradient relative overflow-hidden rounded-3xl border border-line p-6 shadow-xs sm:p-8">
        <div class="c-dots pointer-events-none absolute inset-y-0 end-0 hidden w-1/3 opacity-40 [mask-image:linear-gradient(to_left,black,transparent)] md:block" aria-hidden="true"></div>
        <div class="relative flex flex-wrap items-center gap-6">
            <flux:avatar size="xl" circle :name="$child->display_name" color="teal" class="ring-4 ring-surface" />
            <div class="min-w-0 flex-1">
                <div class="c-eyebrow">{{ __('Child profile') }}</div>
                <h1 class="mt-1 font-display text-3xl font-semibold tracking-tight text-ink">{{ $child->display_name }}</h1>
                <div class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-sm text-ink-muted">
                    <span class="flex items-center gap-1.5"><flux:icon.cake variant="micro" />{{ $ageLabel }}</span>
                    <span class="flex items-center gap-1.5"><flux:icon.calendar variant="micro" />{{ __('Born :date', ['date' => $child->date_of_birth->format('j F Y')]) }}</span>
                    @if ($child->sex)<span class="flex items-center gap-1.5"><flux:icon.user variant="micro" />{{ $child->sex->label() }}</span>@endif
                    @if ($child->care_setting)<span class="flex items-center gap-1.5"><flux:icon.building-library variant="micro" />{{ $child->care_setting }}</span>@endif
                </div>
            </div>
            <div class="flex flex-wrap gap-2">
                <flux:button :href="route('child.edit')" icon="pencil-square" wire:navigate>{{ __('Edit profile') }}</flux:button>
                <flux:button :href="route('child.report')" icon="document-arrow-down" variant="primary" wire:navigate>{{ __('Report (PDF)') }}</flux:button>
            </div>
        </div>
        <p class="relative mt-5 flex items-center gap-2 text-xs text-ink-muted"><flux:icon.lock-closed variant="micro" />{{ __('Only you, the parent, can see and edit this profile.') }}</p>
    </section>

    <div class="mt-6 grid gap-5 lg:grid-cols-3">
        {{-- ─── Left column ─── --}}
        <div class="space-y-5 lg:col-span-2">
            {{-- Summary tiles --}}
            <div class="grid gap-4 sm:grid-cols-3">
                <x-stat-card :label="__('Screenings')" :value="$assessmentCount" icon="clipboard-document-check" :href="route('assessments.index')">
                    @if ($draft){{ __('1 in progress') }}@endif
                </x-stat-card>
                <x-stat-card :label="__('Observations')" :value="$observationCount" icon="document-text" tone="lavender" :href="route('observations.index')" />
                <x-stat-card :label="__('Observers')" :value="$observers->count()" icon="user-group" tone="peach" :href="route('child.members')">
                    @if ($pendingInvitations > 0){{ trans_choice(':count pending invitation|:count pending invitations', $pendingInvitations) }}@endif
                </x-stat-card>
            </div>

            {{-- Screening history --}}
            <div class="c-card overflow-hidden">
                <div class="flex items-center justify-between gap-4 border-b border-line px-6 py-4">
                    <div>
                        <h2 class="font-display text-base font-semibold text-ink">{{ __('Screening history') }}</h2>
                        <p class="text-xs text-ink-muted">
                            @if ($instrument && $window)
                                {{ $isEligible ? __('M-CHAT-R eligible until :date', ['date' => $window['until']->format('j M Y')]) : __('M-CHAT-R window: :from – :until', ['from' => $window['from']->format('j M Y'), 'until' => $window['until']->format('j M Y')]) }}
                            @else
                                {{ __('Official M-CHAT-R results, parent report') }}
                            @endif
                        </p>
                    </div>
                    <flux:link :href="route('assessments.index')" wire:navigate class="shrink-0 text-sm">{{ __('All results') }}</flux:link>
                </div>
                @forelse ($assessments as $assessment)
                    <a href="{{ route('assessments.show', $assessment) }}" wire:navigate wire:key="a-{{ $assessment->id }}" class="flex flex-wrap items-center gap-4 border-b border-line px-6 py-3.5 transition last:border-0 hover:bg-surface-muted">
                        <div class="w-16 shrink-0 font-display text-xl font-semibold text-ink">{{ $assessment->total_score }}<span class="text-sm font-normal text-ink-muted">/20</span></div>
                        <div class="min-w-0 flex-1">
                            <div class="text-sm font-medium text-ink">{{ $assessment->completed_at?->format('j F Y') }}</div>
                            <div class="text-xs text-ink-muted">{{ __('Age :age months', ['age' => $assessment->child_age_months]) }} · {{ $assessment->finalOutcome()?->label() }}</div>
                        </div>
                        @if ($assessment->risk_level)
                            <flux:badge size="sm" :color="$assessment->risk_level->color()" :icon="$assessment->risk_level->icon()">{{ $assessment->risk_level->label() }}</flux:badge>
                        @endif
                    </a>
                @empty
                    <div class="px-6 py-8 text-center text-sm text-ink-muted">
                        {{ __('No completed screenings yet.') }}
                        @if ($isEligible)
                            <flux:link :href="route('screening.create')" wire:navigate>{{ __('Begin the M-CHAT-R') }}</flux:link>
                        @endif
                    </div>
                @endforelse
            </div>

            {{-- Timeline preview --}}
            <div class="c-card p-6">
                <div class="mb-5 flex items-center justify-between gap-4">
                    <div>
                        <h2 class="font-display text-base font-semibold text-ink">{{ __('Observation timeline') }}</h2>
                        <p class="text-xs text-ink-muted">{{ __('Every record keeps its own source') }}</p>
                    </div>
                    <flux:link :href="route('child.history')" wire:navigate class="shrink-0 text-sm">{{ __('Full timeline') }}</flux:link>
                </div>
                <ol>
                    @foreach ($timeline as $entry)
                        <x-timeline-item :entry="$entry" compact wire:key="tl-{{ $loop->index }}" />
                    @endforeach
                </ol>
            </div>
        </div>

        {{-- ─── Right column ─── --}}
        <div class="space-y-5">
            {{-- Profile summary --}}
            <div class="c-card p-6">
                <h2 class="font-display text-base font-semibold text-ink">{{ __('Profile summary') }}</h2>
                <dl class="mt-4 space-y-3 text-sm">
                    @foreach ([
                        [__('Name'), $child->display_name],
                        [__('Date of birth'), $child->date_of_birth->format('j F Y')],
                        [__('Age'), $ageLabel],
                        [__('Sex'), $child->sex?->label() ?? __('Not stated')],
                        [__('Care setting'), $child->care_setting ?: __('Not stated')],
                    ] as [$term, $value])
                        <div class="flex justify-between gap-4">
                            <dt class="text-ink-muted">{{ $term }}</dt>
                            <dd class="text-end font-medium text-ink">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
                @if ($child->developmental_notes)
                    <div class="mt-4 rounded-lg bg-surface-muted p-3 text-sm leading-relaxed text-ink-soft">
                        <div class="mb-1 text-xs font-semibold text-ink-muted">{{ __('Developmental notes') }}</div>
                        {{ $child->developmental_notes }}
                    </div>
                @endif
            </div>

            {{-- Observers --}}
            <div class="c-card p-6">
                <div class="flex items-center justify-between gap-4">
                    <h2 class="font-display text-base font-semibold text-ink">{{ __('Observers') }}</h2>
                    <flux:link :href="route('child.members')" wire:navigate class="text-sm">{{ __('Manage') }}</flux:link>
                </div>
                <div class="-mx-2 mt-3 space-y-1">
                    @forelse ($observers as $row)
                        <div class="flex items-center gap-3 rounded-lg px-2 py-2" wire:key="o-{{ $row['member']->id }}">
                            <flux:avatar size="sm" circle :name="$row['member']->user->name" :initials="$row['member']->user->initials()" />
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2">
                                    <span class="truncate text-sm font-medium text-ink">{{ $row['member']->user->name }}</span>
                                    <x-source-badge :role="$row['member']->role" />
                                </div>
                                <div class="mt-0.5 text-xs text-ink-muted">
                                    @if ($row['lastSubmittedAt'])
                                        {{ trans_choice(':count observation|:count observations', $row['reports']) }} · {{ __('last :time', ['time' => \Illuminate\Support\Carbon::parse($row['lastSubmittedAt'])->diffForHumans()]) }}
                                    @else
                                        {{ __('No observations yet') }}
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="px-2 text-sm text-ink-muted">{{ __('Nobody else has access yet.') }}</p>
                    @endforelse
                </div>
                <flux:button :href="route('child.members')" size="sm" icon="user-plus" class="mt-4 w-full" wire:navigate>{{ __('Invite observer') }}</flux:button>
            </div>

            {{-- Observations by role --}}
            @if ($observationCount > 0)
                <div class="c-card p-6">
                    <h2 class="font-display text-base font-semibold text-ink">{{ __('Who has observed') }}</h2>
                    <div class="mt-4 space-y-3">
                        @foreach (\App\Enums\ChildMemberRole::cases() as $role)
                            @php($total = (int) ($observationsByRole[$role->value] ?? 0))
                            @if ($total > 0)
                                <div>
                                    <div class="mb-1 flex items-center justify-between text-sm">
                                        <x-source-badge :role="$role" />
                                        <span class="font-medium text-ink">{{ $total }}</span>
                                    </div>
                                    <div class="h-1.5 rounded-full bg-surface-sunken">
                                        <div class="h-1.5 rounded-full bg-accent" style="width: {{ round($total / $observationCount * 100) }}%"></div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                    <p class="mt-4 text-xs text-ink-muted">{{ __('Counts only. Observations are never scored or combined.') }}</p>
                </div>
            @endif

            {{-- Recent activity --}}
            <div class="c-card p-6">
                <h2 class="font-display text-base font-semibold text-ink">{{ __('Recent activity') }}</h2>
                <ul class="mt-4 space-y-3">
                    @forelse ($activity as $group)
                        @php($log = $group['log'])
                        <li class="flex gap-3" wire:key="log-{{ $log->id }}">
                            <x-notice-icon :icon="$activityLabels[$log->action][1]" size="sm" />
                            <div class="min-w-0 text-sm">
                                <div class="text-ink">{{ $activityLabels[$log->action][0] }}@if ($group['count'] > 1) <span class="text-ink-muted">× {{ $group['count'] }}</span>@endif</div>
                                <div class="text-xs text-ink-muted">{{ $log->actor?->name ?? __('System') }} · {{ $log->created_at->diffForHumans() }}</div>
                            </div>
                        </li>
                    @empty
                        <li class="text-sm text-ink-muted">{{ __('No activity recorded yet.') }}</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
