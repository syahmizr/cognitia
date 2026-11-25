{{--
    Several short guides shown one at a time, chosen with large picture tiles. A link to any of
    them (for example from search, #communication) opens the right tab.
--}}
@php
    $ids = $articles->pluck('id')->all();
@endphp

<section id="explore" data-spy="explore" class="scroll-mt-36 rounded-[2rem] bg-surface p-6 shadow-xs sm:p-10" aria-labelledby="explore-heading"
    x-data="{
        ids: @js($ids),
        current: @js($ids[0]),
        pick(id, scroll = false) {
            this.current = id;
            if (scroll) { this.$nextTick(() => this.$el.scrollIntoView({ behavior: 'smooth', block: 'start' })); }
        },
        fromHash() {
            const id = window.location.hash.slice(1);
            if (this.ids.includes(id)) { this.pick(id, true); }
        },
        step(by) {
            const index = (this.ids.indexOf(this.current) + by + this.ids.length) % this.ids.length;
            this.current = this.ids[index];
            this.$nextTick(() => this.$refs['tab-' + this.current].focus());
        },
    }"
    x-init="fromHash()" @hashchange.window="fromHash()">
    <h2 id="explore-heading" class="text-2xl text-ink sm:text-3xl">{{ $label }}</h2>

    <div role="tablist" aria-labelledby="explore-heading" class="mt-5 grid grid-cols-2 gap-2 sm:grid-cols-3"
        @keydown.right.prevent="step(1)" @keydown.left.prevent="step(-1)">
        @foreach ($articles as $article)
            <button type="button" role="tab" id="tab-{{ $article['id'] }}" x-ref="tab-{{ $article['id'] }}"
                aria-controls="{{ $article['id'] }}" x-bind:aria-selected="current === '{{ $article['id'] }}'" x-bind:tabindex="current === '{{ $article['id'] }}' ? 0 : -1"
                x-on:click="pick('{{ $article['id'] }}')"
                class="group flex min-h-28 flex-col items-center justify-center gap-2 rounded-[1.5rem] border-2 border-transparent bg-surface-muted p-3 text-center text-[0.9375rem] font-medium leading-tight text-ink-soft transition hover:-translate-y-0.5 hover:text-ink aria-selected:border-primary aria-selected:bg-surface aria-selected:text-ink aria-selected:shadow-md focus-visible:outline-3 focus-visible:outline-offset-2 focus-visible:outline-focus">
                <x-illustration :name="$article['art'] ?? $section['art']" class="size-11 transition group-hover:scale-110 group-aria-selected:scale-110" />
                {{ $article['title'] }}
            </button>
        @endforeach
    </div>

    @foreach ($articles as $article)
        <div role="tabpanel" id="{{ $article['id'] }}" aria-labelledby="tab-{{ $article['id'] }}" tabindex="0"
            x-show="current === '{{ $article['id'] }}'" @unless ($loop->first) x-cloak @endunless
            x-transition:enter="transition duration-200" x-transition:enter-start="opacity-0 translate-y-1"
            class="mt-8 scroll-mt-36 focus-visible:outline-none">
            @include('learn.partials.article', ['article' => $article, 'hideHeading' => false])
        </div>
    @endforeach

    <div class="mt-6 flex items-center justify-between gap-3 border-t border-line pt-5">
        <flux:button size="sm" variant="ghost" icon="arrow-left" x-on:click="step(-1); $el.closest('section').scrollIntoView({ behavior: 'smooth' })">{{ __('Previous') }}</flux:button>
        <span class="text-sm text-ink-muted tabular-nums" x-text="(ids.indexOf(current) + 1) + ' / ' + ids.length"></span>
        <flux:button size="sm" variant="ghost" icon-trailing="arrow-right" x-on:click="step(1); $el.closest('section').scrollIntoView({ behavior: 'smooth' })">{{ __('Next') }}</flux:button>
    </div>
</section>
