<div class="mx-auto w-full max-w-5xl animate-enter">
    <x-page-header :heading="__('Observation prompts')"
        :subheading="__('The structured areas shown on the observation form. They organise supplementary observations and are never scored.')">
        <x-slot:actions>
            <flux:button wire:click="create" variant="primary" icon="plus">{{ __('New prompt') }}</flux:button>
        </x-slot:actions>
    </x-page-header>

    <flux:callout icon="information-circle" class="mb-6">
        <flux:callout.text>{{ __('These prompts are Cognitia\'s own and are not part of the M-CHAT-R. They should be reviewed by a domain expert. Submitted observations keep a copy of the prompt wording, so editing a prompt never changes past reports.') }}</flux:callout.text>
    </flux:callout>

    <div class="space-y-3">
        @forelse ($prompts as $item)
            <div wire:key="prompt-{{ $item->id }}" @class([
                'flex flex-wrap items-start gap-4 rounded-xl border bg-white p-4 dark:bg-zinc-900',
                'border-zinc-200 dark:border-zinc-700' => $item->is_active,
                'border-dashed border-zinc-300 opacity-70 dark:border-zinc-700' => ! $item->is_active,
            ])>
                <span class="mt-0.5 w-10 text-xs text-zinc-400">#{{ $item->sort_order }}</span>
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <flux:heading>{{ $item->area }}</flux:heading>
                        @unless ($item->is_active)
                            <flux:badge size="sm">{{ __('Hidden') }}</flux:badge>
                        @endunless
                    </div>
                    <flux:text class="text-sm">{{ $item->prompt }}</flux:text>
                    @if ($item->help_text)
                        <flux:text class="text-xs">{{ $item->help_text }}</flux:text>
                    @endif
                    <flux:text class="mt-1 text-xs">{{ trans_choice('Used in :count response|Used in :count responses', $item->responses_count) }}</flux:text>
                </div>
                <div class="flex gap-1">
                    <flux:tooltip :content="__('Edit')">
                        <flux:button size="sm" variant="ghost" icon="pencil" wire:click="edit({{ $item->id }})" />
                    </flux:tooltip>
                    <flux:button size="sm" variant="ghost" wire:click="toggleActive({{ $item->id }})">{{ $item->is_active ? __('Hide') : __('Show') }}</flux:button>
                </div>
            </div>
        @empty
            <x-empty-state icon="chat-bubble-bottom-center-text" :heading="__('No prompts yet')"
                :description="__('Without prompts, observers can still write general notes.')" />
        @endforelse
    </div>

    <flux:modal name="edit-prompt" class="md:w-[32rem]">
        <form wire:submit="save" class="space-y-5">
            <flux:heading size="lg">{{ $editingId ? __('Edit prompt') : __('New prompt') }}</flux:heading>
            <flux:input wire:model="area" :label="__('Area')" :placeholder="__('e.g. Social interaction')" required />
            <flux:textarea wire:model="prompt" :label="__('Prompt')" rows="2" required />
            <flux:input wire:model="help_text" :label="__('Help text (optional)')" />
            <flux:input wire:model="sort_order" type="number" :label="__('Display order')" min="0" required />
            <div class="flex justify-end gap-2">
                <flux:modal.close><flux:button variant="ghost">{{ __('Cancel') }}</flux:button></flux:modal.close>
                <flux:button type="submit" variant="primary">{{ __('Save') }}</flux:button>
            </div>
        </form>
    </flux:modal>
</div>
