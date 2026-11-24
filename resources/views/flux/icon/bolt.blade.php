{{-- with icons "zap" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "bolt". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M13.36 1.51L13.04 1.61L12.72 1.87L3.73 13.36L3.58 13.6L3.51 13.84L3.53 14.24L3.68 14.57L3.92 14.81L4.32 14.98L9.92 15.03L9.5 21.52L9.56 21.84L9.75 22.16L10 22.37L10.32 22.48L10.64 22.49L10.88 22.42L11.12 22.28L11.28 22.13L20.27 10.64L20.42 10.4L20.49 10.16L20.47 9.76L20.32 9.43L20.08 9.19L19.68 9.02L14.08 8.97L14.49 2.4L14.37 2L14.08 1.69L13.76 1.53Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M13.5 2.5 L4.5 14 H11 L10.5 21.5 L19.5 10 H13 Z"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M13.5 2.5 L4.5 14 H11 L10.5 21.5 L19.5 10 H13 Z"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M13.5 2.5 L4.5 14 H11 L10.5 21.5 L19.5 10 H13 Z"/></svg>
@endswitch
