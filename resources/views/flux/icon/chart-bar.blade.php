{{-- with icons "chart-bar" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "chart-bar". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4.5 20.5 V13.5 A1.5 1.5 0 0 1 6 12 H9.5 V5.5 A1.5 1.5 0 0 1 11 4 H13 A1.5 1.5 0 0 1 14.5 5.5 V8.5 H18 A1.5 1.5 0 0 1 19.5 10 V20.5 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M2.5 20.5 H21.5" stroke="currentColor" class="wm-a"/><path d="M4.5 20.5 V13.5 A1.5 1.5 0 0 1 6 12 H9.5 V5.5 A1.5 1.5 0 0 1 11 4 H13 A1.5 1.5 0 0 1 14.5 5.5 V8.5 H18 A1.5 1.5 0 0 1 19.5 10 V20.5"/><path d="M9.5 12 V20.5 M14.5 8.5 V20.5"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4.5 20.5 V13.5 A1.5 1.5 0 0 1 6 12 H9.5 V5.5 A1.5 1.5 0 0 1 11 4 H13 A1.5 1.5 0 0 1 14.5 5.5 V8.5 H18 A1.5 1.5 0 0 1 19.5 10 V20.5"/><path d="M9.5 12 V20.5 M14.5 8.5 V20.5"/><path d="M2.5 20.5 H21.5" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4.5 20.5 V13.5 A1.5 1.5 0 0 1 6 12 H9.5 V5.5 A1.5 1.5 0 0 1 11 4 H13 A1.5 1.5 0 0 1 14.5 5.5 V8.5 H18 A1.5 1.5 0 0 1 19.5 10 V20.5"/><path d="M9.5 12 V20.5 M14.5 8.5 V20.5"/><path d="M2.5 20.5 H21.5" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4.5 20.5 V13.5 A1.5 1.5 0 0 1 6 12 H9.5 V5.5 A1.5 1.5 0 0 1 11 4 H13 A1.5 1.5 0 0 1 14.5 5.5 V8.5 H18 A1.5 1.5 0 0 1 19.5 10 V20.5"/><path d="M9.5 12 V20.5 M14.5 8.5 V20.5"/><path d="M2.5 20.5 H21.5" class="wm-a"/></svg>
@endswitch
