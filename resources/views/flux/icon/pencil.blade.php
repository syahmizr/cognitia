{{-- with icons "pencil" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "pencil". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M17.2 2.55L16.64 2.68L16.16 2.86L15.44 3.3L12.87 5.84L12.79 6L12.81 6.08L12.96 6.24L13.36 6.31L13.63 6.48L17.47 10.32L17.68 10.61L17.76 11.04L17.92 11.19L18 11.21L18.17 11.12L20.48 8.81L20.76 8.48L21.05 8L21.34 7.28L21.45 6.72L21.47 5.92L21.39 5.44L21.25 4.96L20.89 4.24L20.4 3.63L20 3.28L19.28 2.85L18.56 2.61L17.92 2.52ZM12.08 6.71L11.92 6.79L9.43 9.28L4.71 14L4.63 14.16L4.65 14.24L4.8 14.38L5.28 14.47L5.6 14.72L9.43 18.56L9.56 18.8L9.62 19.2L9.76 19.35L9.84 19.37L10.01 19.28L16.01 13.28L17.21 12.08L17.29 11.92L17.13 11.68L16.64 11.56L16.32 11.29L12.56 7.53L12.4 7.28L12.33 6.88L12.24 6.78ZM4.08 15.28L3.92 15.36L3.8 15.6L2.4 20.4L2.41 20.88L2.5 21.12L2.64 21.31L3.04 21.57L3.28 21.62L3.6 21.6L8.4 20.2L8.64 20.08L8.72 19.92L8.64 19.76L8.4 19.63L8.2 19.44L4.48 15.72L4.24 15.36Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M3.37 20.63 L4.97 15.15 L15.93 4.19 A2.75 2.75 0 0 1 19.81 8.07 L8.85 19.03 Z"/><path d="M4.97 15.15 L8.85 19.03" class="wm-a"/><path d="M13.1 7.01 L16.99 10.9" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M3.37 20.63 L4.97 15.15 L15.93 4.19 A2.75 2.75 0 0 1 19.81 8.07 L8.85 19.03 Z"/><path d="M4.97 15.15 L8.85 19.03" class="wm-a"/><path d="M13.1 7.01 L16.99 10.9" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M3.37 20.63 L4.97 15.15 L15.93 4.19 A2.75 2.75 0 0 1 19.81 8.07 L8.85 19.03 Z"/><path d="M4.97 15.15 L8.85 19.03" class="wm-a"/><path d="M13.1 7.01 L16.99 10.9" class="wm-a"/></svg>
@endswitch
