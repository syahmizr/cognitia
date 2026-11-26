{{--
    The family overview: one card per child, each built only from that child's own records.
    Choosing a card makes that child current and opens their dashboard.
--}}
<div class="w-full">
    <x-page-header :heading="$parentCards->isNotEmpty() ? __('Your family') : __('Your children')" :subheading="$parentCards->isNotEmpty() ? __('Each child has a separate record. Choose a child to see their screenings, observations and next step.') : __('Choose a child to record or review your observations.')">
        <x-slot:actions>
            <flux:button :href="route('child.create')" variant="primary" icon="plus" wire:navigate>{{ __('Add a child') }}</flux:button>
        </x-slot:actions>
    </x-page-header>

    <div class="space-y-12">
        @if ($pendingInvitations->isNotEmpty())
            <section aria-labelledby="family-invitations-heading" class="max-w-3xl">
                <h2 id="family-invitations-heading" class="flex items-center gap-3 font-display text-xl font-bold text-ink">
                    <x-icon-circle icon="envelope-open" tone="sky" size="sm" />{{ __('Invitations for you') }}
                </h2>

                <div class="c-ruled mt-4">
                    @foreach ($pendingInvitations as $invitation)
                        <div wire:key="family-invitation-{{ $invitation->id }}" class="space-y-5 py-6">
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

        @if ($parentCards->isNotEmpty())
        <section aria-labelledby="family-children-heading">
            <h2 id="family-children-heading" class="sr-only">{{ __('Your children') }}</h2>

            <ul class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($parentCards as $card)
                    @php
                        $child = $card['membership']->child;
                        $isCurrent = $child->id === $currentChildId && session(\App\Models\User::CHILD_CHOSEN_SESSION_KEY);
                    @endphp
                    <li wire:key="family-child-{{ $child->id }}" class="c-card flex flex-col p-5 sm:p-6 {{ $isCurrent ? 'ring-2 ring-child-ink/40' : '' }}">
                        <div class="flex items-center gap-4">
                            <x-child-avatar :child="$child" size="lg" />
                            <div class="min-w-0">
                                <h3 class="truncate font-display text-xl font-bold text-ink">{{ $child->display_name }}</h3>
                                <p class="text-sm text-ink-muted">{{ __(':age months old', ['age' => $card['ageInMonths']]) }}</p>
                                @if ($isCurrent)
                                    <p class="mt-1 text-sm font-medium text-child-ink">{{ __('Open now') }}</p>
                                @endif
                            </div>
                        </div>

                        <dl class="mt-5 space-y-3 text-sm">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <dt class="text-ink-muted">{{ __('Screening for this age') }}</dt>
                                <dd class="font-medium text-ink">{{ $card['instrument'] ?? __('None for this age') }}</dd>
                            </div>
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <dt class="text-ink-muted">{{ __('Latest result') }}</dt>
                                <dd>
                                    @if ($card['latest'])
                                        <x-assessment-status :assessment="$card['latest']" />
                                    @else
                                        <span class="font-medium text-ink">{{ __('Not screened yet') }}</span>
                                    @endif
                                </dd>
                            </div>
                        </dl>

                        @if ($card['nextStep'])
                            <div class="mt-5 rounded-xl bg-surface-muted p-4">
                                <p class="text-xs font-medium text-ink-muted">{{ __('Next step') }}</p>
                                <p class="mt-1 font-medium text-ink">{{ $card['nextStep']['title'] }}</p>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('family.switch', $child) }}" class="mt-auto pt-5">
                            @csrf
                            <flux:button type="submit" variant="primary" class="w-full" icon-trailing="chevron-right">{{ __('Open :name\'s dashboard', ['name' => $child->display_name]) }}</flux:button>
                        </form>
                    </li>
                @endforeach

                <li>
                    <a href="{{ route('child.create') }}" wire:navigate class="flex h-full min-h-56 flex-col items-center justify-center gap-3 rounded-[1.25rem] border-2 border-dashed border-line p-6 text-center text-ink-soft transition hover:border-child-ink/40 hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2">
                        <x-icon-circle icon="plus" tone="teal" size="lg" />
                        <span class="font-display text-lg font-bold">{{ __('Add a child') }}</span>
                        <span class="max-w-[28ch] text-sm">{{ __('Twins and siblings each get their own profile, screenings and observations.') }}</span>
                    </a>
                </li>
            </ul>
        </section>
        @endif

        @if ($observerCards->isNotEmpty())
            <section aria-labelledby="family-observing-heading">
                <h2 id="family-observing-heading" class="font-display text-xl font-bold text-ink">{{ __('Children you observe') }}</h2>
                <p class="mt-1 text-base text-ink-soft">{{ __('You were invited to each of these children separately. You see only your own observations.') }}</p>

                <ul class="mt-5 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach ($observerCards as $card)
                        @php
                            $child = $card['membership']->child;
                        @endphp
                        <li wire:key="family-observed-{{ $child->id }}" class="c-card flex flex-col p-5 sm:p-6">
                            <div class="flex items-center gap-4">
                                <x-child-avatar :child="$child" size="md" />
                                <div class="min-w-0">
                                    <h3 class="truncate font-display text-lg font-bold text-ink">{{ $child->display_name }}</h3>
                                    <p class="text-sm text-ink-muted">{{ __(':age months old', ['age' => $card['ageInMonths']]) }}</p>
                                </div>
                            </div>
                            <div class="mt-4 flex flex-wrap items-center gap-2 text-sm text-ink-muted">
                                <x-source-badge :role="$card['membership']->role" />
                                @if ($card['membership']->relationship_label)<span>{{ $card['membership']->relationship_label }}</span>@endif
                            </div>
                            <form method="POST" action="{{ route('family.switch', $child) }}" class="mt-auto pt-5">
                                @csrf
                                <flux:button type="submit" class="w-full" icon-trailing="chevron-right">{{ __('Open :name\'s dashboard', ['name' => $child->display_name]) }}</flux:button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif
    </div>
</div>
