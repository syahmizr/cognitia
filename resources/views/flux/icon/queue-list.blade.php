{{-- with icons "list" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "queue-list". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M9 6 H21"/><path d="M9 12 H21"/><path d="M9 18 H21"/><path d="M5 6 A0.75 0.75 0 1 1 3.5 6 A0.75 0.75 0 1 1 5 6 Z M4 6 H4.5" class="wm-a"/><path d="M5 12 A0.75 0.75 0 1 1 3.5 12 A0.75 0.75 0 1 1 5 12 Z M4 12 H4.5" class="wm-a"/><path d="M5 18 A0.75 0.75 0 1 1 3.5 18 A0.75 0.75 0 1 1 5 18 Z M4 18 H4.5" class="wm-a"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M9 6 H21"/><path d="M9 12 H21"/><path d="M9 18 H21"/><path d="M5 6 A0.75 0.75 0 1 1 3.5 6 A0.75 0.75 0 1 1 5 6 Z M4 6 H4.5" class="wm-a"/><path d="M5 12 A0.75 0.75 0 1 1 3.5 12 A0.75 0.75 0 1 1 5 12 Z M4 12 H4.5" class="wm-a"/><path d="M5 18 A0.75 0.75 0 1 1 3.5 18 A0.75 0.75 0 1 1 5 18 Z M4 18 H4.5" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M9 6 H21"/><path d="M9 12 H21"/><path d="M9 18 H21"/><path d="M5 6 A0.75 0.75 0 1 1 3.5 6 A0.75 0.75 0 1 1 5 6 Z M4 6 H4.5" class="wm-a"/><path d="M5 12 A0.75 0.75 0 1 1 3.5 12 A0.75 0.75 0 1 1 5 12 Z M4 12 H4.5" class="wm-a"/><path d="M5 18 A0.75 0.75 0 1 1 3.5 18 A0.75 0.75 0 1 1 5 18 Z M4 18 H4.5" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M9 6 H21"/><path d="M9 12 H21"/><path d="M9 18 H21"/><path d="M5 6 A0.75 0.75 0 1 1 3.5 6 A0.75 0.75 0 1 1 5 6 Z M4 6 H4.5" class="wm-a"/><path d="M5 12 A0.75 0.75 0 1 1 3.5 12 A0.75 0.75 0 1 1 5 12 Z M4 12 H4.5" class="wm-a"/><path d="M5 18 A0.75 0.75 0 1 1 3.5 18 A0.75 0.75 0 1 1 5 18 Z M4 18 H4.5" class="wm-a"/></svg>
@endswitch
