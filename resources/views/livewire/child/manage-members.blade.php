<div class="mx-auto w-full max-w-5xl animate-enter" x-data="{ filter: 'all' }">
    <x-page-header :eyebrow="__('Observers & access')" :heading="__('Manage access')"
        :subheading="__('Invite caregivers, educators and other observers to contribute observations about :name.', ['name' => $child->display_name])">
        <x-slot:actions>
            <flux:modal.trigger name="invite-observer">
                <flux:button variant="primary" icon="user-plus">{{ __('Invite observer') }}</flux:button>
            </flux:modal.trigger>
        </x-slot:actions>
    </x-page-header>

    {{-- What observers can and cannot see --}}
    <section class="c-card grid overflow-hidden sm:grid-cols-2">
        <div class="p-5 sm:p-6">
            <div class="flex items-center gap-2 text-sm font-semibold text-ink"><x-notice-icon tone="green" icon="eye" size="sm" />{{ __('Observers can see') }}</div>
            <ul class="mt-3 space-y-1.5 text-sm text-ink-soft">
                <li class="flex gap-2"><flux:icon.check variant="micro" class="mt-0.5 text-success" />{{ __('The child\'s name and age') }}</li>
                <li class="flex gap-2"><flux:icon.check variant="micro" class="mt-0.5 text-success" />{{ __('Only their own observations') }}</li>
            </ul>
        </div>
        <div class="border-t border-line bg-surface-muted p-5 sm:border-s sm:border-t-0 sm:p-6">
            <div class="flex items-center gap-2 text-sm font-semibold text-ink"><x-notice-icon icon="eye-slash" size="sm" />{{ __('Observers cannot see') }}</div>
            <ul class="mt-3 space-y-1.5 text-sm text-ink-soft">
                <li class="flex gap-2"><flux:icon.x-mark variant="micro" class="mt-0.5 text-ink-muted" />{{ __('Screening results or your notes') }}</li>
                <li class="flex gap-2"><flux:icon.x-mark variant="micro" class="mt-0.5 text-ink-muted" />{{ __('Other observers\' reports') }}</li>
            </ul>
        </div>
        <p class="border-t border-line px-5 py-3 text-xs text-ink-muted sm:col-span-2 sm:px-6">
            {{ __('Observers can only see the child\'s name and age, and only their own observations. They cannot see the screening results, your notes, or other observers\' reports. Each observer account can be linked to one child only.') }}
        </p>
    </section>

    {{-- People with access --}}
    <section class="mt-10">
        <div class="mb-4 flex items-center gap-2">
            <h2 class="font-display text-lg font-semibold text-ink">{{ __('People with access') }}</h2>
            <span class="rounded-full bg-surface-sunken px-2 py-0.5 text-xs font-medium text-ink-soft">{{ $activeObservers->count() + 1 }}</span>
        </div>

        <div class="grid gap-3 md:grid-cols-2">
            <div class="c-card flex items-center gap-4 p-4">
                <flux:avatar circle :name="auth()->user()->name" :initials="auth()->user()->initials()" color="teal" />
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="truncate font-medium text-ink">{{ auth()->user()->name }}</span>
                        <span class="text-xs text-ink-muted">({{ __('you') }})</span>
                    </div>
                    <div class="mt-1 flex flex-wrap items-center gap-2 text-xs text-ink-muted">
                        <x-source-badge role="parent" />
                        <span>{{ __('Owner · full access') }}</span>
                    </div>
                </div>
                <flux:icon.lock-closed variant="mini" class="text-ink-muted" />
            </div>

            @foreach ($activeObservers as $member)
                @php($memberActivity = $activity->get($member->user_id))
                <div class="c-card flex items-start gap-4 p-4" wire:key="member-{{ $member->id }}">
                    <flux:avatar circle :name="$member->user->name" :initials="$member->user->initials()" />
                    <div class="min-w-0 flex-1">
                        <div class="truncate font-medium text-ink">{{ $member->user->name }}</div>
                        <div class="truncate text-xs text-ink-muted">{{ $member->user->email }}</div>
                        <div class="mt-2 flex flex-wrap items-center gap-2 text-xs text-ink-muted">
                            <x-source-badge :role="$member->role" />
                            @if ($member->relationship_label)<span>{{ $member->relationship_label }}</span>@endif
                        </div>
                        <dl class="mt-3 grid grid-cols-2 gap-2 text-xs">
                            <div class="rounded-lg bg-surface-muted px-2.5 py-1.5">
                                <dt class="text-ink-muted">{{ __('Since') }}</dt>
                                <dd class="font-medium text-ink">{{ $member->joined_at->format('j M Y') }}</dd>
                            </div>
                            <div class="rounded-lg bg-surface-muted px-2.5 py-1.5">
                                <dt class="text-ink-muted">{{ __('Last activity') }}</dt>
                                <dd class="font-medium text-ink">{{ $memberActivity ? \Illuminate\Support\Carbon::parse($memberActivity->getAttribute('last_submitted_at'))->diffForHumans() : __('No observations yet') }}</dd>
                            </div>
                        </dl>
                    </div>
                    <flux:modal.trigger :name="'revoke-'.$member->id">
                        <flux:button size="sm" variant="ghost" icon="user-minus" :aria-label="__('Revoke access for :name', ['name' => $member->user->name])">{{ __('Revoke') }}</flux:button>
                    </flux:modal.trigger>

                    <flux:modal :name="'revoke-'.$member->id" class="md:w-[28rem]">
                        <div class="space-y-6">
                            <div class="flex gap-4">
                                <x-notice-icon tone="rose" icon="user-minus" size="lg" />
                                <div>
                                    <flux:heading size="lg">{{ __('Revoke :name\'s access?', ['name' => $member->user->name]) }}</flux:heading>
                                    <flux:text class="mt-2">{{ __('They will lose access immediately and cannot add new observations. Their existing observations are kept in your record. You can invite them again later.') }}</flux:text>
                                </div>
                            </div>
                            <div class="flex justify-end gap-2">
                                <flux:modal.close><flux:button variant="ghost">{{ __('Keep access') }}</flux:button></flux:modal.close>
                                <flux:button variant="danger" wire:click="revokeMember({{ $member->id }})">{{ __('Revoke access') }}</flux:button>
                            </div>
                        </div>
                    </flux:modal>
                </div>
            @endforeach

            @if ($activeObservers->isEmpty())
                <div class="flex items-center gap-4 rounded-xl border border-dashed border-line-strong p-4 text-sm text-ink-muted">
                    <x-notice-icon tone="lavender" icon="user-plus" />
                    <span>{{ __('No observers yet. Invite a caregiver or educator to add observations from other settings.') }}</span>
                </div>
            @endif
        </div>
    </section>

    {{-- Invitations --}}
    <section class="mt-10">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-display text-lg font-semibold text-ink">{{ __('Invitations') }}</h2>
            @if ($invitations->isNotEmpty())
                <div class="inline-flex flex-wrap gap-1 rounded-xl border border-line bg-surface p-1" role="tablist" aria-label="{{ __('Filter invitations') }}">
                    @foreach (['all' => __('All'), 'pending' => __('Pending'), 'accepted' => __('Accepted'), 'expired' => __('Expired'), 'revoked' => __('Cancelled')] as $key => $label)
                        <button type="button" role="tab" @click="filter = '{{ $key }}'" :aria-selected="filter === '{{ $key }}'"
                            :class="filter === '{{ $key }}' ? 'bg-accent-soft text-accent-content' : 'text-ink-muted hover:text-ink'"
                            class="flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-medium transition">
                            {{ $label }}
                            <span class="tabular-nums opacity-70">{{ $key === 'all' ? $invitations->count() : ($statusCounts[$key] ?? 0) }}</span>
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        @if ($invitations->isEmpty())
            <x-empty-state icon="envelope" :heading="__('No invitations sent yet.')" :description="__('Invitations are single-use, only work for the email you enter, and expire after :days days.', ['days' => \App\Models\ChildInvitation::VALID_FOR_DAYS])">
                <flux:modal.trigger name="invite-observer">
                    <flux:button size="sm" variant="primary" icon="user-plus">{{ __('Invite observer') }}</flux:button>
                </flux:modal.trigger>
            </x-empty-state>
        @else
            <div class="c-card divide-y divide-line overflow-hidden">
                @foreach ($invitations as $invitation)
                    @php($status = $invitation->effectiveStatus())
                    <div class="flex flex-wrap items-center gap-x-4 gap-y-2 px-4 py-3.5 sm:px-5" wire:key="invitation-{{ $invitation->id }}"
                        x-show="filter === 'all' || filter === '{{ $status->value }}'" x-transition.opacity>
                        <x-notice-icon :tone="$status->color()" :icon="$status->icon()" size="sm" />
                        <div class="min-w-0 flex-1">
                            <div class="truncate text-sm font-medium text-ink">{{ $invitation->email }}</div>
                            <div class="mt-0.5 flex flex-wrap items-center gap-x-2 text-xs text-ink-muted">
                                <span>{{ $invitation->role->label() }}@if ($invitation->relationship_label) · {{ $invitation->relationship_label }}@endif</span>
                                <span aria-hidden="true">·</span>
                                <span>{{ __('Sent :date', ['date' => $invitation->created_at?->format('j M Y')]) }}</span>
                                <span aria-hidden="true">·</span>
                                <span>{{ $status === \App\Enums\InvitationStatus::Expired ? __('Expired :date', ['date' => $invitation->expires_at->format('j M Y')]) : __('Expires :date', ['date' => $invitation->expires_at->format('j M Y')]) }}</span>
                            </div>
                        </div>
                        <flux:badge size="sm" :color="$status->color()" :icon="$status->icon()">{{ $status === \App\Enums\InvitationStatus::Revoked ? __('Cancelled') : $status->label() }}</flux:badge>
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
                                    <div class="flex justify-end gap-2">
                                        <flux:modal.close><flux:button variant="ghost">{{ __('Keep invitation') }}</flux:button></flux:modal.close>
                                        <flux:button variant="danger" wire:click="cancelInvitation({{ $invitation->id }})">{{ __('Cancel invitation') }}</flux:button>
                                    </div>
                                </div>
                            </flux:modal>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    {{-- Former observers --}}
    @if ($formerObservers->isNotEmpty())
        <section class="mt-10">
            <h2 class="mb-4 font-display text-lg font-semibold text-ink">{{ __('Former observers') }}</h2>
            <div class="c-card divide-y divide-line overflow-hidden">
                @foreach ($formerObservers as $member)
                    <div class="flex flex-wrap items-center gap-3 px-4 py-3 sm:px-5" wire:key="former-{{ $member->id }}">
                        <flux:avatar size="sm" circle :name="$member->user->name" :initials="$member->user->initials()" class="opacity-70" />
                        <div class="min-w-0 flex-1">
                            <div class="truncate text-sm font-medium text-ink-soft">{{ $member->user->name }}</div>
                            <div class="text-xs text-ink-muted">{{ $member->role->label() }}</div>
                        </div>
                        <flux:badge size="sm" color="zinc" icon="x-circle">{{ __('Access ended :date', ['date' => $member->revoked_at?->format('j M Y')]) }}</flux:badge>
                    </div>
                @endforeach
            </div>
            <p class="mt-2 text-xs text-ink-muted">{{ __('Observations from former observers stay in your record.') }}</p>
        </section>
    @endif

    {{-- Invite dialog --}}
    <flux:modal name="invite-observer" class="md:w-[32rem]">
        <form wire:submit="invite" class="space-y-6">
            <div>
                <flux:heading size="lg">{{ __('Invite an observer') }}</flux:heading>
                <flux:text class="mt-2">{{ __('They will receive a secure link that expires in :days days. They must register or log in with this email address to accept.', ['days' => \App\Models\ChildInvitation::VALID_FOR_DAYS]) }}</flux:text>
            </div>

            <flux:input wire:model="email" type="email" :label="__('Email address')" icon="envelope" required />

            <fieldset>
                <legend class="mb-2 text-sm font-medium text-ink">{{ __('Role') }}</legend>
                <div class="grid gap-2 sm:grid-cols-3">
                    @foreach ($roles as $role)
                        <label class="relative flex cursor-pointer flex-col gap-2 rounded-xl border border-line bg-surface p-3 transition hover:border-line-strong has-[:checked]:border-accent has-[:checked]:bg-accent-soft has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-accent/40">
                            <input type="radio" wire:model="role" value="{{ $role->value }}" class="sr-only" />
                            <flux:icon :name="$role->icon()" variant="mini" class="text-accent-content" />
                            <span class="text-sm font-medium text-ink">{{ $role->label() }}</span>
                        </label>
                    @endforeach
                </div>
                <flux:error name="role" />
            </fieldset>

            <flux:input wire:model="relationship_label" :label="__('Relationship (optional)')" :placeholder="__('e.g. Grandmother, Taska teacher')" />

            <div class="flex justify-end gap-2">
                <flux:modal.close>
                    <flux:button variant="ghost">{{ __('Cancel') }}</flux:button>
                </flux:modal.close>
                <flux:button type="submit" variant="primary" icon="paper-airplane">{{ __('Send invitation') }}</flux:button>
            </div>
        </form>
    </flux:modal>
</div>
