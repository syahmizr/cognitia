{{-- with icons "archive" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "archive-box". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M4 2.56L3.28 2.82L2.77 3.2L2.33 3.76L2.1 4.32L2 4.96L2.01 7.12L2.04 7.44L2.18 7.92L2.25 8.08L2.4 8.23L21.44 8.25L21.6 8.23L21.69 8.16L21.9 7.68L22 7.04L22 4.96L21.96 4.56L21.85 4.16L21.62 3.68L21.23 3.2L20.72 2.82L20.16 2.59L19.44 2.5L4.56 2.5ZM3.76 9.75L3.68 9.77L3.52 9.92L3.5 10.08L3.5 18.48L3.54 18.96L3.74 19.68L4.12 20.32L4.58 20.8L4.96 21.07L5.68 21.38L6.48 21.5L17.6 21.49L18.08 21.44L18.48 21.33L19.12 21.02L19.68 20.56L20.09 20L20.37 19.36L20.49 18.72L20.5 10.08L20.48 9.92L20.32 9.77ZM9.91 11.76L14.16 11.77L14.4 11.87L14.62 12.08L14.72 12.32L14.73 12.64L14.64 12.88L14.52 13.04L14.32 13.18L14.08 13.24L9.84 13.23L9.6 13.13L9.41 12.96L9.29 12.72L9.25 12.48L9.3 12.24L9.44 12L9.68 11.83Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4.5 3.5 H19.5 A1.5 1.5 0 0 1 21 5 V7 A1.5 1.5 0 0 1 19.5 8.5 H4.5 A1.5 1.5 0 0 1 3 7 V5 A1.5 1.5 0 0 1 4.5 3.5 Z"/><path d="M4.5 8.5 V18.5 A2 2 0 0 0 6.5 20.5 H17.5 A2 2 0 0 0 19.5 18.5 V8.5"/><path d="M10 12.5 H14" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4.5 3.5 H19.5 A1.5 1.5 0 0 1 21 5 V7 A1.5 1.5 0 0 1 19.5 8.5 H4.5 A1.5 1.5 0 0 1 3 7 V5 A1.5 1.5 0 0 1 4.5 3.5 Z"/><path d="M4.5 8.5 V18.5 A2 2 0 0 0 6.5 20.5 H17.5 A2 2 0 0 0 19.5 18.5 V8.5"/><path d="M10 12.5 H14" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4.5 3.5 H19.5 A1.5 1.5 0 0 1 21 5 V7 A1.5 1.5 0 0 1 19.5 8.5 H4.5 A1.5 1.5 0 0 1 3 7 V5 A1.5 1.5 0 0 1 4.5 3.5 Z"/><path d="M4.5 8.5 V18.5 A2 2 0 0 0 6.5 20.5 H17.5 A2 2 0 0 0 19.5 18.5 V8.5"/><path d="M10 12.5 H14" class="wm-a"/></svg>
@endswitch
