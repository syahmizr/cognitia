{{-- with icons "clipboard-check" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "clipboard-document-check". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M5.52 3.67L4.8 4.03L4.4 4.36L4.16 4.63L3.73 5.36L3.58 5.84L3.51 6.24L3.51 19.76L3.58 20.16L3.73 20.64L4.08 21.26L4.48 21.71L5.04 22.12L5.6 22.36L6.24 22.49L17.76 22.49L18.4 22.36L18.88 22.16L19.2 21.97L19.78 21.44L20.16 20.88L20.4 20.24L20.5 19.52L20.5 6.48L20.45 6L20.36 5.6L20.16 5.12L19.85 4.64L19.28 4.09L18.8 3.81L18.24 3.6L18.07 3.68L17.99 3.84L18 6.48L17.97 6.88L17.87 7.28L17.61 7.84L17.28 8.25L16.8 8.63L16.32 8.86L15.92 8.96L15.52 9L8.32 8.99L7.68 8.86L7.12 8.58L6.63 8.16L6.26 7.6L6.08 7.12L6.01 6.72L6.01 3.84L5.99 3.76L5.84 3.62ZM15.69 10.32L15.92 10.26L16.16 10.27L16.4 10.37L16.56 10.51L16.69 10.72L16.75 10.96L16.72 11.2L16.64 11.38L11.35 17.2L11.04 17.44L10.64 17.49L10.4 17.41L10.24 17.3L7.52 14.58L7.32 14.32L7.26 13.92L7.32 13.68L7.44 13.51L7.76 13.29L8 13.25L8.24 13.29L8.56 13.5L10.56 15.5L10.64 15.56L10.8 15.56L15.39 10.56Z" fill-rule="evenodd"/><path d="M9.28 1.52L8.72 1.66L8.39 1.84L8.1 2.08L7.7 2.64L7.54 3.12L7.5 3.52L7.53 5.84L7.64 6.24L7.81 6.56L8.08 6.9L8.34 7.12L8.8 7.37L9.44 7.5L14.56 7.5L15.04 7.42L15.52 7.22L15.86 6.96L16.14 6.64L16.36 6.24L16.49 5.68L16.49 3.36L16.4 2.88L16.22 2.48L15.92 2.1L15.61 1.84L15.2 1.63L14.56 1.5ZM9.51 3.52L14.48 3.51L14.5 5.44L14.32 5.5L9.6 5.5L9.5 5.44L9.5 5.36Z" fill-rule="evenodd" class="wm-a"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M8.5 4.5 H6.5 A2 2 0 0 0 4.5 6.5 V19.5 A2 2 0 0 0 6.5 21.5 H17.5 A2 2 0 0 0 19.5 19.5 V6.5 A2 2 0 0 0 17.5 4.5 H15.5"/><path d="M9.5 2.5 H14.5 A1 1 0 0 1 15.5 3.5 V5.5 A1 1 0 0 1 14.5 6.5 H9.5 A1 1 0 0 1 8.5 5.5 V3.5 A1 1 0 0 1 9.5 2.5 Z" class="wm-a"/><path d="M8 14 L10.75 16.75 L16 11" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M8.5 4.5 H6.5 A2 2 0 0 0 4.5 6.5 V19.5 A2 2 0 0 0 6.5 21.5 H17.5 A2 2 0 0 0 19.5 19.5 V6.5 A2 2 0 0 0 17.5 4.5 H15.5"/><path d="M9.5 2.5 H14.5 A1 1 0 0 1 15.5 3.5 V5.5 A1 1 0 0 1 14.5 6.5 H9.5 A1 1 0 0 1 8.5 5.5 V3.5 A1 1 0 0 1 9.5 2.5 Z" class="wm-a"/><path d="M8 14 L10.75 16.75 L16 11" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M8.5 4.5 H6.5 A2 2 0 0 0 4.5 6.5 V19.5 A2 2 0 0 0 6.5 21.5 H17.5 A2 2 0 0 0 19.5 19.5 V6.5 A2 2 0 0 0 17.5 4.5 H15.5"/><path d="M9.5 2.5 H14.5 A1 1 0 0 1 15.5 3.5 V5.5 A1 1 0 0 1 14.5 6.5 H9.5 A1 1 0 0 1 8.5 5.5 V3.5 A1 1 0 0 1 9.5 2.5 Z" class="wm-a"/><path d="M8 14 L10.75 16.75 L16 11" class="wm-a"/></svg>
@endswitch
