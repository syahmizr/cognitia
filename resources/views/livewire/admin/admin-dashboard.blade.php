<div class="mx-auto w-full max-w-6xl animate-enter">
    <x-page-header :eyebrow="__('Administrator workspace')" :heading="__('Administration')"
        :subheading="__('Anonymous system statistics. Administrators cannot access identifiable child information.')">
        <x-slot:actions>
            <flux:button :href="route('admin.audit-log')" icon="shield-check" wire:navigate>{{ __('Audit log') }}</flux:button>
            <flux:button :href="route('admin.users.index')" variant="primary" icon="users" wire:navigate>{{ __('Manage users') }}</flux:button>
        </x-slot:actions>
    </x-page-header>

    {{-- Overview --}}
    <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat-card :label="__('User accounts')" :value="$userCount" icon="users" :href="route('admin.users.index')">
            @if ($suspendedCount > 0){{ trans_choice(':count suspended|:count suspended', $suspendedCount) }}@endif
        </x-stat-card>
        <x-stat-card :label="__('Child profiles')" :value="$childCount" icon="user-group" tone="lavender" />
        <x-stat-card :label="__('Screenings completed')" :value="$assessmentCount" icon="clipboard-document-check" tone="info" />
        <x-stat-card :label="__('Observations submitted')" :value="$observationCount" icon="document-text" tone="peach" />
    </section>

    <section class="mt-6 grid gap-5 lg:grid-cols-5">
        <div class="c-card p-6 lg:col-span-3">
            <h2 class="font-display text-base font-semibold text-ink">{{ __('Screenings completed per month') }}</h2>
            <p class="mb-5 text-xs text-ink-muted">{{ __('Last six months') }}</p>
            <x-bar-chart :items="$monthlyScreenings" height="h-40" :label="__('Screenings completed per month')" />
        </div>

        <div class="c-card p-6 lg:col-span-2">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="font-display text-base font-semibold text-ink">{{ __('Recent activity') }}</h2>
                <flux:link :href="route('admin.audit-log')" wire:navigate class="text-sm">{{ __('Audit log') }}</flux:link>
            </div>
            <ul class="space-y-3">
                @forelse ($recentActivity as $log)
                    @php
                        $event = \App\Support\AuditEvents::describe($log);
                    @endphp
                    <li class="flex items-start justify-between gap-3 text-sm" wire:key="activity-{{ $log->id }}">
                        <div class="flex min-w-0 gap-3">
                            <x-icon-circle :icon="$event['icon']" :tone="$event['tone']" size="sm" />
                            <div class="min-w-0">
                                <div class="text-ink">{{ $event['label'] }}</div>
                                <div class="truncate text-ink-muted">{{ $log->actor?->name ?? __('System') }}</div>
                            </div>
                        </div>
                        <span class="shrink-0 text-xs text-ink-muted">{{ $log->created_at->diffForHumans(short: true) }}</span>
                    </li>
                @empty
                    <li class="text-sm text-ink-muted">{{ __('No activity yet.') }}</li>
                @endforelse
            </ul>
        </div>
    </section>

    <section class="mt-6 grid gap-5 lg:grid-cols-3">
        <div class="c-card space-y-4 p-6">
            <h2 class="font-display text-base font-semibold text-ink">{{ __('Screening results by risk level') }}</h2>
            @php($maximum = max(1, $assessmentsByRisk->max('count')))
            @foreach ($assessmentsByRisk as $row)
                <div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="flex items-center gap-1.5 text-ink-soft"><flux:icon :name="$row['level']->icon()" variant="micro" class="text-ink-muted" />{{ $row['level']->label() }}</span>
                        <span class="font-medium tabular-nums text-ink">{{ $row['count'] }}</span>
                    </div>
                    <div class="mt-1.5 h-2 rounded-full bg-surface-sunken">
                        <div @class([
                            'h-2 rounded-full transition-all duration-500',
                            'bg-success' => $row['level'] === \App\Enums\RiskLevel::Low,
                            'bg-warning' => $row['level'] === \App\Enums\RiskLevel::Medium,
                            'bg-danger' => $row['level'] === \App\Enums\RiskLevel::High,
                        ]) style="width: {{ round($row['count'] / $maximum * 100) }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="c-card p-6">
            <h2 class="font-display text-base font-semibold text-ink">{{ __('Active accounts by role') }}</h2>
            <ul class="mt-4 space-y-2.5">
                @foreach ($membersByRole as $label => $count)
                    <li class="flex items-center justify-between text-sm">
                        <span class="text-ink-soft">{{ $label }}</span>
                        <span class="font-medium tabular-nums text-ink">{{ $count }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="c-card p-6">
            <h2 class="font-display text-base font-semibold text-ink">{{ __('Invitations by status') }}</h2>
            <ul class="mt-4 space-y-2.5">
                @foreach ($invitationsByStatus as $label => $count)
                    <li class="flex items-center justify-between text-sm">
                        <span class="text-ink-soft">{{ $label }}</span>
                        <span class="font-medium tabular-nums text-ink">{{ $count }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- Knowledge base and configuration --}}
    <section class="mt-6 grid gap-5 lg:grid-cols-3">
        <div class="c-card p-6">
            <div class="flex items-center gap-3">
                <x-notice-icon tone="teal" icon="clipboard-document-list" size="sm" />
                <h2 class="font-display text-base font-semibold text-ink">{{ __('Active screening instrument') }}</h2>
            </div>
            @if ($activeInstrument)
                <p class="mt-4 text-sm font-medium text-ink">{{ $activeInstrument->name }}</p>
                <p class="mt-1 text-sm text-ink-muted">{{ __('Version :version · :language · ages :min–:max months', ['version' => $activeInstrument->version_label, 'language' => strtoupper($activeInstrument->language), 'min' => $activeInstrument->min_age_months, 'max' => $activeInstrument->max_age_months]) }}</p>
                <div class="mt-3">
                    @if ($activeInstrument->permission_reference)
                        <x-meta>{{ __('Electronic-use permission recorded') }}</x-meta>
                    @else
                        <x-meta>{{ __('Permission for electronic use not recorded') }}</x-meta>
                    @endif
                </div>
                <flux:button :href="route('admin.instruments.show', $activeInstrument)" size="sm" class="mt-4" icon-trailing="arrow-right" wire:navigate>{{ __('Checklist items') }}</flux:button>
            @else
                <p class="mt-4 text-sm text-ink-muted">{{ __('No active instrument.') }}</p>
            @endif
        </div>

        <div class="c-card p-6">
            <div class="flex items-center gap-3">
                <x-notice-icon tone="lavender" icon="scale" size="sm" />
                <h2 class="font-display text-base font-semibold text-ink">{{ __('Active rule set') }}</h2>
            </div>
            @if ($activeRuleSet)
                <p class="mt-4 text-sm font-medium text-ink">{{ $activeRuleSet->name }}</p>
                <p class="mt-1 text-sm text-ink-muted">{{ __('Version :version · activated :date', ['version' => $activeRuleSet->version_label, 'date' => $activeRuleSet->activated_at?->translatedFormat('j M Y')]) }}</p>
                <flux:button :href="route('admin.rule-sets.show', $activeRuleSet)" size="sm" class="mt-4" icon-trailing="arrow-right" wire:navigate>{{ __('Rules & recommendations') }}</flux:button>
            @else
                <p class="mt-4 text-sm text-ink-muted">{{ __('No active rule set.') }}</p>
            @endif
        </div>

        <div class="c-card p-6">
            <div class="flex items-center gap-3">
                <x-notice-icon tone="sage" icon="cog-6-tooth" size="sm" />
                <h2 class="font-display text-base font-semibold text-ink">{{ __('System configuration') }}</h2>
            </div>
            <dl class="mt-4 space-y-2 text-sm">
                @foreach ($configuration as $label => $value)
                    <div class="flex justify-between gap-4">
                        <dt class="text-ink-muted">{{ $label }}</dt>
                        <dd class="font-mono text-xs text-ink">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>
            <p class="mt-3 text-xs text-ink-muted">{{ __('Read-only. Change these in the server environment.') }}</p>
        </div>
    </section>

    {{-- Shortcuts --}}
    <section class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ([
            [route('admin.users.index'), 'users', __('Users'), __('Search, filter and suspend accounts')],
            [route('admin.instruments.index'), 'clipboard-document-list', __('Instruments & checklist'), __('Versioned items and instructions')],
            [route('admin.rule-sets.index'), 'scale', __('Rules & recommendations'), __('Validated IF–THEN knowledge base')],
            [route('admin.observation-prompts'), 'chat-bubble-bottom-center-text', __('Observation prompts'), __('Structured, non-scored areas')],
        ] as [$url, $icon, $title, $text])
            <a href="{{ $url }}" wire:navigate class="c-card-link flex items-start gap-3 p-4">
                <x-notice-icon tone="teal" :icon="$icon" size="sm" />
                <div class="min-w-0">
                    <div class="text-sm font-semibold text-ink">{{ $title }}</div>
                    <div class="text-xs text-ink-muted">{{ $text }}</div>
                </div>
            </a>
        @endforeach
    </section>
</div>
