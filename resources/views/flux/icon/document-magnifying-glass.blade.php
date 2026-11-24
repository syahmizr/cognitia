{{-- with icons "file-search" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "document-magnifying-glass". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M14 2.5 H7 A2 2 0 0 0 5 4.5 V19.5 A2 2 0 0 0 7 21.5 H17 A2 2 0 0 0 19 19.5 V7.5 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M14 2.5 V6 A1.5 1.5 0 0 0 15.5 7.5 H19" stroke="currentColor" class="wm-a"/><path d="M14.5 13.75 A3.25 3.25 0 1 1 8 13.75 A3.25 3.25 0 1 1 14.5 13.75 Z" stroke="currentColor" class="wm-a"/><path d="M13.55 16.05 L16 18.5" stroke="currentColor" class="wm-a"/><path d="M14 2.5 H7 A2 2 0 0 0 5 4.5 V19.5 A2 2 0 0 0 7 21.5 H17 A2 2 0 0 0 19 19.5 V7.5 Z"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M14 2.5 H7 A2 2 0 0 0 5 4.5 V19.5 A2 2 0 0 0 7 21.5 H17 A2 2 0 0 0 19 19.5 V7.5 Z"/><path d="M14 2.5 V6 A1.5 1.5 0 0 0 15.5 7.5 H19" class="wm-a"/><path d="M14.5 13.75 A3.25 3.25 0 1 1 8 13.75 A3.25 3.25 0 1 1 14.5 13.75 Z" class="wm-a"/><path d="M13.55 16.05 L16 18.5" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M14 2.5 H7 A2 2 0 0 0 5 4.5 V19.5 A2 2 0 0 0 7 21.5 H17 A2 2 0 0 0 19 19.5 V7.5 Z"/><path d="M14 2.5 V6 A1.5 1.5 0 0 0 15.5 7.5 H19" class="wm-a"/><path d="M14.5 13.75 A3.25 3.25 0 1 1 8 13.75 A3.25 3.25 0 1 1 14.5 13.75 Z" class="wm-a"/><path d="M13.55 16.05 L16 18.5" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M14 2.5 H7 A2 2 0 0 0 5 4.5 V19.5 A2 2 0 0 0 7 21.5 H17 A2 2 0 0 0 19 19.5 V7.5 Z"/><path d="M14 2.5 V6 A1.5 1.5 0 0 0 15.5 7.5 H19" class="wm-a"/><path d="M14.5 13.75 A3.25 3.25 0 1 1 8 13.75 A3.25 3.25 0 1 1 14.5 13.75 Z" class="wm-a"/><path d="M13.55 16.05 L16 18.5" class="wm-a"/></svg>
@endswitch
