{{-- with icons "inbox" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "inbox". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M5.12 4.08L4.8 4.29L4.57 4.64L1.52 12.32L1.5 17.44L1.54 17.92L1.7 18.56L1.84 18.88L2.03 19.2L2.44 19.68L3.04 20.12L3.52 20.33L3.92 20.44L4.48 20.5L19.68 20.49L20.24 20.4L20.72 20.24L21.2 19.97L21.68 19.55L22.16 18.88L22.36 18.4L22.46 17.92L22.5 17.44L22.48 12.32L19.44 4.66L19.2 4.29L18.88 4.08L18.48 4L5.52 4ZM6.32 6L17.76 6L17.85 6.08L19.99 11.44L19.84 11.5L16.48 11.5L16.08 11.59L15.84 11.75L15.69 11.92L14.4 13.99L9.6 13.99L8.31 11.92L8.16 11.75L7.92 11.59L7.52 11.5L4.16 11.5L4.01 11.44L6.15 6.08Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M2.5 12.5 L5.5 5 H18.5 L21.5 12.5 V17.5 A2 2 0 0 1 19.5 19.5 H4.5 A2 2 0 0 1 2.5 17.5 Z"/><path d="M2.5 12.5 H7.5 L9 15 H15 L16.5 12.5 H21.5" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M2.5 12.5 L5.5 5 H18.5 L21.5 12.5 V17.5 A2 2 0 0 1 19.5 19.5 H4.5 A2 2 0 0 1 2.5 17.5 Z"/><path d="M2.5 12.5 H7.5 L9 15 H15 L16.5 12.5 H21.5" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M2.5 12.5 L5.5 5 H18.5 L21.5 12.5 V17.5 A2 2 0 0 1 19.5 19.5 H4.5 A2 2 0 0 1 2.5 17.5 Z"/><path d="M2.5 12.5 H7.5 L9 15 H15 L16.5 12.5 H21.5" class="wm-a"/></svg>
@endswitch
