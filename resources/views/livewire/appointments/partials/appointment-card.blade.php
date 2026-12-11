@php
    $statusTone = match ($appointment->status) {
        \App\Enums\AppointmentStatus::Attended => 'low',
        \App\Enums\AppointmentStatus::Missed => 'med',
        default => null,
    };
    $isOverdue = $appointment->status === \App\Enums\AppointmentStatus::Scheduled && $appointment->scheduled_at->isPast();
@endphp

<li wire:key="appointment-{{ $appointment->id }}" @class(['c-card p-4 sm:p-5', 'border-watch' => $isOverdue])>
    <div class="flex flex-wrap items-start gap-4">
        <div @class([
            'flex w-16 shrink-0 flex-col items-center rounded-2xl py-2 text-center',
            'bg-child-soft text-child-ink' => ! $isOverdue,
            'bg-watch-soft text-watch-ink' => $isOverdue,
        ])>
            <span class="text-xs font-semibold">{{ $appointment->scheduled_at->translatedFormat('M') }}</span>
            <span class="font-display text-2xl leading-tight text-ink tabular-nums">{{ $appointment->scheduled_at->format('j') }}</span>
            <span class="text-xs tabular-nums">{{ $appointment->scheduled_at->translatedFormat('D') }}</span>
        </div>

        <div class="min-w-0 flex-1">
            <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                <h3 class="font-medium text-ink">{{ $appointment->type->label() }}</h3>
                <x-status :tone="$statusTone" :label="$appointment->status->label()" class="text-sm" />
                @if ($appointment->status === \App\Enums\AppointmentStatus::Scheduled && ! $appointment->scheduled_at->isPast())
                    <x-meta soft>{{ $appointment->scheduled_at->diffForHumans() }}</x-meta>
                @endif
            </div>
            <p class="mt-1 flex flex-wrap items-center gap-x-4 gap-y-1 text-[0.9375rem] text-ink-soft">
                <span class="inline-flex items-center gap-1.5"><flux:icon.clock variant="micro" class="size-4 text-ink-muted" aria-hidden="true" />{{ $appointment->scheduled_at->translatedFormat('g:i a, j M Y') }}</span>
                @if ($appointment->provider)
                    <span class="inline-flex items-center gap-1.5"><flux:icon.user variant="micro" class="size-4 text-ink-muted" aria-hidden="true" />{{ $appointment->provider }}</span>
                @endif
                @if ($appointment->location)
                    <span class="inline-flex items-center gap-1.5"><flux:icon.map-pin variant="micro" class="size-4 text-ink-muted" aria-hidden="true" />{{ $appointment->location }}</span>
                @endif
            </p>
            @if ($appointment->assessment)
                <p class="mt-1 text-sm text-ink-muted">{{ __('For the screening of :date', ['date' => $appointment->assessment->completed_at?->translatedFormat('j M Y')]) }}</p>
            @endif
            @if ($appointment->notes)
                <p class="mt-2 text-[0.9375rem] text-ink-soft"><span class="font-medium text-ink">{{ __('Notes:') }}</span> {{ $appointment->notes }}</p>
            @endif
            @if ($appointment->outcome_notes)
                <p class="mt-1 text-[0.9375rem] text-ink-soft"><span class="font-medium text-ink">{{ __('Outcome:') }}</span> {{ $appointment->outcome_notes }}</p>
            @endif
        </div>

        <div class="flex w-full flex-wrap items-center gap-2 sm:w-auto">
            @if ($showQuickStatus)
                <span class="w-full text-sm text-ink-muted sm:sr-only">{{ __('What happened?') }}</span>
                <flux:button size="sm" variant="primary" icon="check" wire:click="setStatus({{ $appointment->id }}, 'attended')">{{ __('Attended') }}</flux:button>
                <flux:button size="sm" wire:click="setStatus({{ $appointment->id }}, 'missed')">{{ __('Missed') }}</flux:button>
                <flux:button size="sm" variant="ghost" wire:click="setStatus({{ $appointment->id }}, 'cancelled')">{{ __('Cancelled') }}</flux:button>
            @else
                <flux:button size="sm" variant="ghost" icon="light-bulb" wire:click="toggleGuide({{ $appointment->id }})" aria-expanded="{{ $guideFor === $appointment->id ? 'true' : 'false' }}">{{ __('Prepare') }}</flux:button>
                @if ($appointment->scheduled_at->isFuture())
                    <flux:dropdown position="bottom" align="end">
                        <flux:button size="sm" variant="ghost" icon="calendar-days">{{ __('Add to calendar') }}</flux:button>
                        <flux:menu>
                            <flux:menu.item icon="arrow-down-tray" :href="route('appointments.calendar', $appointment)">{{ __('Download calendar file (.ics)') }}</flux:menu.item>
                            <flux:menu.item icon="arrow-top-right-on-square" :href="app(\App\Services\Appointments\CalendarExport::class)->googleUrl($appointment)" target="_blank" rel="noopener noreferrer">{{ __('Open in Google Calendar') }}</flux:menu.item>
                            <flux:menu.separator />
                            <p class="max-w-64 px-2 py-1 text-xs text-ink-muted">{{ __('The event is titled "Appointment" and holds no details about your child.') }}</p>
                        </flux:menu>
                    </flux:dropdown>
                @endif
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
                            <flux:text class="mt-2">{{ __(':type on :date will be removed from the record.', ['type' => $appointment->type->label(), 'date' => $appointment->scheduled_at->translatedFormat('j M Y')]) }}</flux:text>
                        </div>
                        <div class="flex flex-wrap justify-end gap-2">
                            <flux:modal.close><flux:button variant="ghost">{{ __('Keep it') }}</flux:button></flux:modal.close>
                            <flux:button variant="danger" wire:click="delete({{ $appointment->id }})">{{ __('Delete') }}</flux:button>
                        </div>
                    </div>
                </flux:modal>
            @endif
        </div>
    </div>

    @if ($guideFor === $appointment->id)
        <div class="mt-4 rounded-2xl bg-child-soft p-4 text-[0.9375rem] text-ink-soft sm:p-5">
            <p class="flex items-center gap-2 font-medium text-ink"><x-illustration name="lightbulb" class="size-7" />{{ __('How to prepare for this appointment') }}</p>
            <ul class="mt-3 space-y-2">
                @foreach ($appointment->type->preparation() as $tip)
                    <li class="flex gap-2"><flux:icon.check variant="mini" class="mt-0.5 size-5 shrink-0 text-child-ink" aria-hidden="true" />{{ $tip }}</li>
                @endforeach
            </ul>
            <div class="mt-4">
                <flux:button size="sm" :href="route('child.prepare', ['appointment' => $appointment->id])" icon="clipboard-document-list" wire:navigate>{{ __('Prepare for your appointment') }}</flux:button>
                <flux:button size="sm" variant="ghost" :href="route('child.report')" icon="document-arrow-down" wire:navigate>{{ __('Full report') }}</flux:button>
            </div>
        </div>
    @endif
</li>
