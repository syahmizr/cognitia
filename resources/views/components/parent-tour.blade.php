{{--
    A short, skippable welcome tour for parents. It shows once per device (or when the Help centre
    links here with ?tour=1), highlights one part of the page at a time and never blocks the page.
--}}
@php
    $steps = [
        ['target' => '#next-heading', 'art' => 'clipboard-check', 'title' => __('Your next step'), 'text' => __('This card always shows the one thing to do next, based on your child\'s records.')],
        ['target' => '#journey-heading', 'art' => 'map-pin', 'title' => __('The Journey'), 'text' => __('Screenings, notes from other people and appointments appear here, newest first.')],
        ['target' => '[data-tour=nav]', 'art' => 'home', 'title' => __('Moving around'), 'text' => __('Use these four sections: Home, Screening, Observations and My child.')],
        ['target' => '[data-tour=language]', 'art' => 'message-circle-more', 'title' => __('Your language'), 'text' => __('Switch between Bahasa Melayu and English at any time.')],
    ];
@endphp

<div x-data="{
        open: false,
        step: 0,
        steps: @js(collect($steps)->map(fn ($step) => ['target' => $step['target']])->all()),
        target: null,
        init() {
            let seen = false;
            try { seen = localStorage.getItem('cognitia.tourSeen') === '1'; } catch (error) {}
            if (new URLSearchParams(location.search).get('tour') === '1' || ! seen) {
                setTimeout(() => this.start(), 600);
            }
        },
        start() { this.open = true; this.step = 0; this.show(); this.$nextTick(() => this.$refs.card?.focus()); },
        visible(selector) {
            return [...document.querySelectorAll(selector)].find((el) => el.offsetParent !== null || getComputedStyle(el).position === 'fixed') || null;
        },
        show() {
            this.target?.classList.remove('c-tour-focus');
            this.target = this.visible(this.steps[this.step].target);
            if (this.target) {
                this.target.classList.add('c-tour-focus');
                this.target.scrollIntoView({ block: 'center', behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
            }
        },
        go(by) { this.step = Math.min(Math.max(this.step + by, 0), this.steps.length - 1); this.show(); },
        finish() {
            this.open = false;
            this.target?.classList.remove('c-tour-focus');
            try { localStorage.setItem('cognitia.tourSeen', '1'); } catch (error) {}
        },
    }"
    x-on:keydown.escape.window="if (open) finish()">
    <div x-show="open" x-cloak x-transition.opacity.duration.200ms
        class="fixed inset-x-0 bottom-24 z-50 flex justify-center px-4 lg:bottom-8">
        <div x-ref="card" tabindex="-1" role="dialog" aria-labelledby="tour-title" aria-live="polite"
            class="w-full max-w-md rounded-[1.75rem] border border-line bg-surface p-5 shadow-2xl outline-none">
            @foreach ($steps as $index => $step)
                <div x-show="step === {{ $index }}" class="flex gap-4">
                    <span class="flex size-14 shrink-0 items-center justify-center rounded-2xl bg-child-soft"><x-illustration :name="$step['art']" class="c-bob size-9" /></span>
                    <div class="min-w-0">
                        <p class="text-sm text-ink-muted">{{ __('Tip :n of :total', ['n' => $index + 1, 'total' => count($steps)]) }}</p>
                        <h2 @if ($index === 0) id="tour-title" @endif class="font-display text-xl text-ink">{{ $step['title'] }}</h2>
                        <p class="mt-1 text-[0.9375rem] text-ink-soft">{{ $step['text'] }}</p>
                    </div>
                </div>
            @endforeach

            <div class="mt-5 flex items-center justify-between gap-2">
                <button type="button" x-on:click="finish()" class="inline-flex min-h-11 items-center rounded-full px-3 text-sm font-medium text-ink-muted hover:text-ink">{{ __('Skip tour') }}</button>
                <div class="flex items-center gap-2">
                    <span class="flex gap-1.5" aria-hidden="true">
                        @foreach ($steps as $index => $step)
                            <span class="size-2 rounded-full transition-colors" x-bind:class="step === {{ $index }} ? 'bg-primary' : 'bg-surface-sunken'"></span>
                        @endforeach
                    </span>
                    <flux:button x-show="step > 0" x-cloak size="sm" variant="ghost" x-on:click="go(-1)">{{ __('Back') }}</flux:button>
                    <flux:button x-show="step < steps.length - 1" size="sm" variant="primary" x-on:click="go(1)">{{ __('Next') }}</flux:button>
                    <flux:button x-show="step === steps.length - 1" x-cloak size="sm" variant="primary" x-on:click="finish()">{{ __('Done') }}</flux:button>
                </div>
            </div>
        </div>
    </div>
</div>
