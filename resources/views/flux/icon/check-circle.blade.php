{{-- with icons "check-circle" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "check-circle". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M11.44 1.52L10.08 1.68L9.12 1.91L7.92 2.33L7.12 2.7L6.16 3.28L5.36 3.87L4.64 4.51L3.93 5.28L3.33 6.08L2.79 6.96L2.33 7.92L1.98 8.88L1.71 9.92L1.56 10.88L1.5 12L1.54 12.88L1.68 13.92L1.95 15.04L2.33 16.08L2.79 17.04L3.33 17.92L3.93 18.72L4.64 19.49L5.28 20.07L6.16 20.72L7.12 21.3L8.08 21.74L8.96 22.05L10 22.3L11.04 22.45L12 22.5L12.88 22.46L14 22.31L15.04 22.05L16 21.71L16.88 21.3L17.76 20.77L18.4 20.32L19.04 19.79L19.86 18.96L20.5 18.16L21.21 17.04L21.77 15.84L22.02 15.12L22.24 14.32L22.42 13.28L22.5 12L22.48 11.36L22.32 10.08L22.1 9.12L21.77 8.16L21.44 7.41L21.04 6.66L20.44 5.76L19.79 4.96L18.98 4.16L18.32 3.62L17.12 2.84L15.68 2.17L14.64 1.84L13.44 1.6L12.08 1.5ZM15.74 8.8L16 8.75L16.24 8.79L16.59 9.04L16.71 9.28L16.75 9.52L16.62 9.92L11.37 15.68L11.04 15.94L10.64 15.99L10.29 15.84L7.52 13.08L7.31 12.8L7.26 12.4L7.3 12.24L7.44 12L7.76 11.79L8 11.75L8.24 11.79L8.56 12L10.56 14L10.64 14.06L10.8 14.06L15.4 9.04Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M21.5 12 A9.5 9.5 0 1 1 2.5 12 A9.5 9.5 0 1 1 21.5 12 Z"/><path d="M8 12.5 L10.75 15.25 L16 9.5" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M21.5 12 A9.5 9.5 0 1 1 2.5 12 A9.5 9.5 0 1 1 21.5 12 Z"/><path d="M8 12.5 L10.75 15.25 L16 9.5" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M21.5 12 A9.5 9.5 0 1 1 2.5 12 A9.5 9.5 0 1 1 21.5 12 Z"/><path d="M8 12.5 L10.75 15.25 L16 9.5" class="wm-a"/></svg>
@endswitch
