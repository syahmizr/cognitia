{{-- with icons "trending-down" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "arrow-trending-down". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M2.32 5.52L1.92 5.69L1.75 5.84L1.59 6.08L1.52 6.32L1.5 6.56L1.55 6.8L1.68 7.07L7.76 13.17L8 13.37L8.24 13.47L8.56 13.5L8.88 13.42L9.12 13.28L12.48 9.93L16.59 14L14.27 16.32L14.1 16.56L14.01 16.88L14.04 17.28L14.2 17.6L14.48 17.85L14.72 17.96L14.96 18L21.04 18L21.28 17.96L21.52 17.85L21.85 17.52L21.96 17.28L22 17.04L22 10.96L21.96 10.72L21.85 10.48L21.52 10.15L21.28 10.04L20.96 10L20.72 10.04L20.46 10.16L18 12.59L13.17 7.76L12.8 7.55L12.4 7.51L12.08 7.59L11.83 7.76L8.48 11.07L3.17 5.76L2.8 5.55Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M2.5 6.5 L8.5 12.5 L12.5 8.5 L21 17"/><path d="M15 17 H21 V11" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M2.5 6.5 L8.5 12.5 L12.5 8.5 L21 17"/><path d="M15 17 H21 V11" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M2.5 6.5 L8.5 12.5 L12.5 8.5 L21 17"/><path d="M15 17 H21 V11" class="wm-a"/></svg>
@endswitch
