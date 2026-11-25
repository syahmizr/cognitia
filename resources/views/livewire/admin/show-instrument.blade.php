<div class="mx-auto w-full max-w-5xl">
    <flux:breadcrumbs class="mb-4">
        <flux:breadcrumbs.item :href="route('admin.instruments.index')" wire:navigate>{{ __('Screening instruments') }}</flux:breadcrumbs.item>
        <flux:breadcrumbs.item>{{ $version->version_label }}</flux:breadcrumbs.item>
    </flux:breadcrumbs>

    <x-page-header :eyebrow="__('Knowledge base')" :heading="$version->name"
        :subheading="__('Version :version · :language · ages :min–:max months', ['version' => $version->version_label, 'language' => strtoupper($version->language), 'min' => $version->min_age_months, 'max' => $version->max_age_months])">
        <x-slot:actions>
            <x-meta>{{ $version->status->label() }}</x-meta>
            @if ($version->isEditable())
                <flux:button variant="danger" size="sm" wire:click="deleteDraft" wire:confirm="{{ __('Delete this draft?') }}">{{ __('Delete draft') }}</flux:button>
                <flux:modal.trigger name="activate-version">
                    <flux:button variant="primary" size="sm">{{ __('Activate') }}</flux:button>
                </flux:modal.trigger>
            @elseif ($version->status === \App\Enums\VersionStatus::Active)
                <flux:modal.trigger name="retire-version">
                    <flux:button variant="danger" size="sm">{{ __('Retire') }}</flux:button>
                </flux:modal.trigger>
            @endif
        </x-slot:actions>
    </x-page-header>

    @if ($version->isEditable())
        <flux:callout icon="pencil-square" class="mb-6">
            <flux:callout.text>{{ __('This is a draft. Enter the official wording exactly as published by the authors: do not paraphrase, reorder or add items. Activating it will retire the current active version.') }}</flux:callout.text>
        </flux:callout>
    @else
        <flux:callout icon="lock-closed" class="mb-6">
            <flux:callout.text>{{ __('This version is published and frozen. Copy it to a new draft from the instruments list to make changes.') }}</flux:callout.text>
        </flux:callout>
    @endif

    <flux:error name="version" class="mb-4" />

    @if ($problems !== [])
        <flux:callout icon="exclamation-triangle" color="amber" class="mb-6">
            <flux:callout.heading>{{ __('This draft cannot be activated yet') }}</flux:callout.heading>
            <flux:callout.text>
                <ul class="mt-1 list-disc space-y-1 ps-5">
                    @foreach ($problems as $problem)
                        <li>{{ $problem }}</li>
                    @endforeach
                </ul>
            </flux:callout.text>
        </flux:callout>
    @endif

    @if ($version->source_reference || $version->scoring_config)
        <flux:card class="mb-8 space-y-3">
            <flux:heading>{{ __('Source and scoring') }}</flux:heading>
            <dl class="grid gap-x-6 gap-y-2 text-sm sm:grid-cols-[12rem_1fr]">
                <dt class="text-ink-muted">{{ __('Response format') }}</dt>
                <dd class="text-ink">{{ $version->usesLikert() ? __('Four-point agreement scale') : __('Yes or no') }}</dd>
                @if ($version->scoring_config)
                    <dt class="text-ink-muted">{{ __('Score range') }}</dt>
                    <dd class="text-ink">0–{{ $version->maxScore() }}</dd>
                    @if ($version->cutOffScore() !== null)
                        <dt class="text-ink-muted">{{ __('Cut-off') }}</dt>
                        <dd class="text-ink">{{ $version->cutOffScore() }} ({{ $version->scoring_config['source'] ?? '' }})</dd>
                    @endif
                @endif
                @if ($version->source_reference)
                    <dt class="text-ink-muted">{{ __('Source') }}</dt>
                    <dd class="text-ink">{{ $version->source_reference }}</dd>
                @endif
            </dl>
        </flux:card>
    @endif

    <flux:card class="mb-8 space-y-4">
        <flux:heading>{{ __('Instructions') }}</flux:heading>
        @if ($version->isEditable())
            <form wire:submit="saveInstructions" class="space-y-4">
                <flux:textarea wire:model="instructions" :label="__('Respondent instructions (verbatim)')" rows="4" />
                <flux:button type="submit" size="sm">{{ __('Save instructions') }}</flux:button>
            </form>
        @else
            <flux:text class="whitespace-pre-line text-sm">{{ $version->instructions ?: __('No instructions recorded.') }}</flux:text>
        @endif

        <flux:separator />

        <div class="flex flex-wrap items-center gap-2">
            <flux:heading>{{ __('Permission for electronic use') }}</flux:heading>
            @if ($version->permission_reference)
                <x-meta>{{ __('Recorded') }}</x-meta>
            @else
                <x-meta>{{ __('Not recorded') }}</x-meta>
            @endif
        </div>
        <form wire:submit="savePermission" class="space-y-4">
            <flux:textarea wire:model="permissionReference" rows="3"
                :description="__('Record the rights holder\'s permission (date, sender, reference). Required by the instrument\'s terms of use (document pages 2 and 6). This is a record about the version and does not change its content.')" />
            <flux:button type="submit" size="sm">{{ __('Save permission record') }}</flux:button>
        </form>

        <flux:text class="text-xs">{{ $version->copyright_notice }}</flux:text>
    </flux:card>

    <flux:table>
        <flux:table.columns>
            <flux:table.column>#</flux:table.column>
            @if ($version->usesLikert())
                <flux:table.column>{{ __('Original item') }}</flux:table.column>
            @endif
            <flux:table.column>{{ __('Question and example') }}</flux:table.column>
            <flux:table.column>{{ $version->usesLikert() ? __('Scoring direction') : __('Risk answer') }}</flux:table.column>
            @if ($version->isEditable())
                <flux:table.column></flux:table.column>
            @endif
        </flux:table.columns>
        <flux:table.rows>
            @foreach ($items as $item)
                <flux:table.row :key="'item-'.$item->id">
                    <flux:table.cell>{{ $item->item_number }}</flux:table.cell>
                    @if ($version->usesLikert())
                        <flux:table.cell>{{ $item->originalNumber() }}</flux:table.cell>
                    @endif
                    <flux:table.cell class="max-w-xl whitespace-normal">
                        <div class="text-ink">{{ $item->question_text }}</div>
                        @if ($item->example_text)
                            <div class="mt-1 text-xs text-ink-muted">{{ $item->example_text }}</div>
                        @endif
                    </flux:table.cell>
                    <flux:table.cell>
                        @if ($version->usesLikert())
                            <x-meta>{{ $item->scoring_direction?->label() ?? __('Not set') }}</x-meta>
                        @else
                            <x-meta>{{ $item->risk_answer?->labelIn($version->language) ?? __('Not set') }}</x-meta>
                        @endif
                    </flux:table.cell>
                    @if ($version->isEditable())
                        <flux:table.cell align="end">
                            <flux:button size="sm" variant="ghost" icon="pencil" wire:click="editItem({{ $item->id }})" />
                        </flux:table.cell>
                    @endif
                </flux:table.row>
            @endforeach
        </flux:table.rows>
    </flux:table>

    <flux:modal name="edit-item" class="md:w-[36rem]">
        <form wire:submit="saveItem" class="space-y-6">
            <flux:heading size="lg">{{ __('Edit item') }}</flux:heading>
            <flux:textarea wire:model="questionText" :label="__('Question (verbatim)')" rows="3" required />
            <flux:textarea wire:model="exampleText" :label="__('Example (verbatim, optional)')" rows="2" />
            @if ($version->usesLikert())
                <flux:select wire:model="scoringDirection" :label="__('Scoring direction')" :placeholder="__('Not set')"
                    :description="__('Enter it only from the confirmed scoring key. Items without a direction block activation.')">
                    @foreach ($directionOptions as $option)
                        <flux:select.option :value="$option->value">{{ $option->label() }}</flux:select.option>
                    @endforeach
                </flux:select>
            @else
                <flux:select wire:model="riskAnswer" :label="__('Answer that indicates risk')"
                    :description="__('Official mapping: Ya for items 2, 5 and 12; Tidak for all others (document page 3).')">
                    @foreach ($answerOptions as $option)
                        <flux:select.option :value="$option->value">{{ $option->labelIn($version->language) }}</flux:select.option>
                    @endforeach
                </flux:select>
            @endif
            <div class="flex justify-end gap-2">
                <flux:modal.close><flux:button variant="ghost">{{ __('Cancel') }}</flux:button></flux:modal.close>
                <flux:button type="submit" variant="primary">{{ __('Save item') }}</flux:button>
            </div>
        </form>
    </flux:modal>

    <flux:modal name="retire-version" class="md:w-96">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">{{ __('Retire this version?') }}</flux:heading>
                <flux:text class="mt-2">{{ __('New screenings will be unavailable until another version is activated. Past results and screenings already in progress are not affected.') }}</flux:text>
            </div>
            <div class="flex justify-end gap-2">
                <flux:modal.close><flux:button variant="ghost">{{ __('Cancel') }}</flux:button></flux:modal.close>
                <flux:button wire:click="retire" variant="danger">{{ __('Retire') }}</flux:button>
            </div>
        </div>
    </flux:modal>

    <flux:modal name="activate-version" class="md:w-96">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">{{ __('Activate this version?') }}</flux:heading>
                <flux:text class="mt-2">{{ __('New screenings will use this version. It will be frozen and the current active version will be retired. Past results are unaffected.') }}</flux:text>
            </div>
            <div class="flex justify-end gap-2">
                <flux:modal.close><flux:button variant="ghost">{{ __('Cancel') }}</flux:button></flux:modal.close>
                <flux:button wire:click="activate" variant="primary">{{ __('Activate') }}</flux:button>
            </div>
        </div>
    </flux:modal>
</div>
