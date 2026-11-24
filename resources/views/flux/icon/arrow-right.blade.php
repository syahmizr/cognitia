{{-- with icons "arrow-right" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "arrow-right". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M13.2 4.55L12.96 4.66L12.72 4.87L12.58 5.12L12.51 5.36L12.48 10.99L3.92 11L3.6 11.08L3.28 11.31L3.08 11.6L3 12L3.08 12.4L3.28 12.69L3.6 12.92L3.92 13L12.48 13.01L12.51 18.64L12.64 19.01L12.87 19.28L13.2 19.45L13.52 19.5L13.92 19.41L14.21 19.2L20.69 12.72L20.92 12.4L21 12L20.92 11.6L20.72 11.31L14.21 4.8L14 4.63L13.76 4.53L13.44 4.5Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4 12 H20"/><path d="M13.5 5.5 L20 12 L13.5 18.5" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4 12 H20"/><path d="M13.5 5.5 L20 12 L13.5 18.5" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4 12 H20"/><path d="M13.5 5.5 L20 12 L13.5 18.5" class="wm-a"/></svg>
@endswitch
