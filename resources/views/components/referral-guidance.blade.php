@props(['urgent' => false])

<div {{ $attributes->class('rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900') }}>
    <flux:heading>{{ $urgent ? __('Where to go for a professional evaluation') : __('If you have concerns') }}</flux:heading>
    <ol class="mt-3 space-y-3 text-sm text-zinc-700 dark:text-zinc-300">
        <li class="flex gap-3">
            <span class="flex size-6 shrink-0 items-center justify-center rounded-full bg-teal-50 text-xs font-semibold text-teal-700 dark:bg-teal-950 dark:text-teal-300">1</span>
            <span>{{ __('Start with your child\'s usual health clinic, for example the Klinik Kesihatan where your child has check-ups, or your family doctor. Bring the Cognitia report and your child\'s health record book.') }}</span>
        </li>
        <li class="flex gap-3">
            <span class="flex size-6 shrink-0 items-center justify-center rounded-full bg-teal-50 text-xs font-semibold text-teal-700 dark:bg-teal-950 dark:text-teal-300">2</span>
            <span>{{ __('The doctor can arrange a referral to a specialist, such as a paediatrician, a child psychiatrist or a child development team, who can carry out a diagnostic evaluation.') }}</span>
        </li>
        <li class="flex gap-3">
            <span class="flex size-6 shrink-0 items-center justify-center rounded-full bg-teal-50 text-xs font-semibold text-teal-700 dark:bg-teal-950 dark:text-teal-300">3</span>
            <span>{{ __('Ask about early intervention support near you while you wait for an evaluation. Support can start before a diagnosis.') }}</span>
        </li>
    </ol>
    <div class="mt-4 flex flex-wrap gap-2">
        <flux:button :href="route('child.report')" size="sm" icon="document-arrow-down" wire:navigate>{{ __('Prepare the report') }}</flux:button>
        <flux:button :href="route('appointments.index')" size="sm" variant="ghost" icon="calendar" wire:navigate>{{ __('Record an appointment') }}</flux:button>
    </div>
</div>
