<div class="mx-auto w-full max-w-6xl">
    <x-page-header :heading="__('Administration')"
        :subheading="__('Anonymous system statistics. Administrators cannot access identifiable child information.')" />

    <div class="grid gap-4 sm:grid-cols-3">
        <x-stat-card :label="__('Child profiles')" :value="$childCount" icon="user-group" />
        <x-stat-card :label="__('Screenings completed')" :value="$assessmentCount" icon="clipboard-document-check" />
        <x-stat-card :label="__('Observations submitted')" :value="$observationCount" icon="document-text" />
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
                @if (! $activeInstrument->permission_reference)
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
