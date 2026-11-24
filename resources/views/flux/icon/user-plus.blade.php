{{-- with icons "user-plus" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "user-plus". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M7.92 2.79L6.88 3.04L6.08 3.42L5.52 3.81L4.8 4.53L4.3 5.28L3.92 6.24L3.78 7.04L3.78 8L3.98 8.96L4.28 9.68L4.81 10.48L5.44 11.13L6.24 11.68L7.12 12.04L8.16 12.24L9.12 12.21L10.08 11.98L10.96 11.56L11.75 10.96L12.32 10.32L12.83 9.44L13.11 8.64L13.22 8L13.25 7.52L13.22 6.96L13.08 6.24L12.7 5.28L12.16 4.48L11.43 3.76L10.8 3.35L9.84 2.95L8.8 2.76ZM5.68 14.07L5.12 14.18L4.56 14.36L4 14.6L3.36 14.99L2.56 15.67L2.14 16.16L1.71 16.8L1.51 17.2L1.24 17.92L1.07 18.64L1.01 19.28L1.01 21.12L1.15 21.52L1.44 21.83L1.68 21.95L1.92 21.99L2.4 21.91L2.64 21.76L2.8 21.6L2.93 21.36L3.01 21.04L3.12 21L13.84 21L13.99 21.04L14.07 21.36L14.27 21.68L14.48 21.85L14.72 21.96L14.96 22L15.28 21.96L15.54 21.84L15.79 21.6L15.93 21.36L15.99 21.12L16 19.44L15.88 18.4L15.69 17.68L15.38 16.96L14.88 16.18L14.37 15.6L13.71 15.04L13.04 14.62L12.4 14.34L11.92 14.19L11.2 14.05L10.48 14L6.48 14Z" fill-rule="evenodd"/><path d="M18.72 6.54L18.48 6.65L18.29 6.8L18.05 7.2L18 7.44L17.99 8.96L17.84 9L16.48 9L16.08 9.09L15.81 9.28L15.63 9.52L15.52 9.84L15.51 10.08L15.56 10.32L15.68 10.57L15.9 10.8L16.16 10.94L16.48 11L17.84 11L17.99 11.04L18 12.56L18.08 12.88L18.24 13.14L18.48 13.35L18.72 13.46L19.04 13.5L19.36 13.43L19.6 13.3L19.78 13.12L19.92 12.88L20 12.56L20.01 11.04L20.16 11L21.52 11L21.92 10.91L22.19 10.72L22.37 10.48L22.48 10.16L22.49 9.92L22.44 9.68L22.32 9.43L22.1 9.2L21.84 9.06L21.52 9L20.16 9L20.01 8.96L20 7.44L19.89 7.04L19.68 6.77L19.36 6.57L19.04 6.5Z" fill-rule="evenodd" class="wm-s"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12.25 7.5 A3.75 3.75 0 1 1 4.75 7.5 A3.75 3.75 0 1 1 12.25 7.5 Z"/><path d="M2 21 V19.5 A4.5 4.5 0 0 1 6.5 15 H10.5 A4.5 4.5 0 0 1 15 19.5 V21"/><path d="M19 7.5 V12.5" class="wm-s"/><path d="M16.5 10 H21.5" class="wm-s"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12.25 7.5 A3.75 3.75 0 1 1 4.75 7.5 A3.75 3.75 0 1 1 12.25 7.5 Z"/><path d="M2 21 V19.5 A4.5 4.5 0 0 1 6.5 15 H10.5 A4.5 4.5 0 0 1 15 19.5 V21"/><path d="M19 7.5 V12.5" class="wm-s"/><path d="M16.5 10 H21.5" class="wm-s"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12.25 7.5 A3.75 3.75 0 1 1 4.75 7.5 A3.75 3.75 0 1 1 12.25 7.5 Z"/><path d="M2 21 V19.5 A4.5 4.5 0 0 1 6.5 15 H10.5 A4.5 4.5 0 0 1 15 19.5 V21"/><path d="M19 7.5 V12.5" class="wm-s"/><path d="M16.5 10 H21.5" class="wm-s"/></svg>
@endswitch
