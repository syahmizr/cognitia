{{-- with icons "refresh" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "arrow-path". Generated; do not edit by hand. --}}
@props([
    'variant' => 'outline',
])

@php
$classes = Flux::classes('shrink-0')
    ->add(match($variant) {
        'outline', 'solid' => '[:where(&)]:size-6',
        'mini' => '[:where(&)]:size-5',
        'micro' => '[:where(&)]:size-4',
        default => '[:where(&)]:size-6',
    });
@endphp

@switch($variant)
    @case('solid')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M3.5 11 A8.5 8.5 0 0 1 19 7.5"/><path d="M19 2.5 L19 7.5 L14 7.5" class="wm-a"/><path d="M20.5 13 A8.5 8.5 0 0 1 5 16.5"/><path d="M5 21.5 L5 16.5 L10 16.5" class="wm-a"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M3.5 11 A8.5 8.5 0 0 1 19 7.5"/><path d="M19 2.5 L19 7.5 L14 7.5" class="wm-a"/><path d="M20.5 13 A8.5 8.5 0 0 1 5 16.5"/><path d="M5 21.5 L5 16.5 L10 16.5" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M3.5 11 A8.5 8.5 0 0 1 19 7.5"/><path d="M19 2.5 L19 7.5 L14 7.5" class="wm-a"/><path d="M20.5 13 A8.5 8.5 0 0 1 5 16.5"/><path d="M5 21.5 L5 16.5 L10 16.5" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M3.5 11 A8.5 8.5 0 0 1 19 7.5"/><path d="M19 2.5 L19 7.5 L14 7.5" class="wm-a"/><path d="M20.5 13 A8.5 8.5 0 0 1 5 16.5"/><path d="M5 21.5 L5 16.5 L10 16.5" class="wm-a"/></svg>
@endswitch
