<div class="mx-auto w-full max-w-6xl">
    @if ($child === null)
        {{-- Account not linked to any child yet --}}
        <x-page-header :heading="__('Welcome to Cognitia, :name', ['name' => auth()->user()->name])"
            :subheading="__('Your account is not linked to a child yet.')" />

        @if ($pendingInvitations->isNotEmpty())
            <div class="mb-8 space-y-4">
                <flux:heading size="lg">{{ __('Invitations for you') }}</flux:heading>

                @foreach ($pendingInvitations as $invitation)
                    <flux:card wire:key="invitation-{{ $invitation->id }}" class="space-y-4">
                        <div>
                            <flux:heading>{{ __(':parent invited you to observe :child', ['parent' => $invitation->inviter->name, 'child' => $invitation->child->display_name]) }}</flux:heading>
                            <flux:text class="mt-1">
                                {{ __('Role: :role', ['role' => $invitation->role->label()]) }}
                                @if ($invitation->relationship_label)
                                    · {{ $invitation->relationship_label }}
                                @endif
                                · {{ __('Expires :date', ['date' => $invitation->expires_at->format('j M Y')]) }}
                            </flux:text>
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
            <flux:card class="space-y-4">
                <flux:icon.user-plus class="size-8 text-zinc-500" />
                <flux:heading size="lg">{{ __('I am the parent') }}</flux:heading>
                <flux:text>{{ __('Create your child\'s profile. You will control who can contribute observations and you will complete the M-CHAT-R screening.') }}</flux:text>
                <flux:text class="text-xs">{{ __('Each account can be linked to one child only. If you have more than one child, use a separate account for each child.') }}</flux:text>
                <flux:button :href="route('child.create')" variant="primary" wire:navigate>{{ __('Create child profile') }}</flux:button>
            </flux:card>

            <flux:card class="space-y-4">
                <flux:icon.envelope class="size-8 text-zinc-500" />
                <flux:heading size="lg">{{ __('I am a caregiver, educator or other observer') }}</flux:heading>
                <flux:text>{{ __('You need an invitation from the child\'s parent. Ask the parent to invite this email address:') }}</flux:text>
                <flux:badge>{{ auth()->user()->email }}</flux:badge>
                <flux:text class="text-xs">{{ __('Invitations sent to this address will appear on this page.') }}</flux:text>
            </flux:card>
        </div>
    @else
        <x-page-header :heading="$child->display_name"
            :subheading="$membership->isParent()
                ? __(':age months old · You are the parent', ['age' => $ageInMonths])
                : __(':age months old · You are linked as :role', ['age' => $ageInMonths, 'role' => $membership->role->label()])">
            <x-slot:actions>
                <flux:button :href="route('observations.create')" icon="pencil-square" wire:navigate>{{ __('New observation') }}</flux:button>
                @if ($membership->isParent())
                    <flux:button :href="route('screening.create')" variant="primary" icon="clipboard-document-check" wire:navigate>{{ __('Start M-CHAT-R screening') }}</flux:button>
                @endif
            </x-slot:actions>
        </x-page-header>

        @if ($membership->isParent())
            @if ($instrument && ! $isEligible)
                <flux:callout variant="warning" icon="exclamation-triangle" class="mb-6">
                    <flux:callout.heading>{{ __('Outside the M-CHAT-R age range') }}</flux:callout.heading>
                    <flux:callout.text>
                        {{ __('The M-CHAT-R is valid for children aged :min to :max months. :name is :age months old, so the screening cannot be completed now. You can still record observations.', ['min' => $instrument->min_age_months, 'max' => $instrument->max_age_months, 'name' => $child->display_name, 'age' => $ageInMonths]) }}
                    </flux:callout.text>
                </flux:callout>
            @endif

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <x-stat-card :label="__('Latest screening')" icon="clipboard-document-check"
                    :value="$latestAssessment ? $latestAssessment->risk_level->label() : __('Not yet screened')"
                    :href="$latestAssessment ? route('assessments.show', $latestAssessment) : route('screening.create')">
                    @if ($latestAssessment)
                        <flux:text class="text-xs">{{ $latestAssessment->completed_at->format('j M Y') }} · {{ __('Score :score/20', ['score' => $latestAssessment->total_score]) }}</flux:text>
                    @endif
                </x-stat-card>
                <x-stat-card :label="__('Screenings completed')" :value="$assessmentCount" icon="chart-bar" :href="route('assessments.index')" />
                <x-stat-card :label="__('Observations')" :value="$observationCount" icon="document-text" :href="route('observations.index')" />
                <x-stat-card :label="__('People with access')" :value="$observerCount" icon="users" :href="route('child.members')">
                    @if ($pendingInvitationCount > 0)
                        <flux:text class="text-xs">{{ trans_choice(':count pending invitation|:count pending invitations', $pendingInvitationCount) }}</flux:text>
                    @endif
                </x-stat-card>
            </div>
        @else
            <div class="grid gap-4 sm:grid-cols-2">
                <x-stat-card :label="__('My observations')" :value="$observationCount" icon="document-text" :href="route('observations.index')" />
                <flux:card class="space-y-3">
                    <flux:heading>{{ __('Your access') }}</flux:heading>
                    <flux:text>{{ __('You can record and view your own observations of :name. The parent manages the child\'s profile, screening and who has access.', ['name' => $child->display_name]) }}</flux:text>
                    <flux:modal.trigger name="leave-child">
                        <flux:button size="sm" variant="ghost" icon="arrow-left-start-on-rectangle">{{ __('Leave this child') }}</flux:button>
                    </flux:modal.trigger>
                </flux:card>
            </div>

            <flux:modal name="leave-child" class="md:w-96">
                <div class="space-y-6">
                    <div>
                        <flux:heading size="lg">{{ __('Leave :name?', ['name' => $child->display_name]) }}</flux:heading>
                        <flux:text class="mt-2">{{ __('You will lose access immediately. Your submitted observations stay in the parent\'s record. You will need a new invitation to regain access.') }}</flux:text>
                    </div>
                    <div class="flex justify-end gap-2">
                        <flux:modal.close>
                            <flux:button variant="ghost">{{ __('Cancel') }}</flux:button>
                        </flux:modal.close>
                        <flux:button wire:click="leaveChild" variant="danger">{{ __('Leave') }}</flux:button>
                    </div>
                </div>
            </flux:modal>
        @endif

        <div class="mt-8">
            <div class="mb-3 flex items-center justify-between">
                <flux:heading size="lg">{{ $membership->isParent() ? __('Recent observations') : __('My recent observations') }}</flux:heading>
                <flux:link :href="route('observations.index')" wire:navigate class="text-sm">{{ __('View all') }}</flux:link>
            </div>

            @forelse ($recentObservations as $report)
                <a href="{{ route('observations.show', $report) }}" wire:navigate wire:key="obs-{{ $report->id }}"
                    class="mb-2 block rounded-lg border border-zinc-200 p-4 transition hover:bg-zinc-50 dark:border-zinc-700 dark:hover:bg-zinc-800">
                    <div class="flex flex-wrap items-center gap-2 text-sm">
                        <flux:badge size="sm">{{ $report->observer_role->label() }}</flux:badge>
                        <span class="font-medium text-zinc-800 dark:text-zinc-100">{{ $report->observer_name }}</span>
                        <span class="text-zinc-500">· {{ $report->environment->label() }} · {{ $report->observed_on->format('j M Y') }}</span>
                    </div>
                    <flux:text class="mt-2 line-clamp-2">{{ $report->content }}</flux:text>
                </a>
            @empty
                <flux:text>{{ __('No observations yet.') }}</flux:text>
            @endforelse
        </div>

        <x-screening-disclaimer class="mt-8" />
    @endif
</div>
