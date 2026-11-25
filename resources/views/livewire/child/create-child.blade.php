<div class="mx-auto w-full max-w-2xl animate-enter">
    <div class="mb-8 flex items-center gap-6">
        <x-page-header :eyebrow="__('Get started')" :heading="__('Create child profile')" icon="user-plus" class="mb-0! flex-1"
            :subheading="__('You will be the primary parent and control all access to this profile.')" />
        <x-scene name="toddler-crawling" decorative eager class="hidden w-40 shrink-0 sm:block" />
    </div>

    <form wire:submit="save" class="space-y-5">
        <section class="c-card space-y-6 p-6">
            <h2 class="font-display text-base font-semibold text-ink">{{ __('About your child') }}</h2>

            <flux:input wire:model="display_name" :label="__('Child\'s name or nickname')" required autofocus
                :description="__('A nickname is fine. Only you and people you invite will see it.')" />

            <div class="grid gap-6 sm:grid-cols-2">
                <flux:input wire:model="date_of_birth" type="date" :label="__('Date of birth')" required max="{{ now()->toDateString() }}"
                    :description="__('Used to choose the screening questionnaire for this age: M-CHAT-R for 16 to 30 months, AQ-Child for 6 to 12 years.')" />

                <flux:select wire:model="sex" :label="__('Sex (optional)')" :placeholder="__('Prefer not to say')">
                    @foreach ($sexes as $sex)
                        <flux:select.option :value="$sex->value">{{ $sex->label() }}</flux:select.option>
                    @endforeach
                </flux:select>
            </div>

            <flux:input wire:model="care_setting" :label="__('Care setting (optional)')" :placeholder="__('e.g. Taska, home care, nursery')" />

            <flux:textarea wire:model="developmental_notes" :label="__('Developmental notes (optional)')" rows="4"
                :description="__('Private to you. Observers cannot see these notes.')" />
        </section>

        <section class="c-card space-y-4 p-6">
            <div class="flex items-center gap-3">
                <x-notice-icon tone="teal" icon="shield-check" size="sm" />
                <h2 class="font-display text-base font-semibold text-ink">{{ __('Consent') }}</h2>
            </div>
            <p class="text-sm leading-relaxed text-ink-soft">
                {{ __('Cognitia stores your child\'s profile, your screening answers and observations from people you invite. This information is used only to provide preliminary screening support to you. You can delete the profile and all related records at any time. Cognitia does not provide a medical diagnosis.') }}
            </p>
            <flux:checkbox wire:model="consent" :label="__('I am the child\'s parent or legal guardian and I consent to Cognitia processing this information.')" />
            <flux:error name="consent" />
        </section>

        <div class="flex justify-end gap-2">
            <flux:button :href="route('dashboard')" variant="ghost" wire:navigate>{{ __('Cancel') }}</flux:button>
            <flux:button type="submit" variant="primary" icon="check" data-test="create-child-button">{{ __('Create profile') }}</flux:button>
        </div>
    </form>
</div>
