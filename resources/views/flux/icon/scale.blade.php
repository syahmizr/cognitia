{{-- with icons "scale" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "scale". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M2 13.5 H8 A3 3 0 0 1 2 13.5 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd" class="wm-a"/><path d="M16 13.5 H22 A3 3 0 0 1 16 13.5 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd" class="wm-a"/><path d="M12 3 V21"/><path d="M7.5 21 H16.5"/><path d="M5 6.5 H19"/><path d="M5 6.5 L2.5 13.5 M5 6.5 L7.5 13.5 M19 6.5 L16.5 13.5 M19 6.5 L21.5 13.5" class="wm-a"/><path d="M2 13.5 H8 A3 3 0 0 1 2 13.5 Z" class="wm-a"/><path d="M16 13.5 H22 A3 3 0 0 1 16 13.5 Z" class="wm-a"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12 3 V21"/><path d="M7.5 21 H16.5"/><path d="M5 6.5 H19"/><path d="M5 6.5 L2.5 13.5 M5 6.5 L7.5 13.5 M19 6.5 L16.5 13.5 M19 6.5 L21.5 13.5" class="wm-a"/><path d="M2 13.5 H8 A3 3 0 0 1 2 13.5 Z" class="wm-a"/><path d="M16 13.5 H22 A3 3 0 0 1 16 13.5 Z" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12 3 V21"/><path d="M7.5 21 H16.5"/><path d="M5 6.5 H19"/><path d="M5 6.5 L2.5 13.5 M5 6.5 L7.5 13.5 M19 6.5 L16.5 13.5 M19 6.5 L21.5 13.5" class="wm-a"/><path d="M2 13.5 H8 A3 3 0 0 1 2 13.5 Z" class="wm-a"/><path d="M16 13.5 H22 A3 3 0 0 1 16 13.5 Z" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12 3 V21"/><path d="M7.5 21 H16.5"/><path d="M5 6.5 H19"/><path d="M5 6.5 L2.5 13.5 M5 6.5 L7.5 13.5 M19 6.5 L16.5 13.5 M19 6.5 L21.5 13.5" class="wm-a"/><path d="M2 13.5 H8 A3 3 0 0 1 2 13.5 Z" class="wm-a"/><path d="M16 13.5 H22 A3 3 0 0 1 16 13.5 Z" class="wm-a"/></svg>
@endswitch
