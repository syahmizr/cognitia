{{-- with icons "pencil" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "pencil". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M3.37 20.63 L4.97 15.15 L15.93 4.19 A2.75 2.75 0 0 1 19.81 8.07 L8.85 19.03 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M4.97 15.15 L8.85 19.03" stroke="currentColor" class="wm-a"/><path d="M13.1 7.01 L16.99 10.9" stroke="currentColor" class="wm-a"/><path d="M3.37 20.63 L4.97 15.15 L15.93 4.19 A2.75 2.75 0 0 1 19.81 8.07 L8.85 19.03 Z"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M3.37 20.63 L4.97 15.15 L15.93 4.19 A2.75 2.75 0 0 1 19.81 8.07 L8.85 19.03 Z"/><path d="M4.97 15.15 L8.85 19.03" class="wm-a"/><path d="M13.1 7.01 L16.99 10.9" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M3.37 20.63 L4.97 15.15 L15.93 4.19 A2.75 2.75 0 0 1 19.81 8.07 L8.85 19.03 Z"/><path d="M4.97 15.15 L8.85 19.03" class="wm-a"/><path d="M13.1 7.01 L16.99 10.9" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M3.37 20.63 L4.97 15.15 L15.93 4.19 A2.75 2.75 0 0 1 19.81 8.07 L8.85 19.03 Z"/><path d="M4.97 15.15 L8.85 19.03" class="wm-a"/><path d="M13.1 7.01 L16.99 10.9" class="wm-a"/></svg>
@endswitch
