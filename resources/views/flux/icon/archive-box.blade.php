{{-- with icons "archive" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "archive-box". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4.5 3.5 H19.5 A1.5 1.5 0 0 1 21 5 V7 A1.5 1.5 0 0 1 19.5 8.5 H4.5 A1.5 1.5 0 0 1 3 7 V5 A1.5 1.5 0 0 1 4.5 3.5 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M4.5 8.5 V18.5 A2 2 0 0 0 6.5 20.5 H17.5 A2 2 0 0 0 19.5 18.5 V8.5 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M10 12.5 H14" stroke="currentColor" class="wm-a"/><path d="M4.5 3.5 H19.5 A1.5 1.5 0 0 1 21 5 V7 A1.5 1.5 0 0 1 19.5 8.5 H4.5 A1.5 1.5 0 0 1 3 7 V5 A1.5 1.5 0 0 1 4.5 3.5 Z"/><path d="M4.5 8.5 V18.5 A2 2 0 0 0 6.5 20.5 H17.5 A2 2 0 0 0 19.5 18.5 V8.5"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4.5 3.5 H19.5 A1.5 1.5 0 0 1 21 5 V7 A1.5 1.5 0 0 1 19.5 8.5 H4.5 A1.5 1.5 0 0 1 3 7 V5 A1.5 1.5 0 0 1 4.5 3.5 Z"/><path d="M4.5 8.5 V18.5 A2 2 0 0 0 6.5 20.5 H17.5 A2 2 0 0 0 19.5 18.5 V8.5"/><path d="M10 12.5 H14" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4.5 3.5 H19.5 A1.5 1.5 0 0 1 21 5 V7 A1.5 1.5 0 0 1 19.5 8.5 H4.5 A1.5 1.5 0 0 1 3 7 V5 A1.5 1.5 0 0 1 4.5 3.5 Z"/><path d="M4.5 8.5 V18.5 A2 2 0 0 0 6.5 20.5 H17.5 A2 2 0 0 0 19.5 18.5 V8.5"/><path d="M10 12.5 H14" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4.5 3.5 H19.5 A1.5 1.5 0 0 1 21 5 V7 A1.5 1.5 0 0 1 19.5 8.5 H4.5 A1.5 1.5 0 0 1 3 7 V5 A1.5 1.5 0 0 1 4.5 3.5 Z"/><path d="M4.5 8.5 V18.5 A2 2 0 0 0 6.5 20.5 H17.5 A2 2 0 0 0 19.5 18.5 V8.5"/><path d="M10 12.5 H14" class="wm-a"/></svg>
@endswitch
