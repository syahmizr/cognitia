{{-- with icons "id-card" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "identification". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4 4 H20 A2 2 0 0 1 22 6 V18 A2 2 0 0 1 20 20 H4 A2 2 0 0 1 2 18 V6 A2 2 0 0 1 4 4 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M10.5 10 A2 2 0 1 1 6.5 10 A2 2 0 1 1 10.5 10 Z" stroke="currentColor" class="wm-a"/><path d="M5 20 V18.5 A2.5 2.5 0 0 1 7.5 16 H9.5 A2.5 2.5 0 0 1 12 18.5 V20" stroke="currentColor" class="wm-a"/><path d="M14.5 10 H18.5" stroke="currentColor" class="wm-a"/><path d="M14.5 14 H17" stroke="currentColor" class="wm-a"/><path d="M4 4 H20 A2 2 0 0 1 22 6 V18 A2 2 0 0 1 20 20 H4 A2 2 0 0 1 2 18 V6 A2 2 0 0 1 4 4 Z"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4 4 H20 A2 2 0 0 1 22 6 V18 A2 2 0 0 1 20 20 H4 A2 2 0 0 1 2 18 V6 A2 2 0 0 1 4 4 Z"/><path d="M10.5 10 A2 2 0 1 1 6.5 10 A2 2 0 1 1 10.5 10 Z" class="wm-a"/><path d="M5 20 V18.5 A2.5 2.5 0 0 1 7.5 16 H9.5 A2.5 2.5 0 0 1 12 18.5 V20" class="wm-a"/><path d="M14.5 10 H18.5" class="wm-a"/><path d="M14.5 14 H17" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4 4 H20 A2 2 0 0 1 22 6 V18 A2 2 0 0 1 20 20 H4 A2 2 0 0 1 2 18 V6 A2 2 0 0 1 4 4 Z"/><path d="M10.5 10 A2 2 0 1 1 6.5 10 A2 2 0 1 1 10.5 10 Z" class="wm-a"/><path d="M5 20 V18.5 A2.5 2.5 0 0 1 7.5 16 H9.5 A2.5 2.5 0 0 1 12 18.5 V20" class="wm-a"/><path d="M14.5 10 H18.5" class="wm-a"/><path d="M14.5 14 H17" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4 4 H20 A2 2 0 0 1 22 6 V18 A2 2 0 0 1 20 20 H4 A2 2 0 0 1 2 18 V6 A2 2 0 0 1 4 4 Z"/><path d="M10.5 10 A2 2 0 1 1 6.5 10 A2 2 0 1 1 10.5 10 Z" class="wm-a"/><path d="M5 20 V18.5 A2.5 2.5 0 0 1 7.5 16 H9.5 A2.5 2.5 0 0 1 12 18.5 V20" class="wm-a"/><path d="M14.5 10 H18.5" class="wm-a"/><path d="M14.5 14 H17" class="wm-a"/></svg>
@endswitch
