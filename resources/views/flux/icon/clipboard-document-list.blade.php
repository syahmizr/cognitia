{{-- with icons "clipboard-list" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "clipboard-document-list". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M5.52 3.67L4.8 4.03L4.4 4.36L4.16 4.63L3.73 5.36L3.58 5.84L3.51 6.24L3.51 19.76L3.58 20.16L3.73 20.64L4.08 21.26L4.48 21.71L5.04 22.12L5.6 22.36L6.24 22.49L17.76 22.49L18.4 22.36L18.88 22.16L19.2 21.97L19.78 21.44L20.16 20.88L20.4 20.24L20.5 19.52L20.5 6.48L20.45 6L20.36 5.6L20.16 5.12L19.85 4.64L19.28 4.09L18.8 3.81L18.24 3.6L18.07 3.68L17.99 3.84L18 6.48L17.97 6.88L17.87 7.28L17.61 7.84L17.28 8.25L16.8 8.63L16.32 8.86L15.92 8.96L15.52 9L8.32 8.99L7.68 8.86L7.12 8.58L6.63 8.16L6.26 7.6L6.08 7.12L6.01 6.72L6.01 3.84L5.99 3.76L5.84 3.62ZM8.24 10.8L8.48 10.75L9.04 10.75L9.28 10.81L9.52 10.96L9.68 11.19L9.75 11.44L9.7 11.76L9.55 12L9.28 12.19L9.04 12.25L8.4 12.24L8.16 12.17L8 12.05L7.8 11.76L7.77 11.36L7.92 11.03ZM11.74 10.8L12.08 10.75L15.68 10.78L15.92 10.88L16.14 11.12L16.23 11.36L16.23 11.68L16.16 11.85L16 12.05L15.84 12.16L15.6 12.24L11.84 12.23L11.6 12.13L11.44 11.99L11.3 11.76L11.25 11.52L11.36 11.12L11.52 10.93ZM8.41 15.76L9.2 15.78L9.44 15.9L9.6 16.06L9.73 16.32L9.75 16.56L9.64 16.88L9.44 17.1L9.12 17.24L8.48 17.25L8.16 17.17L7.91 16.96L7.77 16.64L7.8 16.24L8.03 15.92ZM11.91 15.76L15.6 15.76L15.85 15.84L16.12 16.08L16.22 16.32L16.23 16.64L16.16 16.85L16.02 17.04L15.84 17.17L15.6 17.24L11.84 17.23L11.6 17.13L11.41 16.96L11.29 16.72L11.25 16.48L11.3 16.24L11.44 16L11.68 15.83Z" fill-rule="evenodd"/><path d="M9.28 1.52L8.72 1.66L8.39 1.84L8.1 2.08L7.7 2.64L7.54 3.12L7.5 3.52L7.53 5.84L7.64 6.24L7.81 6.56L8.08 6.9L8.34 7.12L8.8 7.37L9.44 7.5L14.56 7.5L15.04 7.42L15.52 7.22L15.86 6.96L16.14 6.64L16.36 6.24L16.49 5.68L16.49 3.36L16.4 2.88L16.22 2.48L15.92 2.1L15.61 1.84L15.2 1.63L14.56 1.5ZM9.51 3.52L14.48 3.51L14.5 5.44L14.32 5.5L9.6 5.5L9.5 5.44L9.5 5.36Z" fill-rule="evenodd" class="wm-a"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M8.5 4.5 H6.5 A2 2 0 0 0 4.5 6.5 V19.5 A2 2 0 0 0 6.5 21.5 H17.5 A2 2 0 0 0 19.5 19.5 V6.5 A2 2 0 0 0 17.5 4.5 H15.5"/><path d="M9.5 2.5 H14.5 A1 1 0 0 1 15.5 3.5 V5.5 A1 1 0 0 1 14.5 6.5 H9.5 A1 1 0 0 1 8.5 5.5 V3.5 A1 1 0 0 1 9.5 2.5 Z" class="wm-a"/><path d="M8.5 11.5 H9" class="wm-a"/><path d="M12 11.5 H15.5" class="wm-a"/><path d="M8.5 16.5 H9" class="wm-a"/><path d="M12 16.5 H15.5" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M8.5 4.5 H6.5 A2 2 0 0 0 4.5 6.5 V19.5 A2 2 0 0 0 6.5 21.5 H17.5 A2 2 0 0 0 19.5 19.5 V6.5 A2 2 0 0 0 17.5 4.5 H15.5"/><path d="M9.5 2.5 H14.5 A1 1 0 0 1 15.5 3.5 V5.5 A1 1 0 0 1 14.5 6.5 H9.5 A1 1 0 0 1 8.5 5.5 V3.5 A1 1 0 0 1 9.5 2.5 Z" class="wm-a"/><path d="M8.5 11.5 H9" class="wm-a"/><path d="M12 11.5 H15.5" class="wm-a"/><path d="M8.5 16.5 H9" class="wm-a"/><path d="M12 16.5 H15.5" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M8.5 4.5 H6.5 A2 2 0 0 0 4.5 6.5 V19.5 A2 2 0 0 0 6.5 21.5 H17.5 A2 2 0 0 0 19.5 19.5 V6.5 A2 2 0 0 0 17.5 4.5 H15.5"/><path d="M9.5 2.5 H14.5 A1 1 0 0 1 15.5 3.5 V5.5 A1 1 0 0 1 14.5 6.5 H9.5 A1 1 0 0 1 8.5 5.5 V3.5 A1 1 0 0 1 9.5 2.5 Z" class="wm-a"/><path d="M8.5 11.5 H9" class="wm-a"/><path d="M12 11.5 H15.5" class="wm-a"/><path d="M8.5 16.5 H9" class="wm-a"/><path d="M12 16.5 H15.5" class="wm-a"/></svg>
@endswitch
