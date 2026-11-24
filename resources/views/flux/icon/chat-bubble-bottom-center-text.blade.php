{{-- with icons "message-square-text" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "chat-bubble-bottom-center-text". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M4.48 2.55L3.76 2.77L3.36 2.99L2.9 3.36L2.51 3.84L2.24 4.32L2.04 5.04L2 5.52L2 21.04L2.1 21.44L2.35 21.76L2.64 21.93L2.96 22L3.28 21.96L3.54 21.84L6.8 18.61L6.96 18.5L19.04 18.5L19.6 18.44L20.16 18.27L20.65 18L21.21 17.52L21.7 16.8L21.88 16.32L21.99 15.76L22 5.52L21.95 4.96L21.76 4.32L21.49 3.84L21.1 3.36L20.64 2.99L20.16 2.74L19.6 2.56L19.04 2.5L5.12 2.5ZM7.41 7.76L16.56 7.75L16.85 7.84L17.05 8L17.2 8.24L17.25 8.56L17.19 8.8L17.01 9.04L16.8 9.19L16.56 9.25L7.44 9.25L7.2 9.19L6.96 9.01L6.82 8.8L6.75 8.48L6.8 8.24L6.95 8L7.15 7.84ZM7.41 11.76L13.12 11.76L13.35 11.84L13.55 12L13.7 12.24L13.74 12.56L13.69 12.8L13.51 13.04L13.28 13.19L13.04 13.24L7.44 13.25L7.2 13.18L6.99 13.04L6.81 12.8L6.75 12.56L6.8 12.24L6.95 12L7.15 11.84Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M3 21 V5.5 A2 2 0 0 1 5 3.5 H19 A2 2 0 0 1 21 5.5 V15.5 A2 2 0 0 1 19 17.5 H6.5 Z"/><path d="M7.5 8.5 H16.5" class="wm-a"/><path d="M7.5 12.5 H13" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M3 21 V5.5 A2 2 0 0 1 5 3.5 H19 A2 2 0 0 1 21 5.5 V15.5 A2 2 0 0 1 19 17.5 H6.5 Z"/><path d="M7.5 8.5 H16.5" class="wm-a"/><path d="M7.5 12.5 H13" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M3 21 V5.5 A2 2 0 0 1 5 3.5 H19 A2 2 0 0 1 21 5.5 V15.5 A2 2 0 0 1 19 17.5 H6.5 Z"/><path d="M7.5 8.5 H16.5" class="wm-a"/><path d="M7.5 12.5 H13" class="wm-a"/></svg>
@endswitch
