{{-- with icons "trending-up" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "arrow-trending-up". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M14.64 6.07L14.27 6.32L14.07 6.64L14 7.04L14.1 7.44L14.27 7.68L16.59 10L12.56 14.03L12.48 14.07L9.12 10.72L8.88 10.58L8.64 10.51L8.16 10.56L7.79 10.8L1.72 16.88L1.55 17.2L1.5 17.52L1.56 17.84L1.76 18.17L2.06 18.4L2.4 18.49L2.8 18.45L3.12 18.28L8.48 12.93L11.83 16.24L12.08 16.41L12.4 16.49L12.8 16.45L13.17 16.24L18 11.41L20.48 13.85L20.8 13.98L21.12 13.99L21.44 13.9L21.68 13.73L21.93 13.36L22 12.96L22 6.96L21.93 6.64L21.73 6.32L21.44 6.1L21.04 6L14.96 6Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M2.5 17.5 L8.5 11.5 L12.5 15.5 L21 7"/><path d="M15 7 H21 V13" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M2.5 17.5 L8.5 11.5 L12.5 15.5 L21 7"/><path d="M15 7 H21 V13" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M2.5 17.5 L8.5 11.5 L12.5 15.5 L21 7"/><path d="M15 7 H21 V13" class="wm-a"/></svg>
@endswitch
