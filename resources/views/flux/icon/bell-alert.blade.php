{{-- with icons "bell-ring" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "bell-alert". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M6 16.5 V11 A6 6 0 0 1 18 11 V16.5 L19.5 18.5 H4.5 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M2.5 9.5 A10 10 0 0 1 5.5 3.5" stroke="currentColor" class="wm-s"/><path d="M21.5 9.5 A10 10 0 0 0 18.5 3.5" stroke="currentColor" class="wm-s"/><path d="M6 16.5 V11 A6 6 0 0 1 18 11 V16.5 L19.5 18.5 H4.5 Z"/><path d="M9.5 18.5 A2.5 2.5 0 0 0 14.5 18.5" class="wm-a"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M6 16.5 V11 A6 6 0 0 1 18 11 V16.5 L19.5 18.5 H4.5 Z"/><path d="M9.5 18.5 A2.5 2.5 0 0 0 14.5 18.5" class="wm-a"/><path d="M2.5 9.5 A10 10 0 0 1 5.5 3.5" class="wm-s"/><path d="M21.5 9.5 A10 10 0 0 0 18.5 3.5" class="wm-s"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M6 16.5 V11 A6 6 0 0 1 18 11 V16.5 L19.5 18.5 H4.5 Z"/><path d="M9.5 18.5 A2.5 2.5 0 0 0 14.5 18.5" class="wm-a"/><path d="M2.5 9.5 A10 10 0 0 1 5.5 3.5" class="wm-s"/><path d="M21.5 9.5 A10 10 0 0 0 18.5 3.5" class="wm-s"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M6 16.5 V11 A6 6 0 0 1 18 11 V16.5 L19.5 18.5 H4.5 Z"/><path d="M9.5 18.5 A2.5 2.5 0 0 0 14.5 18.5" class="wm-a"/><path d="M2.5 9.5 A10 10 0 0 1 5.5 3.5" class="wm-s"/><path d="M21.5 9.5 A10 10 0 0 0 18.5 3.5" class="wm-s"/></svg>
@endswitch
