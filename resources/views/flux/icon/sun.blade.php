{{-- with icons "sun" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "sun". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M16.5 12 A4.5 4.5 0 1 1 7.5 12 A4.5 4.5 0 1 1 16.5 12 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M12 4 L12 2 M17.66 6.34 L19.07 4.93 M20 12 L22 12 M17.66 17.66 L19.07 19.07 M12 20 L12 22 M6.34 17.66 L4.93 19.07 M4 12 L2 12 M6.34 6.34 L4.93 4.93" stroke="currentColor" class="wm-a"/><path d="M16.5 12 A4.5 4.5 0 1 1 7.5 12 A4.5 4.5 0 1 1 16.5 12 Z"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M16.5 12 A4.5 4.5 0 1 1 7.5 12 A4.5 4.5 0 1 1 16.5 12 Z"/><path d="M12 4 L12 2 M17.66 6.34 L19.07 4.93 M20 12 L22 12 M17.66 17.66 L19.07 19.07 M12 20 L12 22 M6.34 17.66 L4.93 19.07 M4 12 L2 12 M6.34 6.34 L4.93 4.93" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M16.5 12 A4.5 4.5 0 1 1 7.5 12 A4.5 4.5 0 1 1 16.5 12 Z"/><path d="M12 4 L12 2 M17.66 6.34 L19.07 4.93 M20 12 L22 12 M17.66 17.66 L19.07 19.07 M12 20 L12 22 M6.34 17.66 L4.93 19.07 M4 12 L2 12 M6.34 6.34 L4.93 4.93" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M16.5 12 A4.5 4.5 0 1 1 7.5 12 A4.5 4.5 0 1 1 16.5 12 Z"/><path d="M12 4 L12 2 M17.66 6.34 L19.07 4.93 M20 12 L22 12 M17.66 17.66 L19.07 19.07 M12 20 L12 22 M6.34 17.66 L4.93 19.07 M4 12 L2 12 M6.34 6.34 L4.93 4.93" class="wm-a"/></svg>
@endswitch
