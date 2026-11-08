<div class="mx-auto w-full max-w-6xl animate-enter">
    <x-page-header :heading="__('Administration')"
        :subheading="__('Anonymous system statistics. Administrators cannot access identifiable child information.')" />

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat-card :label="__('User accounts')" :value="$userCount" icon="users" :href="route('admin.users.index')" />
        <x-stat-card :label="__('Child profiles')" :value="$childCount" icon="user-group" />
        <x-stat-card :label="__('Screenings completed')" :value="$assessmentCount" icon="clipboard-document-check" />
        <x-stat-card :label="__('Observations submitted')" :value="$observationCount" icon="document-text" />
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-5">
        <flux:card class="lg:col-span-3">
            <flux:heading>{{ __('Screenings completed per month') }}</flux:heading>
            <flux:text class="mb-4 text-xs">{{ __('Last six months') }}</flux:text>
            <x-bar-chart :items="$monthlyScreenings" height="h-40" :label="__('Screenings completed per month')" />
        </flux:card>

        <flux:card class="lg:col-span-2">
            <div class="mb-3 flex items-center justify-between">
                <flux:heading>{{ __('Recent activity') }}</flux:heading>
                <flux:link :href="route('admin.audit-log')" wire:navigate class="text-sm">{{ __('Audit log') }}</flux:link>
            </div>
            <ul class="space-y-2.5">
                @forelse ($recentActivity as $log)
                    <li class="flex items-start justify-between gap-3 text-sm" wire:key="activity-{{ $log->id }}">
                        <div class="min-w-0">
                            <code class="text-xs">{{ $log->action }}</code>
                            <div class="truncate text-xs text-zinc-500">{{ $log->actor?->name ?? __('System') }}</div>
                        </div>
                        <span class="shrink-0 text-xs text-zinc-500">{{ $log->created_at->diffForHumans(short: true) }}</span>
                    </li>
                @empty
                    <flux:text class="text-sm">{{ __('No activity yet.') }}</flux:text>
                @endforelse
            </ul>
        </flux:card>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <flux:card class="space-y-4">
            <flux:heading>{{ __('Screening results by risk level') }}</flux:heading>
            @php($maximum = max(1, $assessmentsByRisk->max('count')))
            @foreach ($assessmentsByRisk as $row)
                <div>
                    <div class="flex justify-between text-sm">
                        <span>{{ $row['level']->label() }}</span>
                        <span class="font-medium">{{ $row['count'] }}</span>
                    </div>
                    <div class="mt-1 h-2 rounded-full bg-zinc-100 dark:bg-zinc-700">
                        <div @class([
                            'h-2 rounded-full',
                            'bg-green-500' => $row['level'] === \App\Enums\RiskLevel::Low,
                            'bg-amber-500' => $row['level'] === \App\Enums\RiskLevel::Medium,
                            'bg-red-500' => $row['level'] === \App\Enums\RiskLevel::High,
                        ]) style="width: {{ round($row['count'] / $maximum * 100) }}%"></div>
                    </div>
                </div>
            @endforeach
        </flux:card>

        <flux:card class="space-y-3">
            <flux:heading>{{ __('Active accounts by role') }}</flux:heading>
            @foreach ($membersByRole as $label => $count)
                <div class="flex justify-between text-sm">
                    <span>{{ $label }}</span>
                    <span class="font-medium">{{ $count }}</span>
                </div>
            @endforeach
        </flux:card>

        <flux:card class="space-y-3">
            <flux:heading>{{ __('Invitations by status') }}</flux:heading>
            @foreach ($invitationsByStatus as $label => $count)
                <div class="flex justify-between text-sm">
                    <span>{{ $label }}</span>
                    <span class="font-medium">{{ $count }}</span>
                </div>
            @endforeach
        </flux:card>
    </div>

    <div class="mt-6 grid gap-6 md:grid-cols-2">
        <flux:card class="space-y-2">
            <flux:heading>{{ __('Active screening instrument') }}</flux:heading>
            @if ($activeInstrument)
                <flux:text>{{ $activeInstrument->name }}</flux:text>
                <flux:text class="text-sm">{{ __('Version :version · :language · ages :min–:max months', ['version' => $activeInstrument->version_label, 'language' => strtoupper($activeInstrument->language), 'min' => $activeInstrument->min_age_months, 'max' => $activeInstrument->max_age_months]) }}</flux:text>
                @if ($activeInstrument->permission_reference)
                    <flux:badge color="green" size="sm" icon="check">{{ __('Electronic-use permission recorded') }}</flux:badge>
                @else
                    <flux:badge color="amber" size="sm">{{ __('Permission for electronic use not recorded') }}</flux:badge>
                @endif
                <div><flux:link :href="route('admin.instruments.show', $activeInstrument)" wire:navigate>{{ __('Manage') }}</flux:link></div>
            @else
                <flux:text>{{ __('No active instrument.') }}</flux:text>
            @endif
        </flux:card>

        <flux:card class="space-y-2">
            <flux:heading>{{ __('Active rule set') }}</flux:heading>
            @if ($activeRuleSet)
                <flux:text>{{ $activeRuleSet->name }}</flux:text>
                <flux:text class="text-sm">{{ __('Version :version · activated :date', ['version' => $activeRuleSet->version_label, 'date' => $activeRuleSet->activated_at?->format('j M Y')]) }}</flux:text>
                <div><flux:link :href="route('admin.rule-sets.show', $activeRuleSet)" wire:navigate>{{ __('Manage') }}</flux:link></div>
            @else
                <flux:text>{{ __('No active rule set.') }}</flux:text>
            @endif
        </flux:card>
    </div>
</div>
