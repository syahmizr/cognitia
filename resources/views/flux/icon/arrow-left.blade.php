{{-- with icons "arrow-left" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "arrow-left". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M10.16 4.56L9.79 4.8L3.28 11.31L3.08 11.6L3 12L3.08 12.4L3.28 12.69L9.79 19.2L10.16 19.44L10.56 19.5L10.88 19.42L11.2 19.21L11.39 18.96L11.49 18.64L11.52 13.01L20.08 13L20.4 12.92L20.72 12.69L20.92 12.4L21 12L20.92 11.6L20.72 11.31L20.4 11.08L20.08 11L11.52 10.99L11.48 5.28L11.28 4.88L10.96 4.61L10.56 4.5Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M20 12 H4"/><path d="M10.5 5.5 L4 12 L10.5 18.5" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M20 12 H4"/><path d="M10.5 5.5 L4 12 L10.5 18.5" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M20 12 H4"/><path d="M10.5 5.5 L4 12 L10.5 18.5" class="wm-a"/></svg>
@endswitch
