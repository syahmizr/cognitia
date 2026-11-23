<div class="mx-auto w-full max-w-5xl">
    <flux:breadcrumbs class="mb-4">
        <flux:breadcrumbs.item :href="route('admin.instruments.index')" wire:navigate>{{ __('Screening instruments') }}</flux:breadcrumbs.item>
        <flux:breadcrumbs.item>{{ $version->version_label }}</flux:breadcrumbs.item>
    </flux:breadcrumbs>

    <x-page-header :eyebrow="__('Knowledge base')" :heading="$version->name"
        :subheading="__('Version :version · :language · ages :min–:max months', ['version' => $version->version_label, 'language' => strtoupper($version->language), 'min' => $version->min_age_months, 'max' => $version->max_age_months])">
        <x-slot:actions>
            <flux:badge :color="$version->status->color()">{{ $version->status->label() }}</flux:badge>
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
                <flux:badge size="sm" color="green" icon="check">{{ __('Recorded') }}</flux:badge>
            @else
                <flux:badge size="sm" color="amber">{{ __('Not recorded') }}</flux:badge>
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
            <flux:table.column>{{ __('Question and example') }}</flux:table.column>
            <flux:table.column>{{ __('Risk answer') }}</flux:table.column>
            @if ($version->isEditable())
                <flux:table.column></flux:table.column>
            @endif
        </flux:table.columns>
        <flux:table.rows>
            @foreach ($items as $item)
                <flux:table.row :key="'item-'.$item->id">
                    <flux:table.cell>{{ $item->item_number }}</flux:table.cell>
                    <flux:table.cell class="max-w-xl whitespace-normal">
                        <div class="text-ink">{{ $item->question_text }}</div>
                        @if ($item->example_text)
                            <div class="mt-1 text-xs text-ink-muted">{{ $item->example_text }}</div>
                        @endif
                    </flux:table.cell>
                    <flux:table.cell><flux:badge size="sm" :color="$item->risk_answer === \App\Enums\AnswerValue::Yes ? 'amber' : 'zinc'">{{ $item->risk_answer->label() }}</flux:badge></flux:table.cell>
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
            <flux:select wire:model="riskAnswer" :label="__('Answer that indicates risk')"
                :description="__('Official mapping: Ya for items 2, 5 and 12; Tidak for all others (document page 3).')">
                @foreach ($answerOptions as $option)
                    <flux:select.option :value="$option->value">{{ $option->label() }}</flux:select.option>
                @endforeach
            </flux:select>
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
