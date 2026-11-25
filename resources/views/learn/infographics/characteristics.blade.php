{{-- WHO's two groups of autism characteristics, as a picture. Wording from the WHO fact sheet. --}}
<div x-data="reveal" class="c-reveal grid gap-3 md:grid-cols-2">
    <section class="relative overflow-hidden rounded-[1.75rem] bg-screen-soft p-6">
        <svg class="pointer-events-none absolute -end-6 -top-6 size-32 text-surface opacity-60" viewBox="0 0 100 100" aria-hidden="true"><circle cx="50" cy="50" r="50" fill="currentColor" /></svg>
        <div class="relative flex items-center gap-3">
            <x-illustration name="message-circle-more" class="size-12" />
            <x-illustration name="users" class="size-10 -ms-4 translate-y-2" />
        </div>
        <h3 class="relative mt-4 font-display text-xl text-ink">{{ __('Social interaction and communication') }}</h3>
        <p class="relative mt-1 text-ink">{{ __('Some degree of difficulty with social interaction and communication.') }}</p>
    </section>
    <section class="relative overflow-hidden rounded-[1.75rem] bg-obs-soft p-6">
        <svg class="pointer-events-none absolute -end-6 -top-6 size-32 text-surface opacity-60" viewBox="0 0 100 100" aria-hidden="true"><circle cx="50" cy="50" r="50" fill="currentColor" /></svg>
        <div class="relative flex items-center gap-3">
            <x-illustration name="blocks" class="size-12" />
            <x-illustration name="sparkles" class="size-9 -ms-4 translate-y-2" />
        </div>
        <h3 class="relative mt-4 font-display text-xl text-ink">{{ __('Patterns of activity and behaviour') }}</h3>
        <ul class="c-stagger relative mt-3 flex flex-wrap gap-2">
            @foreach ([
                ['arrows-right-left', __('Change from one activity to another')],
                ['magnifying-glass', __('A focus on details')],
                ['speaker-wave', __('Unusual reactions to sensations')],
            ] as [$icon, $label])
                <li class="inline-flex items-center gap-2 rounded-full bg-surface px-3 py-1.5 text-[0.9375rem] font-medium text-ink"><flux:icon :name="$icon" variant="micro" class="size-4 text-obs-ink" aria-hidden="true" />{{ $label }}</li>
            @endforeach
        </ul>
    </section>
</div>
<p class="text-[0.9375rem]">{{ __('Atypical patterns of activities and behaviours, such as difficulty with change from one activity to another, a focus on details, and unusual reactions to sensations.') }}</p>
