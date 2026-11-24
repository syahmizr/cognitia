{{-- with icons "lightbulb" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "light-bulb". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M9 15.5 C9 13.75 5 12.25 5 9 A7 7 0 0 1 19 9 C19 12.25 15 13.75 15 15.5 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M9 15.5 H15 V19 A2 2 0 0 1 13 21 H11 A2 2 0 0 1 9 19 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M12 15.5 V12.5 M9.75 10.25 L12 12.5 L14.25 10.25" stroke="currentColor" class="wm-a"/><path d="M9 15.5 C9 13.75 5 12.25 5 9 A7 7 0 0 1 19 9 C19 12.25 15 13.75 15 15.5 Z"/><path d="M9 15.5 V19 A2 2 0 0 0 11 21 H13 A2 2 0 0 0 15 19 V15.5"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M9 15.5 C9 13.75 5 12.25 5 9 A7 7 0 0 1 19 9 C19 12.25 15 13.75 15 15.5 Z"/><path d="M9 15.5 V19 A2 2 0 0 0 11 21 H13 A2 2 0 0 0 15 19 V15.5"/><path d="M12 15.5 V12.5 M9.75 10.25 L12 12.5 L14.25 10.25" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M9 15.5 C9 13.75 5 12.25 5 9 A7 7 0 0 1 19 9 C19 12.25 15 13.75 15 15.5 Z"/><path d="M9 15.5 V19 A2 2 0 0 0 11 21 H13 A2 2 0 0 0 15 19 V15.5"/><path d="M12 15.5 V12.5 M9.75 10.25 L12 12.5 L14.25 10.25" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M9 15.5 C9 13.75 5 12.25 5 9 A7 7 0 0 1 19 9 C19 12.25 15 13.75 15 15.5 Z"/><path d="M9 15.5 V19 A2 2 0 0 0 11 21 H13 A2 2 0 0 0 15 19 V15.5"/><path d="M12 15.5 V12.5 M9.75 10.25 L12 12.5 L14.25 10.25" class="wm-a"/></svg>
@endswitch
