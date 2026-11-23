<div class="mx-auto w-full max-w-5xl">
    <flux:breadcrumbs class="mb-4">
        <flux:breadcrumbs.item :href="route('admin.rule-sets.index')" wire:navigate>{{ __('Rule sets') }}</flux:breadcrumbs.item>
        <flux:breadcrumbs.item>{{ $ruleSet->version_label }}</flux:breadcrumbs.item>
    </flux:breadcrumbs>

    <x-page-header :eyebrow="__('Knowledge base')" :heading="$ruleSet->name"
        :subheading="__('Version :version · instrument :code', ['version' => $ruleSet->version_label, 'code' => $ruleSet->instrument_code])">
        <x-slot:actions>
            <flux:badge :color="$ruleSet->status->color()">{{ $ruleSet->status->label() }}</flux:badge>
            @if ($ruleSet->isEditable())
                <flux:button variant="danger" size="sm" wire:click="deleteDraft" wire:confirm="{{ __('Delete this draft?') }}">{{ __('Delete draft') }}</flux:button>
                <flux:modal.trigger name="activate-rule-set">
                    <flux:button variant="primary" size="sm" :disabled="$validationErrors !== []">{{ __('Validate & activate') }}</flux:button>
                </flux:modal.trigger>
            @endif
        </x-slot:actions>
    </x-page-header>

    @if ($ruleSet->isEditable())
        @if ($validationErrors === [])
            <flux:callout variant="success" icon="check-circle" class="mb-6">
                <flux:callout.text>{{ __('Validation passed: in each stage exactly one rule fires for every possible case (score 0–20 × age 16–30 months; Follow-Up 0–7 failed items).') }}</flux:callout.text>
            </flux:callout>
        @else
            <flux:callout variant="danger" icon="x-circle" class="mb-6">
                <flux:callout.heading>{{ __('This rule set cannot be activated yet') }}</flux:callout.heading>
                <flux:callout.text>
                    <ul class="list-disc ps-5">
                        @foreach ($validationErrors as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </flux:callout.text>
            </flux:callout>
        @endif
    @else
        <flux:callout icon="lock-closed" class="mb-6">
            <flux:callout.text>
                {{ __('Published and frozen.') }}
                @if ($ruleSet->approvedBy)
                    {{ __('Activated by :name on :date.', ['name' => $ruleSet->approvedBy->name, 'date' => $ruleSet->activated_at?->format('j M Y')]) }}
                @endif
            </flux:callout.text>
        </flux:callout>
    @endif

    <flux:error name="rule_set" class="mb-4" />

    @if ($ruleSet->source_reference)
        <flux:text class="mb-6 text-sm">{{ __('Source: :source', ['source' => $ruleSet->source_reference]) }}</flux:text>
    @endif

    <flux:heading size="lg" class="mb-3">{{ __('Rules (evaluated in priority order)') }}</flux:heading>

    <div class="space-y-4">
        @foreach ($ruleSet->rules as $rule)
            <flux:card wire:key="rule-{{ $rule->id }}" class="space-y-3">
                <div class="flex flex-wrap items-center gap-2">
                    <flux:badge size="sm" color="teal">{{ $rule->code }}</flux:badge>
                    <flux:badge size="sm">{{ $rule->stage->label() }}</flux:badge>
                    <flux:heading>{{ $rule->name }}</flux:heading>
                    <flux:text class="ms-auto text-xs">{{ __('Priority :priority', ['priority' => $rule->priority]) }}</flux:text>
                </div>

                <div class="rounded-lg bg-surface-muted p-3 font-mono text-sm">
                    <div><span class="font-semibold text-teal-700 dark:text-teal-300">IF</span></div>
                    @foreach ($rule->conditions as $condition)
                        <div class="flex items-center gap-2 ps-4" wire:key="condition-{{ $condition->id }}">
                            @if (! $loop->first)<span class="font-semibold text-teal-700 dark:text-teal-300">AND</span>@endif
                            <span>{{ $condition->describe() }}</span>
                            @if ($ruleSet->isEditable())
                                <flux:button size="xs" variant="ghost" icon="pencil" wire:click="editCondition({{ $condition->id }})" />
                            @endif
                        </div>
                    @endforeach
                    <div><span class="font-semibold text-teal-700 dark:text-teal-300">THEN</span></div>
                    <div class="ps-4">
                        @if ($rule->stage !== \App\Enums\RuleStage::Followup){{ $rule->concludes_risk_level->label() }} · @endif{{ $rule->concludes_outcome->label() }} · {{ __('recommendation :code', ['code' => $rule->recommendation->code]) }}
                    </div>
                </div>

                <flux:text class="text-sm">{{ $rule->explanation }}</flux:text>
                @if ($rule->source_reference)
                    <flux:text class="text-xs">{{ __('Source: :source', ['source' => $rule->source_reference]) }}</flux:text>
                @endif
            </flux:card>
        @endforeach
    </div>

    <flux:heading size="lg" class="mt-10 mb-3">{{ __('Recommendations') }}</flux:heading>

    <div class="grid gap-4 md:grid-cols-2">
        @foreach ($ruleSet->recommendations as $recommendation)
            <flux:card wire:key="recommendation-{{ $recommendation->id }}" class="space-y-2">
                <div class="flex items-center gap-2">
                    <flux:badge size="sm">{{ $recommendation->code }}</flux:badge>
                    @if ($ruleSet->isEditable())
                        <flux:button size="xs" variant="ghost" icon="pencil" class="ms-auto" wire:click="editRecommendation({{ $recommendation->id }})" />
                    @endif
                </div>
                <flux:heading>{{ $recommendation->title }}</flux:heading>
                <flux:text class="text-sm">{{ $recommendation->explanation }}</flux:text>
                <flux:text class="text-sm">{{ $recommendation->recommendation_text }}</flux:text>
            </flux:card>
        @endforeach
    </div>

    <flux:modal name="edit-condition" class="md:w-96">
        <form wire:submit="saveCondition" class="space-y-6">
            <flux:heading size="lg">{{ __('Edit condition values') }}</flux:heading>
            <flux:text class="text-sm">{{ __('Thresholds must come from the approved instrument methodology or expert validation. Do not invent clinical criteria.') }}</flux:text>
            <div class="grid grid-cols-2 gap-4">
                <flux:input wire:model="valueMin" type="number" :label="__('Minimum')" />
                <flux:input wire:model="valueMax" type="number" :label="__('Maximum')" />
            </div>
            <div class="flex justify-end gap-2">
                <flux:modal.close><flux:button variant="ghost">{{ __('Cancel') }}</flux:button></flux:modal.close>
                <flux:button type="submit" variant="primary">{{ __('Save') }}</flux:button>
            </div>
        </form>
    </flux:modal>

    <flux:modal name="edit-recommendation" class="md:w-[36rem]">
        <form wire:submit="saveRecommendation" class="space-y-6">
            <flux:heading size="lg">{{ __('Edit recommendation') }}</flux:heading>
            <flux:input wire:model="recommendationTitle" :label="__('Title')" required />
            <flux:textarea wire:model="recommendationExplanation" :label="__('Explanation')" rows="2" required />
            <flux:textarea wire:model="recommendationText" :label="__('Recommended next step')" rows="5" required />
            <div class="flex justify-end gap-2">
                <flux:modal.close><flux:button variant="ghost">{{ __('Cancel') }}</flux:button></flux:modal.close>
                <flux:button type="submit" variant="primary">{{ __('Save') }}</flux:button>
            </div>
        </form>
    </flux:modal>

    <flux:modal name="activate-rule-set" class="md:w-96">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">{{ __('Activate this rule set?') }}</flux:heading>
                <flux:text class="mt-2">{{ __('New screenings will be evaluated with this rule set. It will be frozen and the current active rule set will be retired. Past results are unaffected.') }}</flux:text>
            </div>
            <div class="flex justify-end gap-2">
                <flux:modal.close><flux:button variant="ghost">{{ __('Cancel') }}</flux:button></flux:modal.close>
                <flux:button wire:click="activate" variant="primary">{{ __('Activate') }}</flux:button>
            </div>
        </div>
    </flux:modal>
</div>
