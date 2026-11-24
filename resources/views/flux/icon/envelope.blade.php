{{-- with icons "mail" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "envelope". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M4.32 3.51L3.92 3.56L3.36 3.73L2.98 3.92L2.48 4.29L2.16 4.63L1.84 5.12L1.64 5.6L1.52 6.16L1.51 17.76L1.62 18.32L1.84 18.88L2.22 19.44L2.56 19.78L3.04 20.11L3.6 20.36L4 20.45L4.48 20.5L19.52 20.5L20.24 20.4L20.88 20.16L21.44 19.78L21.78 19.44L22.11 18.96L22.36 18.4L22.45 18L22.5 17.52L22.5 6.48L22.4 5.76L22.16 5.12L21.78 4.56L21.44 4.22L21.12 3.98L20.64 3.73L20.08 3.56L19.52 3.5ZM4.77 8L5.12 7.97L5.44 8.1L11.84 12.48L12 12.55L12.16 12.48L18.72 8.02L19.04 7.97L19.4 8.08L19.64 8.32L19.75 8.72L19.67 9.04L19.38 9.36L12.48 14.08L12.24 14.21L11.92 14.24L11.52 14.08L4.52 9.28L4.29 8.96L4.27 8.56L4.42 8.24L4.56 8.11Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4.5 4.5 H19.5 A2 2 0 0 1 21.5 6.5 V17.5 A2 2 0 0 1 19.5 19.5 H4.5 A2 2 0 0 1 2.5 17.5 V6.5 A2 2 0 0 1 4.5 4.5 Z"/><path d="M2.5 7 L12 13.5 L21.5 7" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4.5 4.5 H19.5 A2 2 0 0 1 21.5 6.5 V17.5 A2 2 0 0 1 19.5 19.5 H4.5 A2 2 0 0 1 2.5 17.5 V6.5 A2 2 0 0 1 4.5 4.5 Z"/><path d="M2.5 7 L12 13.5 L21.5 7" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4.5 4.5 H19.5 A2 2 0 0 1 21.5 6.5 V17.5 A2 2 0 0 1 19.5 19.5 H4.5 A2 2 0 0 1 2.5 17.5 V6.5 A2 2 0 0 1 4.5 4.5 Z"/><path d="M2.5 7 L12 13.5 L21.5 7" class="wm-a"/></svg>
@endswitch
