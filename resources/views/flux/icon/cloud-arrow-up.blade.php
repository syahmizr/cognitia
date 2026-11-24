{{-- with icons "cloud-upload" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "cloud-arrow-up". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M11.2 1.43L10 1.68L9.2 1.97L8.25 2.48L7.78 2.8L7.03 3.44L6.4 4.15L5.9 4.88L5.44 5.76L4.8 6L3.83 6.56L3.02 7.28L2.51 7.92L2.08 8.66L1.83 9.28L1.63 10.08L1.55 10.88L1.6 11.76L1.77 12.56L2.07 13.36L2.43 14L2.84 14.56L3.36 15.1L3.78 15.44L4.4 15.84L4.72 15.95L4.96 15.97L5.2 15.92L5.44 15.8L5.76 15.46L5.92 15L6.16 14.93L6.28 14.8L6.28 14.64L6.04 13.92L6.02 13.2L6.19 12.56L6.57 11.92L10.48 8.02L10.88 7.77L11.28 7.61L11.76 7.51L12.24 7.51L12.96 7.69L13.6 8.08L17.36 11.84L17.74 12.4L17.9 12.8L17.98 13.2L17.97 13.84L17.89 14.24L17.72 14.64L17.74 14.88L17.84 14.97L18.24 15.03L18.32 15.36L18.45 15.6L18.64 15.79L18.87 15.92L19.28 16L19.52 15.96L19.79 15.84L20.7 15.2L21.36 14.5L21.93 13.6L22.27 12.72L22.46 11.76L22.45 10.72L22.36 10.16L22.18 9.52L21.76 8.61L21.2 7.83L20.4 7.08L19.84 6.71L18.9 6.24L18.39 5.12L17.76 4.16L16.88 3.21L16.15 2.64L15.52 2.25L14.88 1.94L13.85 1.6L12.8 1.41L12.16 1.37Z" fill-rule="evenodd"/><path d="M11.76 9.03L11.52 9.13L11.28 9.31L7.79 12.8L7.58 13.12L7.5 13.52L7.6 13.93L7.92 14.31L8.16 14.44L8.4 14.49L8.8 14.45L9.2 14.21L10.98 12.48L11.01 21.6L11.09 21.92L11.33 22.24L11.6 22.41L12 22.5L12.4 22.41L12.67 22.24L12.91 21.92L12.99 21.6L13.02 12.48L14.8 14.21L15.2 14.45L15.6 14.49L15.84 14.44L16.08 14.31L16.4 13.93L16.5 13.52L16.42 13.12L16.21 12.8L12.72 9.31L12.48 9.13L12.24 9.03L12 9Z" fill-rule="evenodd" class="wm-s"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4.89 14.97 A4.5 4.5 0 0 1 6.2 6.6 A6.2 6.2 0 0 1 18.1 7.1 A4.25 4.25 0 0 1 19.25 15"/><path d="M12 21.5 V10 L8.5 13.5" class="wm-s"/><path d="M12 10 L15.5 13.5" class="wm-s"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4.89 14.97 A4.5 4.5 0 0 1 6.2 6.6 A6.2 6.2 0 0 1 18.1 7.1 A4.25 4.25 0 0 1 19.25 15"/><path d="M12 21.5 V10 L8.5 13.5" class="wm-s"/><path d="M12 10 L15.5 13.5" class="wm-s"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4.89 14.97 A4.5 4.5 0 0 1 6.2 6.6 A6.2 6.2 0 0 1 18.1 7.1 A4.25 4.25 0 0 1 19.25 15"/><path d="M12 21.5 V10 L8.5 13.5" class="wm-s"/><path d="M12 10 L15.5 13.5" class="wm-s"/></svg>
@endswitch
