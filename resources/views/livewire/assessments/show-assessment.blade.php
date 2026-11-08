<div class="mx-auto w-full max-w-4xl">
    @php($snapshot = $assessment->result_snapshot)

    <flux:breadcrumbs class="mb-4 print:hidden">
        <flux:breadcrumbs.item :href="route('assessments.index')" wire:navigate>{{ __('Assessment history') }}</flux:breadcrumbs.item>
        <flux:breadcrumbs.item>{{ $assessment->completed_at->format('j M Y') }}</flux:breadcrumbs.item>
    </flux:breadcrumbs>

    <x-page-header :heading="__('Screening result')"
        :subheading="__(':name · :age months · completed :date', ['name' => $assessment->child->display_name, 'age' => $assessment->child_age_months, 'date' => $assessment->completed_at->format('j M Y, g:i a')])">
        <x-slot:actions>
            <flux:button icon="printer" onclick="window.print()" class="print:hidden">{{ __('Print') }}</flux:button>
        </x-slot:actions>
    </x-page-header>

    <div class="grid gap-6 md:grid-cols-3">
        <flux:card class="text-center">
            <flux:text>{{ __('Risk level') }}</flux:text>
            <div class="mt-2">
                <flux:badge size="lg" :color="$assessment->risk_level->color()">{{ $assessment->risk_level->label() }}</flux:badge>
            </div>
            <div class="mt-4 text-4xl font-bold text-zinc-900 dark:text-white">{{ $assessment->total_score }}<span class="text-lg font-normal text-zinc-500">/20</span></div>
            <flux:text class="mt-1 text-xs">{{ __('M-CHAT-R total score') }}</flux:text>
        </flux:card>

        <flux:card class="space-y-3 md:col-span-2">
            <flux:heading size="lg">{{ $snapshot['recommendation']['title'] }}</flux:heading>
            <flux:text>{{ $snapshot['recommendation']['explanation'] }}</flux:text>
            <div class="rounded-lg bg-zinc-50 p-4 text-sm text-zinc-800 dark:bg-zinc-800 dark:text-zinc-100">
                <p class="mb-1 font-semibold">{{ __('Recommended next step') }}</p>
                <p>{{ $snapshot['recommendation']['recommendation_text'] }}</p>
            </div>
            <flux:badge size="sm" color="zinc">{{ $assessment->outcome->label() }}</flux:badge>
        </flux:card>
    </div>

    <x-screening-disclaimer class="mt-6" />

    <flux:heading size="lg" class="mt-10 mb-3">{{ __('Why this result? (expert-system reasoning)') }}</flux:heading>
    <flux:card class="space-y-4">
        <div class="text-sm">
            <p class="font-medium">{{ __('Facts') }}</p>
            <ul class="mt-1 list-disc ps-5 text-zinc-600 dark:text-zinc-300">
                <li>{{ __('Total score = :score (number of answers indicating risk)', ['score' => $assessment->total_score]) }}</li>
                <li>{{ __('Child age = :age months', ['age' => $assessment->child_age_months]) }}</li>
                <li>
                    {{ __('Items answered with the at-risk response:') }}
                    {{ $snapshot['failed_items'] === [] ? __('none') : implode(', ', $snapshot['failed_items']) }}
                </li>
            </ul>
        </div>

        <flux:separator />

        <div class="space-y-3 text-sm">
            <p class="font-medium">{{ __('Rules fired') }}</p>
            @foreach ($snapshot['fired_rules'] as $rule)
                <div class="rounded-lg border border-zinc-200 p-3 dark:border-zinc-700">
                    <div class="flex flex-wrap items-center gap-2">
                        <flux:badge size="sm" color="blue">{{ $rule['code'] }}</flux:badge>
                        <span class="font-medium">{{ $rule['name'] }}</span>
                    </div>
                    <code class="mt-2 block text-xs text-zinc-700 dark:text-zinc-300">{{ $rule['statement'] }}</code>
                    <p class="mt-2 text-zinc-600 dark:text-zinc-300">{{ $rule['explanation'] }}</p>
                    @if ($rule['source_reference'])
                        <p class="mt-1 text-xs text-zinc-500">{{ __('Source: :source', ['source' => $rule['source_reference']]) }}</p>
                    @endif
                </div>
            @endforeach
        </div>

        <flux:text class="text-xs">
            {{ __('Knowledge base used: :instrument (:instrumentVersion); rule set :ruleSet (:ruleSetVersion). This result is stored exactly as generated and is not affected by later changes to the knowledge base.', [
                'instrument' => $snapshot['instrument']['name'],
                'instrumentVersion' => $snapshot['instrument']['version_label'],
                'ruleSet' => $snapshot['rule_set']['name'],
                'ruleSetVersion' => $snapshot['rule_set']['version_label'],
            ]) }}
        </flux:text>
    </flux:card>

    <flux:heading size="lg" class="mt-10 mb-3">{{ __('Your answers') }}</flux:heading>
    <flux:table>
        <flux:table.columns>
            <flux:table.column>#</flux:table.column>
            <flux:table.column>{{ __('Question') }}</flux:table.column>
            <flux:table.column>{{ __('Answer') }}</flux:table.column>
            <flux:table.column>{{ __('Scored') }}</flux:table.column>
        </flux:table.columns>
        <flux:table.rows>
            @foreach ($assessment->responses->sortBy('checklistItem.item_number') as $response)
                <flux:table.row :key="'response-'.$response->id">
                    <flux:table.cell>{{ $response->checklistItem->item_number }}</flux:table.cell>
                    <flux:table.cell class="max-w-md whitespace-normal">{{ $response->checklistItem->question_text }}</flux:table.cell>
                    <flux:table.cell>{{ $response->answer->label() }}</flux:table.cell>
                    <flux:table.cell>
                        @if ($response->is_risk)
                            <flux:badge size="sm" color="amber">{{ __('At risk (1)') }}</flux:badge>
                        @else
                            <flux:badge size="sm" color="zinc">0</flux:badge>
                        @endif
                    </flux:table.cell>
                </flux:table.row>
            @endforeach
        </flux:table.rows>
    </flux:table>

    <flux:text class="mt-6 text-center text-xs">{{ $snapshot['instrument']['copyright_notice'] }}</flux:text>
</div>
