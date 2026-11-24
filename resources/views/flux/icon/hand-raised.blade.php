{{-- with icons "hand" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "hand-raised". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M2.5 11 A2 2 0 0 1 6.5 11 V7 A2 2 0 0 1 10.5 7 V5 A2 2 0 0 1 14.5 5 V6.5 A2 2 0 0 1 18.5 6.5 V13.27 A2 2 0 0 1 20.91 16.41 L17.29 20.04 A5 5 0 0 1 13.75 21.5 H8 A5.5 5.5 0 0 1 2.5 16 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M6.5 12.5 V11 A2 2 0 0 0 2.5 11 V16 A5.5 5.5 0 0 0 8 21.5 H13.75 A5 5 0 0 0 17.29 20.04 L20.91 16.41 A2 2 0 0 0 18.5 13.27 V6.5 A2 2 0 0 0 14.5 6.5 V11.5"/><path d="M6.5 12.5 V7 A2 2 0 0 1 10.5 7 V11.5"/><path d="M10.5 11.5 V5 A2 2 0 0 1 14.5 5 V11.5"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M6.5 12.5 V11 A2 2 0 0 0 2.5 11 V16 A5.5 5.5 0 0 0 8 21.5 H13.75 A5 5 0 0 0 17.29 20.04 L20.91 16.41 A2 2 0 0 0 18.5 13.27 V6.5 A2 2 0 0 0 14.5 6.5 V11.5"/><path d="M6.5 12.5 V7 A2 2 0 0 1 10.5 7 V11.5"/><path d="M10.5 11.5 V5 A2 2 0 0 1 14.5 5 V11.5"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M6.5 12.5 V11 A2 2 0 0 0 2.5 11 V16 A5.5 5.5 0 0 0 8 21.5 H13.75 A5 5 0 0 0 17.29 20.04 L20.91 16.41 A2 2 0 0 0 18.5 13.27 V6.5 A2 2 0 0 0 14.5 6.5 V11.5"/><path d="M6.5 12.5 V7 A2 2 0 0 1 10.5 7 V11.5"/><path d="M10.5 11.5 V5 A2 2 0 0 1 14.5 5 V11.5"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M6.5 12.5 V11 A2 2 0 0 0 2.5 11 V16 A5.5 5.5 0 0 0 8 21.5 H13.75 A5 5 0 0 0 17.29 20.04 L20.91 16.41 A2 2 0 0 0 18.5 13.27 V6.5 A2 2 0 0 0 14.5 6.5 V11.5"/><path d="M6.5 12.5 V7 A2 2 0 0 1 10.5 7 V11.5"/><path d="M10.5 11.5 V5 A2 2 0 0 1 14.5 5 V11.5"/></svg>
@endswitch
