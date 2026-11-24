{{-- with icons "refresh" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "arrow-path". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M18.88 1.51L18.56 1.6L18.33 1.76L16.32 3.77L14.88 3.17L14.08 2.95L12.8 2.74L11.44 2.71L10.56 2.79L9.2 3.1L7.84 3.62L6.72 4.24L5.67 5.04L4.96 5.73L4.15 6.72L3.65 7.52L3.07 8.72L2.64 10.16L2.5 11.04L2.54 11.28L2.65 11.52L2.96 11.84L3.36 11.99L3.76 11.97L4.16 11.75L4.43 11.36L4.72 10.08L5.15 8.96L5.76 7.92L6.4 7.12L7.36 6.24L8.24 5.66L9.36 5.15L10.4 4.85L11.6 4.7L12.64 4.73L13.68 4.91L14.81 5.28L13.28 6.81L13.05 7.2L13.01 7.6L13.09 7.92L13.33 8.24L13.68 8.45L14 8.5L19.04 8.5L19.28 8.46L19.52 8.35L19.84 8.04L19.99 7.6L19.99 2.4L19.87 2L19.6 1.7L19.28 1.54ZM20.16 12.06L19.84 12.25L19.6 12.56L19.23 14.08L18.85 15.04L18.24 16.08L17.6 16.88L16.8 17.63L15.92 18.25L14.88 18.76L13.84 19.09L12.8 19.27L11.52 19.28L10.48 19.13L9.2 18.72L10.72 17.19L10.95 16.8L10.99 16.4L10.91 16.08L10.67 15.76L10.32 15.55L10 15.5L4.96 15.5L4.72 15.54L4.48 15.65L4.13 16L4.03 16.24L4 16.48L4 21.52L4.03 21.76L4.16 22.04L4.4 22.3L4.72 22.46L5.12 22.49L5.44 22.4L5.68 22.23L7.68 20.23L8.64 20.66L10.08 21.09L11.36 21.27L12.32 21.3L13.6 21.18L14.88 20.88L16.16 20.38L16.96 19.96L18.08 19.17L18.6 18.72L19.44 17.81L19.9 17.2L20.35 16.48L20.93 15.28L21.33 14L21.49 13.12L21.48 12.8L21.3 12.4L20.96 12.11L20.56 12Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M3.5 11 A8.5 8.5 0 0 1 19 7.5"/><path d="M19 2.5 L19 7.5 L14 7.5" class="wm-a"/><path d="M20.5 13 A8.5 8.5 0 0 1 5 16.5"/><path d="M5 21.5 L5 16.5 L10 16.5" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M3.5 11 A8.5 8.5 0 0 1 19 7.5"/><path d="M19 2.5 L19 7.5 L14 7.5" class="wm-a"/><path d="M20.5 13 A8.5 8.5 0 0 1 5 16.5"/><path d="M5 21.5 L5 16.5 L10 16.5" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M3.5 11 A8.5 8.5 0 0 1 19 7.5"/><path d="M19 2.5 L19 7.5 L14 7.5" class="wm-a"/><path d="M20.5 13 A8.5 8.5 0 0 1 5 16.5"/><path d="M5 21.5 L5 16.5 L10 16.5" class="wm-a"/></svg>
@endswitch
