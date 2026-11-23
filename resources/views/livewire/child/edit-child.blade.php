<div class="mx-auto w-full max-w-2xl animate-enter">
    <x-page-header :eyebrow="__('Child profile')" :heading="__('Edit :name\'s profile', ['name' => $childName])"
        :subheading="__('Only you, the parent, can see and edit this information.')">
        <x-slot:actions>
            <flux:button :href="route('child.show')" variant="ghost" icon="arrow-left" wire:navigate>{{ __('Back to profile') }}</flux:button>
        </x-slot:actions>
    </x-page-header>

    <form wire:submit="save" class="c-card space-y-6 p-6">
        <flux:input wire:model="display_name" :label="__('Child\'s name or nickname')" required />

        <div class="grid gap-6 sm:grid-cols-2">
            <flux:input wire:model="date_of_birth" type="date" :label="__('Date of birth')" required max="{{ now()->toDateString() }}" />

            <flux:select wire:model="sex" :label="__('Sex (optional)')" :placeholder="__('Prefer not to say')">
                @foreach ($sexes as $sex)
                    <flux:select.option :value="$sex->value">{{ $sex->label() }}</flux:select.option>
                @endforeach
            </flux:select>
        </div>

        <flux:input wire:model="care_setting" :label="__('Care setting (optional)')" />

        <flux:textarea wire:model="developmental_notes" :label="__('Developmental notes (optional)')" rows="4" />

        <div class="flex items-center justify-end gap-3 border-t border-line pt-5">
            <flux:button :href="route('child.show')" variant="ghost" wire:navigate>{{ __('Cancel') }}</flux:button>
            <flux:button type="submit" variant="primary" icon="check" wire:loading.attr="disabled">{{ __('Save changes') }}</flux:button>
        </div>
    </form>

    <section class="mt-8 rounded-xl border border-danger-line bg-danger-soft/40 p-6">
        <div class="flex gap-4">
            <x-notice-icon tone="rose" icon="trash" />
            <div class="flex-1">
                <h2 class="font-display text-base font-semibold text-ink">{{ __('Delete child profile') }}</h2>
                <p class="mt-1 text-sm text-ink-soft">{{ __('Permanently delete this profile together with every observation, screening result and access record. This cannot be undone.') }}</p>
                <flux:modal.trigger name="delete-child">
                    <flux:button variant="danger" size="sm" class="mt-4">{{ __('Delete profile') }}</flux:button>
                </flux:modal.trigger>
            </div>
        </div>
    </section>

    <flux:modal name="delete-child" class="md:w-[28rem]">
        <form wire:submit="deleteChild" class="space-y-6">
            <div>
                <flux:heading size="lg">{{ __('Delete :name\'s profile?', ['name' => $childName]) }}</flux:heading>
                <flux:text class="mt-2">{{ __('All observations, screening results and observer access will be permanently deleted. Type the name to confirm.') }}</flux:text>
            </div>

            <flux:input wire:model="confirmName" :label="__('Type :name to confirm', ['name' => $childName])" />

            <div class="flex justify-end gap-2">
                <flux:modal.close>
                    <flux:button variant="ghost">{{ __('Cancel') }}</flux:button>
                </flux:modal.close>
                <flux:button type="submit" variant="danger">{{ __('Delete permanently') }}</flux:button>
            </div>
        </form>
    </flux:modal>
</div>
