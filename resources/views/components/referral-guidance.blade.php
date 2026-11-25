@props(['urgent' => false])

<div {{ $attributes->class('c-card p-5 sm:p-6') }}>
    <div class="flex items-center gap-3">
        <span class="flex size-12 shrink-0 items-center justify-center rounded-2xl bg-screen-soft"><x-illustration name="map-pin" class="size-8" /></span>
        <h3 class="font-display text-lg text-ink">{{ $urgent ? __('Where to go for a professional evaluation') : __('If you have concerns') }}</h3>
    </div>
    <ol class="mt-4 space-y-3 text-[0.9375rem] leading-relaxed text-ink-soft">
        @foreach ([
            __('Start with your child\'s usual health clinic, for example the Klinik Kesihatan where your child has check-ups, or your family doctor. Bring the Cognitia report and your child\'s health record book.'),
            __('The doctor can arrange a referral to a specialist, such as a paediatrician, a child psychiatrist or a child development team, who can carry out a diagnostic evaluation.'),
            __('Ask about early intervention support near you while you wait for an evaluation. Support can start before a diagnosis.'),
        ] as $step)
            <li class="flex gap-3">
                <span class="flex size-6 shrink-0 items-center justify-center rounded-full bg-primary font-display text-sm text-on-primary">{{ $loop->iteration }}</span>
                <span>{{ $step }}</span>
            </li>
        @endforeach
    </ol>
    <div class="mt-5 flex flex-wrap gap-2">
        <flux:button :href="route('support.index')" size="sm" icon="map-pin" wire:navigate>{{ __('Find support near you') }}</flux:button>
        <flux:button :href="route('child.report')" size="sm" icon="document-arrow-down" wire:navigate>{{ __('Prepare the report') }}</flux:button>
        <flux:button :href="route('appointments.index')" size="sm" variant="ghost" icon="calendar" wire:navigate>{{ __('Record an appointment') }}</flux:button>
    </div>
</div>
