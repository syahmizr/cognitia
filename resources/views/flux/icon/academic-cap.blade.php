{{-- with icons "graduation-cap" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "academic-cap". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12 4.5 L21 9 L12 13.5 L3 9 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M7 11 V16 C7 18 9.25 19.5 12 19.5 C14.75 19.5 17 18 17 16 V11 L12 13.5 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M21 9 V14.5" stroke="currentColor" class="wm-a"/><path d="M12 4.5 L21 9 L12 13.5 L3 9 Z"/><path d="M7 11 V16 C7 18 9.25 19.5 12 19.5 C14.75 19.5 17 18 17 16 V11"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12 4.5 L21 9 L12 13.5 L3 9 Z"/><path d="M7 11 V16 C7 18 9.25 19.5 12 19.5 C14.75 19.5 17 18 17 16 V11"/><path d="M21 9 V14.5" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12 4.5 L21 9 L12 13.5 L3 9 Z"/><path d="M7 11 V16 C7 18 9.25 19.5 12 19.5 C14.75 19.5 17 18 17 16 V11"/><path d="M21 9 V14.5" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12 4.5 L21 9 L12 13.5 L3 9 Z"/><path d="M7 11 V16 C7 18 9.25 19.5 12 19.5 C14.75 19.5 17 18 17 16 V11"/><path d="M21 9 V14.5" class="wm-a"/></svg>
@endswitch
