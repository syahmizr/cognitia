{{-- with icons "message-circle" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "chat-bubble-left". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M11.92 1.52L10.56 1.69L9.76 1.88L8.96 2.15L7.92 2.61L6.96 3.17L6.16 3.77L5.6 4.26L4.96 4.93L4.26 5.84L3.51 7.12L3.02 8.32L2.81 9.04L2.6 10.08L2.5 11.44L2.58 12.72L2.82 14L3.22 15.2L3.6 16.08L1.52 21.28L1.51 21.6L1.59 21.92L1.83 22.24L2.08 22.41L2.4 22.49L2.8 22.45L7.92 20.4L9.12 20.91L9.92 21.16L11.04 21.39L11.92 21.48L13.04 21.48L13.92 21.4L14.96 21.19L16 20.86L16.88 20.49L17.84 19.95L18.58 19.44L19.36 18.77L20.03 18.08L20.66 17.28L21.17 16.48L21.59 15.68L22 14.64L22.29 13.52L22.43 12.72L22.5 11.84L22.47 10.72L22.29 9.44L22.13 8.8L21.84 7.92L21.37 6.88L20.63 5.68L19.76 4.62L19.04 3.93L17.84 3.04L16.72 2.43L15.6 1.99L14.16 1.64L12.88 1.51Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M8 19.29 A9 9 0 1 0 4.71 16 L2.5 21.5 Z"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M8 19.29 A9 9 0 1 0 4.71 16 L2.5 21.5 Z"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M8 19.29 A9 9 0 1 0 4.71 16 L2.5 21.5 Z"/></svg>
@endswitch
