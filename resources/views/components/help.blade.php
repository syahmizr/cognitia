{{-- A plain-language answer that opens on click. Works without JavaScript (native details element). --}}
@props(['title', 'icon' => 'question-mark-circle', 'tone' => 'sky'])

<details {{ $attributes->class('c-help rounded-xl border border-line bg-surface') }}>
    <summary class="flex min-h-14 items-center gap-3 rounded-xl px-4 py-3 text-base font-semibold text-ink transition-colors hover:bg-surface-muted">
        <x-icon-circle :icon="$icon" :tone="$tone" size="sm" />
        <span class="flex-1">{{ $title }}</span>
        <flux:icon.chevron-down variant="mini" class="c-help-chevron size-5 text-ink-muted" aria-hidden="true" />
    </summary>
    <div class="space-y-3 px-4 pt-1 pb-5 text-base leading-relaxed text-ink-soft sm:ps-15">
        {{ $slot }}
    </div>
</details>
