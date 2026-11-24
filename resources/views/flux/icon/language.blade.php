{{-- with icons "language" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "language". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M2.5 6 H12.5"/><path d="M7.5 3 V6"/><path d="M11 6 C10.5 11 7.5 14 3 15"/><path d="M4 6 C5 10.75 8 13.5 11.5 14.5"/><path d="M13.5 21 L17.5 11 L21.5 21" class="wm-a"/><path d="M15 17.5 H20" class="wm-a"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M2.5 6 H12.5"/><path d="M7.5 3 V6"/><path d="M11 6 C10.5 11 7.5 14 3 15"/><path d="M4 6 C5 10.75 8 13.5 11.5 14.5"/><path d="M13.5 21 L17.5 11 L21.5 21" class="wm-a"/><path d="M15 17.5 H20" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M2.5 6 H12.5"/><path d="M7.5 3 V6"/><path d="M11 6 C10.5 11 7.5 14 3 15"/><path d="M4 6 C5 10.75 8 13.5 11.5 14.5"/><path d="M13.5 21 L17.5 11 L21.5 21" class="wm-a"/><path d="M15 17.5 H20" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M2.5 6 H12.5"/><path d="M7.5 3 V6"/><path d="M11 6 C10.5 11 7.5 14 3 15"/><path d="M4 6 C5 10.75 8 13.5 11.5 14.5"/><path d="M13.5 21 L17.5 11 L21.5 21" class="wm-a"/><path d="M15 17.5 H20" class="wm-a"/></svg>
@endswitch
