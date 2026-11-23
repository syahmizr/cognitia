<div class="mx-auto flex w-full max-w-5xl items-start gap-8 max-md:flex-col">
    <nav class="w-full md:sticky md:top-20 md:w-56" aria-label="{{ __('Settings') }}">
        <div class="c-card p-2">
            @foreach ([
                ['profile.edit', 'user-circle', __('Profile')],
                ['security.edit', 'lock-closed', __('Security')],
                ['appearance.edit', 'swatch', __('Appearance')],
            ] as [$route, $icon, $label])
                <a href="{{ route($route) }}" wire:navigate @if (request()->routeIs($route)) aria-current="page" @endif
                    @class([
                        'flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition',
                        'bg-accent-soft text-accent-content' => request()->routeIs($route),
                        'text-ink-soft hover:bg-surface-sunken hover:text-ink' => ! request()->routeIs($route),
                    ])>
                    <flux:icon :name="$icon" variant="mini" class="size-4" />{{ $label }}
                </a>
            @endforeach
        </div>
    </nav>

    <section class="c-card w-full flex-1 p-6 sm:p-8">
        <h2 class="font-display text-lg font-semibold text-ink">{{ $heading ?? '' }}</h2>
        <p class="mt-1 text-sm text-ink-muted">{{ $subheading ?? '' }}</p>

        <div class="mt-6 w-full max-w-lg">
            {{ $slot }}
        </div>
    </section>
</div>
