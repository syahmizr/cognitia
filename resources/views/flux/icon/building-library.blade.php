{{-- with icons "landmark" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "building-library". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M3 9 L12 3.5 L21 9 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M6 13 V17 M10 13 V17 M14 13 V17 M18 13 V17" stroke="currentColor" class="wm-a"/><path d="M3 9 L12 3.5 L21 9 Z"/><path d="M3 21 H21"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M3 9 L12 3.5 L21 9 Z"/><path d="M6 13 V17 M10 13 V17 M14 13 V17 M18 13 V17" class="wm-a"/><path d="M3 21 H21"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M3 9 L12 3.5 L21 9 Z"/><path d="M6 13 V17 M10 13 V17 M14 13 V17 M18 13 V17" class="wm-a"/><path d="M3 21 H21"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M3 9 L12 3.5 L21 9 Z"/><path d="M6 13 V17 M10 13 V17 M14 13 V17 M18 13 V17" class="wm-a"/><path d="M3 21 H21"/></svg>
@endswitch
