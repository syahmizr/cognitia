<div class="mx-auto w-full max-w-5xl">
    <x-page-header :eyebrow="__('Knowledge base')" :heading="__('Rule sets')"
        :subheading="__('The knowledge base of IF–THEN rules used by the inference engine. Published rule sets are frozen; changes are made in a new draft.')" />

    <flux:table>
        <flux:table.columns>
            <flux:table.column>{{ __('Rule set') }}</flux:table.column>
            <flux:table.column>{{ __('Rules') }}</flux:table.column>
            <flux:table.column>{{ __('Status') }}</flux:table.column>
            <flux:table.column>{{ __('Used by') }}</flux:table.column>
            <flux:table.column></flux:table.column>
        </flux:table.columns>
        <flux:table.rows>
            @foreach ($ruleSets as $ruleSet)
                <flux:table.row :key="'rule-set-'.$ruleSet->id">
                    <flux:table.cell variant="strong">
                        {{ $ruleSet->name }}
                        <div class="text-xs font-normal text-ink-muted">{{ $ruleSet->version_label }} · {{ $ruleSet->instrument_code }}</div>
                    </flux:table.cell>
                    <flux:table.cell>{{ $ruleSet->rules_count }}</flux:table.cell>
                    <flux:table.cell><flux:badge size="sm" :color="$ruleSet->status->color()">{{ $ruleSet->status->label() }}</flux:badge></flux:table.cell>
                    <flux:table.cell>{{ trans_choice(':count assessment|:count assessments', $ruleSet->assessments_count) }}</flux:table.cell>
                    <flux:table.cell align="end">
                        <flux:button size="sm" variant="ghost" :href="route('admin.rule-sets.show', $ruleSet)" wire:navigate>{{ __('Open') }}</flux:button>
                        <flux:button size="sm" wire:click="prepareDraft({{ $ruleSet->id }})">{{ __('Copy to new draft') }}</flux:button>
                    </flux:table.cell>
                </flux:table.row>
            @endforeach
        </flux:table.rows>
    </flux:table>

    <flux:modal name="create-draft" class="md:w-96">
        <form wire:submit="createDraft" class="space-y-6">
            <div>
                <flux:heading size="lg">{{ __('New draft rule set') }}</flux:heading>
                <flux:text class="mt-2">{{ __('All rules, conditions and recommendations are copied into an editable draft.') }}</flux:text>
            </div>
            <flux:input wire:model="versionLabel" :label="__('Version label')" :placeholder="__('e.g. v1.1')" required />
            <div class="flex justify-end gap-2">
                <flux:modal.close><flux:button variant="ghost">{{ __('Cancel') }}</flux:button></flux:modal.close>
                <flux:button type="submit" variant="primary">{{ __('Create draft') }}</flux:button>
            </div>
        </form>
    </flux:modal>
</div>
