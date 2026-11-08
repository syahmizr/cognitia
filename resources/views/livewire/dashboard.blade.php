<div class="mx-auto w-full max-w-6xl animate-enter">
    @if ($child === null)
        {{-- Onboarding: the account is not linked to a child yet --}}
        <div class="mb-8">
            <flux:heading size="xl" level="1">{{ __('Welcome to Cognitia, :name', ['name' => auth()->user()->name]) }}</flux:heading>
            <flux:subheading size="lg" class="mt-1">{{ __('Let\'s get you set up. How will you be using Cognitia?') }}</flux:subheading>
        </div>

        @if ($pendingInvitations->isNotEmpty())
            <div class="mb-8 space-y-4">
                <flux:heading size="lg">{{ __('Invitations for you') }}</flux:heading>

                @foreach ($pendingInvitations as $invitation)
                    <flux:card wire:key="invitation-{{ $invitation->id }}" class="space-y-4 border-teal-200 dark:border-teal-800">
                        <div class="flex items-start gap-3">
                            <div class="flex size-10 shrink-0 items-center justify-center rounded-full bg-teal-50 text-teal-700 dark:bg-teal-950 dark:text-teal-300">
                                <flux:icon.envelope-open />
                            </div>
                            <div>
                                <flux:heading>{{ __(':parent invited you to observe :child', ['parent' => $invitation->inviter->name, 'child' => $invitation->child->display_name]) }}</flux:heading>
                                <flux:text class="mt-1 text-sm">
                                    {{ __('Role: :role', ['role' => $invitation->role->label()]) }}@if ($invitation->relationship_label) · {{ $invitation->relationship_label }}@endif
                                    · {{ __('Expires :date', ['date' => $invitation->expires_at->format('j M Y')]) }}
                                </flux:text>
                            </div>
                        </div>

                        <x-privacy-acknowledgement />

                        <form wire:submit="acceptInvitation({{ $invitation->id }})" class="space-y-4">
                            <flux:checkbox wire:model="acknowledged" :label="__('I have read and agree to the privacy acknowledgement.')" />
                            <flux:error name="acknowledged" />
                            <flux:error name="invitation" />
                            <flux:button type="submit" variant="primary">{{ __('Accept invitation') }}</flux:button>
                        </form>
                    </flux:card>
                @endforeach
            </div>
        @endif

        <div class="grid gap-6 md:grid-cols-2">
            <div class="flex flex-col rounded-2xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-900">
                <div class="flex size-11 items-center justify-center rounded-xl bg-teal-50 text-teal-700 dark:bg-teal-950 dark:text-teal-300"><flux:icon.user-plus /></div>
                <flux:heading size="lg" class="mt-4">{{ __('I am the parent') }}</flux:heading>
                <flux:text class="mt-2">{{ __('Create your child\'s profile. You decide who can contribute observations, and you complete the M-CHAT-R screening.') }}</flux:text>
                <flux:text class="mt-2 text-xs">{{ __('Each account is linked to one child. If you have more than one child, use a separate account for each.') }}</flux:text>
                <div class="mt-auto pt-6">
                    <flux:button :href="route('child.create')" variant="primary" wire:navigate>{{ __('Create child profile') }}</flux:button>
                </div>
            </div>

            <div class="flex flex-col rounded-2xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-900">
                <div class="flex size-11 items-center justify-center rounded-xl bg-zinc-100 text-zinc-600 dark:bg-zinc-800 dark:text-zinc-300"><flux:icon.envelope /></div>
                <flux:heading size="lg" class="mt-4">{{ __('I am a caregiver, educator or other observer') }}</flux:heading>
                <flux:text class="mt-2">{{ __('You need an invitation from the child\'s parent. Ask the parent to invite this email address:') }}</flux:text>
                <div class="mt-3"><flux:badge>{{ auth()->user()->email }}</flux:badge></div>
                <flux:text class="mt-auto pt-6 text-xs">{{ __('Invitations sent to this address appear on this page automatically.') }}</flux:text>
            </div>
        </div>
    @else
        {{-- Welcome and child summary --}}
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <flux:avatar size="lg" :name="$child->display_name" color="teal" />
                <div>
                    <flux:text class="text-sm">{{ __('Welcome back, :name', ['name' => auth()->user()->name]) }}</flux:text>
                    <flux:heading size="xl" level="1">{{ $child->display_name }}</flux:heading>
                    <div class="mt-1 flex flex-wrap items-center gap-2">
                        <flux:badge size="sm">{{ __(':age months', ['age' => $ageInMonths]) }}</flux:badge>
                        <flux:badge size="sm" color="teal">{{ $membership->role->label() }}@if ($membership->relationship_label) · {{ $membership->relationship_label }}@endif</flux:badge>
                        @if ($instrument)
                            <flux:tooltip :content="__('The M-CHAT-R is validated for :min–:max months.', ['min' => $instrument->min_age_months, 'max' => $instrument->max_age_months])">
                                <flux:badge size="sm" :color="$isEligible ? 'green' : 'zinc'" :icon="$isEligible ? 'check' : 'minus'">{{ $isEligible ? __('M-CHAT-R eligible') : __('Outside M-CHAT-R age range') }}</flux:badge>
                            </flux:tooltip>
                        @endif
                    </div>
                </div>
            </div>
            <div class="flex flex-wrap gap-2">
                <flux:button :href="route('observations.create')" icon="pencil-square" wire:navigate>{{ __('New observation') }}</flux:button>
                @if ($membership->isParent())
                    @if ($draft)
                        <flux:button :href="route('screening.show', $draft)" variant="primary" icon="play" wire:navigate>{{ __('Continue screening') }}</flux:button>
                    @else
                        <flux:button :href="route('screening.create')" variant="primary" icon="clipboard-document-check" wire:navigate>{{ __('Start new screening') }}</flux:button>
                    @endif
                @endif
            </div>
        </div>

        {{-- Notifications / next steps --}}
        @if ($notifications !== [])
            <div class="mb-6 space-y-2">
                <flux:heading class="mb-1">{{ __('What to do next') }}</flux:heading>
                @foreach ($notifications as $notice)
                    <div @class([
                        'flex flex-wrap items-center gap-3 rounded-xl border p-3.5',
                        'border-amber-200 bg-amber-50 dark:border-amber-800 dark:bg-amber-950' => $notice['tone'] === 'amber',
                        'border-rose-200 bg-rose-50 dark:border-rose-800 dark:bg-rose-950' => $notice['tone'] === 'rose',
                        'border-teal-200 bg-teal-50 dark:border-teal-800 dark:bg-teal-950' => $notice['tone'] === 'teal',
                        'border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900' => $notice['tone'] === 'zinc',
                    ])>
                        <flux:icon :name="$notice['icon']" class="size-5 shrink-0 text-zinc-600 dark:text-zinc-300" />
                        <flux:text class="min-w-48 flex-1 text-sm text-zinc-800 dark:text-zinc-100">{{ $notice['text'] }}</flux:text>
                        @if ($notice['url'])
                            <flux:button :href="$notice['url']" size="sm" wire:navigate>{{ $notice['action'] }}</flux:button>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        @if ($membership->isParent())
            {{-- Parent statistics --}}
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <x-stat-card :label="__('Latest screening')" icon="clipboard-document-check"
                    :value="$latestAssessment ? $latestAssessment->risk_level?->label() : __('Not yet screened')"
                    :href="$latestAssessment ? route('assessments.show', $latestAssessment) : route('screening.create')">
                    @if ($latestAssessment)
                        <flux:text class="text-xs">{{ $latestAssessment->completed_at?->format('j M Y') }} · {{ __('Score :score/20', ['score' => $latestAssessment->total_score]) }}</flux:text>
                    @endif
                </x-stat-card>
                <x-stat-card :label="__('Screenings completed')" :value="$assessmentCount" icon="chart-bar" :href="route('assessments.index')">
                    @if ($draft)
                        <flux:text class="text-xs">{{ __('+1 in progress (:done/:total)', ['done' => $draft->responses_count, 'total' => $itemCount]) }}</flux:text>
                    @endif
                </x-stat-card>
                <x-stat-card :label="__('Observations')" :value="$observationCount" icon="document-text" :href="route('observations.index')" />
                <x-stat-card :label="__('Observers with access')" :value="$observers->count()" icon="user-group" :href="route('child.members')">
                    @if ($pendingInvitationCount > 0)
                        <flux:text class="text-xs">{{ trans_choice(':count pending invitation|:count pending invitations', $pendingInvitationCount) }}</flux:text>
                    @endif
                </x-stat-card>
            </div>

            <div class="mt-6 grid gap-6 lg:grid-cols-5">
                <flux:card class="lg:col-span-3">
                    <div class="mb-4 flex items-center justify-between">
                        <div>
                            <flux:heading>{{ __('Screening score history') }}</flux:heading>
                            <flux:text class="text-xs">{{ __('M-CHAT-R total score (0–20) for the last six screenings') }}</flux:text>
                        </div>
                        <flux:link :href="route('assessments.index')" wire:navigate class="text-sm">{{ __('All results') }}</flux:link>
                    </div>
                    @if ($scoreHistory === [])
                        <x-empty-state icon="chart-bar" :heading="__('No screenings yet')" :description="__('Scores appear here after each completed M-CHAT-R screening.')" class="border-0 py-8" />
                    @else
                        <x-bar-chart :items="$scoreHistory" :max="20" unit="/20" height="h-40" :label="__('Screening score history')"
                            :bands="[['value' => 2.5, 'label' => __('Low ≤ 2')], ['value' => 7.5, 'label' => __('Medium ≤ 7')]]" />
                    @endif
                </flux:card>

                <flux:card class="lg:col-span-2">
                    <div class="mb-4 flex items-center justify-between">
                        <flux:heading>{{ __('Observers') }}</flux:heading>
                        <flux:link :href="route('child.members')" wire:navigate class="text-sm">{{ __('Manage') }}</flux:link>
                    </div>
                    @forelse ($observers as $observer)
                        <div class="flex items-center gap-3 py-2" wire:key="observer-{{ $observer->id }}">
                            <flux:avatar size="sm" :name="$observer->user->name" :initials="$observer->user->initials()" />
                            <div class="min-w-0 flex-1">
                                <div class="truncate text-sm font-medium">{{ $observer->user->name }}</div>
                                <div class="truncate text-xs text-zinc-500">{{ $observer->role->label() }}@if ($observer->relationship_label) · {{ $observer->relationship_label }}@endif</div>
                            </div>
                        </div>
                    @empty
                        <flux:text class="text-sm">{{ __('No observers yet. Invite a caregiver or educator to add observations from other settings.') }}</flux:text>
                        <flux:button :href="route('child.members')" size="sm" class="mt-3" icon="user-plus" wire:navigate>{{ __('Invite observer') }}</flux:button>
                    @endforelse
                </flux:card>
            </div>
        @else
            {{-- Caregiver / educator --}}
            <div class="grid gap-4 md:grid-cols-3">
                <x-stat-card :label="__('My observations')" :value="$observationCount" icon="document-text" :href="route('observations.index')">
                    @if ($lastReport)
                        <flux:text class="text-xs">{{ __('Last: :date', ['date' => $lastReport->submitted_at->format('j M Y')]) }}</flux:text>
                    @endif
                </x-stat-card>
                <flux:card class="space-y-3 md:col-span-2">
                    <flux:heading>{{ __('Your access') }}</flux:heading>
                    <flux:text class="text-sm">{{ $environmentHint }}</flux:text>
                    <flux:text class="text-sm">{{ __('You can see :name\'s name and age and your own observations. The parent manages the profile, screening and access, and can see your observations.', ['name' => $child->display_name]) }}</flux:text>
                    <flux:modal.trigger name="leave-child">
                        <flux:button size="sm" variant="ghost" icon="arrow-left-start-on-rectangle">{{ __('Leave this child') }}</flux:button>
                    </flux:modal.trigger>
                </flux:card>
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

        {{-- Recent observations --}}
        <div class="mt-8">
            <div class="mb-3 flex items-center justify-between">
                <flux:heading size="lg">{{ $membership->isParent() ? __('Recent observations') : __('My recent observations') }}</flux:heading>
                <flux:link :href="route('observations.index')" wire:navigate class="text-sm">{{ __('View all') }}</flux:link>
            </div>

            @forelse ($recentObservations as $report)
                <a href="{{ route('observations.show', $report) }}" wire:navigate wire:key="obs-{{ $report->id }}"
                    class="mb-2 flex flex-wrap items-center gap-2 rounded-xl border border-zinc-200 bg-white p-4 text-sm transition hover:border-zinc-300 hover:shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                    <flux:badge size="sm" color="teal">{{ $report->observer_role->label() }}</flux:badge>
                    <span class="font-medium text-zinc-800 dark:text-zinc-100">{{ $report->observer_name }}</span>
                    <span class="text-zinc-500">· {{ $report->environment->label() }}</span>
                    <span class="ms-auto text-zinc-500">{{ $report->observed_on->format('j M Y') }}</span>
                </a>
            @empty
                <x-empty-state icon="document-text" :heading="__('No observations yet')" :description="__('Observations from different settings build a fuller picture over time.')">
                    <flux:button :href="route('observations.create')" size="sm" variant="primary" wire:navigate>{{ __('Record an observation') }}</flux:button>
                </x-empty-state>
            @endforelse
        </div>

        <x-screening-disclaimer class="mt-8" />
    @endif
</div>
