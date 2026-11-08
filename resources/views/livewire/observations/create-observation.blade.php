<div class="mx-auto w-full max-w-3xl animate-enter">
    <x-page-header :heading="$amendsId ? __('Amend observation') : __('New observation')"
        :subheading="__('Record what you observed about :name. Submitted observations cannot be edited; you can submit an amendment instead.', ['name' => $child->display_name])" />

    @if ($amendsId)
        <flux:callout icon="information-circle" class="mb-6">
            <flux:callout.text>{{ __('This will be saved as a new observation linked to your original one. The original is kept unchanged.') }}</flux:callout.text>
        </flux:callout>
    @endif

    <form wire:submit="save" class="space-y-6">
        <flux:card class="space-y-5">
            <flux:heading>{{ __('When and where') }}</flux:heading>
            <div class="grid gap-5 sm:grid-cols-2">
                <flux:input wire:model="observed_on" type="date" :label="__('Date observed')" required max="{{ now()->toDateString() }}" />

                <flux:select wire:model="environment" :label="__('Environment')" :placeholder="__('Choose an environment')" required>
                    @foreach ($environments as $environment)
                        <flux:select.option :value="$environment->value">{{ $environment->label() }}</flux:select.option>
                    @endforeach
                </flux:select>
            </div>
            <flux:input wire:model="environment_detail" :label="__('Activity or setting (optional)')" :placeholder="__('e.g. group play time, meal time, outdoor play')" />
        </flux:card>

        <flux:card class="space-y-5">
            <div>
                <flux:heading>{{ __('What did you observe?') }}</flux:heading>
                <flux:text class="text-sm">{{ __('Answer the areas that apply; leave the others blank. Describe what the child did rather than drawing conclusions. These observations add context for the parent and professionals and are not scored.') }}</flux:text>
            </div>

            @forelse ($prompts as $prompt)
                <div wire:key="prompt-{{ $prompt->id }}">
                    <flux:textarea wire:model="responses.{{ $prompt->id }}" rows="3"
                        :label="$prompt->area"
                        :description="$prompt->prompt.($prompt->help_text ? ' '.$prompt->help_text : '')" />
                    <flux:error name="responses.{{ $prompt->id }}" />
                </div>
            @empty
                <flux:text class="text-sm">{{ __('No structured prompts are configured; use the general notes below.') }}</flux:text>
            @endforelse

            <flux:textarea wire:model="content" :label="__('General notes (optional)')" rows="4" />
            <flux:error name="content" />
        </flux:card>

        <div class="flex justify-end gap-2">
            <flux:button :href="route('observations.index')" variant="ghost" wire:navigate>{{ __('Cancel') }}</flux:button>
            <flux:button type="submit" variant="primary" wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="save">{{ __('Submit observation') }}</span>
                <span wire:loading wire:target="save">{{ __('Submitting…') }}</span>
            </flux:button>
        </div>
    </form>
</div>
