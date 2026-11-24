{{-- with icons "undo" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "arrow-uturn-left". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M8.32 3.52L8.08 3.59L7.83 3.76L2.72 8.87L2.55 9.2L2.5 9.52L2.59 9.92L2.8 10.21L7.79 15.2L8 15.37L8.24 15.47L8.64 15.49L8.96 15.39L9.28 15.13L9.45 14.8L9.5 14.48L9.5 10.56L9.6 10.5L15.28 10.51L15.84 10.58L16.72 10.84L17.2 11.08L17.94 11.6L18.35 12L18.78 12.56L19.01 12.96L19.3 13.68L19.46 14.4L19.5 14.96L19.39 16L19.22 16.56L18.97 17.12L18.56 17.75L18.2 18.16L17.75 18.56L17.2 18.92L16.64 19.19L16.16 19.34L15.44 19.47L9.28 19.52L8.88 19.72L8.59 20.08L8.52 20.32L8.5 20.56L8.64 21.01L8.96 21.34L9.2 21.45L9.44 21.5L15.04 21.5L15.76 21.45L16.64 21.29L17.36 21.05L18.16 20.68L18.61 20.4L19.28 19.89L20.09 19.04L20.77 18L21.12 17.2L21.31 16.56L21.49 15.36L21.45 14.16L21.2 13.04L20.72 11.91L20.21 11.12L19.82 10.64L19.24 10.08L18.73 9.68L18.16 9.32L17.52 9.01L16.88 8.78L16.16 8.6L15.44 8.52L9.52 8.5L9.5 4.48L9.47 4.24L9.31 3.92L9.04 3.66L8.72 3.52Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M3.5 9.5 H15 A5.5 5.5 0 0 1 15 20.5 H9.5"/><path d="M8.5 4.5 L3.5 9.5 L8.5 14.5" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M3.5 9.5 H15 A5.5 5.5 0 0 1 15 20.5 H9.5"/><path d="M8.5 4.5 L3.5 9.5 L8.5 14.5" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M3.5 9.5 H15 A5.5 5.5 0 0 1 15 20.5 H9.5"/><path d="M8.5 4.5 L3.5 9.5 L8.5 14.5" class="wm-a"/></svg>
@endswitch
