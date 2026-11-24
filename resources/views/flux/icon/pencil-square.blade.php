{{-- with icons "edit" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "pencil-square". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M18.88 1.6L18.16 1.68L17.6 1.85L17.12 2.09L16.64 2.43L9.71 9.36L9.71 9.52L9.84 9.64L10.24 9.68L10.56 9.84L14.15 13.44L14.33 13.76L14.36 14.16L14.48 14.29L14.64 14.29L14.72 14.23L21.43 7.52L21.86 6.96L22.15 6.4L22.3 5.92L22.38 5.44L22.36 4.56L22.14 3.76L21.79 3.12L21.31 2.56L20.92 2.24L20.48 1.98L20 1.78L19.52 1.66ZM9.12 10.62L8.92 10.88L8.01 14.88L8.07 15.36L8.32 15.73L8.72 15.96L9.12 15.99L13.12 15.08L13.32 14.96L13.4 14.8L13.36 14.69L13.09 14.48L11.88 13.28L9.52 10.91L9.31 10.64Z" fill-rule="evenodd"/><path d="M4.4 4.06L3.92 4.2L3.52 4.4L3.12 4.67L2.72 5.06L2.49 5.36L2.24 5.84L2.06 6.4L2.02 6.8L2 19.04L2.06 19.6L2.24 20.16L2.49 20.64L2.81 21.04L3.36 21.51L3.84 21.76L4.48 21.95L5.04 22L17.04 22L17.6 21.94L18.16 21.76L18.64 21.51L19.04 21.19L19.36 20.84L19.65 20.4L19.85 19.92L19.96 19.44L20 18.96L20 13.52L19.92 13.12L19.71 12.8L19.44 12.6L19.02 12.48L18.96 11.8L18.8 11.72L18.56 11.81L15.01 15.36L14.48 15.73L13.92 15.92L9.28 16.98L8.64 16.96L8.08 16.77L7.6 16.42L7.27 16L7.07 15.52L7 14.96L7.08 14.4L8.17 9.76L8.36 9.36L8.6 9.04L12.19 5.44L12.25 5.36L12.25 5.2L12.08 5.02L11.52 4.98L11.43 4.64L11.23 4.32L10.96 4.12L10.64 4.01L5.04 4Z" fill-rule="evenodd" class="wm-a"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M9 15 L10.06 10.4 L17.13 3.33 A2.5 2.5 0 0 1 20.67 6.87 L13.6 13.94 Z"/><path d="M10.06 10.4 L13.6 13.94" class="wm-a"/><path d="M10.5 5 H5 A2 2 0 0 0 3 7 V19 A2 2 0 0 0 5 21 H17 A2 2 0 0 0 19 19 V13.5" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M9 15 L10.06 10.4 L17.13 3.33 A2.5 2.5 0 0 1 20.67 6.87 L13.6 13.94 Z"/><path d="M10.06 10.4 L13.6 13.94" class="wm-a"/><path d="M10.5 5 H5 A2 2 0 0 0 3 7 V19 A2 2 0 0 0 5 21 H17 A2 2 0 0 0 19 19 V13.5" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M9 15 L10.06 10.4 L17.13 3.33 A2.5 2.5 0 0 1 20.67 6.87 L13.6 13.94 Z"/><path d="M10.06 10.4 L13.6 13.94" class="wm-a"/><path d="M10.5 5 H5 A2 2 0 0 0 3 7 V19 A2 2 0 0 0 5 21 H17 A2 2 0 0 0 19 19 V13.5" class="wm-a"/></svg>
@endswitch
