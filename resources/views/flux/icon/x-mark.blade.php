{{-- with icons "close" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "x-mark". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M5.76 5.03L5.52 5.12L5.31 5.28L5.05 5.68L5.01 6.16L5.17 6.56L10.59 12L5.23 17.36L5.05 17.68L5 18L5.08 18.4L5.28 18.69L5.6 18.92L5.92 19L6.32 18.95L6.64 18.77L12 13.41L17.36 18.77L17.68 18.95L18 19L18.4 18.92L18.69 18.72L18.92 18.4L19 18.08L18.95 17.68L18.77 17.36L13.41 12L18.77 6.64L18.95 6.32L19 6L18.92 5.6L18.72 5.31L18.4 5.08L18.08 5L17.68 5.05L17.36 5.23L12 10.59L6.64 5.23L6.24 5.03Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M6 6 L18 18"/><path d="M18 6 L6 18"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M6 6 L18 18"/><path d="M18 6 L6 18"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M6 6 L18 18"/><path d="M18 6 L6 18"/></svg>
@endswitch
