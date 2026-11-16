<div wire:key="appointment-{{ $appointment->id }}" class="rounded-xl border border-zinc-200 bg-white p-4 dark:border-zinc-700 dark:bg-zinc-900">
    <div class="flex flex-wrap items-start gap-4">
        <div class="flex w-16 shrink-0 flex-col items-center rounded-lg bg-zinc-50 py-2 text-center dark:bg-zinc-800">
            <span class="text-xs font-medium uppercase text-teal-700 dark:text-teal-300">{{ $appointment->scheduled_at->format('M') }}</span>
            <span class="text-xl font-semibold text-zinc-900 dark:text-white">{{ $appointment->scheduled_at->format('j') }}</span>
            <span class="text-[11px] text-zinc-500">{{ $appointment->scheduled_at->format('Y') }}</span>
        </div>

        <div class="min-w-0 flex-1">
            <div class="flex flex-wrap items-center gap-2">
                <flux:icon :name="$appointment->type->icon()" variant="mini" class="text-zinc-400" />
                <span class="font-medium text-zinc-900 dark:text-white">{{ $appointment->type->label() }}</span>
                <flux:badge size="sm" :color="$appointment->status->color()">{{ $appointment->status->label() }}</flux:badge>
                @if ($appointment->status === \App\Enums\AppointmentStatus::Scheduled && ! $appointment->scheduled_at->isPast())
                    <span class="text-xs text-zinc-500">{{ $appointment->scheduled_at->diffForHumans() }}</span>
                @endif
            </div>
            <flux:text class="mt-1 text-sm">
                {{ $appointment->scheduled_at->format('l, g:i a') }}
                @if ($appointment->provider) · {{ $appointment->provider }}@endif
                @if ($appointment->location) · {{ $appointment->location }}@endif
            </flux:text>
            @if ($appointment->assessment)
                <flux:text class="text-xs">{{ __('For the screening of :date', ['date' => $appointment->assessment->completed_at?->format('j M Y')]) }}</flux:text>
            @endif
            @if ($appointment->notes)
                <flux:text class="mt-2 text-sm"><strong>{{ __('Notes:') }}</strong> {{ $appointment->notes }}</flux:text>
            @endif
            @if ($appointment->outcome_notes)
                <flux:text class="mt-1 text-sm"><strong>{{ __('Outcome:') }}</strong> {{ $appointment->outcome_notes }}</flux:text>
            @endif
        </div>

        <div class="flex flex-wrap items-center gap-1">
            @if ($showQuickStatus)
                <flux:button size="sm" variant="primary" wire:click="setStatus({{ $appointment->id }}, 'attended')">{{ __('Attended') }}</flux:button>
                <flux:button size="sm" wire:click="setStatus({{ $appointment->id }}, 'missed')">{{ __('Missed') }}</flux:button>
                <flux:button size="sm" variant="ghost" wire:click="setStatus({{ $appointment->id }}, 'cancelled')">{{ __('Cancelled') }}</flux:button>
            @else
                <flux:tooltip :content="__('How to prepare')">
                    <flux:button size="sm" variant="ghost" icon="light-bulb" wire:click="toggleGuide({{ $appointment->id }})" />
                </flux:tooltip>
                <flux:tooltip :content="__('Edit')">
                    <flux:button size="sm" variant="ghost" icon="pencil" wire:click="edit({{ $appointment->id }})" />
                </flux:tooltip>
                <flux:tooltip :content="__('Delete')">
                    <flux:button size="sm" variant="ghost" icon="trash" wire:click="delete({{ $appointment->id }})" wire:confirm="{{ __('Delete this appointment?') }}" />
                </flux:tooltip>
            @endif
        </div>
    </div>

    @if ($guideFor === $appointment->id)
        <div class="mt-4 rounded-lg bg-teal-50 p-4 text-sm text-teal-900 dark:bg-teal-950 dark:text-teal-100">
            <p class="font-semibold">{{ __('How to prepare for this appointment') }}</p>
            <ul class="mt-2 list-disc space-y-1 ps-5">
                @foreach ($appointment->type->preparation() as $tip)
                    <li>{{ $tip }}</li>
                @endforeach
            </ul>
            <div class="mt-3">
                <flux:button size="sm" :href="route('child.report')" icon="document-arrow-down" wire:navigate>{{ __('Prepare the report') }}</flux:button>
            </div>
        </div>
    @endif
</div>
