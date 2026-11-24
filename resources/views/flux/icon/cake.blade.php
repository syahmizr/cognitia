{{-- with icons "cake" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "cake". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4 21 V13 A2 2 0 0 1 6 11 H18 A2 2 0 0 1 20 13 V21 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M12 2.5 C13 3.5 13.5 4.25 13.5 4.75 A1.5 1.5 0 0 1 10.5 4.75 C10.5 4.25 11 3.5 12 2.5 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd" class="wm-a"/><path d="M4 15 A2 2 0 0 0 8 15 A2 2 0 0 0 12 15 A2 2 0 0 0 16 15 A2 2 0 0 0 20 15" stroke="currentColor" class="wm-a"/><path d="M4 21 V13 A2 2 0 0 1 6 11 H18 A2 2 0 0 1 20 13 V21"/><path d="M2.5 21 H21.5"/><path d="M12 8.5 V11" class="wm-a"/><path d="M12 2.5 C13 3.5 13.5 4.25 13.5 4.75 A1.5 1.5 0 0 1 10.5 4.75 C10.5 4.25 11 3.5 12 2.5 Z" class="wm-a"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4 21 V13 A2 2 0 0 1 6 11 H18 A2 2 0 0 1 20 13 V21"/><path d="M2.5 21 H21.5"/><path d="M4 15 A2 2 0 0 0 8 15 A2 2 0 0 0 12 15 A2 2 0 0 0 16 15 A2 2 0 0 0 20 15" class="wm-a"/><path d="M12 8.5 V11" class="wm-a"/><path d="M12 2.5 C13 3.5 13.5 4.25 13.5 4.75 A1.5 1.5 0 0 1 10.5 4.75 C10.5 4.25 11 3.5 12 2.5 Z" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4 21 V13 A2 2 0 0 1 6 11 H18 A2 2 0 0 1 20 13 V21"/><path d="M2.5 21 H21.5"/><path d="M4 15 A2 2 0 0 0 8 15 A2 2 0 0 0 12 15 A2 2 0 0 0 16 15 A2 2 0 0 0 20 15" class="wm-a"/><path d="M12 8.5 V11" class="wm-a"/><path d="M12 2.5 C13 3.5 13.5 4.25 13.5 4.75 A1.5 1.5 0 0 1 10.5 4.75 C10.5 4.25 11 3.5 12 2.5 Z" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4 21 V13 A2 2 0 0 1 6 11 H18 A2 2 0 0 1 20 13 V21"/><path d="M2.5 21 H21.5"/><path d="M4 15 A2 2 0 0 0 8 15 A2 2 0 0 0 12 15 A2 2 0 0 0 16 15 A2 2 0 0 0 20 15" class="wm-a"/><path d="M12 8.5 V11" class="wm-a"/><path d="M12 2.5 C13 3.5 13.5 4.25 13.5 4.75 A1.5 1.5 0 0 1 10.5 4.75 C10.5 4.25 11 3.5 12 2.5 Z" class="wm-a"/></svg>
@endswitch
