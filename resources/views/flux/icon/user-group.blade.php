{{-- with icons "users" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "user-group". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12.5 8 A3.5 3.5 0 1 1 5.5 8 A3.5 3.5 0 1 1 12.5 8 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M2.5 21 V19.5 A4 4 0 0 1 6.5 15.5 H11.5 A4 4 0 0 1 15.5 19.5 V21 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M13.69 3.87 A3.5 3.5 0 1 1 14.97 9.85 A6.25 6.25 0 0 0 13.69 3.87 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd" class="wm-a"/><path d="M17.5 14 A4 4 0 0 1 21.5 18 V21 H18.25 V19.5 C18.25 17.25 17.5 15.5 17.5 14 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M14.54 3.32 A3.5 3.5 0 1 1 15.97 10" stroke="currentColor" class="wm-a"/><path d="M17.5 14 A4 4 0 0 1 21.5 18 V21" stroke="currentColor" class="wm-a"/><path d="M12.5 8 A3.5 3.5 0 1 1 5.5 8 A3.5 3.5 0 1 1 12.5 8 Z"/><path d="M2.5 21 V19.5 A4 4 0 0 1 6.5 15.5 H11.5 A4 4 0 0 1 15.5 19.5 V21"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12.5 8 A3.5 3.5 0 1 1 5.5 8 A3.5 3.5 0 1 1 12.5 8 Z"/><path d="M2.5 21 V19.5 A4 4 0 0 1 6.5 15.5 H11.5 A4 4 0 0 1 15.5 19.5 V21"/><path d="M14.54 3.32 A3.5 3.5 0 1 1 15.97 10" class="wm-a"/><path d="M17.5 14 A4 4 0 0 1 21.5 18 V21" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12.5 8 A3.5 3.5 0 1 1 5.5 8 A3.5 3.5 0 1 1 12.5 8 Z"/><path d="M2.5 21 V19.5 A4 4 0 0 1 6.5 15.5 H11.5 A4 4 0 0 1 15.5 19.5 V21"/><path d="M14.54 3.32 A3.5 3.5 0 1 1 15.97 10" class="wm-a"/><path d="M17.5 14 A4 4 0 0 1 21.5 18 V21" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12.5 8 A3.5 3.5 0 1 1 5.5 8 A3.5 3.5 0 1 1 12.5 8 Z"/><path d="M2.5 21 V19.5 A4 4 0 0 1 6.5 15.5 H11.5 A4 4 0 0 1 15.5 19.5 V21"/><path d="M14.54 3.32 A3.5 3.5 0 1 1 15.97 10" class="wm-a"/><path d="M17.5 14 A4 4 0 0 1 21.5 18 V21" class="wm-a"/></svg>
@endswitch
