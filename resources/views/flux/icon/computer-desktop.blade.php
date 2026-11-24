{{-- with icons "monitor" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "computer-desktop". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4 3.5 H20 A2 2 0 0 1 22 5.5 V14.5 A2 2 0 0 1 20 16.5 H4 A2 2 0 0 1 2 14.5 V5.5 A2 2 0 0 1 4 3.5 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M12 16.5 V21" stroke="currentColor" class="wm-a"/><path d="M8 21 H16" stroke="currentColor" class="wm-a"/><path d="M4 3.5 H20 A2 2 0 0 1 22 5.5 V14.5 A2 2 0 0 1 20 16.5 H4 A2 2 0 0 1 2 14.5 V5.5 A2 2 0 0 1 4 3.5 Z"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4 3.5 H20 A2 2 0 0 1 22 5.5 V14.5 A2 2 0 0 1 20 16.5 H4 A2 2 0 0 1 2 14.5 V5.5 A2 2 0 0 1 4 3.5 Z"/><path d="M12 16.5 V21" class="wm-a"/><path d="M8 21 H16" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4 3.5 H20 A2 2 0 0 1 22 5.5 V14.5 A2 2 0 0 1 20 16.5 H4 A2 2 0 0 1 2 14.5 V5.5 A2 2 0 0 1 4 3.5 Z"/><path d="M12 16.5 V21" class="wm-a"/><path d="M8 21 H16" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4 3.5 H20 A2 2 0 0 1 22 5.5 V14.5 A2 2 0 0 1 20 16.5 H4 A2 2 0 0 1 2 14.5 V5.5 A2 2 0 0 1 4 3.5 Z"/><path d="M12 16.5 V21" class="wm-a"/><path d="M8 21 H16" class="wm-a"/></svg>
@endswitch
