<div class="mx-auto w-full max-w-2xl">
    <x-page-header :heading="$amendsId ? __('Amend observation') : __('New observation')"
        :subheading="__('Record what you observed about :name. Once submitted, an observation cannot be edited; you can submit an amendment instead.', ['name' => $child->display_name])" />

    @if ($amendsId)
        <flux:callout icon="information-circle" class="mb-6">
            <flux:callout.text>{{ __('This will be saved as a new observation linked to your original one. The original is kept unchanged.') }}</flux:callout.text>
        </flux:callout>
    @endif

    <form wire:submit="save" class="space-y-6">
        <div class="grid gap-6 sm:grid-cols-2">
            <flux:input wire:model="observed_on" type="date" :label="__('Date observed')" required max="{{ now()->toDateString() }}" />

            <flux:select wire:model="environment" :label="__('Where')" :placeholder="__('Choose an environment')" required>
                @foreach ($environments as $environment)
                    <flux:select.option :value="$environment->value">{{ $environment->label() }}</flux:select.option>
                @endforeach
            </flux:select>
        </div>

        <flux:input wire:model="environment_detail" :label="__('Setting details (optional)')" :placeholder="__('e.g. group play time, meal time, outdoor play')" />

        <flux:textarea wire:model="content" :label="__('What did you observe?')" rows="8" required
            :description="__('Describe specific behaviour you saw, for example how the child communicated, played or responded to others. Describe what happened rather than drawing conclusions.')" />

        <div class="flex justify-end gap-2">
            <flux:button :href="route('observations.index')" variant="ghost" wire:navigate>{{ __('Cancel') }}</flux:button>
            <flux:button type="submit" variant="primary">{{ __('Submit observation') }}</flux:button>
        </div>
    </form>
</div>
