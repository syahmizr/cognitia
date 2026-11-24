{{-- with icons "mail-open" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "envelope-open". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M2.5 10 L12 16.5 L21.5 10 V19 A2 2 0 0 1 19.5 21 H4.5 A2 2 0 0 1 2.5 19 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M2.5 10 L12 16.5 L21.5 10" stroke="currentColor" class="wm-a"/><path d="M12 3.5 L21.5 10 V19 A2 2 0 0 1 19.5 21 H4.5 A2 2 0 0 1 2.5 19 V10 Z"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12 3.5 L21.5 10 V19 A2 2 0 0 1 19.5 21 H4.5 A2 2 0 0 1 2.5 19 V10 Z"/><path d="M2.5 10 L12 16.5 L21.5 10" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12 3.5 L21.5 10 V19 A2 2 0 0 1 19.5 21 H4.5 A2 2 0 0 1 2.5 19 V10 Z"/><path d="M2.5 10 L12 16.5 L21.5 10" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12 3.5 L21.5 10 V19 A2 2 0 0 1 19.5 21 H4.5 A2 2 0 0 1 2.5 19 V10 Z"/><path d="M2.5 10 L12 16.5 L21.5 10" class="wm-a"/></svg>
@endswitch
