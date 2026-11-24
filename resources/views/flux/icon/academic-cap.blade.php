{{-- with icons "graduation-cap" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "academic-cap". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M11.84 3.52L11.4 3.68L2.48 8.15L2.27 8.32L2.1 8.56L2 9.04L2.04 9.28L2.15 9.52L2.46 9.84L5.92 11.58L6 11.68L6 16.16L6.05 16.56L6.16 17.04L6.32 17.48L6.61 18L7.04 18.57L7.44 18.96L8 19.39L8.48 19.67L9.2 20L10.4 20.34L11.28 20.47L12 20.5L12.72 20.47L13.6 20.34L14.8 20L15.44 19.71L16 19.39L16.48 19.03L16.97 18.56L17.54 17.76L17.84 17.04L17.94 16.64L18 16.08L18 11.68L18.08 11.58L21.54 9.84L21.73 9.68L21.9 9.44L22 8.96L21.96 8.72L21.84 8.46L21.68 8.27L21.44 8.1L12.48 3.62L12.16 3.52ZM6.69 10.32L6.96 10.25L7.28 10.31L12 12.64L16.8 10.28L17.12 10.26L17.44 10.4L17.68 10.69L17.74 11.04L17.66 11.36L17.36 11.66L12.32 14.18L12 14.25L11.6 14.14L6.56 11.6L6.34 11.36L6.25 10.96L6.31 10.72L6.4 10.56Z" fill-rule="evenodd"/><path d="M21.76 10.88L20.16 11.66L20.06 11.76L20 11.92L20.03 14.72L20.11 14.96L20.29 15.2L20.5 15.36L20.8 15.47L21.12 15.49L21.52 15.35L21.84 15.04L21.97 14.72L22 11.12L21.92 10.96Z" fill-rule="evenodd" class="wm-a"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12 4.5 L21 9 L12 13.5 L3 9 Z"/><path d="M7 11 V16 C7 18 9.25 19.5 12 19.5 C14.75 19.5 17 18 17 16 V11"/><path d="M21 9 V14.5" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12 4.5 L21 9 L12 13.5 L3 9 Z"/><path d="M7 11 V16 C7 18 9.25 19.5 12 19.5 C14.75 19.5 17 18 17 16 V11"/><path d="M21 9 V14.5" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12 4.5 L21 9 L12 13.5 L3 9 Z"/><path d="M7 11 V16 C7 18 9.25 19.5 12 19.5 C14.75 19.5 17 18 17 16 V11"/><path d="M21 9 V14.5" class="wm-a"/></svg>
@endswitch
