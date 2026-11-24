{{-- with icons "calendar-days" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "calendar-days". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M5 5 H19 A2 2 0 0 1 21 7 V19 A2 2 0 0 1 19 21 H5 A2 2 0 0 1 3 19 V7 A2 2 0 0 1 5 5 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M8 13.5 H8.01 M12 13.5 H12.01 M16 13.5 H16.01" stroke="currentColor" class="wm-a"/><path d="M8 17.5 H8.01 M12 17.5 H12.01 M16 17.5 H16.01" stroke="currentColor" class="wm-a"/><path d="M5 5 H19 A2 2 0 0 1 21 7 V19 A2 2 0 0 1 19 21 H5 A2 2 0 0 1 3 19 V7 A2 2 0 0 1 5 5 Z"/><path d="M3 10 H21"/><path d="M8 3 V7" class="wm-a"/><path d="M16 3 V7" class="wm-a"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M5 5 H19 A2 2 0 0 1 21 7 V19 A2 2 0 0 1 19 21 H5 A2 2 0 0 1 3 19 V7 A2 2 0 0 1 5 5 Z"/><path d="M3 10 H21"/><path d="M8 3 V7" class="wm-a"/><path d="M16 3 V7" class="wm-a"/><path d="M8 13.5 H8.01 M12 13.5 H12.01 M16 13.5 H16.01" class="wm-a"/><path d="M8 17.5 H8.01 M12 17.5 H12.01 M16 17.5 H16.01" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M5 5 H19 A2 2 0 0 1 21 7 V19 A2 2 0 0 1 19 21 H5 A2 2 0 0 1 3 19 V7 A2 2 0 0 1 5 5 Z"/><path d="M3 10 H21"/><path d="M8 3 V7" class="wm-a"/><path d="M16 3 V7" class="wm-a"/><path d="M8 13.5 H8.01 M12 13.5 H12.01 M16 13.5 H16.01" class="wm-a"/><path d="M8 17.5 H8.01 M12 17.5 H12.01 M16 17.5 H16.01" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M5 5 H19 A2 2 0 0 1 21 7 V19 A2 2 0 0 1 19 21 H5 A2 2 0 0 1 3 19 V7 A2 2 0 0 1 5 5 Z"/><path d="M3 10 H21"/><path d="M8 3 V7" class="wm-a"/><path d="M16 3 V7" class="wm-a"/><path d="M8 13.5 H8.01 M12 13.5 H12.01 M16 13.5 H16.01" class="wm-a"/><path d="M8 17.5 H8.01 M12 17.5 H12.01 M16 17.5 H16.01" class="wm-a"/></svg>
@endswitch
