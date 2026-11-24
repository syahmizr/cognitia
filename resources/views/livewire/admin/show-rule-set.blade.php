<div class="mx-auto w-full max-w-5xl">
    <flux:breadcrumbs class="mb-4">
        <flux:breadcrumbs.item :href="route('admin.rule-sets.index')" wire:navigate>{{ __('Rule sets') }}</flux:breadcrumbs.item>
        <flux:breadcrumbs.item>{{ $ruleSet->version_label }}</flux:breadcrumbs.item>
    </flux:breadcrumbs>

    <x-page-header :eyebrow="__('Knowledge base')" :heading="$ruleSet->name"
        :subheading="__('Version :version · instrument :code', ['version' => $ruleSet->version_label, 'code' => $ruleSet->instrument_code])">
        <x-slot:actions>
            <x-meta>{{ $ruleSet->status->label() }}</x-meta>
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
                    {{ __('Activated by :name on :date.', ['name' => $ruleSet->approvedBy->name, 'date' => $ruleSet->activated_at?->translatedFormat('j M Y')]) }}
                @endif
            </flux:callout.text>
        </flux:callout>
    @endif

    <flux:error name="rule_set" class="mb-4" />

    @if ($ruleSet->source_reference)
        <flux:text class="mb-6 text-sm">{{ __('Source: :source', ['source' => $ruleSet->source_reference]) }}</flux:text>
    @endif

    <h2 class="mb-1 text-xl text-ink">{{ __('Rules (evaluated in priority order)') }}</h2>
    <p class="mb-4 text-sm text-ink-muted">{{ __('Each rule is stored as data and read by the inference engine. No code is stored or run from the database.') }}</p>

    <ol class="space-y-4">
        @foreach ($ruleSet->rules as $rule)
            <li wire:key="rule-{{ $rule->id }}" class="rounded-[1.5rem] border border-line bg-surface p-5 sm:p-6">
                <div class="flex flex-wrap items-center gap-x-3 gap-y-2">
                    <span class="flex size-8 items-center justify-center rounded-full bg-home-soft font-display text-sm text-home-ink tabular-nums" title="{{ __('Priority :priority', ['priority' => $rule->priority]) }}">{{ $rule->priority }}</span>
                    <h3 class="font-display text-lg text-ink">{{ $rule->name }}</h3>
                    <span class="ms-auto flex flex-wrap gap-2">
                        <x-meta>{{ $rule->stage->label() }}</x-meta>
                        <x-meta class="font-mono text-xs">{{ $rule->code }}</x-meta>
                    </span>
                </div>

                <p class="mt-4 text-[1.0625rem] leading-relaxed text-ink">
                    <span class="font-medium text-home-ink">{{ __('When') }}</span>
                    @foreach ($rule->conditions as $condition)
                        @if (! $loop->first) <span class="font-medium text-home-ink">{{ __('and') }}</span> @endif
                        <span class="rounded-md bg-surface-muted px-1.5 py-0.5">{{ $condition->describe() }}</span>
                    @endforeach
                    <span class="font-medium text-home-ink">{{ __('the result is') }}</span>
                    @if ($rule->stage !== \App\Enums\RuleStage::Followup)
                        <x-status :risk="$rule->concludes_risk_level" />,
                    @endif
                    <span class="font-medium">{{ mb_strtolower($rule->concludes_outcome->label()) }}</span>,
                    <span class="font-medium text-home-ink">{{ __('and the parent sees') }}</span>
                    <span>“{{ $rule->recommendation->title }}”.</span>
                </p>

                <p class="mt-3 text-[0.9375rem] text-ink-soft">{{ $rule->explanation }}</p>
                @if ($rule->source_reference)
                    <p class="mt-1 text-sm text-ink-muted">{{ __('Source: :source', ['source' => $rule->source_reference]) }}</p>
                @endif

                <details class="c-help mt-4 rounded-xl bg-surface-muted">
                    <summary class="flex min-h-11 cursor-pointer items-center gap-2 rounded-xl px-3 text-sm font-medium text-ink">
                        <flux:icon.chevron-down variant="micro" class="c-help-chevron size-4" aria-hidden="true" />{{ $ruleSet->isEditable() ? __('Formal rule and editing') : __('Formal rule') }}
                    </summary>
                    <div class="px-3 pb-3 font-mono text-sm">
                        <div class="font-semibold text-home-ink">IF</div>
                        @foreach ($rule->conditions as $condition)
                            <div class="flex items-center gap-2 ps-4" wire:key="condition-{{ $condition->id }}">
                                @if (! $loop->first)<span class="font-semibold text-home-ink">AND</span>@endif
                                <span>{{ $condition->describe() }}</span>
                                @if ($ruleSet->isEditable())
                                    <flux:button size="xs" variant="ghost" icon="pencil" wire:click="editCondition({{ $condition->id }})" :aria-label="__('Edit condition')" />
                                @endif
                            </div>
                        @endforeach
                        <div class="font-semibold text-home-ink">THEN</div>
                        <div class="ps-4">
                            @if ($rule->stage !== \App\Enums\RuleStage::Followup){{ $rule->concludes_risk_level->label() }}, @endif{{ $rule->concludes_outcome->label() }}, {{ __('recommendation :code', ['code' => $rule->recommendation->code]) }}
                        </div>
                    </div>
                </details>
            </li>
        @endforeach
    </ol>

    <h2 class="mt-12 mb-4 text-xl text-ink">{{ __('Recommendations') }}</h2>

    <div class="grid gap-4 md:grid-cols-2">
        @foreach ($ruleSet->recommendations as $recommendation)
            <article wire:key="recommendation-{{ $recommendation->id }}" class="space-y-2 rounded-[1.5rem] border border-line bg-surface p-5">
                <div class="flex items-center gap-2">
                    <x-meta class="font-mono text-xs">{{ $recommendation->code }}</x-meta>
                    @if ($ruleSet->isEditable())
                        <flux:button size="xs" variant="ghost" icon="pencil" class="ms-auto" wire:click="editRecommendation({{ $recommendation->id }})" :aria-label="__('Edit recommendation')" />
                    @endif
                </div>
                <h3 class="font-display text-lg text-ink">{{ $recommendation->title }}</h3>
                <p class="text-[0.9375rem] text-ink-soft">{{ $recommendation->explanation }}</p>
                <p class="text-[0.9375rem] text-ink-soft">{{ $recommendation->recommendation_text }}</p>
            </article>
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
