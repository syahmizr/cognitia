{{-- with icons "layout-grid" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "squares-2x2". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M3.92 2.07L3.28 2.32L2.96 2.53L2.67 2.8L2.37 3.2L2.2 3.52L2.02 4.16L2.02 8.8L2.18 9.44L2.5 10L2.88 10.4L3.28 10.68L3.84 10.91L4.24 10.99L8.8 10.98L9.44 10.82L10 10.5L10.44 10.08L10.7 9.68L10.92 9.12L11 8.56L10.99 4.24L10.8 3.52L10.48 2.97L10.17 2.64L9.76 2.34L9.2 2.1L8.8 2.02L4.48 2ZM14.88 2.08L14.24 2.34L13.68 2.79L13.37 3.2L13.2 3.52L13.02 4.16L13.02 8.8L13.18 9.44L13.5 10L13.92 10.44L14.32 10.7L14.88 10.92L15.44 11L19.76 10.99L20.48 10.8L21.03 10.48L21.44 10.08L21.68 9.72L21.9 9.2L21.99 8.72L21.99 4.24L21.83 3.6L21.52 3.03L21.25 2.72L20.8 2.37L20.4 2.17L19.84 2.02L15.52 2ZM4.08 13.04L3.6 13.17L3.28 13.32L2.72 13.75L2.32 14.28L2.06 14.96L2 15.52L2.01 19.76L2.17 20.4L2.48 20.97L2.8 21.33L3.28 21.68L3.84 21.91L4.24 21.99L8.8 21.98L9.44 21.82L9.97 21.52L10.33 21.2L10.68 20.72L10.91 20.16L10.99 19.76L10.98 15.2L10.82 14.56L10.5 14L10.21 13.68L9.76 13.34L9.36 13.16L8.88 13.03L4.56 13ZM15.12 13.03L14.8 13.1L14.32 13.3L13.76 13.71L13.34 14.24L13.18 14.56L13.06 14.96L13 15.52L13.01 19.76L13.17 20.4L13.47 20.96L13.76 21.29L14.24 21.66L14.8 21.9L15.2 21.98L19.76 21.99L20.4 21.83L20.96 21.53L21.33 21.2L21.68 20.72L21.91 20.16L21.99 19.76L21.98 15.2L21.82 14.56L21.52 14.03L21.21 13.68L20.79 13.36L20.4 13.17L19.84 13.02Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4.5 3 H8.5 A1.5 1.5 0 0 1 10 4.5 V8.5 A1.5 1.5 0 0 1 8.5 10 H4.5 A1.5 1.5 0 0 1 3 8.5 V4.5 A1.5 1.5 0 0 1 4.5 3 Z"/><path d="M15.5 3 H19.5 A1.5 1.5 0 0 1 21 4.5 V8.5 A1.5 1.5 0 0 1 19.5 10 H15.5 A1.5 1.5 0 0 1 14 8.5 V4.5 A1.5 1.5 0 0 1 15.5 3 Z"/><path d="M15.5 14 H19.5 A1.5 1.5 0 0 1 21 15.5 V19.5 A1.5 1.5 0 0 1 19.5 21 H15.5 A1.5 1.5 0 0 1 14 19.5 V15.5 A1.5 1.5 0 0 1 15.5 14 Z"/><path d="M4.5 14 H8.5 A1.5 1.5 0 0 1 10 15.5 V19.5 A1.5 1.5 0 0 1 8.5 21 H4.5 A1.5 1.5 0 0 1 3 19.5 V15.5 A1.5 1.5 0 0 1 4.5 14 Z"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4.5 3 H8.5 A1.5 1.5 0 0 1 10 4.5 V8.5 A1.5 1.5 0 0 1 8.5 10 H4.5 A1.5 1.5 0 0 1 3 8.5 V4.5 A1.5 1.5 0 0 1 4.5 3 Z"/><path d="M15.5 3 H19.5 A1.5 1.5 0 0 1 21 4.5 V8.5 A1.5 1.5 0 0 1 19.5 10 H15.5 A1.5 1.5 0 0 1 14 8.5 V4.5 A1.5 1.5 0 0 1 15.5 3 Z"/><path d="M15.5 14 H19.5 A1.5 1.5 0 0 1 21 15.5 V19.5 A1.5 1.5 0 0 1 19.5 21 H15.5 A1.5 1.5 0 0 1 14 19.5 V15.5 A1.5 1.5 0 0 1 15.5 14 Z"/><path d="M4.5 14 H8.5 A1.5 1.5 0 0 1 10 15.5 V19.5 A1.5 1.5 0 0 1 8.5 21 H4.5 A1.5 1.5 0 0 1 3 19.5 V15.5 A1.5 1.5 0 0 1 4.5 14 Z"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4.5 3 H8.5 A1.5 1.5 0 0 1 10 4.5 V8.5 A1.5 1.5 0 0 1 8.5 10 H4.5 A1.5 1.5 0 0 1 3 8.5 V4.5 A1.5 1.5 0 0 1 4.5 3 Z"/><path d="M15.5 3 H19.5 A1.5 1.5 0 0 1 21 4.5 V8.5 A1.5 1.5 0 0 1 19.5 10 H15.5 A1.5 1.5 0 0 1 14 8.5 V4.5 A1.5 1.5 0 0 1 15.5 3 Z"/><path d="M15.5 14 H19.5 A1.5 1.5 0 0 1 21 15.5 V19.5 A1.5 1.5 0 0 1 19.5 21 H15.5 A1.5 1.5 0 0 1 14 19.5 V15.5 A1.5 1.5 0 0 1 15.5 14 Z"/><path d="M4.5 14 H8.5 A1.5 1.5 0 0 1 10 15.5 V19.5 A1.5 1.5 0 0 1 8.5 21 H4.5 A1.5 1.5 0 0 1 3 19.5 V15.5 A1.5 1.5 0 0 1 4.5 14 Z"/></svg>
@endswitch
