{{-- with icons "key" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "key". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M20.24 2.54L20 2.64L19.76 2.83L11.52 11.06L11.44 11.08L10.64 10.61L10.24 10.44L9.44 10.18L8.56 10.03L7.92 10L7.36 10.04L6.24 10.27L5.2 10.7L4.41 11.2L3.6 11.92L2.98 12.72L2.47 13.68L2.12 14.8L2 16L2.02 16.48L2.14 17.28L2.47 18.32L3.03 19.36L3.46 19.92L3.92 20.39L4.72 21.02L5.76 21.56L6.48 21.8L6.96 21.91L8.16 22L9.28 21.86L10.4 21.5L11.04 21.17L11.49 20.88L12.4 20.08L13.07 19.2L13.53 18.32L13.84 17.36L13.98 16.48L13.98 15.52L13.86 14.72L13.53 13.68L12.92 12.56L12.94 12.48L15.36 10.05L15.52 9.94L16.79 11.2L17.04 11.39L17.28 11.47L17.6 11.49L17.92 11.4L18.21 11.2L18.38 10.96L18.47 10.72L18.49 10.4L18.41 10.08L18.24 9.83L17.04 8.63L16.94 8.48L18.48 6.94L18.63 7.04L19.84 8.25L20.16 8.44L20.56 8.5L20.88 8.42L21.17 8.24L21.41 7.92L21.5 7.44L21.36 6.99L19.94 5.52L21.31 4.08L21.48 3.68L21.47 3.28L21.28 2.88L21 2.64L20.56 2.5ZM7.6 14.56L8.16 14.51L8.72 14.69L8.96 14.86L9.2 15.11L9.44 15.6L9.49 16.16L9.31 16.72L9.14 16.96L8.89 17.2L8.4 17.44L7.84 17.49L7.28 17.31L7.04 17.14L6.8 16.89L6.56 16.4L6.51 15.84L6.69 15.28L7.04 14.86L7.28 14.69Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M13 16 A5 5 0 1 1 3 16 A5 5 0 1 1 13 16 Z"/><path d="M11.5 12.5 L20.5 3.5"/><path d="M18.5 5.5 L20.5 7.5"/><path d="M15.5 8.5 L17.5 10.5"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M13 16 A5 5 0 1 1 3 16 A5 5 0 1 1 13 16 Z"/><path d="M11.5 12.5 L20.5 3.5"/><path d="M18.5 5.5 L20.5 7.5"/><path d="M15.5 8.5 L17.5 10.5"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M13 16 A5 5 0 1 1 3 16 A5 5 0 1 1 13 16 Z"/><path d="M11.5 12.5 L20.5 3.5"/><path d="M18.5 5.5 L20.5 7.5"/><path d="M15.5 8.5 L17.5 10.5"/></svg>
@endswitch
