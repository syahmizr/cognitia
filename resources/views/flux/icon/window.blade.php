{{-- with icons "app-window" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "window". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M3.6 3.04L2.96 3.19L2.56 3.37L2.1 3.68L1.77 4L1.33 4.64L1.13 5.12L1.02 5.68L1.01 18.24L1.13 18.88L1.33 19.36L1.68 19.9L2.08 20.3L2.56 20.63L3.04 20.84L3.44 20.94L4 21L20 21L20.72 20.91L21.36 20.67L21.92 20.3L22.3 19.92L22.63 19.44L22.84 18.96L22.94 18.56L23 18.08L23 6L22.91 5.28L22.67 4.64L22.3 4.08L21.92 3.7L21.6 3.47L21.12 3.22L20.56 3.06L20 3L4.08 3ZM5.6 6L6.08 6.01L6.4 6.09L6.72 6.32L6.93 6.64L7 6.96L6.93 7.36L6.72 7.68L6.4 7.91L6 8L5.52 8L5.2 7.95L4.8 7.71L4.57 7.36L4.51 6.88L4.57 6.64L4.71 6.4L4.88 6.22L5.12 6.08ZM9.6 6L10.08 6.01L10.4 6.09L10.72 6.32L10.93 6.64L11 6.96L10.93 7.36L10.72 7.68L10.4 7.91L10 8L9.52 8L9.2 7.95L8.8 7.71L8.57 7.36L8.51 6.88L8.57 6.64L8.71 6.4L8.88 6.22L9.12 6.08ZM13.6 6L14.08 6.01L14.4 6.09L14.72 6.32L14.93 6.64L15 6.96L14.93 7.36L14.72 7.68L14.4 7.91L14 8L13.52 8L13.2 7.95L12.8 7.71L12.57 7.36L12.51 6.88L12.57 6.64L12.71 6.4L12.88 6.22L13.12 6.08ZM3.02 11.04L3.2 11L20.96 11.01L21 11.12L21 17.84L20.94 18.32L20.75 18.64L20.48 18.87L20.24 18.96L19.92 19L4.16 19L3.68 18.94L3.44 18.81L3.25 18.64L3.1 18.4L3.01 18.08Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4 4 H20 A2 2 0 0 1 22 6 V18 A2 2 0 0 1 20 20 H4 A2 2 0 0 1 2 18 V6 A2 2 0 0 1 4 4 Z"/><path d="M2 10 H22"/><path d="M5.5 7 H6" class="wm-a"/><path d="M9.5 7 H10" class="wm-a"/><path d="M13.5 7 H14" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4 4 H20 A2 2 0 0 1 22 6 V18 A2 2 0 0 1 20 20 H4 A2 2 0 0 1 2 18 V6 A2 2 0 0 1 4 4 Z"/><path d="M2 10 H22"/><path d="M5.5 7 H6" class="wm-a"/><path d="M9.5 7 H10" class="wm-a"/><path d="M13.5 7 H14" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4 4 H20 A2 2 0 0 1 22 6 V18 A2 2 0 0 1 20 20 H4 A2 2 0 0 1 2 18 V6 A2 2 0 0 1 4 4 Z"/><path d="M2 10 H22"/><path d="M5.5 7 H6" class="wm-a"/><path d="M9.5 7 H10" class="wm-a"/><path d="M13.5 7 H14" class="wm-a"/></svg>
@endswitch
