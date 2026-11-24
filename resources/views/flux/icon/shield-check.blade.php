{{-- with icons "shield-check" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "shield-check". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M11.84 1.52L4.16 4.56L3.92 4.69L3.72 4.88L3.58 5.12L3.5 5.44L3.5 12L3.54 12.88L3.63 13.68L3.8 14.48L4.03 15.28L4.3 16L4.65 16.72L5.12 17.52L5.68 18.29L6.11 18.8L6.81 19.52L7.46 20.08L8.32 20.72L8.96 21.14L10 21.71L11.6 22.42L12 22.5L12.32 22.44L12.96 22.19L14.24 21.59L15.68 20.72L16.64 20L17.6 19.12L18.3 18.32L18.98 17.36L19.47 16.48L19.92 15.44L20.16 14.64L20.35 13.76L20.46 12.88L20.5 12L20.5 5.52L20.45 5.2L20.34 4.96L20.16 4.75L19.92 4.59L12.4 1.58L12.16 1.52ZM15.25 8.8L15.52 8.75L15.68 8.78L15.91 8.88L16.09 9.04L16.19 9.2L16.25 9.44L16.22 9.68L16.12 9.92L11.59 14.96L11.28 15.19L10.88 15.24L10.64 15.16L10.48 15.04L8.08 12.64L7.82 12.32L7.76 11.92L7.82 11.68L7.93 11.52L8.24 11.3L8.48 11.25L8.72 11.29L9.04 11.48L10.8 13.24L10.88 13.3L11.04 13.3L14.91 9.04Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12 21.5 C7.5 19.8 4.5 16.5 4.5 12 V5.5 L12 2.5 L19.5 5.5 V12 C19.5 16.5 16.5 19.8 12 21.5 Z"/><path d="M8.5 12 L11 14.5 L15.5 9.5" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12 21.5 C7.5 19.8 4.5 16.5 4.5 12 V5.5 L12 2.5 L19.5 5.5 V12 C19.5 16.5 16.5 19.8 12 21.5 Z"/><path d="M8.5 12 L11 14.5 L15.5 9.5" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12 21.5 C7.5 19.8 4.5 16.5 4.5 12 V5.5 L12 2.5 L19.5 5.5 V12 C19.5 16.5 16.5 19.8 12 21.5 Z"/><path d="M8.5 12 L11 14.5 L15.5 9.5" class="wm-a"/></svg>
@endswitch
