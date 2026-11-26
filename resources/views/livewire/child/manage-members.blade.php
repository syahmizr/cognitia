@php
    $pending = $invitations->filter(fn ($invitation) => $invitation->effectiveStatus() === \App\Enums\InvitationStatus::Pending)->values();
    // The circle shows you, everyone with access, and anyone still invited (dashed).
    $circle = collect([['name' => auth()->user()->name, 'initials' => auth()->user()->initials(), 'label' => __('You'), 'pending' => false]])
        ->concat($activeObservers->map(fn ($member) => ['name' => $member->user->name, 'initials' => $member->user->initials(), 'label' => \Illuminate\Support\Str::of($member->user->name)->before(' ')->toString(), 'pending' => false]))
        ->concat($pending->take(3)->map(fn ($invitation) => ['name' => $invitation->email, 'initials' => '?', 'label' => __('Invited'), 'pending' => true]))
        ->take(8)
        ->values();
    $statusTone = fn (\App\Enums\InvitationStatus $status): ?string => match ($status) {
        \App\Enums\InvitationStatus::Pending => 'med',
        \App\Enums\InvitationStatus::Accepted => 'low',
        default => null,
    };
@endphp

<div class="mx-auto w-full max-w-5xl space-y-12" x-data="{ filter: 'all' }">
    {{-- Hero: the circle of people around the child --}}
    <section x-data="tilt(3)" aria-labelledby="access-heading" class="c-tilt grid items-center gap-8 overflow-hidden rounded-[2rem] bg-child-soft px-5 py-7 sm:px-10 sm:py-10 md:grid-cols-[1fr_auto]">
        <div class="min-w-0">
            <h1 id="access-heading" class="text-3xl text-ink sm:text-4xl">{{ __('People helping :name', ['name' => $child->display_name]) }}</h1>
            <p class="mt-3 max-w-prose text-ink-soft">{{ __('Invite a grandparent, carer or teacher. Each person adds what they see in their own setting, and you decide who stays.') }}</p>
            <div class="mt-6 flex flex-wrap items-center gap-3">
                <flux:modal.trigger name="invite-observer">
                    <flux:button variant="primary" icon="user-plus">{{ __('Invite observer') }}</flux:button>
                </flux:modal.trigger>
                <span class="flex items-center gap-2 text-sm text-child-ink"><flux:icon.lock-closed variant="micro" class="size-4" aria-hidden="true" />{{ __('Only you can invite or remove people.') }}</span>
            </div>
        </div>

        <div class="relative mx-auto size-60 shrink-0 sm:size-72" aria-hidden="true">
            <svg viewBox="0 0 100 100" class="absolute inset-0 size-full text-child-ink/30"><circle cx="50" cy="50" r="38" fill="none" stroke="currentColor" stroke-width="0.8" stroke-dasharray="2 2.4" /></svg>
            <span class="absolute inset-0 flex items-center justify-center"><x-child-avatar :child="$child" size="lg" class="ring-4 ring-surface" /></span>
            @foreach ($circle as $person)
                @php
                    $angle = deg2rad(-90 + $loop->index * 360 / max($circle->count(), 1));
                    $x = 50 + 38 * cos($angle);
                    $y = 50 + 38 * sin($angle);
                @endphp
                <span class="absolute flex -translate-x-1/2 -translate-y-1/2 flex-col items-center gap-1" style="left: {{ round($x, 2) }}%; top: {{ round($y, 2) }}%">
                    @if ($person['pending'])
                        <span class="flex size-11 items-center justify-center rounded-full border-2 border-dashed border-child-ink/50 bg-surface text-sm font-medium text-ink-muted">?</span>
                    @else
                        <flux:avatar circle :name="$person['name']" :initials="$person['initials']" class="ring-4 ring-child-soft" />
                    @endif
                    <span class="max-w-20 truncate rounded bg-surface px-1.5 text-xs font-medium text-ink">{{ $person['label'] }}</span>
                </span>
            @endforeach
        </div>
    </section>

    {{-- How inviting works: a real sequence, so it is numbered --}}
    <section aria-labelledby="how-heading">
        <h2 id="how-heading" class="text-xl text-ink">{{ __('How inviting works') }}</h2>
        <ol class="mt-4 grid gap-4 md:grid-cols-3">
            @foreach ([
                ['user-plus', 'bg-child-soft', __('You send an invitation'), __('Enter their email and say how they know :name. The link works once and expires after :days days.', ['name' => $child->display_name, 'days' => \App\Models\ChildInvitation::VALID_FOR_DAYS])],
                ['message-circle-more', 'bg-screen-soft', __('They accept with that email'), __('They sign in or register with the same email address, then confirm they will keep :name\'s information private.', ['name' => $child->display_name])],
                ['file-text', 'bg-obs-soft', __('They add their own notes'), __('Their observations appear on :name\'s Journey, labelled with who wrote them. You can remove access at any time.', ['name' => $child->display_name])],
            ] as [$art, $tint, $title, $text])
                <li class="c-card flex gap-4 p-5">
                    <span class="relative flex size-14 shrink-0 items-center justify-center rounded-2xl {{ $tint }}">
                        <x-illustration :name="$art" class="size-9" />
                        <span class="absolute -end-1.5 -top-1.5 flex size-6 items-center justify-center rounded-full bg-primary font-display text-sm text-on-primary">{{ $loop->iteration }}</span>
                    </span>
                    <div class="min-w-0">
                        <h3 class="font-medium text-ink">{{ $title }}</h3>
                        <p class="mt-1 text-[0.9375rem] leading-relaxed text-ink-soft">{{ $text }}</p>
                    </div>
                </li>
            @endforeach
        </ol>
    </section>

    {{-- What observers can and cannot see --}}
    <section aria-labelledby="privacy-heading">
        <h2 id="privacy-heading" class="text-xl text-ink">{{ __('What observers can see') }}</h2>
        <div class="mt-4 grid gap-4 sm:grid-cols-2">
            <div class="rounded-[1.5rem] bg-signal-soft p-5 sm:p-6">
                <h3 class="flex items-center gap-2 font-medium text-signal-soft-ink"><flux:icon.eye variant="mini" class="size-5" aria-hidden="true" />{{ __('Observers can see') }}</h3>
                <ul class="mt-3 space-y-2 text-ink-soft">
                    <li class="flex gap-2"><flux:icon.check variant="mini" class="mt-0.5 size-5 shrink-0 text-signal-soft-ink" aria-hidden="true" />{{ __('The child\'s name and age') }}</li>
                    <li class="flex gap-2"><flux:icon.check variant="mini" class="mt-0.5 size-5 shrink-0 text-signal-soft-ink" aria-hidden="true" />{{ __('Only their own observations') }}</li>
                </ul>
            </div>
            <div class="rounded-[1.5rem] bg-surface-muted p-5 sm:p-6">
                <h3 class="flex items-center gap-2 font-medium text-ink"><flux:icon.eye-slash variant="mini" class="size-5 text-ink-muted" aria-hidden="true" />{{ __('Observers cannot see') }}</h3>
                <ul class="mt-3 space-y-2 text-ink-soft">
                    <li class="flex gap-2"><flux:icon.x-mark variant="mini" class="mt-0.5 size-5 shrink-0 text-ink-muted" aria-hidden="true" />{{ __('Screening results or your notes') }}</li>
                    <li class="flex gap-2"><flux:icon.x-mark variant="mini" class="mt-0.5 size-5 shrink-0 text-ink-muted" aria-hidden="true" />{{ __('Other observers\' reports') }}</li>
                </ul>
            </div>
        </div>
        <p class="mt-3 max-w-prose text-sm text-ink-muted">
            {{ __('Observers can only see the child\'s name and age, and only their own observations. They cannot see the screening results, your notes, or other observers\' reports. If an observer helps with more than one of your children, invite them separately for each child.') }}
        </p>
    </section>

    {{-- People with access --}}
    <section aria-labelledby="people-heading">
        <h2 id="people-heading" class="text-xl text-ink">{{ __('People with access') }} <span class="font-sans text-base text-ink-muted tabular-nums">({{ $activeObservers->count() + 1 }})</span></h2>

        <ul class="mt-4 grid items-start gap-3 md:grid-cols-2">
            <li class="flex items-center gap-4 rounded-2xl bg-surface-muted p-4">
                <flux:avatar circle :name="auth()->user()->name" :initials="auth()->user()->initials()" />
                <div class="min-w-0 flex-1">
                    <div class="truncate font-medium text-ink">{{ auth()->user()->name }} <span class="font-normal text-ink-muted">({{ __('you') }})</span></div>
                    <div class="mt-0.5 flex flex-wrap items-center gap-x-3 text-sm text-ink-muted">
                        <x-source-badge role="parent" />
                        <span>{{ __('Owner, full access') }}</span>
                    </div>
                </div>
                <flux:icon.lock-closed variant="mini" class="size-5 text-ink-muted" aria-hidden="true" />
            </li>

            @foreach ($activeObservers as $member)
                @php($memberActivity = $activity->get($member->user_id))
                <li class="c-card p-4" wire:key="member-{{ $member->id }}">
                    <div class="flex items-start gap-4">
                        <flux:avatar circle :name="$member->user->name" :initials="$member->user->initials()" />
                        <div class="min-w-0 flex-1">
                            <div class="truncate font-medium text-ink">{{ $member->user->name }}</div>
                            <div class="truncate text-sm text-ink-muted">{{ $member->user->email }}</div>
                            <div class="mt-1.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-sm text-ink-muted">
                                <x-source-badge :role="$member->role" />
                                @if ($member->relationship_label)<x-meta>{{ $member->relationship_label }}</x-meta>@endif
                            </div>
                        </div>
                        <flux:modal.trigger :name="'revoke-'.$member->id">
                            <flux:button size="sm" variant="ghost" icon="user-minus" :aria-label="__('Revoke access for :name', ['name' => $member->user->name])">{{ __('Revoke') }}</flux:button>
                        </flux:modal.trigger>
                    </div>
                    <dl class="mt-4 grid grid-cols-3 gap-3 border-t border-line pt-3 text-sm">
                        <div>
                            <dt class="text-ink-muted">{{ __('Since') }}</dt>
                            <dd class="font-medium text-ink">{{ $member->joined_at->translatedFormat('j M Y') }}</dd>
                        </div>
                        <div>
                            <dt class="text-ink-muted">{{ __('Notes') }}</dt>
                            <dd class="font-medium text-ink tabular-nums">{{ (int) ($memberActivity?->getAttribute('reports') ?? 0) }}</dd>
                        </div>
                        <div>
                            <dt class="text-ink-muted">{{ __('Last activity') }}</dt>
                            <dd class="font-medium text-ink">{{ $memberActivity ? \Illuminate\Support\Carbon::parse($memberActivity->getAttribute('last_submitted_at'))->diffForHumans() : __('No observations yet') }}</dd>
                        </div>
                    </dl>

                    <flux:modal :name="'revoke-'.$member->id" class="md:w-[28rem]">
                        <div class="space-y-6">
                            <div class="flex gap-4">
                                <x-icon-circle tone="alert" icon="user-minus" size="lg" />
                                <div>
                                    <flux:heading size="lg">{{ __('Revoke :name\'s access?', ['name' => $member->user->name]) }}</flux:heading>
                                    <flux:text class="mt-2">{{ __('They will lose access immediately and cannot add new observations. Their existing observations are kept in your record. You can invite them again later.') }}</flux:text>
                                </div>
                            </div>
                            <div class="flex flex-wrap justify-end gap-2">
                                <flux:modal.close><flux:button variant="ghost">{{ __('Keep access') }}</flux:button></flux:modal.close>
                                <flux:button variant="danger" wire:click="revokeMember({{ $member->id }})">{{ __('Revoke access') }}</flux:button>
                            </div>
                        </div>
                    </flux:modal>
                </li>
            @endforeach

            @if ($activeObservers->isEmpty())
                <li class="flex items-center gap-4 rounded-2xl border-2 border-dashed border-line-strong p-4 text-ink-soft">
                    <x-illustration name="user-plus" class="size-10 shrink-0" />
                    <span>{{ __('No observers yet. Invite a caregiver or educator to add observations from other settings.') }}</span>
                </li>
            @endif
        </ul>
    </section>

    {{-- Invitations --}}
    <section aria-labelledby="invitations-heading">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 id="invitations-heading" class="text-xl text-ink">{{ __('Invitations') }}</h2>
            @if ($invitations->isNotEmpty())
                <div class="flex flex-wrap gap-2" role="group" aria-label="{{ __('Filter invitations') }}">
                    @foreach (['all' => __('All'), 'pending' => __('Pending'), 'accepted' => __('Accepted'), 'expired' => __('Expired'), 'revoked' => __('Cancelled')] as $key => $label)
                        @php($total = $key === 'all' ? $invitations->count() : ($statusCounts[$key] ?? 0))
                        @if ($key === 'all' || $total > 0)
                            <button type="button" x-on:click="filter = '{{ $key }}'" x-bind:aria-pressed="filter === '{{ $key }}'"
                                x-bind:class="filter === '{{ $key }}' ? 'border-transparent bg-primary text-on-primary' : 'border-line bg-surface text-ink-soft hover:border-line-strong'"
                                class="inline-flex min-h-10 items-center gap-1.5 rounded-full border px-4 text-sm font-medium transition-colors">
                                {{ $label }} <span class="tabular-nums opacity-75">{{ $total }}</span>
                            </button>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>

        @if ($invitations->isEmpty())
            <x-empty-state scene="grandparents" class="mt-4" illustration="message-circle-more" :heading="__('No invitations sent yet.')" :description="__('Invitations are single-use, only work for the email you enter, and expire after :days days.', ['days' => \App\Models\ChildInvitation::VALID_FOR_DAYS])" />
        @else
            <ul class="c-ruled mt-4">
                @foreach ($invitations as $invitation)
                    @php($status = $invitation->effectiveStatus())
                    <li class="flex flex-wrap items-center gap-x-4 gap-y-2 py-4" wire:key="invitation-{{ $invitation->id }}"
                        x-show="filter === 'all' || filter === '{{ $status->value }}'">
                        <x-icon-circle :icon="$status->icon()" :tone="match ($status) { \App\Enums\InvitationStatus::Pending => 'watch', \App\Enums\InvitationStatus::Accepted => 'done', default => 'paper' }" size="sm" />
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                                <span class="truncate font-medium text-ink">{{ $invitation->email }}</span>
                                <x-status :tone="$statusTone($status)" :label="$status === \App\Enums\InvitationStatus::Revoked ? __('Cancelled') : $status->label()" class="text-sm" />
                            </div>
                            <div class="mt-0.5 flex flex-wrap items-center gap-x-4 text-sm text-ink-muted">
                                <span>{{ $invitation->role->label() }}@if ($invitation->relationship_label), {{ $invitation->relationship_label }}@endif</span>
                                <span>{{ __('Sent :date', ['date' => $invitation->created_at?->translatedFormat('j M Y')]) }}</span>
                                <span>{{ $status === \App\Enums\InvitationStatus::Expired ? __('Expired :date', ['date' => $invitation->expires_at->translatedFormat('j M Y')]) : __('Expires :date', ['date' => $invitation->expires_at->translatedFormat('j M Y')]) }}</span>
                            </div>
                        </div>
                        @if ($status === \App\Enums\InvitationStatus::Pending)
                            <flux:modal.trigger :name="'cancel-invitation-'.$invitation->id">
                                <flux:button size="sm" variant="ghost">{{ __('Cancel') }}</flux:button>
                            </flux:modal.trigger>

                            <flux:modal :name="'cancel-invitation-'.$invitation->id" class="md:w-[26rem]">
                                <div class="space-y-6">
                                    <div>
                                        <flux:heading size="lg">{{ __('Cancel this invitation?') }}</flux:heading>
                                        <flux:text class="mt-2">{{ __('The link sent to :email will stop working immediately.', ['email' => $invitation->email]) }}</flux:text>
                                    </div>
                                    <div class="flex flex-wrap justify-end gap-2">
                                        <flux:modal.close><flux:button variant="ghost">{{ __('Keep invitation') }}</flux:button></flux:modal.close>
                                        <flux:button variant="danger" wire:click="cancelInvitation({{ $invitation->id }})">{{ __('Cancel invitation') }}</flux:button>
                                    </div>
                                </div>
                            </flux:modal>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif
    </section>

    {{-- Former observers --}}
    @if ($formerObservers->isNotEmpty())
        <section aria-labelledby="former-heading">
            <h2 id="former-heading" class="text-xl text-ink">{{ __('Former observers') }}</h2>
            <ul class="c-ruled mt-4">
                @foreach ($formerObservers as $member)
                    <li class="flex flex-wrap items-center gap-3 py-3" wire:key="former-{{ $member->id }}">
                        <flux:avatar size="sm" circle :name="$member->user->name" :initials="$member->user->initials()" class="opacity-70" />
                        <div class="min-w-0 flex-1">
                            <div class="truncate font-medium text-ink-soft">{{ $member->user->name }}</div>
                            <div class="text-sm text-ink-muted">{{ $member->role->label() }}</div>
                        </div>
                        <x-meta>{{ __('Access ended :date', ['date' => $member->revoked_at?->translatedFormat('j M Y')]) }}</x-meta>
                    </li>
                @endforeach
            </ul>
            <p class="mt-2 text-sm text-ink-muted">{{ __('Observations from former observers stay in your record.') }}</p>
        </section>
    @endif

    {{-- Invite dialog --}}
    <flux:modal name="invite-observer" class="w-full md:w-[34rem]">
        <form wire:submit="invite" class="space-y-6">
            <div class="flex items-start gap-4">
                <span class="flex size-14 shrink-0 items-center justify-center rounded-2xl bg-child-soft"><x-illustration name="user-plus" class="size-9" /></span>
                <div>
                    <flux:heading size="lg">{{ __('Invite an observer') }}</flux:heading>
                    <flux:text class="mt-1">{{ __('They will receive a secure link that expires in :days days. They must register or log in with this email address to accept.', ['days' => \App\Models\ChildInvitation::VALID_FOR_DAYS]) }}</flux:text>
                </div>
            </div>

            <fieldset class="space-y-3">
                <legend class="flex items-center gap-2 font-medium text-ink"><span class="flex size-6 items-center justify-center rounded-full bg-primary font-display text-sm text-on-primary">1</span>{{ __('Who are you inviting?') }}</legend>
                <flux:input wire:model="email" type="email" :label="__('Email address')" icon="envelope" autocomplete="email" required />
            </fieldset>

            <fieldset class="space-y-3">
                <legend class="flex items-center gap-2 font-medium text-ink"><span class="flex size-6 items-center justify-center rounded-full bg-primary font-display text-sm text-on-primary">2</span>{{ __('How do they know :name?', ['name' => $child->display_name]) }}</legend>
                <div class="grid gap-2 sm:grid-cols-3">
                    @foreach ($roles as $role)
                        <label class="relative flex min-h-24 cursor-pointer flex-col justify-between gap-2 rounded-2xl border-2 border-line bg-surface p-3 transition-colors hover:border-line-strong has-checked:border-primary has-checked:bg-child-soft has-focus-visible:outline-3 has-focus-visible:outline-offset-2 has-focus-visible:outline-focus">
                            <input type="radio" wire:model="role" value="{{ $role->value }}" class="sr-only" />
                            <flux:icon :name="$role->icon()" variant="solid" class="size-7 text-child-ink" aria-hidden="true" />
                            <span class="font-medium text-ink">{{ $role->label() }}</span>
                        </label>
                    @endforeach
                </div>
                <flux:error name="role" />
                <flux:input wire:model="relationship_label" :label="__('Relationship (optional)')" :placeholder="__('e.g. Grandmother, Taska teacher')" />
            </fieldset>

            <div class="flex flex-wrap justify-end gap-2 border-t border-line pt-5">
                <flux:modal.close>
                    <flux:button variant="ghost">{{ __('Cancel') }}</flux:button>
                </flux:modal.close>
                <flux:button type="submit" variant="primary" icon="paper-airplane">{{ __('Send invitation') }}</flux:button>
            </div>
        </form>
    </flux:modal>
</div>
