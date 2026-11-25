@php
    $toneToStatus = fn (string $tone): ?string => match ($tone) {
        'green' => 'low',
        'amber' => 'med',
        'red' => 'high',
        default => null,
    };

    // A small month calendar: the month of the next appointment, or this month.
    $everything = $upcoming->concat($needsUpdate)->concat($past);
    $monthStart = ($upcoming->first()?->scheduled_at ?? now())->copy()->startOfMonth();
    $byDay = $everything->filter(fn ($appointment) => $appointment->scheduled_at->isSameMonth($monthStart))
        ->groupBy(fn ($appointment) => $appointment->scheduled_at->day);
    $leadingBlanks = $monthStart->dayOfWeekIso - 1;
    $daysInMonth = $monthStart->daysInMonth;
@endphp

<div class="mx-auto w-full max-w-5xl space-y-10">
    {{-- Header --}}
    <section x-data="tilt(3)" aria-labelledby="appointments-heading" class="c-tilt relative overflow-hidden rounded-[2rem] bg-child-soft px-5 py-7 sm:px-10 sm:py-10">
        <x-illustration name="calendar-clock" class="c-bob pointer-events-none absolute -end-3 -bottom-4 hidden size-32 rotate-6 sm:block" aria-hidden="true" />
        <div class="relative max-w-2xl">
            <h1 id="appointments-heading" class="text-3xl text-ink sm:text-4xl">{{ __('Appointments') }}</h1>
            <p class="mt-3 text-ink-soft">{{ __('Keep track of professional appointments for :name and what each screening still needs.', ['name' => $child->display_name]) }}</p>
            <div class="mt-5 flex flex-wrap items-center gap-3">
                <flux:button wire:click="create" variant="primary" icon="plus">{{ __('Add appointment') }}</flux:button>
            </div>
        </div>
    </section>

    {{-- Cognitia only records; it never books --}}
    <div class="flex items-start gap-4 rounded-[1.5rem] border border-line bg-surface p-4 sm:p-5" role="note">
        <x-icon-circle icon="information-circle" tone="screening" />
        <div class="min-w-0 text-[0.9375rem] text-ink-soft">
            <p class="font-medium text-ink">{{ __('You add these yourself') }}</p>
            <p class="mt-1">{{ __('Cognitia does not book clinic, hospital or government appointments. Contact the clinic to book, then record the date here so you get reminders and a place for the results.') }}</p>
        </div>
    </div>

    <flux:error name="appointment" />

    {{-- What each recent screening still needs --}}
    @if ($pathways->isNotEmpty())
        <section aria-labelledby="pathway-heading">
            <h2 id="pathway-heading" class="text-xl text-ink">{{ __('What each screening needs') }}</h2>
            <ul class="mt-4 grid gap-4 md:grid-cols-3">
                @foreach ($pathways as $pathway)
                    @php($status = $pathway['status'])
                    <li wire:key="pathway-{{ $pathway['assessment']->id }}" class="c-card flex flex-col p-5">
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-sm text-ink-muted">
                            <span>{{ __('Screening of :date', ['date' => $pathway['assessment']->completed_at?->translatedFormat('j M Y')]) }}</span>
                            @if ($pathway['assessment']->risk_level)
                                <x-status :risk="$pathway['assessment']->risk_level" />
                            @endif
                        </div>
                        <p class="mt-3 font-medium text-ink">
                            <x-status :tone="$toneToStatus($status['tone'])" :label="$status['label']" />
                        </p>
                        <p class="mt-1 text-[0.9375rem] text-ink-soft">{{ str_replace(' · ', ', ', $status['description']) }}</p>
                        @if ($status['type'] && ! $status['appointment'])
                            <div class="mt-auto pt-4">
                                <flux:button size="sm" icon="plus" wire:click="create('{{ $status['type']->value }}', {{ $pathway['assessment']->id }})">{{ __('Record :type', ['type' => mb_strtolower($status['type']->label())]) }}</flux:button>
                            </div>
                        @endif
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    {{-- Past dates still marked as scheduled --}}
    @if ($needsUpdate->isNotEmpty())
        <section aria-labelledby="update-heading" class="rounded-[1.5rem] bg-watch-soft p-4 sm:p-6">
            <h2 id="update-heading" class="flex items-center gap-2 text-xl text-ink"><flux:icon.exclamation-triangle variant="mini" class="size-5 text-watch-ink" aria-hidden="true" />{{ __('Please update these appointments') }}</h2>
            <p class="mt-1 text-ink-soft">{{ __('Their date has passed but they are still marked as scheduled.') }}</p>
            <ul class="mt-4 space-y-3">
                @foreach ($needsUpdate as $appointment)
                    @include('livewire.appointments.partials.appointment-card', ['appointment' => $appointment, 'showQuickStatus' => true])
                @endforeach
            </ul>
        </section>
    @endif

    <div class="grid gap-8 lg:grid-cols-[18rem_minmax(0,1fr)] lg:items-start">
        <div class="space-y-6 lg:sticky lg:top-24">
        {{-- Month calendar --}}
        <section aria-labelledby="calendar-heading" class="c-card p-5">
            <h2 id="calendar-heading" class="font-display text-lg text-ink">{{ $monthStart->translatedFormat('F Y') }}</h2>
            <div class="mt-3 grid grid-cols-7 gap-1 text-center text-xs text-ink-muted" aria-hidden="true">
                @foreach (['M', 'T', 'W', 'T', 'F', 'S', 'S'] as $weekday)
                    <span class="py-1 font-medium">{{ $weekday }}</span>
                @endforeach
                @for ($blank = 0; $blank < $leadingBlanks; $blank++)
                    <span></span>
                @endfor
                @for ($day = 1; $day <= $daysInMonth; $day++)
                    @php($isToday = $monthStart->copy()->day($day)->isToday())
                    <span @class([
                        'relative flex aspect-square items-center justify-center rounded-full text-sm tabular-nums',
                        'bg-child font-semibold text-ink' => $byDay->has($day),
                        'text-ink-soft' => ! $byDay->has($day),
                        'ring-2 ring-primary' => $isToday,
                    ])>{{ $day }}</span>
                @endfor
            </div>
            <ul class="mt-4 space-y-2 border-t border-line pt-3 text-sm">
                @forelse ($byDay->flatten() as $appointment)
                    <li class="flex gap-2"><span class="font-medium text-ink tabular-nums">{{ $appointment->scheduled_at->translatedFormat('j M') }}</span><span class="text-ink-soft">{{ $appointment->type->label() }}</span></li>
                @empty
                    <li class="text-ink-muted">{{ __('Nothing recorded this month.') }}</li>
                @endforelse
            </ul>
            <p class="mt-3 flex items-center gap-2 text-xs text-ink-muted"><span class="size-3 rounded-full bg-child" aria-hidden="true"></span>{{ __('Has an appointment') }}</p>
        </section>

        {{-- A practical checklist for any visit. Ticks stay on this screen only and are not saved. --}}
        <section aria-labelledby="ready-heading" x-data="{ done: [] }" class="rounded-[1.5rem] bg-screen-soft p-5">
            <div class="flex items-center gap-3">
                <x-illustration name="clipboard-check" class="size-10 shrink-0" />
                <h2 id="ready-heading" class="font-display text-lg text-ink">{{ __('Getting ready for a visit') }}</h2>
            </div>
            <ul class="mt-4 space-y-1">
                @foreach ([
                    'report' => __('Download the report to share with the professional'),
                    'book' => __('Bring your child\'s health record book'),
                    'noticed' => __('Write down what you have noticed, with examples'),
                    'questions' => __('Write down the questions you want to ask'),
                    'after' => __('Afterwards, record what happened here'),
                ] as $key => $label)
                    <li>
                        <label class="flex min-h-11 cursor-pointer items-start gap-3 rounded-xl px-2 py-2 transition-colors hover:bg-surface/70">
                            <input type="checkbox" value="{{ $key }}" x-model="done" class="mt-0.5 size-5 shrink-0 rounded-md border-line-strong accent-[var(--color-signal)]">
                            <span class="text-[0.9375rem] text-ink-soft transition-colors" :class="done.includes('{{ $key }}') && 'text-ink-muted line-through'">{{ $label }}</span>
                        </label>
                    </li>
                @endforeach
            </ul>
            <p class="mt-3 flex items-center justify-between gap-3 text-xs text-ink-muted">
                <span>{{ __('Just a reminder for you. Ticks are not saved.') }}</span>
                <a href="{{ route('child.report') }}" wire:navigate class="shrink-0 font-medium text-screen-ink underline underline-offset-4 hover:decoration-transparent">{{ __('Open the report') }}</a>
            </p>
        </section>
        </div>

        {{-- Agenda --}}
        <section aria-labelledby="agenda-heading" class="min-w-0">
            <h2 id="agenda-heading" class="sr-only">{{ __('Appointment list') }}</h2>
            <div class="flex flex-wrap gap-2" role="tablist" aria-label="{{ __('Appointments') }}">
                @foreach (['upcoming' => __('Upcoming (:n)', ['n' => $upcoming->count()]), 'past' => __('Past (:n)', ['n' => $past->count()])] as $key => $label)
                    <button type="button" role="tab" wire:click="$set('tab', '{{ $key }}')" aria-selected="{{ $tab === $key ? 'true' : 'false' }}"
                        @class([
                            'inline-flex min-h-11 items-center rounded-full border px-5 text-[0.9375rem] font-medium transition-colors',
                            'border-transparent bg-primary text-on-primary' => $tab === $key,
                            'border-line bg-surface text-ink-soft hover:border-line-strong' => $tab !== $key,
                        ])>{{ $label }}</button>
                @endforeach
            </div>

            <ul class="mt-4 space-y-3" wire:loading.class="opacity-60">
                @forelse ($tab === 'past' ? $past : $upcoming as $appointment)
                    @include('livewire.appointments.partials.appointment-card', ['appointment' => $appointment, 'showQuickStatus' => false])
                @empty
                    <li>
                        <x-empty-state scene="talking-with-doctor" illustration="calendar" :heading="$tab === 'past' ? __('No past appointments') : __('No upcoming appointments')"
                            :description="__('Record Follow-Up interviews, evaluations and developmental checks to keep everything in one place and get reminders.')">
                            <flux:button wire:click="create" size="sm" icon="plus">{{ __('Add appointment') }}</flux:button>
                        </x-empty-state>
                    </li>
                @endforelse
            </ul>
        </section>
    </div>

    <flux:modal name="appointment-form" class="w-full md:w-[36rem]">
        <form wire:submit="save" class="space-y-5">
            <div class="flex items-start gap-4">
                <span class="flex size-14 shrink-0 items-center justify-center rounded-2xl bg-child-soft"><x-illustration name="calendar" class="size-9" /></span>
                <div>
                    <flux:heading size="lg">{{ $editingId ? __('Edit appointment') : __('Add appointment') }}</flux:heading>
                    <flux:text class="mt-1">{{ __('Record an appointment you have already booked with the clinic.') }}</flux:text>
                </div>
            </div>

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
                        <flux:select.option :value="$assessmentOption->id">{{ $assessmentOption->completed_at?->translatedFormat('j M Y') }}, {{ $assessmentOption->risk_level?->label() }}</flux:select.option>
                    @endforeach
                </flux:select>
            @endif

            <flux:textarea wire:model="notes" :label="__('Notes and questions to ask (optional)')" rows="2" />
            <flux:textarea wire:model="outcome_notes" :label="__('What happened / next steps (optional)')" rows="2" />
            <flux:error name="assessment_id" />

            @if ($formType)
                <div class="rounded-2xl bg-child-soft p-4 text-[0.9375rem] text-ink-soft">
                    <p class="font-medium text-ink">{{ __('How to prepare') }}</p>
                    <ul class="mt-2 space-y-1.5">
                        @foreach ($formType->preparation() as $tip)
                            <li class="flex gap-2"><flux:icon.check variant="mini" class="mt-0.5 size-5 shrink-0 text-child-ink" aria-hidden="true" />{{ $tip }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="flex flex-wrap justify-end gap-2 border-t border-line pt-5">
                <flux:modal.close><flux:button variant="ghost">{{ __('Cancel') }}</flux:button></flux:modal.close>
                <flux:button type="submit" variant="primary" wire:loading.attr="disabled">{{ __('Save') }}</flux:button>
            </div>
        </form>
    </flux:modal>
</div>
