{{-- with icons "calculator" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "calculator". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M6.32 1.51L5.92 1.56L5.36 1.73L4.85 2L4.4 2.36L4.03 2.8L3.76 3.28L3.62 3.68L3.52 4.16L3.5 19.52L3.55 20L3.64 20.4L3.98 21.12L4.44 21.68L5.04 22.12L5.68 22.38L6.48 22.5L17.52 22.5L18 22.45L18.4 22.36L19.12 22.02L19.68 21.56L20.12 20.96L20.38 20.32L20.5 19.52L20.5 4.48L20.45 4L20.36 3.6L20.02 2.88L19.64 2.4L19.12 1.98L18.48 1.67L17.76 1.51ZM9.18 6.56L9.52 6.5L14.4 6.5L14.88 6.58L15.27 6.88L15.47 7.28L15.5 8.96L15.43 9.36L15.28 9.61L15.04 9.84L14.88 9.92L14.56 9.99L9.52 10L9.12 9.92L8.88 9.78L8.72 9.61L8.52 9.2L8.5 7.52L8.55 7.2L8.66 6.96L8.89 6.72ZM8.25 13.04L8.64 13.02L8.96 13.12L9.28 13.39L9.47 13.76L9.48 14.16L9.32 14.56L9.04 14.83L8.72 14.97L8.32 14.98L8 14.86L7.68 14.56L7.53 14.24L7.52 13.84L7.68 13.44L7.92 13.2ZM11.75 13.04L12.16 13.02L12.48 13.13L12.76 13.36L12.97 13.76L12.98 14.16L12.82 14.56L12.56 14.82L12.24 14.97L11.84 14.98L11.44 14.82L11.18 14.56L11.03 14.24L11.02 13.84L11.18 13.44L11.44 13.18ZM15.24 13.04L15.68 13.02L16 13.14L16.32 13.44L16.47 13.76L16.48 14.16L16.32 14.56L16.08 14.8L15.68 14.98L15.28 14.97L14.96 14.83L14.68 14.56L14.53 14.24L14.52 13.84L14.64 13.5L14.91 13.2ZM8.18 16.56L8.48 16.5L8.88 16.58L9.21 16.8L9.42 17.12L9.5 17.52L9.44 17.84L9.24 18.16L8.88 18.42L8.48 18.5L8.08 18.4L7.76 18.16L7.56 17.84L7.5 17.52L7.58 17.12L7.84 16.76ZM11.68 16.56L12 16.5L12.4 16.59L12.71 16.8L12.92 17.12L13 17.52L12.94 17.84L12.72 18.18L12.4 18.41L12 18.5L11.6 18.41L11.28 18.18L11.06 17.84L11 17.52L11.08 17.12L11.29 16.8ZM15.17 16.56L15.52 16.5L15.92 16.6L16.2 16.8L16.42 17.12L16.5 17.52L16.4 17.92L16.16 18.24L15.84 18.44L15.52 18.5L15.12 18.42L14.76 18.16L14.56 17.84L14.5 17.52L14.58 17.12L14.8 16.79Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M6.5 2.5 H17.5 A2 2 0 0 1 19.5 4.5 V19.5 A2 2 0 0 1 17.5 21.5 H6.5 A2 2 0 0 1 4.5 19.5 V4.5 A2 2 0 0 1 6.5 2.5 Z"/><path d="M9.5 6.5 H14.5 A1 1 0 0 1 15.5 7.5 V9 A1 1 0 0 1 14.5 10 H9.5 A1 1 0 0 1 8.5 9 V7.5 A1 1 0 0 1 9.5 6.5 Z" class="wm-a"/><path d="M8.5 14 V14.01 M12 14 V14.01 M15.5 14 V14.01 M8.5 17.5 V17.51 M12 17.5 V17.51 M15.5 17.5 V17.51" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M6.5 2.5 H17.5 A2 2 0 0 1 19.5 4.5 V19.5 A2 2 0 0 1 17.5 21.5 H6.5 A2 2 0 0 1 4.5 19.5 V4.5 A2 2 0 0 1 6.5 2.5 Z"/><path d="M9.5 6.5 H14.5 A1 1 0 0 1 15.5 7.5 V9 A1 1 0 0 1 14.5 10 H9.5 A1 1 0 0 1 8.5 9 V7.5 A1 1 0 0 1 9.5 6.5 Z" class="wm-a"/><path d="M8.5 14 V14.01 M12 14 V14.01 M15.5 14 V14.01 M8.5 17.5 V17.51 M12 17.5 V17.51 M15.5 17.5 V17.51" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M6.5 2.5 H17.5 A2 2 0 0 1 19.5 4.5 V19.5 A2 2 0 0 1 17.5 21.5 H6.5 A2 2 0 0 1 4.5 19.5 V4.5 A2 2 0 0 1 6.5 2.5 Z"/><path d="M9.5 6.5 H14.5 A1 1 0 0 1 15.5 7.5 V9 A1 1 0 0 1 14.5 10 H9.5 A1 1 0 0 1 8.5 9 V7.5 A1 1 0 0 1 9.5 6.5 Z" class="wm-a"/><path d="M8.5 14 V14.01 M12 14 V14.01 M15.5 14 V14.01 M8.5 17.5 V17.51 M12 17.5 V17.51 M15.5 17.5 V17.51" class="wm-a"/></svg>
@endswitch
