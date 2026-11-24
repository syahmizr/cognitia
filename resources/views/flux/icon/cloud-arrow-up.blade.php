{{-- with icons "cloud-upload" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "cloud-arrow-up". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4.89 14.97 A4.5 4.5 0 0 1 6.2 6.6 A6.2 6.2 0 0 1 18.1 7.1 A4.25 4.25 0 0 1 19.25 15 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M12 21.5 V10 L8.5 13.5" stroke="currentColor" class="wm-s"/><path d="M12 10 L15.5 13.5" stroke="currentColor" class="wm-s"/><path d="M4.89 14.97 A4.5 4.5 0 0 1 6.2 6.6 A6.2 6.2 0 0 1 18.1 7.1 A4.25 4.25 0 0 1 19.25 15"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4.89 14.97 A4.5 4.5 0 0 1 6.2 6.6 A6.2 6.2 0 0 1 18.1 7.1 A4.25 4.25 0 0 1 19.25 15"/><path d="M12 21.5 V10 L8.5 13.5" class="wm-s"/><path d="M12 10 L15.5 13.5" class="wm-s"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4.89 14.97 A4.5 4.5 0 0 1 6.2 6.6 A6.2 6.2 0 0 1 18.1 7.1 A4.25 4.25 0 0 1 19.25 15"/><path d="M12 21.5 V10 L8.5 13.5" class="wm-s"/><path d="M12 10 L15.5 13.5" class="wm-s"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4.89 14.97 A4.5 4.5 0 0 1 6.2 6.6 A6.2 6.2 0 0 1 18.1 7.1 A4.25 4.25 0 0 1 19.25 15"/><path d="M12 21.5 V10 L8.5 13.5" class="wm-s"/><path d="M12 10 L15.5 13.5" class="wm-s"/></svg>
@endswitch
