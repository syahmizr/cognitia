{{--
    Search across every Learning Hub article in the browser. The text is already on the page,
    so nothing typed here is sent anywhere.
--}}
@props(['index', 'id' => 'learn-search', 'compact' => false])

<div x-data="{
        query: '',
        entries: @js($index),
        get results() {
            const words = this.query.toLowerCase().split(/\s+/).filter((word) => word.length > 1);
            if (! words.length) { return []; }
            return this.entries.filter((entry) => words.every((word) => entry.text.includes(word))).slice(0, 8);
        },
    }" {{ $attributes->class('relative') }}>
    <label for="{{ $id }}" class="sr-only">{{ __('Search the Learning Hub') }}</label>
    <div class="relative">
        <flux:icon.magnifying-glass class="pointer-events-none absolute start-4 top-1/2 size-5 -translate-y-1/2 text-ink-muted" aria-hidden="true" />
        <input id="{{ $id }}" type="search" x-model.debounce.150ms="query" autocomplete="off"
            placeholder="{{ __('Search, for example “pointing”, “M-CHAT”, “AQ-Child” or “OKU”') }}"
            @class([
                'w-full rounded-full border-2 border-transparent bg-surface ps-12 pe-5 text-ink shadow-sm outline-none placeholder:text-ink-muted focus:border-primary',
                'h-12' => $compact,
                'h-14' => ! $compact,
            ])>
    </div>

    <div x-show="query.trim().length > 1" x-cloak class="mt-3 rounded-[1.5rem] border border-line bg-surface p-2 shadow-lg" role="region" aria-label="{{ __('Search results') }}">
        <p class="px-3 py-2 text-sm text-ink-muted" aria-live="polite"
            x-text="results.length ? @js(__('Guides that match')) : @js(__('No guides match. Try a shorter or different word.'))"></p>
        <ul class="grid gap-1">
            <template x-for="entry in results" :key="entry.url">
                <li>
                    <a :href="entry.url" class="block rounded-2xl px-3 py-2.5 hover:bg-surface-muted focus-visible:bg-surface-muted">
                        <span class="block text-xs font-medium text-ink-muted" x-text="entry.section"></span>
                        <span class="block font-medium text-ink" x-text="entry.title"></span>
                        <span class="mt-0.5 block text-sm text-ink-soft" x-text="entry.summary"></span>
                    </a>
                </li>
            </template>
        </ul>
    </div>
</div>
