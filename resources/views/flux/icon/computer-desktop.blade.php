{{-- with icons "monitor" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "computer-desktop". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M3.44 2.56L2.88 2.72L2.48 2.92L1.84 3.42L1.52 3.82L1.24 4.32L1.13 4.64L1.02 5.2L1.02 14.8L1.21 15.6L1.46 16.08L1.84 16.58L2.29 16.96L2.64 17.17L3.12 17.37L4 17.5L20 17.5L20.72 17.41L21.44 17.13L22.08 16.65L22.48 16.18L22.68 15.84L22.87 15.36L23 14.56L23 5.44L22.89 4.72L22.64 4.08L22.25 3.52L21.71 3.04L21.2 2.75L20.88 2.63L20 2.5L4.08 2.5ZM4.84 5.52L18.88 5.5L19.2 5.52L19.42 5.6L19.66 5.76L19.84 5.97L19.94 6.16L20 6.48L20 12.4L19.92 12.89L19.71 13.2L19.52 13.35L19.28 13.45L18.96 13.5L5.12 13.5L4.8 13.48L4.56 13.39L4.32 13.23L4.16 13.04L4.08 12.88L4.01 12.56L4 6.48L4.08 6.12L4.26 5.84L4.48 5.65Z" fill-rule="evenodd"/><path d="M11.12 18.54L11.04 18.6L11 18.72L11 19.84L10.96 19.99L8 20L7.6 20.09L7.27 20.32L7.04 20.72L7 20.96L7.02 21.2L7.2 21.6L7.52 21.87L7.92 21.99L16 22L16.32 21.94L16.53 21.84L16.73 21.68L16.9 21.44L17 21.04L16.96 20.72L16.8 20.4L16.48 20.13L16 20L13.04 19.99L13 19.84L13 18.72L12.92 18.56L12.72 18.5L11.28 18.5Z" fill-rule="evenodd" class="wm-a"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4 3.5 H20 A2 2 0 0 1 22 5.5 V14.5 A2 2 0 0 1 20 16.5 H4 A2 2 0 0 1 2 14.5 V5.5 A2 2 0 0 1 4 3.5 Z"/><path d="M12 16.5 V21" class="wm-a"/><path d="M8 21 H16" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4 3.5 H20 A2 2 0 0 1 22 5.5 V14.5 A2 2 0 0 1 20 16.5 H4 A2 2 0 0 1 2 14.5 V5.5 A2 2 0 0 1 4 3.5 Z"/><path d="M12 16.5 V21" class="wm-a"/><path d="M8 21 H16" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4 3.5 H20 A2 2 0 0 1 22 5.5 V14.5 A2 2 0 0 1 20 16.5 H4 A2 2 0 0 1 2 14.5 V5.5 A2 2 0 0 1 4 3.5 Z"/><path d="M12 16.5 V21" class="wm-a"/><path d="M8 21 H16" class="wm-a"/></svg>
@endswitch
