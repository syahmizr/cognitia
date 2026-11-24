{{-- with icons "cake" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "cake". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M5.44 10.07L5.12 10.14L4.64 10.33L4.16 10.64L3.68 11.11L3.35 11.6L3.2 11.92L3.04 12.56L3 14.32L3.08 14.48L3.28 14.58L3.37 14.56L3.68 14.32L3.84 14.27L4.08 14.26L4.4 14.37L4.56 14.51L4.69 14.72L4.81 15.36L4.96 15.68L5.28 16.01L5.68 16.2L6 16.25L6.24 16.22L6.56 16.11L6.83 15.92L7.04 15.68L7.16 15.44L7.28 14.8L7.4 14.56L7.6 14.37L7.92 14.26L8.32 14.32L8.6 14.56L8.72 14.8L8.87 15.52L9.17 15.92L9.6 16.18L10 16.25L10.32 16.2L10.56 16.11L10.91 15.84L11.13 15.52L11.28 14.8L11.36 14.62L11.56 14.4L11.84 14.27L12.24 14.29L12.44 14.4L12.6 14.56L12.72 14.8L12.87 15.52L13.17 15.92L13.6 16.18L14 16.25L14.32 16.2L14.56 16.11L14.91 15.84L15.13 15.52L15.28 14.8L15.36 14.62L15.56 14.4L15.84 14.27L16.24 14.29L16.54 14.48L16.69 14.72L16.81 15.36L17.02 15.76L17.16 15.92L17.44 16.11L17.92 16.24L18.4 16.18L18.88 15.88L19.16 15.44L19.34 14.64L19.6 14.37L19.84 14.27L20.16 14.27L20.32 14.32L20.63 14.56L20.72 14.58L20.81 14.56L20.97 14.4L20.97 12.64L20.85 12.08L20.65 11.6L20.32 11.1L19.93 10.72L19.6 10.47L18.88 10.13L18 10L6.08 10ZM3.12 15.98L3.02 16.08L3 16.24L3 19.92L2.96 19.99L2.32 20.02L1.96 20.16L1.65 20.48L1.51 20.88L1.52 21.2L1.65 21.52L1.92 21.81L2.24 21.96L2.56 22L21.52 22L21.84 21.94L22.08 21.81L22.32 21.56L22.46 21.28L22.5 20.96L22.45 20.72L22.35 20.48L22.16 20.25L21.76 20.04L21.04 19.99L21 19.92L20.99 16.24L20.95 16.08L20.8 15.96L20.72 15.94L20.58 16L20.26 16.56L19.76 17.11L19.28 17.43L18.8 17.63L18.16 17.74L17.76 17.74L17.2 17.63L16.72 17.43L16 16.97L15.36 17.38L14.87 17.6L14.48 17.7L14 17.75L13.52 17.7L13.13 17.6L12.64 17.38L12.08 16.97L12 16.96L11.28 17.43L10.8 17.63L10.4 17.71L9.92 17.74L9.2 17.63L8.72 17.43L8 16.96L7.12 17.51L6.64 17.67L6 17.75L5.44 17.69L4.91 17.52L4.47 17.28L4.07 16.96L3.8 16.64L3.42 16L3.28 15.94Z" fill-rule="evenodd"/><path d="M11.84 1.52L11.6 1.59L11.33 1.76L10.58 2.56L10.16 3.1L9.68 3.92L9.56 4.32L9.5 4.8L9.56 5.28L9.68 5.68L9.94 6.16L10.28 6.56L10.64 6.84L11.04 7.06L11.52 7.2L12 7.25L12.48 7.2L12.96 7.06L13.36 6.84L13.76 6.52L14.06 6.16L14.32 5.68L14.46 5.2L14.5 4.72L14.42 4.24L14.28 3.84L13.91 3.2L13.55 2.72L12.57 1.68L12.24 1.53ZM11.84 7.52L11.44 7.67L11.14 8L11.01 8.4L11 8.72L11.04 8.84L11.16 8.96L11.28 9L12.72 9L12.84 8.96L12.98 8.8L13 8.48L12.96 8.24L12.81 7.92L12.64 7.74L12.4 7.58L12.16 7.52Z" fill-rule="evenodd" class="wm-a"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4 21 V13 A2 2 0 0 1 6 11 H18 A2 2 0 0 1 20 13 V21"/><path d="M2.5 21 H21.5"/><path d="M4 15 A2 2 0 0 0 8 15 A2 2 0 0 0 12 15 A2 2 0 0 0 16 15 A2 2 0 0 0 20 15" class="wm-a"/><path d="M12 8.5 V11" class="wm-a"/><path d="M12 2.5 C13 3.5 13.5 4.25 13.5 4.75 A1.5 1.5 0 0 1 10.5 4.75 C10.5 4.25 11 3.5 12 2.5 Z" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4 21 V13 A2 2 0 0 1 6 11 H18 A2 2 0 0 1 20 13 V21"/><path d="M2.5 21 H21.5"/><path d="M4 15 A2 2 0 0 0 8 15 A2 2 0 0 0 12 15 A2 2 0 0 0 16 15 A2 2 0 0 0 20 15" class="wm-a"/><path d="M12 8.5 V11" class="wm-a"/><path d="M12 2.5 C13 3.5 13.5 4.25 13.5 4.75 A1.5 1.5 0 0 1 10.5 4.75 C10.5 4.25 11 3.5 12 2.5 Z" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4 21 V13 A2 2 0 0 1 6 11 H18 A2 2 0 0 1 20 13 V21"/><path d="M2.5 21 H21.5"/><path d="M4 15 A2 2 0 0 0 8 15 A2 2 0 0 0 12 15 A2 2 0 0 0 16 15 A2 2 0 0 0 20 15" class="wm-a"/><path d="M12 8.5 V11" class="wm-a"/><path d="M12 2.5 C13 3.5 13.5 4.25 13.5 4.75 A1.5 1.5 0 0 1 10.5 4.75 C10.5 4.25 11 3.5 12 2.5 Z" class="wm-a"/></svg>
@endswitch
