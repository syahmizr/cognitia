<section class="w-full">
    @include('partials.settings-heading')

    <flux:heading level="2" class="sr-only">{{ __('Appearance settings') }}</flux:heading>

    <x-settings.layout :heading="__('Appearance')" :subheading=" __('Update the appearance settings for your account')">
        <div x-data class="grid gap-3 sm:grid-cols-3" role="radiogroup" aria-label="{{ __('Theme') }}">
            @foreach ([
                'light' => ['sun', __('Light'), 'bg-[#f5f4ee]', 'bg-white text-[#172020]', 'bg-[#285f55]'],
                'dark' => ['moon', __('Dark'), 'bg-[#101817]', 'bg-[#18211f] text-white', 'bg-[#86c5af]'],
                'system' => ['computer-desktop', __('System'), 'bg-linear-to-r from-[#f5f4ee] from-50% to-[#101817] to-50%', 'bg-linear-to-r from-white from-50% to-[#18211f] to-50% text-[#8a928d]', 'bg-linear-to-r from-[#285f55] from-50% to-[#86c5af] to-50%'],
            ] as $mode => [$icon, $label, $canvas, $surface, $accent])
                <button type="button" role="radio" x-on:click="$flux.appearance = '{{ $mode }}'" :aria-checked="$flux.appearance === '{{ $mode }}'"
                    :class="$flux.appearance === '{{ $mode }}' ? 'border-accent ring-2 ring-accent/30' : 'border-line hover:border-line-strong'"
                    class="group overflow-hidden rounded-xl border bg-surface text-left transition">
                    <div class="{{ $canvas }} p-3" aria-hidden="true">
                        <div class="{{ $surface }} space-y-1.5 rounded-lg p-2 shadow-sm">
                            <div class="h-1.5 w-2/3 rounded-full bg-current opacity-20"></div>
                            <div class="h-1.5 w-1/2 rounded-full bg-current opacity-10"></div>
                            <div class="{{ $accent }} mt-2 h-3 w-10 rounded"></div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 px-3 py-2.5 text-sm font-medium text-ink">
                        <flux:icon :name="$icon" variant="mini" class="text-ink-muted" />{{ $label }}
                        <flux:icon.check-circle variant="mini" class="ms-auto text-accent-content" x-show="$flux.appearance === '{{ $mode }}'" x-cloak />
                    </div>
                </button>
            @endforeach
        </div>
        <p class="mt-4 text-xs text-ink-muted">{{ __('System follows your device setting. Your choice is remembered on this device.') }}</p>
    </x-settings.layout>
</section>
