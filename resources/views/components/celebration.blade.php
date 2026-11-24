{{--
    A small celebration for everyday milestones: a short burst of pastel confetti and a warm message.
    Fired by the Celebrates trait (a browser event, or a flashed message after a redirect). Screen readers
    hear the message; people who ask for reduced motion see the message without the burst.
--}}
@php
    $flashed = session('celebrate');
@endphp

<div x-data="{
        open: false,
        message: '',
        pieces: [],
        timer: null,
        fire(message) {
            this.message = message;
            const calm = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const colours = ['var(--color-child)', 'var(--color-screen)', 'var(--color-obs)', 'var(--color-signal)', 'var(--color-home)'];
            this.pieces = calm ? [] : Array.from({ length: 22 }, (_, i) => ({
                id: Date.now() + i,
                x: Math.round((Math.random() - 0.5) * 520),
                y: Math.round(-140 - Math.random() * 220),
                r: Math.round(Math.random() * 540 - 270),
                c: colours[i % colours.length],
                s: 6 + Math.round(Math.random() * 7),
                d: Math.round(Math.random() * 120),
            }));
            this.open = true;
            clearTimeout(this.timer);
            this.timer = setTimeout(() => { this.open = false; }, 4200);
        },
        init() {
            @if (is_string($flashed))
                this.$nextTick(() => this.fire(@js($flashed)));
            @endif
        },
    }"
    x-on:celebrate.window="fire($event.detail.message ?? $event.detail[0]?.message ?? '')">
    <div class="pointer-events-none fixed inset-x-0 bottom-28 z-[60] flex justify-center px-4 lg:bottom-10" aria-live="polite" role="status">
        <div x-show="open" x-cloak
            x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="translate-y-4 scale-95 opacity-0" x-transition:enter-end="translate-y-0 scale-100 opacity-100"
            x-transition:leave="transition duration-200 ease-in" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
            class="pointer-events-auto relative flex max-w-md items-center gap-4 rounded-[1.75rem] border border-line bg-surface px-5 py-4 shadow-2xl">
            <template x-for="piece in pieces" :key="piece.id">
                <span class="c-confetti absolute top-1/2 left-1/2 rounded-[3px]" aria-hidden="true"
                    :style="`--x: ${piece.x}px; --y: ${piece.y}px; --r: ${piece.r}deg; width: ${piece.s}px; height: ${Math.round(piece.s * 1.6)}px; background: ${piece.c}; animation-delay: ${piece.d}ms`"></span>
            </template>
            <x-illustration name="sparkles" class="c-bob size-12 shrink-0" />
            <p class="text-[0.9375rem] font-medium text-ink" x-text="message"></p>
            <button type="button" x-on:click="open = false" class="ms-1 flex size-9 shrink-0 items-center justify-center rounded-full text-ink-muted hover:bg-surface-muted hover:text-ink" aria-label="{{ __('Close') }}">
                <flux:icon.x-mark variant="mini" class="size-5" aria-hidden="true" />
            </button>
        </div>
    </div>
</div>
