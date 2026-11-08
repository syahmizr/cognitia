<div class="mx-auto w-full max-w-2xl">
    <x-page-header :heading="__('Create child profile')"
        :subheading="__('You will be the primary parent and control all access to this profile.')" />

    <form wire:submit="save" class="space-y-6">
        <flux:input wire:model="display_name" :label="__('Child\'s name or nickname')" required autofocus
            :description="__('A nickname is fine. Only you and people you invite will see it.')" />

        <div class="grid gap-6 sm:grid-cols-2">
            <flux:input wire:model="date_of_birth" type="date" :label="__('Date of birth')" required max="{{ now()->toDateString() }}"
                :description="__('Used to check the M-CHAT-R age range (16–30 months).')" />

            <flux:select wire:model="sex" :label="__('Sex (optional)')" :placeholder="__('Prefer not to say')">
                @foreach ($sexes as $sex)
                    <flux:select.option :value="$sex->value">{{ $sex->label() }}</flux:select.option>
                @endforeach
            </flux:select>
        </div>

        <flux:input wire:model="care_setting" :label="__('Care setting (optional)')" :placeholder="__('e.g. Taska, home care, nursery')" />

        <flux:textarea wire:model="developmental_notes" :label="__('Developmental notes (optional)')" rows="4"
            :description="__('Private to you. Observers cannot see these notes.')" />

        <flux:separator />

        <div class="space-y-3">
            <flux:heading>{{ __('Consent') }}</flux:heading>
            <flux:text class="text-sm">
                {{ __('Cognitia stores your child\'s profile, your screening answers and observations from people you invite. This information is used only to provide preliminary screening support to you. You can delete the profile and all related records at any time. Cognitia does not provide a medical diagnosis.') }}
            </flux:text>
            <flux:checkbox wire:model="consent" :label="__('I am the child\'s parent or legal guardian and I consent to Cognitia processing this information.')" />
            <flux:error name="consent" />
        </div>

        <div class="flex justify-end gap-2">
            <flux:button :href="route('dashboard')" variant="ghost" wire:navigate>{{ __('Cancel') }}</flux:button>
            <flux:button type="submit" variant="primary" data-test="create-child-button">{{ __('Create profile') }}</flux:button>
        </div>
    </form>
</div>
