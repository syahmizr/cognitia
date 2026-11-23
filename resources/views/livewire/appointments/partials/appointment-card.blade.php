<div wire:key="appointment-{{ $appointment->id }}" class="c-card p-4 sm:p-5">
    <div class="flex flex-wrap items-start gap-4">
        <div class="flex w-16 shrink-0 flex-col items-center overflow-hidden rounded-xl border border-line text-center">
            <span class="w-full bg-accent py-0.5 text-[11px] font-semibold uppercase tracking-wide text-accent-foreground">{{ $appointment->scheduled_at->format('M') }}</span>
            <span class="pt-1 font-display text-2xl font-semibold leading-tight text-ink">{{ $appointment->scheduled_at->format('j') }}</span>
            <span class="pb-1 text-[11px] text-ink-muted">{{ $appointment->scheduled_at->format('Y') }}</span>
        </div>

        <div class="min-w-0 flex-1">
            <div class="flex flex-wrap items-center gap-2">
                <flux:icon :name="$appointment->type->icon()" variant="mini" class="text-accent-content" />
                <span class="font-medium text-ink">{{ $appointment->type->label() }}</span>
                <flux:badge size="sm" :color="$appointment->status->color()">{{ $appointment->status->label() }}</flux:badge>
                @if ($appointment->status === \App\Enums\AppointmentStatus::Scheduled && ! $appointment->scheduled_at->isPast())
                    <span class="text-xs text-ink-muted">{{ $appointment->scheduled_at->diffForHumans() }}</span>
                @endif
            </div>
            <p class="mt-1 text-sm text-ink-soft">
                {{ $appointment->scheduled_at->format('l, g:i a') }}
                @if ($appointment->provider) · {{ $appointment->provider }}@endif
                @if ($appointment->location) · {{ $appointment->location }}@endif
            </p>
            @if ($appointment->assessment)
                <p class="mt-0.5 text-xs text-ink-muted">{{ __('For the screening of :date', ['date' => $appointment->assessment->completed_at?->format('j M Y')]) }}</p>
            @endif
            @if ($appointment->notes)
                <p class="mt-2 text-sm text-ink-soft"><span class="font-medium text-ink">{{ __('Notes:') }}</span> {{ $appointment->notes }}</p>
            @endif
            @if ($appointment->outcome_notes)
                <p class="mt-1 text-sm text-ink-soft"><span class="font-medium text-ink">{{ __('Outcome:') }}</span> {{ $appointment->outcome_notes }}</p>
            @endif
        </div>

        <div class="flex flex-wrap items-center gap-1">
            @if ($showQuickStatus)
                <flux:button size="sm" variant="primary" icon="check" wire:click="setStatus({{ $appointment->id }}, 'attended')">{{ __('Attended') }}</flux:button>
                <flux:button size="sm" wire:click="setStatus({{ $appointment->id }}, 'missed')">{{ __('Missed') }}</flux:button>
                <flux:button size="sm" variant="ghost" wire:click="setStatus({{ $appointment->id }}, 'cancelled')">{{ __('Cancelled') }}</flux:button>
            @else
                <flux:tooltip :content="__('How to prepare')">
                    <flux:button size="sm" variant="ghost" icon="light-bulb" wire:click="toggleGuide({{ $appointment->id }})" :aria-label="__('How to prepare')" />
                </flux:tooltip>
                <flux:tooltip :content="__('Edit')">
                    <flux:button size="sm" variant="ghost" icon="pencil" wire:click="edit({{ $appointment->id }})" :aria-label="__('Edit')" />
                </flux:tooltip>
                <flux:modal.trigger :name="'delete-appointment-'.$appointment->id">
                    <flux:tooltip :content="__('Delete')">
                        <flux:button size="sm" variant="ghost" icon="trash" :aria-label="__('Delete')" />
                    </flux:tooltip>
                </flux:modal.trigger>
                <flux:modal :name="'delete-appointment-'.$appointment->id" class="md:w-96">
                    <div class="space-y-6">
                        <div>
                            <flux:heading size="lg">{{ __('Delete this appointment?') }}</flux:heading>
                            <flux:text class="mt-2">{{ __(':type on :date will be removed from the record.', ['type' => $appointment->type->label(), 'date' => $appointment->scheduled_at->format('j M Y')]) }}</flux:text>
                        </div>
                        <div class="flex justify-end gap-2">
                            <flux:modal.close><flux:button variant="ghost">{{ __('Keep it') }}</flux:button></flux:modal.close>
                            <flux:button variant="danger" wire:click="delete({{ $appointment->id }})">{{ __('Delete') }}</flux:button>
                        </div>
                    </div>
                </flux:modal>
            @endif
        </div>
    </div>

    @if ($guideFor === $appointment->id)
        <div class="mt-4 animate-fade-in rounded-xl border border-line bg-accent-soft p-4 text-sm text-ink-soft">
            <p class="flex items-center gap-2 font-semibold text-ink"><flux:icon.light-bulb variant="mini" class="text-accent-content" />{{ __('How to prepare for this appointment') }}</p>
            <ul class="mt-2 space-y-1.5">
                @foreach ($appointment->type->preparation() as $tip)
                    <li class="flex gap-2"><flux:icon.check variant="micro" class="mt-0.5 shrink-0 text-accent-content" />{{ $tip }}</li>
                @endforeach
            </ul>
            <div class="mt-3">
                <flux:button size="sm" :href="route('child.report')" icon="document-arrow-down" wire:navigate>{{ __('Prepare the report') }}</flux:button>
            </div>
        </div>
    @endif
</div>
