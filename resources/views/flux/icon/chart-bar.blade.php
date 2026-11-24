{{-- with icons "chart-bar" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "chart-bar". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M10.64 3.03L10.37 3.2L9.98 3.84L9.83 4.32L9.75 4.96L9.77 17.84L9.92 17.98L10 18L14.08 17.98L14.23 17.84L14.25 17.68L14.25 5.12L14.17 4.32L14.02 3.84L13.86 3.52L13.63 3.2L13.44 3.05L12.88 3ZM15.92 7.52L15.77 7.68L15.75 7.76L15.77 17.84L15.92 17.98L16 18L20.32 17.98L20.48 17.84L20.5 17.68L20.5 10L20.45 9.52L20.31 9.04L20.04 8.56L19.76 8.23L19.28 7.86L18.8 7.64L18.4 7.54L18 7.5ZM5.6 11.04L4.96 11.23L4.59 11.44L4.29 11.68L3.84 12.24L3.6 12.8L3.5 13.52L3.52 17.84L3.6 17.93L3.76 18L8.08 17.98L8.23 17.84L8.25 17.68L8.23 11.2L8.12 11.04L8 11Z" fill-rule="evenodd"/><path d="M2.4 19.51L2.08 19.59L1.75 19.84L1.57 20.16L1.5 20.56L1.58 20.88L1.79 21.2L2.08 21.4L2.48 21.5L21.52 21.5L21.92 21.41L22.21 21.2L22.42 20.88L22.5 20.56L22.44 20.16L22.24 19.83L21.92 19.59L21.52 19.5Z" fill-rule="evenodd" class="wm-a"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4.5 20.5 V13.5 A1.5 1.5 0 0 1 6 12 H9.5 V5.5 A1.5 1.5 0 0 1 11 4 H13 A1.5 1.5 0 0 1 14.5 5.5 V8.5 H18 A1.5 1.5 0 0 1 19.5 10 V20.5"/><path d="M9.5 12 V20.5 M14.5 8.5 V20.5"/><path d="M2.5 20.5 H21.5" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4.5 20.5 V13.5 A1.5 1.5 0 0 1 6 12 H9.5 V5.5 A1.5 1.5 0 0 1 11 4 H13 A1.5 1.5 0 0 1 14.5 5.5 V8.5 H18 A1.5 1.5 0 0 1 19.5 10 V20.5"/><path d="M9.5 12 V20.5 M14.5 8.5 V20.5"/><path d="M2.5 20.5 H21.5" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4.5 20.5 V13.5 A1.5 1.5 0 0 1 6 12 H9.5 V5.5 A1.5 1.5 0 0 1 11 4 H13 A1.5 1.5 0 0 1 14.5 5.5 V8.5 H18 A1.5 1.5 0 0 1 19.5 10 V20.5"/><path d="M9.5 12 V20.5 M14.5 8.5 V20.5"/><path d="M2.5 20.5 H21.5" class="wm-a"/></svg>
@endswitch
