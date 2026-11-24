{{-- with icons "home" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "home-modern". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M11.68 2.55L11.28 2.79L2 10.12L1.76 10.33L1.6 10.57L1.5 10.96L1.6 11.44L1.85 11.76L2.24 11.96L2.64 11.99L2.96 11.88L3.92 11.16L4 11.2L4 19.04L4.05 19.52L4.2 20.08L4.35 20.4L4.64 20.85L5.12 21.33L5.68 21.69L6.08 21.85L6.56 21.96L7.04 22L17.12 21.99L17.92 21.85L18.64 21.51L19.27 20.96L19.69 20.32L19.85 19.92L19.95 19.52L19.99 19.2L20 11.18L20.08 11.16L21.04 11.88L21.36 11.99L21.68 11.98L22.04 11.84L22.35 11.52L22.49 11.12L22.46 10.72L22.32 10.43L22.08 10.19L12.72 2.79L12.48 2.63L12.24 2.53L11.92 2.51ZM10.6 14.56L11.04 14.5L13.28 14.53L13.6 14.63L13.89 14.8L14.08 14.96L14.31 15.28L14.44 15.6L14.5 16L14.48 20.98L9.68 21L9.51 20.96L9.52 15.76L9.69 15.28L9.92 14.97L10.24 14.71Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M2.5 11 L12 3.5 L21.5 11"/><path d="M5 9.5 V19 A2 2 0 0 0 7 21 H17 A2 2 0 0 0 19 19 V9.5"/><path d="M9.5 21 V16 A1.5 1.5 0 0 1 11 14.5 H13 A1.5 1.5 0 0 1 14.5 16 V21" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M2.5 11 L12 3.5 L21.5 11"/><path d="M5 9.5 V19 A2 2 0 0 0 7 21 H17 A2 2 0 0 0 19 19 V9.5"/><path d="M9.5 21 V16 A1.5 1.5 0 0 1 11 14.5 H13 A1.5 1.5 0 0 1 14.5 16 V21" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M2.5 11 L12 3.5 L21.5 11"/><path d="M5 9.5 V19 A2 2 0 0 0 7 21 H17 A2 2 0 0 0 19 19 V9.5"/><path d="M9.5 21 V16 A1.5 1.5 0 0 1 11 14.5 H13 A1.5 1.5 0 0 1 14.5 16 V21" class="wm-a"/></svg>
@endswitch
