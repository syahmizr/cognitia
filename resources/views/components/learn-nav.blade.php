{{--
    The Learning Hub bar. It stays under the site header while you scroll, so every section and
    the search are always one tap away, on phones as well as on larger screens.
--}}
@props(['sections', 'index', 'current' => null, 'progress' => false])

<div x-data="{ searching: false }" @keydown.escape.window="searching = false"
    {{ $attributes->class('sticky top-16 z-30 border-b border-line bg-canvas/90 backdrop-blur-md') }}>
    <div class="mx-auto flex max-w-6xl items-center gap-2 px-4 sm:px-6">
        <nav aria-label="{{ __('Learning Hub sections') }}" class="min-w-0 flex-1">
            <ul class="-mx-1 flex snap-x gap-0.5 overflow-x-auto px-1 py-2 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden"
                x-init="$nextTick(() => $el.querySelector('[aria-current=page]')?.scrollIntoView({ block: 'nearest', inline: 'nearest' }))">
                <li class="snap-start">
                    <a href="{{ route('learn.index') }}" @if ($current === null) aria-current="page" @endif
                        class="flex min-h-11 items-center gap-2 rounded-full px-3 text-sm font-medium whitespace-nowrap text-ink-soft transition-colors hover:bg-surface-muted hover:text-ink aria-[current=page]:bg-primary aria-[current=page]:text-on-primary">
                        <flux:icon.home variant="micro" class="size-4" aria-hidden="true" />{{ __('Learning Hub') }}
                    </a>
                </li>
                @foreach ($sections as $item)
                    <li class="snap-start">
                        <a href="{{ route('learn.show', $item['slug']) }}" @if ($current === $item['slug']) aria-current="page" @endif
                            class="flex min-h-11 items-center gap-2 rounded-full ps-1 pe-3 text-sm font-medium whitespace-nowrap text-ink-soft transition-colors hover:bg-surface-muted hover:text-ink aria-[current=page]:bg-primary aria-[current=page]:text-on-primary">
                            <span class="flex size-7 items-center justify-center rounded-full {{ $item['tint'] }}"><x-illustration :name="$item['art']" class="size-4.5" /></span>
                            {{ $item['short'] }}
                        </a>
                    </li>
                @endforeach
                @foreach ([['library', 'learn.library', 'book-open', __('Library')], ['activities', 'learn.activities', 'puzzle-piece', __('Activities')], ['support-your-child', 'learn.support-your-child', 'heart', __('Support your child')]] as [$key, $route, $icon, $label])
                    <li class="snap-start">
                        <a href="{{ route($route) }}" @if ($current === $key) aria-current="page" @endif
                            class="flex min-h-11 items-center gap-2 rounded-full px-3 text-sm font-medium whitespace-nowrap text-ink-soft transition-colors hover:bg-surface-muted hover:text-ink aria-[current=page]:bg-primary aria-[current=page]:text-on-primary">
                            <flux:icon :name="$icon" variant="micro" class="size-4" aria-hidden="true" />{{ $label }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>
        <button type="button" x-on:click="searching = ! searching; $nextTick(() => searching && $refs.panel.querySelector('input').focus())"
            x-bind:aria-expanded="searching" aria-controls="learn-nav-search"
            class="flex min-h-11 shrink-0 items-center gap-2 rounded-full bg-surface px-3.5 text-sm font-medium text-ink shadow-xs hover:bg-surface-muted">
            <flux:icon.magnifying-glass variant="micro" class="size-4" aria-hidden="true" />
            <span class="max-sm:sr-only">{{ __('Search') }}</span>
        </button>
    </div>

    @if ($progress)
        {{-- How far down the page you are. --}}
        <span class="c-read-progress absolute inset-x-0 -bottom-px h-[3px] rounded-e-full bg-signal" aria-hidden="true"></span>
    @endif

    <div id="learn-nav-search" x-ref="panel" x-show="searching" x-cloak x-transition.opacity.duration.150ms @click.outside="searching = false"
        class="border-t border-line bg-canvas px-4 py-4 shadow-lg sm:px-6">
        <x-learn-search :index="$index" id="learn-nav-search-input" class="mx-auto max-w-2xl" />
    </div>
</div>
