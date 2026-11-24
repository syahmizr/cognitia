{{-- with icons "lock" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "lock-closed". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M5.36 10.07L4.88 10.22L4.4 10.47L3.84 10.92L3.49 11.36L3.24 11.84L3.12 12.18L3.01 12.72L3.03 19.36L3.15 19.92L3.44 20.56L3.88 21.12L4.32 21.48L4.64 21.67L5.12 21.86L6 22L18.08 22L18.8 21.89L19.44 21.63L20.03 21.2L20.48 20.68L20.65 20.4L20.85 19.92L20.95 19.52L21 19.04L20.99 12.72L20.85 12.08L20.61 11.52L20.16 10.92L19.68 10.52L19.2 10.25L18.88 10.13L18 10L6.08 10ZM11.69 14.32L12 14.25L12.32 14.32L12.6 14.56L12.74 14.88L12.72 17.2L12.6 17.44L12.48 17.57L12.31 17.68L12.08 17.74L11.84 17.73L11.56 17.6L11.36 17.38L11.26 17.12L11.26 14.88L11.4 14.56Z" fill-rule="evenodd"/><path d="M11.12 2.07L10.4 2.24L9.92 2.42L9.12 2.82L8.39 3.36L7.97 3.76L7.52 4.32L7.12 4.96L6.93 5.36L6.61 6.4L6.5 7.44L6.5 8.72L6.56 8.92L6.72 9L8.24 9L8.36 8.96L8.5 8.72L8.5 7.52L8.58 6.8L8.77 6.16L9.18 5.44L9.76 4.82L10.55 4.32L11.04 4.14L11.92 4L12.8 4.1L13.61 4.4L14.16 4.76L14.76 5.36L15.23 6.16L15.41 6.72L15.49 7.28L15.5 8.72L15.64 8.96L15.76 9L17.28 9L17.4 8.96L17.5 8.72L17.48 7.12L17.38 6.4L17.26 5.92L17.07 5.36L16.74 4.72L16.32 4.1L15.92 3.65L15.32 3.12L14.8 2.77L13.92 2.35L13.36 2.17L12.64 2.04L11.92 2Z" fill-rule="evenodd" class="wm-a"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M7.5 11 V7.5 A4.5 4.5 0 0 1 16.5 7.5 V11" class="wm-a"/><path d="M6 11 H18 A2 2 0 0 1 20 13 V19 A2 2 0 0 1 18 21 H6 A2 2 0 0 1 4 19 V13 A2 2 0 0 1 6 11 Z"/><path d="M12 15 V17" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M7.5 11 V7.5 A4.5 4.5 0 0 1 16.5 7.5 V11" class="wm-a"/><path d="M6 11 H18 A2 2 0 0 1 20 13 V19 A2 2 0 0 1 18 21 H6 A2 2 0 0 1 4 19 V13 A2 2 0 0 1 6 11 Z"/><path d="M12 15 V17" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M7.5 11 V7.5 A4.5 4.5 0 0 1 16.5 7.5 V11" class="wm-a"/><path d="M6 11 H18 A2 2 0 0 1 20 13 V19 A2 2 0 0 1 18 21 H6 A2 2 0 0 1 4 19 V13 A2 2 0 0 1 6 11 Z"/><path d="M12 15 V17" class="wm-a"/></svg>
@endswitch
