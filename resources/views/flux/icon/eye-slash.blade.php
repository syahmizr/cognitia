{{-- with icons "eye-off" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "eye-slash". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M9.02 5.49 C9.97 5.17 10.97 5 12 5 C16 5 19.5 7.5 21.5 12 C20.87 13.42 20.09 14.64 19.19 15.65 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M14.98 18.51 C14.03 18.83 13.03 19 12 19 C8 19 4.5 16.5 2.5 12 C3.13 10.58 3.91 9.36 4.81 8.35 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M3 3 L21 21" stroke="currentColor" class="wm-s"/><path d="M9.85 5.25 C10.54 5.08 11.26 5 12 5 C16 5 19.5 7.5 21.5 12 C20.98 13.16 20.37 14.19 19.67 15.07"/><path d="M14.15 18.75 C13.46 18.92 12.74 19 12 19 C8 19 4.5 16.5 2.5 12 C3.02 10.84 3.63 9.81 4.33 8.93"/><path d="M9 12 A3 3 0 0 0 12 15" class="wm-a"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M10.14 5.19 C10.74 5.06 11.36 5 12 5 C16 5 19.5 7.5 21.5 12 C21.02 13.07 20.46 14.03 19.82 14.87"/><path d="M13.86 18.81 C13.26 18.94 12.64 19 12 19 C8 19 4.5 16.5 2.5 12 C2.98 10.93 3.54 9.97 4.18 9.13"/><path d="M12.78 14.9 A3 3 0 0 1 9.1 11.22" class="wm-a"/><path d="M11.22 9.1 A3 3 0 0 1 14.9 12.78" class="wm-a"/><path d="M3 3 L21 21" class="wm-s"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M10.14 5.19 C10.74 5.06 11.36 5 12 5 C16 5 19.5 7.5 21.5 12 C21.02 13.07 20.46 14.03 19.82 14.87"/><path d="M13.86 18.81 C13.26 18.94 12.64 19 12 19 C8 19 4.5 16.5 2.5 12 C2.98 10.93 3.54 9.97 4.18 9.13"/><path d="M12.78 14.9 A3 3 0 0 1 9.1 11.22" class="wm-a"/><path d="M11.22 9.1 A3 3 0 0 1 14.9 12.78" class="wm-a"/><path d="M3 3 L21 21" class="wm-s"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M10.14 5.19 C10.74 5.06 11.36 5 12 5 C16 5 19.5 7.5 21.5 12 C21.02 13.07 20.46 14.03 19.82 14.87"/><path d="M13.86 18.81 C13.26 18.94 12.64 19 12 19 C8 19 4.5 16.5 2.5 12 C2.98 10.93 3.54 9.97 4.18 9.13"/><path d="M12.78 14.9 A3 3 0 0 1 9.1 11.22" class="wm-a"/><path d="M11.22 9.1 A3 3 0 0 1 14.9 12.78" class="wm-a"/><path d="M3 3 L21 21" class="wm-s"/></svg>
@endswitch
