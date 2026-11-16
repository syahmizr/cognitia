<div class="mx-auto w-full max-w-5xl animate-enter">
    <x-page-header :heading="__('Appointments & follow-up')"
        :subheading="__('Keep track of professional appointments for :name and what each screening still needs.', ['name' => $child->display_name])">
        <x-slot:actions>
            <flux:button wire:click="create" variant="primary" icon="plus">{{ __('Add appointment') }}</flux:button>
        </x-slot:actions>
    </x-page-header>

    <flux:error name="appointment" class="mb-4" />

    {{-- Follow-up pathway per recent screening --}}
    @if ($pathways->isNotEmpty())
        <div class="mb-8 grid gap-3 md:grid-cols-3">
            @foreach ($pathways as $pathway)
                @php($status = $pathway['status'])
                <div wire:key="pathway-{{ $pathway['assessment']->id }}" class="rounded-xl border border-zinc-200 bg-white p-4 dark:border-zinc-700 dark:bg-zinc-900">
                    <flux:text class="text-xs">{{ __('Screening :date · :risk', ['date' => $pathway['assessment']->completed_at?->format('j M Y'), 'risk' => $pathway['assessment']->risk_level?->label()]) }}</flux:text>
                    <div class="mt-2"><flux:badge size="sm" :color="$status['tone']">{{ $status['label'] }}</flux:badge></div>
                    <flux:text class="mt-2 text-sm">{{ $status['description'] }}</flux:text>
                    @if ($status['type'] && ! $status['appointment'])
                        <flux:button size="sm" class="mt-3" icon="plus" wire:click="create('{{ $status['type']->value }}', {{ $pathway['assessment']->id }})">{{ __('Book :type', ['type' => mb_strtolower($status['type']->label())]) }}</flux:button>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    @if ($needsUpdate->isNotEmpty())
        <flux:callout variant="warning" icon="exclamation-triangle" class="mb-6">
            <flux:callout.heading>{{ __('Please update these appointments') }}</flux:callout.heading>
            <flux:callout.text>{{ __('Their date has passed but they are still marked as scheduled.') }}</flux:callout.text>
        </flux:callout>
        <div class="mb-8 space-y-3">
            @foreach ($needsUpdate as $appointment)
                @include('livewire.appointments.partials.appointment-card', ['appointment' => $appointment, 'showQuickStatus' => true])
            @endforeach
        </div>
    @endif

    <div class="mb-4 inline-flex rounded-lg bg-zinc-100 p-1 dark:bg-zinc-800" role="tablist">
        @foreach (['upcoming' => __('Upcoming (:n)', ['n' => $upcoming->count()]), 'past' => __('Past (:n)', ['n' => $past->count()])] as $key => $label)
            <button type="button" role="tab" wire:click="$set('tab', '{{ $key }}')" aria-selected="{{ $tab === $key ? 'true' : 'false' }}"
                @class(['rounded-md px-4 py-1.5 text-sm font-medium transition', 'bg-white text-zinc-900 shadow-sm dark:bg-zinc-950 dark:text-white' => $tab === $key, 'text-zinc-600 hover:text-zinc-900 dark:text-zinc-300' => $tab !== $key])>{{ $label }}</button>
        @endforeach
    </div>

    <div class="space-y-3">
        @forelse ($tab === 'past' ? $past : $upcoming as $appointment)
            @include('livewire.appointments.partials.appointment-card', ['appointment' => $appointment, 'showQuickStatus' => false])
        @empty
            <x-empty-state icon="calendar" :heading="$tab === 'past' ? __('No past appointments') : __('No upcoming appointments')"
                :description="__('Record Follow-Up interviews, evaluations and developmental checks to keep everything in one place and get reminders.')">
                <flux:button wire:click="create" size="sm" variant="primary" icon="plus">{{ __('Add appointment') }}</flux:button>
            </x-empty-state>
        @endforelse
    </div>

    <flux:modal name="appointment-form" class="w-full md:w-[34rem]">
        <form wire:submit="save" class="space-y-5">
            <flux:heading size="lg">{{ $editingId ? __('Edit appointment') : __('Add appointment') }}</flux:heading>

            <flux:select wire:model.live="type" :label="__('Type')" :placeholder="__('Choose a type')" required>
                @foreach ($types as $typeOption)
                    <flux:select.option :value="$typeOption->value">{{ $typeOption->label() }}</flux:select.option>
                @endforeach
            </flux:select>

            <div class="grid gap-4 sm:grid-cols-2">
                <flux:input wire:model="scheduled_at" type="datetime-local" :label="__('Date and time')" required />
                <flux:select wire:model="status" :label="__('Status')">
                    @foreach ($statuses as $statusOption)
                        <flux:select.option :value="$statusOption->value">{{ $statusOption->label() }}</flux:select.option>
                    @endforeach
                </flux:select>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <flux:input wire:model="provider" :label="__('With (optional)')" :placeholder="__('e.g. Dr. Aminah, paediatrician')" />
                <flux:input wire:model="location" :label="__('Where (optional)')" :placeholder="__('e.g. Klinik Kesihatan Bentong')" />
            </div>

            @if ($assessments->isNotEmpty())
                <flux:select wire:model="assessment_id" :label="__('Related screening (optional)')">
                    <flux:select.option value="">{{ __('None') }}</flux:select.option>
                    @foreach ($assessments as $assessmentOption)
                        <flux:select.option :value="$assessmentOption->id">{{ $assessmentOption->completed_at?->format('j M Y') }} · {{ $assessmentOption->risk_level?->label() }}</flux:select.option>
                    @endforeach
                </flux:select>
            @endif

            <flux:textarea wire:model="notes" :label="__('Notes and questions to ask (optional)')" rows="2" />
            <flux:textarea wire:model="outcome_notes" :label="__('What happened / next steps (optional)')" rows="2" />
            <flux:error name="assessment_id" />

            @if ($formType)
                <div class="rounded-lg bg-teal-50 p-3 text-sm text-teal-900 dark:bg-teal-950 dark:text-teal-100">
                    <p class="font-semibold">{{ __('How to prepare') }}</p>
                    <ul class="mt-1 list-disc space-y-0.5 ps-5">
                        @foreach ($formType->preparation() as $tip)
                            <li>{{ $tip }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="flex justify-end gap-2">
                <flux:modal.close><flux:button variant="ghost">{{ __('Cancel') }}</flux:button></flux:modal.close>
                <flux:button type="submit" variant="primary" wire:loading.attr="disabled">{{ __('Save') }}</flux:button>
            </div>
        </form>
    </flux:modal>
</div>
