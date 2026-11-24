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
                                    <span class="flex items-center gap-1.5"><flux:icon.clock variant="micro" aria-hidden="true" />{{ __('Expires :date', ['date' => $invitation->expires_at->translatedFormat('j M Y')]) }}</span>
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
    @elseif ($membership->isParent())
        @php
            $fieldClass = match ($nextStep['tone']) {
                'observation' => 'bg-obs-soft',
                'child' => 'bg-child-soft',
                default => 'bg-screen-soft',
            };
            $isScreeningStep = in_array($nextStep['kind'], ['continue', 'start', 'rescreen', 'book-followup', 'followup-booked', 'record-followup', 'book-evaluation', 'evaluation-booked', 'update-evaluation'], true);
            $markerTone = fn (array $entry): string => match ($entry['kind']) {
                'screening', 'followup' => 'bg-screen-soft text-screen-ink',
                'observation' => 'bg-obs-soft text-obs-ink',
                'appointment' => 'bg-child-soft text-child-ink',
                default => 'bg-home-soft text-home-ink',
            };
        @endphp

        <div class="space-y-10 sm:space-y-12">
            {{-- 1. Welcome --}}
            <section x-data="tilt(3)" aria-labelledby="welcome-heading" class="c-tilt relative overflow-hidden rounded-[2rem] bg-child-soft px-5 py-5 sm:px-10 sm:py-10">
                <div class="pointer-events-none absolute -end-2 -bottom-4 hidden items-end gap-2 md:flex" aria-hidden="true">
                    <x-illustration name="blocks" class="c-bob size-24 -rotate-6" />
                    <x-illustration name="balloon" class="c-bob mb-12 size-20" />
                    <x-illustration name="sprout" class="c-bob size-16" />
                </div>
                <div class="relative flex items-center gap-4 sm:gap-6">
                    <x-child-avatar :child="$child" size="xl" class="ring-4 ring-surface max-sm:hidden" />
                    <x-child-avatar :child="$child" size="md" class="ring-4 ring-surface sm:hidden" />
                    <div class="min-w-0">
                        <h1 id="welcome-heading" class="text-2xl text-ink sm:text-4xl">{{ $greeting }}, {{ $firstName }}</h1>
                        <p class="mt-1 text-base text-ink-soft sm:mt-1.5 sm:text-lg">{{ __('Here is what is happening with :name, :age months old.', ['name' => $child->display_name, 'age' => $ageInMonths]) }}</p>
                        <a href="{{ route('child.show') }}" wire:navigate class="mt-1 inline-flex min-h-11 items-center gap-1 font-medium text-child-ink underline decoration-2 underline-offset-4 hover:decoration-transparent sm:mt-3">
                            {{ __('View :name\'s profile', ['name' => $child->display_name]) }}
                            <flux:icon.chevron-right variant="micro" class="size-4" aria-hidden="true" />
                        </a>
                    </div>
                </div>
            </section>

            <div class="grid gap-10 lg:grid-cols-[minmax(0,1.5fr)_minmax(0,1fr)] lg:gap-8">
                {{-- 2. Your next step --}}
                <section aria-labelledby="next-heading" class="rounded-[2rem] {{ $fieldClass }} p-6 sm:p-8">
                    <h2 id="next-heading" class="text-xl text-ink">{{ __('Your next step') }}</h2>

                    <div class="mt-4 grid grid-cols-[auto_minmax(0,1fr)] items-center gap-x-5 gap-y-4 sm:mt-5 sm:gap-x-6">
                        @if ($nextStep['progress'])
                            <x-progress-ring :value="$nextStep['progress']['done']" :max="$nextStep['progress']['total']" size="size-24 sm:size-32 sm:row-span-2"
                                :label="__(':done of :total answered', ['done' => $nextStep['progress']['done'], 'total' => $nextStep['progress']['total']])">
                                <span class="font-display text-3xl leading-none text-screen-ink tabular-nums sm:text-4xl">{{ $nextStep['progress']['done'] }}</span>
                                <span class="mt-1 text-xs text-ink-muted sm:text-sm">{{ __('of :total', ['total' => $nextStep['progress']['total']]) }}</span>
                            </x-progress-ring>
                        @else
                            <span class="flex size-20 shrink-0 items-center justify-center rounded-full bg-surface sm:row-span-2 sm:size-28">
                                <x-illustration :name="$nextStep['illustration']" class="size-12 sm:size-16" />
                            </span>
                        @endif

                        <h3 class="text-2xl text-ink sm:self-end sm:text-3xl">{{ $nextStep['title'] }}</h3>

                        <div class="col-span-2 min-w-0 sm:col-span-1 sm:col-start-2 sm:self-start">
                            @if ($nextStep['text'] !== '')
                                <p class="max-w-[46ch] text-ink-soft">{{ $nextStep['text'] }}</p>
                            @endif
                            <flux:button :href="$nextStep['url']" variant="primary" icon-trailing="chevron-right" wire:navigate class="mt-4 max-sm:w-full sm:mt-5">{{ $nextStep['action'] }}</flux:button>
                        </div>
                    </div>

                    @if ($nextStep['steps'] !== [])
                        <ol class="mt-8 grid grid-cols-3 gap-2 border-t border-ink/10 pt-6" aria-label="{{ __('Progress of this screening') }}">
                            @foreach ($nextStep['steps'] as $step)
                                <li @if ($step['state'] === 'current' || $step['state'] === 'attention') aria-current="step" @endif class="relative flex flex-col items-center text-center">
                                    @unless ($loop->last)
                                        <span @class(['absolute top-4 start-1/2 h-0.5 w-full', 'bg-signal' => $step['state'] === 'done', 'bg-ink/15' => $step['state'] !== 'done']) aria-hidden="true"></span>
                                    @endunless
                                    <span @class([
                                        'relative flex size-8 items-center justify-center rounded-full',
                                        'bg-signal text-white' => $step['state'] === 'done',
                                        'bg-primary text-on-primary' => $step['state'] === 'current',
                                        'bg-watch-soft text-watch-ink ring-2 ring-watch' => $step['state'] === 'attention',
                                        'bg-surface text-ink-muted' => $step['state'] === 'upcoming',
                                    ]) aria-hidden="true">
                                        @if ($step['state'] === 'done')
                                            <flux:icon.check variant="micro" class="size-4" />
                                        @else
                                            <span class="text-sm font-medium">{{ $loop->iteration }}</span>
                                        @endif
                                    </span>
                                    <span class="mt-2 text-sm font-medium text-ink">{{ $step['label'] }}</span>
                                    <span class="text-xs text-ink-muted">{{ $step['detail'] }}</span>
                                </li>
                            @endforeach
                        </ol>
                    @endif

                    @if ($previousAssessment)
                        <p class="mt-6 flex flex-wrap items-center gap-x-3 gap-y-2 border-t border-ink/10 pt-5 text-sm text-ink-soft">
                            <span>{{ __('Previous screening') }}</span>
                            <x-meta>{{ $previousAssessment->completed_at?->translatedFormat('j M Y') }}</x-meta>
                            @if ($previousAssessment->risk_level)
                                <x-status :risk="$previousAssessment->risk_level" class="text-sm" />
                            @endif
                            <a href="{{ route('assessments.show', $previousAssessment) }}" wire:navigate class="font-medium text-ink underline underline-offset-4">{{ __('View result') }}</a>
                        </p>
                    @endif

                    @if ($isScreeningStep)
                        <p class="mt-5 flex items-center gap-2 text-sm text-ink-muted">
                            <flux:icon.information-circle variant="micro" class="size-4 shrink-0" aria-hidden="true" />
                            {{ __('Screening support only, not a diagnosis.') }}
                        </p>
                    @endif
                </section>

                {{-- 3. The child's journey: the latest three moments, newest first --}}
                <section aria-labelledby="journey-heading" class="lg:pt-2">
                    <div class="flex flex-wrap items-baseline justify-between gap-x-6 gap-y-2">
                        <h2 id="journey-heading" class="text-xl text-ink">{{ __(':name\'s Journey', ['name' => $child->display_name]) }}</h2>
                        <a href="{{ route('child.history') }}" wire:navigate class="inline-flex min-h-11 items-center gap-1 font-medium text-ink underline underline-offset-4 hover:decoration-transparent">
                            {{ __('See the full journey') }}<flux:icon.chevron-right variant="micro" class="size-4" aria-hidden="true" />
                        </a>
                    </div>

                    @if ($journey->isEmpty())
                        <x-empty-state class="mt-5" illustration="sprout" :heading="__('The journey starts here')" :description="__('Screenings, notes from home and childcare, and appointments will appear here as they happen.')" />
                    @else
                        <ol class="mt-6 space-y-6">
                            @foreach ($journey as $entry)
                                @php
                                    $role = \App\Enums\ChildMemberRole::tryFrom((string) $entry['role']);
                                @endphp
                                <li class="relative" wire:key="journey-{{ $loop->index }}">
                                    @unless ($loop->last)
                                        <span class="absolute start-7 top-14 -bottom-6 w-0.5 rounded-full bg-line-strong" aria-hidden="true"></span>
                                    @endunless
                                    <{{ $entry['url'] ? 'a' : 'div' }} @if ($entry['url']) href="{{ $entry['url'] }}" wire:navigate @endif
                                        class="group flex gap-4">
                                        <span class="relative flex size-14 shrink-0 items-center justify-center rounded-full ring-4 ring-canvas {{ $markerTone($entry) }}" aria-hidden="true">
                                            <flux:icon :name="$entry['icon']" variant="solid" class="size-6" />
                                        </span>
                                        <span class="min-w-0 pt-1">
                                            <time datetime="{{ $entry['date']->toDateString() }}" class="text-sm text-ink-muted">{{ $entry['date']->translatedFormat('j M Y') }}</time>
                                            <span class="block font-medium text-ink group-hover:underline group-hover:underline-offset-4">{{ $entry['title'] }}</span>
                                            @if ($entry['kind'] === 'observation' && $role)
                                                <x-source-badge :role="$role" :label="\Illuminate\Support\Str::before($entry['source'], ' · ')" class="mt-1 text-sm" />
                                            @endif
                                        </span>
                                    </{{ $entry['url'] ? 'a' : 'div' }}>
                                </li>
                            @endforeach
                        </ol>
                    @endif
                </section>
            </div>

            <x-parent-tour />

            {{-- 4. Waiting for you: only genuine pending tasks --}}
            <section aria-labelledby="waiting-heading">
                <h2 id="waiting-heading" class="flex items-center gap-2.5 text-xl text-ink">
                    {{ __('Waiting for you') }}
                    @if ($notifications !== [])
                        <x-meta soft class="tabular-nums">{{ count($notifications) }}</x-meta>
                    @endif
                </h2>

                @if ($notifications === [])
                    <div class="mt-4 flex items-center gap-4 rounded-[1.5rem] bg-surface-muted p-5">
                        <x-illustration name="smile" class="size-12" />
                        <div>
                            <p class="font-medium text-ink">{{ __('You\'re all caught up') }}</p>
                            <p class="text-sm text-ink-muted">{{ __('New tasks appear here when something needs you.') }}</p>
                        </div>
                    </div>
                @else
                    <ul class="mt-4 grid gap-3 md:grid-cols-2">
                        @foreach ($notifications as $notice)
                            <li class="flex gap-3.5 rounded-[1.5rem] border border-line bg-surface p-4 sm:p-5" wire:key="waiting-{{ $notice['key'] }}">
                                <x-icon-circle :icon="$notice['icon']" :tone="$notice['tone']" />
                                <div class="min-w-0 flex-1">
                                    <p class="text-[0.9375rem] leading-snug text-ink">{{ $notice['text'] }}</p>
                                    @if ($notice['url'])
                                        <a href="{{ $notice['url'] }}" wire:navigate class="mt-2 inline-flex min-h-9 items-center gap-1 text-sm font-medium text-ink underline underline-offset-4 hover:decoration-transparent">
                                            {{ $notice['action'] }}<flux:icon.chevron-right variant="micro" class="size-4" aria-hidden="true" />
                                        </a>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>
    @else
        @php
            // Caregivers watch daily life at home; educators watch group routines. Each home speaks to that setting.
            $theme = $isEducator
                ? [
                    'field' => 'bg-screen-soft', 'ink' => 'text-screen-ink', 'tile' => 'bg-screen-soft', 'tone' => 'screening',
                    'art' => ['graduation-cap', 'blocks'],
                    'lead' => __('Thank you for sharing what you see at school or childcare. Your notes show :name\'s family how :name gets on in a group.', ['name' => $child->display_name]),
                    'momentsHeading' => __('Moments to watch in class'),
                    'moments' => [
                        ['users', __('Circle or group time'), __('Does :name join in, look at the teacher, follow along?', ['name' => $child->display_name])],
                        ['squares-2x2', __('Free play with other children'), __('Who does :name play with, and how?', ['name' => $child->display_name])],
                        ['arrows-right-left', __('Moving between activities'), __('How does :name handle changes in the routine?', ['name' => $child->display_name])],
                        ['chat-bubble-left-ellipsis', __('Asking for help or things'), __('How does :name let you know what they need?', ['name' => $child->display_name])],
                    ],
                ]
                : [
                    'field' => 'bg-obs-soft', 'ink' => 'text-obs-ink', 'tile' => 'bg-obs-soft', 'tone' => 'obs',
                    'art' => ['heart', 'home'],
                    'lead' => __('Thank you for helping :name\'s family see the bigger picture. Everyday moments at home or in care matter most.', ['name' => $child->display_name]),
                    'momentsHeading' => __('Everyday moments to watch'),
                    'moments' => [
                        ['cake', __('Meal times'), __('How does :name show what they want to eat or drink?', ['name' => $child->display_name])],
                        ['sparkles', __('Playing'), __('What does :name like to play with, and does :name share it with you?', ['name' => $child->display_name])],
                        ['bell', __('Hearing their name'), __('Does :name look up when you call them?', ['name' => $child->display_name])],
                        ['map-pin', __('Out and about'), __('How does :name react to new places, sounds and people?', ['name' => $child->display_name])],
                    ],
                ];
            $settingCount = count($ownEnvironments);
        @endphp

        {{-- Welcome --}}
        <section aria-labelledby="observer-heading" class="relative overflow-hidden rounded-[2rem] {{ $theme['field'] }} px-5 py-7 sm:px-10 sm:py-10">
            <div class="pointer-events-none absolute -end-2 -bottom-4 hidden items-end gap-2 md:flex" aria-hidden="true">
                <x-illustration :name="$theme['art'][0]" class="c-bob size-20 -rotate-6" />
                <x-illustration :name="$theme['art'][1]" class="c-bob size-24" />
            </div>
            <div class="relative flex flex-col items-start gap-5 sm:flex-row sm:items-center md:pe-48">
                <x-child-avatar :child="$child" size="lg" class="ring-4 ring-surface" />
                <div class="min-w-0">
                    <p class="flex items-center gap-2 text-sm font-medium {{ $theme['ink'] }}">
                        <x-source-badge :role="$membership->role" />
                        @if ($membership->relationship_label)
                            <span>({{ $membership->relationship_label }})</span>
                        @endif
                    </p>
                    <h1 id="observer-heading" class="mt-1 text-3xl text-ink sm:text-4xl">{{ $greeting }}, {{ $firstName }}</h1>
                    <p class="mt-2 max-w-xl text-ink-soft">{{ $theme['lead'] }}</p>
                    <div class="mt-5">
                        <flux:button :href="route('observations.create')" variant="primary" icon="pencil-square" wire:navigate>{{ __('New observation') }}</flux:button>
                    </div>
                </div>
            </div>
        </section>

        <div class="mt-10 grid gap-x-12 gap-y-12 lg:grid-cols-[minmax(0,1fr)_20rem]">
            <div class="min-w-0 space-y-12">
                {{-- Your notes so far --}}
                <section aria-labelledby="so-far-heading">
                    <h2 id="so-far-heading" class="text-xl text-ink">{{ __('Your notes about :name', ['name' => $child->display_name]) }}</h2>
                    <dl class="mt-4 grid grid-cols-3 gap-3">
                        <div class="rounded-2xl bg-surface-muted p-4">
                            <dt class="text-sm text-ink-muted">{{ __('Observations') }}</dt>
                            <dd class="mt-1 font-display text-3xl text-ink tabular-nums">{{ $ownCount }}</dd>
                        </div>
                        <div class="rounded-2xl bg-surface-muted p-4">
                            <dt class="text-sm text-ink-muted">{{ __('Settings') }}</dt>
                            <dd class="mt-1 font-display text-3xl text-ink tabular-nums">{{ $settingCount }}</dd>
                        </div>
                        <div class="rounded-2xl bg-surface-muted p-4">
                            <dt class="text-sm text-ink-muted">{{ __('Last one') }}</dt>
                            <dd class="mt-1 font-medium text-ink">{{ $lastReport ? $lastReport->observed_on->translatedFormat('j M') : __('None yet') }}</dd>
                        </div>
                    </dl>
                </section>

                {{-- Moments to watch --}}
                <section aria-labelledby="moments-heading">
                    <h2 id="moments-heading" class="text-xl text-ink">{{ $theme['momentsHeading'] }}</h2>
                    <p class="mt-1 text-ink-soft">{{ $environmentHint }}</p>
                    <ul class="mt-4 grid gap-3 sm:grid-cols-2">
                        @foreach ($theme['moments'] as [$icon, $title, $question])
                            <li>
                                <a href="{{ route('observations.create', ['activity' => $title]) }}" wire:navigate class="c-card-link flex h-full gap-4 p-4">
                                    <x-icon-circle :icon="$icon" :tone="$theme['tone']" size="lg" />
                                    <span class="min-w-0">
                                        <span class="block font-medium text-ink">{{ $title }}</span>
                                        <span class="mt-0.5 block text-[0.9375rem] text-ink-soft">{{ $question }}</span>
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                    <p class="mt-3 text-sm text-ink-muted">{{ __('Pick a moment to start a note about it. Describe what happened; there is nothing to score.') }}</p>
                </section>

                @if ($notifications !== [])
                    <section aria-labelledby="waiting-heading">
                        <h2 id="waiting-heading" class="text-xl text-ink">{{ __('Waiting for you') }}</h2>
                        <div class="c-ruled mt-4">
                            @foreach ($notifications as $notice)
                                <x-notice :notice="$notice" wire:key="notice-{{ $loop->index }}" />
                            @endforeach
                        </div>
                    </section>
                @endif

                {{-- Recent notes --}}
                <section aria-labelledby="mine-heading">
                    <div class="flex flex-wrap items-baseline justify-between gap-x-6 gap-y-2">
                        <h2 id="mine-heading" class="text-xl text-ink">{{ __('My recent observations') }}</h2>
                        <a href="{{ route('observations.index') }}" wire:navigate class="inline-flex min-h-11 items-center font-medium text-ink underline underline-offset-4 hover:decoration-transparent">{{ __('View all') }}</a>
                    </div>

                    @if ($recentObservations->isEmpty())
                        <x-empty-state class="mt-4" illustration="file-text" :heading="__('No observations yet')" :description="__('Describe what you see in everyday routines. Your notes help the parent and any professional they consult.')">
                            <flux:button :href="route('observations.create')" size="sm" icon="plus" wire:navigate>{{ __('Record an observation') }}</flux:button>
                        </x-empty-state>
                    @else
                        <ul class="c-ruled mt-3">
                            @foreach ($recentObservations as $report)
                                <li wire:key="obs-{{ $report->id }}">
                                    <a href="{{ route('observations.show', $report) }}" wire:navigate class="group/row -mx-2 flex items-center gap-4 rounded-xl px-2 py-4 transition-colors hover:bg-surface-muted">
                                        <x-icon-circle :icon="$report->environment->icon()" :tone="$theme['tone']" />
                                        <span class="min-w-0 flex-1">
                                            <span class="block font-medium text-ink">{{ $report->environment->label() }}</span>
                                            @if ($report->environment_detail)
                                                <span class="block text-sm text-ink-muted">{{ $report->environment_detail }}</span>
                                            @endif
                                        </span>
                                        <time datetime="{{ $report->observed_on->toDateString() }}" class="shrink-0 text-sm text-ink-muted tabular-nums">{{ $report->observed_on->translatedFormat('j M Y') }}</time>
                                        <flux:icon.chevron-right variant="mini" class="size-5 shrink-0 text-ink-muted transition-transform group-hover/row:translate-x-0.5" aria-hidden="true" />
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>
            </div>

            <aside class="min-w-0 space-y-10">
                <section aria-labelledby="child-heading" class="rounded-[1.5rem] border border-line bg-surface p-5">
                    <div class="flex items-center gap-4">
                        <x-child-avatar :child="$child" size="md" />
                        <div class="min-w-0">
                            <h2 id="child-heading" class="text-xl text-ink">{{ $child->display_name }}</h2>
                            <p class="text-sm text-ink-muted">{{ __(':age months old', ['age' => $ageInMonths]) }}</p>
                        </div>
                    </div>
                    <dl class="c-ruled mt-4">
                        <div class="flex items-center justify-between gap-4 py-2.5">
                            <dt class="text-ink-muted">{{ __('Your role') }}</dt>
                            <dd><x-source-badge :role="$membership->role" /></dd>
                        </div>
                        @if ($membership->relationship_label)
                            <div class="flex justify-between gap-4 py-2.5">
                                <dt class="text-ink-muted">{{ __('Relationship') }}</dt>
                                <dd class="text-end font-medium text-ink">{{ $membership->relationship_label }}</dd>
                            </div>
                        @endif
                        <div class="flex items-center justify-between gap-4 py-2.5">
                            <dt class="text-ink-muted">{{ __('Access status') }}</dt>
                            <dd><x-status tone="low" :label="__('Active')" /></dd>
                        </div>
                    </dl>
                </section>

                <section aria-labelledby="privacy-heading">
                    <h2 id="privacy-heading" class="text-xl text-ink">{{ __('What you can see') }}</h2>
                    <ul class="mt-4 space-y-3 text-ink-soft">
                        <li class="flex gap-3"><x-icon-circle icon="eye" tone="done" size="sm" /><span>{{ __('You can see :name\'s name and age, and your own observations.', ['name' => $child->display_name]) }}</span></li>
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
                <div class="flex flex-wrap justify-end gap-2">
                    <flux:modal.close><flux:button variant="ghost">{{ __('Cancel') }}</flux:button></flux:modal.close>
                    <flux:button wire:click="leaveChild" variant="danger">{{ __('Leave') }}</flux:button>
                </div>
            </div>
        </flux:modal>

        <x-screening-disclaimer class="mt-16" />
    @endif
</div>
