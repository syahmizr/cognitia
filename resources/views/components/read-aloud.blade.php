{{--
    A compact player that reads part of a public page aloud with one voice: Google English on
    English pages and Google Bahasa Indonesia on Malay pages. Only used on public pages.
--}}
@props(['target'])

@php
    $lang = app()->getLocale() === 'ms' ? 'ms' : 'en';
@endphp

<div x-data="readAloud(@js($target), @js($lang))" x-show="supported" x-cloak data-read-skip {{ $attributes->class('rounded-2xl bg-surface-muted p-3 text-sm') }}>
    <div class="flex flex-wrap items-center gap-2">
        <button type="button" x-on:click="toggle()" class="inline-flex min-h-10 items-center gap-1.5 rounded-full bg-primary px-4 font-medium text-on-primary">
            <flux:icon.play variant="micro" class="size-4" x-show="state !== 'playing'" aria-hidden="true" />
            <flux:icon.pause variant="micro" class="size-4" x-show="state === 'playing'" x-cloak aria-hidden="true" />
            <span x-text="state === 'playing' ? @js(__('Pause')) : (state === 'paused' ? @js(__('Resume')) : @js(__('Read aloud')))">{{ __('Read aloud') }}</span>
        </button>
        <button type="button" x-on:click="stop()" x-show="state !== 'idle'" x-cloak class="inline-flex min-h-10 items-center gap-1.5 rounded-full bg-surface px-3.5 font-medium text-ink">
            <flux:icon.stop variant="micro" class="size-4" aria-hidden="true" />{{ __('Stop') }}
        </button>
        <label class="inline-flex items-center gap-1.5 text-ink-soft">
            <span>{{ __('Speed') }}</span>
            <select x-model="rate" x-on:change="restart()" class="min-h-10 rounded-full border border-line bg-surface px-2 text-ink">
                <option value="0.75">0.75×</option>
                <option value="1">1×</option>
                <option value="1.25">1.25×</option>
                <option value="1.5">1.5×</option>
            </select>
        </label>
        <span x-show="state !== 'idle'" x-cloak class="tabular-nums text-ink-muted" x-text="progress + '%'" aria-hidden="true"></span>
    </div>
</div>
