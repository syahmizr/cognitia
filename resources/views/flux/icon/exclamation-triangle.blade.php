{{-- with icons "alert-triangle" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "exclamation-triangle". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M10.27 4 A2 2 0 0 1 13.73 4 L21.53 17.5 A2 2 0 0 1 19.8 20.5 L4.2 20.5 A2 2 0 0 1 2.47 17.5 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M12 9 V13.5" stroke="currentColor" class="wm-a"/><path d="M12 16.75 V17.25" stroke="currentColor" class="wm-a"/><path d="M10.27 4 A2 2 0 0 1 13.73 4 L21.53 17.5 A2 2 0 0 1 19.8 20.5 L4.2 20.5 A2 2 0 0 1 2.47 17.5 Z"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M10.27 4 A2 2 0 0 1 13.73 4 L21.53 17.5 A2 2 0 0 1 19.8 20.5 L4.2 20.5 A2 2 0 0 1 2.47 17.5 Z"/><path d="M12 9 V13.5" class="wm-a"/><path d="M12 16.75 V17.25" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M10.27 4 A2 2 0 0 1 13.73 4 L21.53 17.5 A2 2 0 0 1 19.8 20.5 L4.2 20.5 A2 2 0 0 1 2.47 17.5 Z"/><path d="M12 9 V13.5" class="wm-a"/><path d="M12 16.75 V17.25" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M10.27 4 A2 2 0 0 1 13.73 4 L21.53 17.5 A2 2 0 0 1 19.8 20.5 L4.2 20.5 A2 2 0 0 1 2.47 17.5 Z"/><path d="M12 9 V13.5" class="wm-a"/><path d="M12 16.75 V17.25" class="wm-a"/></svg>
@endswitch
