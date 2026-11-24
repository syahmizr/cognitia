{{-- with icons "message-circle-more" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "chat-bubble-left-ellipsis". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M11.92 1.52L10.48 1.71L9.76 1.88L9.04 2.12L7.92 2.61L6.96 3.18L6.27 3.68L5.68 4.19L4.96 4.94L4.21 5.92L3.48 7.2L3.02 8.32L2.74 9.36L2.54 10.64L2.5 11.44L2.58 12.72L2.8 13.92L3.04 14.72L3.6 16.08L1.53 21.28L1.51 21.6L1.59 21.92L1.76 22.17L2.08 22.41L2.4 22.49L2.8 22.45L7.92 20.4L9.12 20.91L9.92 21.16L10.96 21.38L11.92 21.48L13.04 21.48L14 21.38L15.04 21.17L15.95 20.88L16.88 20.49L17.76 20L18.64 19.39L19.33 18.8L20.08 18.02L20.64 17.31L21.17 16.48L21.58 15.68L21.99 14.64L22.31 13.44L22.43 12.72L22.5 11.84L22.47 10.72L22.27 9.36L21.84 7.92L21.37 6.88L20.69 5.76L19.78 4.64L19.04 3.93L17.84 3.04L16.72 2.43L15.6 1.99L14.16 1.64L12.88 1.51ZM7.6 10.32L8 10.25L8.56 10.39L8.9 10.64L9.08 10.88L9.19 11.12L9.24 11.6L9.1 12.08L8.8 12.45L8.4 12.68L8 12.75L7.44 12.61L7.07 12.32L6.83 11.92L6.75 11.52L6.77 11.28L6.88 10.96L7.12 10.62L7.36 10.43ZM12.11 10.32L12.48 10.25L12.8 10.29L13.04 10.38L13.4 10.64L13.69 11.12L13.74 11.6L13.6 12.08L13.28 12.47L12.88 12.69L12.48 12.75L12 12.64L11.6 12.36L11.33 11.92L11.25 11.52L11.27 11.28L11.38 10.96L11.68 10.56ZM16.61 10.32L17.12 10.26L17.58 10.4L17.97 10.72L18.19 11.12L18.24 11.6L18.1 12.08L17.84 12.42L17.6 12.59L17.36 12.69L16.96 12.75L16.48 12.63L16.06 12.32L15.83 11.92L15.75 11.52L15.77 11.28L15.88 10.96L16.16 10.58Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M8 19.29 A9 9 0 1 0 4.71 16 L2.5 21.5 Z"/><path d="M8 11.5 H8.01 M12.5 11.5 H12.51 M17 11.5 H17.01" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M8 19.29 A9 9 0 1 0 4.71 16 L2.5 21.5 Z"/><path d="M8 11.5 H8.01 M12.5 11.5 H12.51 M17 11.5 H17.01" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M8 19.29 A9 9 0 1 0 4.71 16 L2.5 21.5 Z"/><path d="M8 11.5 H8.01 M12.5 11.5 H12.51 M17 11.5 H17.01" class="wm-a"/></svg>
@endswitch
