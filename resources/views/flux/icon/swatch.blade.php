{{-- with icons "palette" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "swatch". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12 2.5 A9.5 9.5 0 0 1 21.5 12 C21.5 14.5 20 15.5 18 15.5 C16.5 15.5 15.5 16.5 15.5 18 C15.5 20 14.5 21.5 12 21.5 A9.5 9.5 0 0 1 12 2.5 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M8.98 14.4 A0.88 0.88 0 1 1 7.23 14.4 A0.88 0.88 0 1 1 8.98 14.4 Z" stroke="currentColor" class="wm-a"/><path d="M9.63 8.75 A0.88 0.88 0 1 1 7.88 8.75 A0.88 0.88 0 1 1 9.63 8.75 Z" stroke="currentColor" class="wm-a"/><path d="M15.28 8.1 A0.88 0.88 0 1 1 13.53 8.1 A0.88 0.88 0 1 1 15.28 8.1 Z" stroke="currentColor" class="wm-a"/><path d="M12 2.5 A9.5 9.5 0 0 1 21.5 12 C21.5 14.5 20 15.5 18 15.5 C16.5 15.5 15.5 16.5 15.5 18 C15.5 20 14.5 21.5 12 21.5 A9.5 9.5 0 0 1 12 2.5 Z"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12 2.5 A9.5 9.5 0 0 1 21.5 12 C21.5 14.5 20 15.5 18 15.5 C16.5 15.5 15.5 16.5 15.5 18 C15.5 20 14.5 21.5 12 21.5 A9.5 9.5 0 0 1 12 2.5 Z"/><path d="M8.98 14.4 A0.88 0.88 0 1 1 7.23 14.4 A0.88 0.88 0 1 1 8.98 14.4 Z" class="wm-a"/><path d="M9.63 8.75 A0.88 0.88 0 1 1 7.88 8.75 A0.88 0.88 0 1 1 9.63 8.75 Z" class="wm-a"/><path d="M15.28 8.1 A0.88 0.88 0 1 1 13.53 8.1 A0.88 0.88 0 1 1 15.28 8.1 Z" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12 2.5 A9.5 9.5 0 0 1 21.5 12 C21.5 14.5 20 15.5 18 15.5 C16.5 15.5 15.5 16.5 15.5 18 C15.5 20 14.5 21.5 12 21.5 A9.5 9.5 0 0 1 12 2.5 Z"/><path d="M8.98 14.4 A0.88 0.88 0 1 1 7.23 14.4 A0.88 0.88 0 1 1 8.98 14.4 Z" class="wm-a"/><path d="M9.63 8.75 A0.88 0.88 0 1 1 7.88 8.75 A0.88 0.88 0 1 1 9.63 8.75 Z" class="wm-a"/><path d="M15.28 8.1 A0.88 0.88 0 1 1 13.53 8.1 A0.88 0.88 0 1 1 15.28 8.1 Z" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12 2.5 A9.5 9.5 0 0 1 21.5 12 C21.5 14.5 20 15.5 18 15.5 C16.5 15.5 15.5 16.5 15.5 18 C15.5 20 14.5 21.5 12 21.5 A9.5 9.5 0 0 1 12 2.5 Z"/><path d="M8.98 14.4 A0.88 0.88 0 1 1 7.23 14.4 A0.88 0.88 0 1 1 8.98 14.4 Z" class="wm-a"/><path d="M9.63 8.75 A0.88 0.88 0 1 1 7.88 8.75 A0.88 0.88 0 1 1 9.63 8.75 Z" class="wm-a"/><path d="M15.28 8.1 A0.88 0.88 0 1 1 13.53 8.1 A0.88 0.88 0 1 1 15.28 8.1 Z" class="wm-a"/></svg>
@endswitch
