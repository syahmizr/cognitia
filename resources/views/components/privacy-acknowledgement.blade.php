<div {{ $attributes->class('rounded-xl border border-line bg-surface-muted p-4 text-sm text-ink-soft') }}>
    <p class="flex items-center gap-2 font-semibold text-ink"><flux:icon.lock-closed variant="micro" class="text-ink" aria-hidden="true" />{{ __('Observer privacy acknowledgement') }}</p>
    <ul class="mt-2 space-y-1.5">
        @foreach ([
            __('I will use my access only to record my own observations of this child.'),
            __('I will keep any information about the child confidential and will not share it outside Cognitia.'),
            __('I understand the parent can view my observations and can end my access at any time.'),
            __('I understand Cognitia provides preliminary screening support only and does not diagnose.'),
        ] as $point)
            <li class="flex gap-2"><flux:icon.check variant="micro" class="mt-0.5 shrink-0 text-accent-content" /><span>{{ $point }}</span></li>
        @endforeach
    </ul>
</div>
