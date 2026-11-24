{{-- with icons "ban" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "no-symbol". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M11.44 1.52L10.08 1.68L9.12 1.91L7.92 2.33L7.12 2.7L6.16 3.28L5.36 3.87L4.64 4.51L3.93 5.28L3.33 6.08L2.79 6.96L2.33 7.92L1.98 8.88L1.71 9.92L1.56 10.88L1.5 12L1.54 12.88L1.68 13.92L1.95 15.04L2.33 16.08L2.79 17.04L3.33 17.92L3.93 18.72L4.64 19.49L5.28 20.07L6.16 20.72L7.12 21.3L8.08 21.74L8.96 22.05L10 22.3L11.04 22.45L12 22.5L12.88 22.46L14 22.31L15.04 22.05L16 21.71L16.88 21.3L17.76 20.77L18.4 20.32L19.04 19.79L19.86 18.96L20.5 18.16L21.21 17.04L21.77 15.84L22.02 15.12L22.24 14.32L22.42 13.28L22.5 12L22.48 11.36L22.32 10.08L22.1 9.12L21.77 8.16L21.44 7.41L21.04 6.66L20.44 5.76L19.79 4.96L18.98 4.16L18.32 3.62L17.12 2.84L15.68 2.17L14.64 1.84L13.44 1.6L12.08 1.5ZM11.22 4.8L12.16 4.76L13.2 4.86L13.92 5.02L15.07 5.44L16 5.96L16.8 6.57L17.52 7.31L18.19 8.24L18.72 9.3L18.96 10L19.14 10.8L19.25 11.92L19.17 13.04L18.92 14.16L18.65 14.88L18.16 15.8L18.08 15.81L18.02 15.76L8.19 5.92L8.2 5.84L8.56 5.62L9.6 5.17L10.32 4.95ZM5.81 8.24L5.92 8.19L5.98 8.24L15.76 18.02L15.81 18.08L15.8 18.16L14.8 18.68L13.68 19.05L12.48 19.23L11.28 19.21L10 18.96L8.8 18.5L7.76 17.87L6.87 17.12L6.07 16.16L5.42 15.04L5.02 13.92L4.79 12.72L4.77 11.52L4.95 10.32L5.32 9.2Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M21.5 12 A9.5 9.5 0 1 1 2.5 12 A9.5 9.5 0 1 1 21.5 12 Z"/><path d="M5.5 5.5 L18.5 18.5" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M21.5 12 A9.5 9.5 0 1 1 2.5 12 A9.5 9.5 0 1 1 21.5 12 Z"/><path d="M5.5 5.5 L18.5 18.5" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M21.5 12 A9.5 9.5 0 1 1 2.5 12 A9.5 9.5 0 1 1 21.5 12 Z"/><path d="M5.5 5.5 L18.5 18.5" class="wm-a"/></svg>
@endswitch
