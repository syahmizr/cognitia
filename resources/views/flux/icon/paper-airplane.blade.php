{{-- with icons "send" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "paper-airplane". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M20.64 2.07L2.64 9.07L2.31 9.28L2.06 9.68L2 10L2.06 10.32L2.24 10.64L2.48 10.85L9.68 14.2L9.84 14.12L9.88 14L9.75 13.52L9.79 13.28L9.92 13.03L15.92 7.02L16.16 6.83L16.48 6.75L16.8 6.81L17.04 6.99L17.19 7.2L17.25 7.52L17.17 7.84L16.98 8.08L10.97 14.08L10.64 14.23L10.4 14.24L10 14.12L9.88 14.16L9.82 14.24L9.82 14.4L13.1 21.44L13.35 21.76L13.68 21.94L14.08 21.99L14.4 21.91L14.72 21.69L14.9 21.44L21.93 3.36L21.99 3.12L21.97 2.8L21.89 2.56L21.73 2.32L21.52 2.15L21.28 2.04L21.04 2Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M21 3 L3 10 L10.5 13.5 L14 21 Z"/><path d="M10.5 13.5 L21 3" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M21 3 L3 10 L10.5 13.5 L14 21 Z"/><path d="M10.5 13.5 L21 3" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M21 3 L3 10 L10.5 13.5 L14 21 Z"/><path d="M10.5 13.5 L21 3" class="wm-a"/></svg>
@endswitch
