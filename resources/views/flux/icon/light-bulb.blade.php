{{-- with icons "lightbulb" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "light-bulb". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M11.28 1.04L10.56 1.13L9.6 1.37L8.97 1.6L8.16 1.99L7.52 2.38L6.72 2.99L5.96 3.76L5.46 4.4L5.05 5.04L4.72 5.69L4.44 6.4L4.14 7.52L4.03 8.32L4.02 9.36L4.09 9.92L4.29 10.64L4.48 11.12L4.78 11.68L5.36 12.49L6.08 13.3L7.42 14.64L7.92 15.22L8.08 15.25L16.08 15.22L16.73 14.48L18 13.22L18.78 12.32L19.31 11.52L19.71 10.64L19.95 9.68L19.99 8.56L19.86 7.52L19.54 6.32L19.28 5.68L18.96 5.06L18.56 4.43L18.18 3.92L17.24 2.96L16.16 2.17L15.28 1.71L14.64 1.45L13.84 1.22L12.64 1.03ZM9.6 9.52L9.92 9.52L10.23 9.68L11.84 11.28L12 11.36L12.16 11.28L13.76 9.69L14 9.54L14.4 9.52L14.73 9.68L14.96 10L14.98 10.4L14.8 10.75L12.8 12.77L12.75 12.96L12.72 13.68L12.56 13.99L12.24 14.21L11.91 14.24L11.6 14.13L11.33 13.84L11.26 13.6L11.25 12.96L11.2 12.77L9.24 10.8L9.07 10.56L9 10.24L9.08 9.92L9.28 9.67ZM8.16 16.77L8.04 16.88L8 17.04L8 19.04L8.05 19.52L8.2 20.08L8.4 20.49L8.81 21.04L9.28 21.45L9.68 21.69L10.32 21.92L10.96 22L13.04 22L13.6 21.94L14.24 21.73L14.64 21.51L14.96 21.26L15.45 20.72L15.76 20.16L15.94 19.6L15.98 19.28L15.99 17.04L15.96 16.88L15.84 16.77Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M9 15.5 C9 13.75 5 12.25 5 9 A7 7 0 0 1 19 9 C19 12.25 15 13.75 15 15.5 Z"/><path d="M9 15.5 V19 A2 2 0 0 0 11 21 H13 A2 2 0 0 0 15 19 V15.5"/><path d="M12 15.5 V12.5 M9.75 10.25 L12 12.5 L14.25 10.25" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M9 15.5 C9 13.75 5 12.25 5 9 A7 7 0 0 1 19 9 C19 12.25 15 13.75 15 15.5 Z"/><path d="M9 15.5 V19 A2 2 0 0 0 11 21 H13 A2 2 0 0 0 15 19 V15.5"/><path d="M12 15.5 V12.5 M9.75 10.25 L12 12.5 L14.25 10.25" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M9 15.5 C9 13.75 5 12.25 5 9 A7 7 0 0 1 19 9 C19 12.25 15 13.75 15 15.5 Z"/><path d="M9 15.5 V19 A2 2 0 0 0 11 21 H13 A2 2 0 0 0 15 19 V15.5"/><path d="M12 15.5 V12.5 M9.75 10.25 L12 12.5 L14.25 10.25" class="wm-a"/></svg>
@endswitch
