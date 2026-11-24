{{-- with icons "bell" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "bell". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M11.04 4.07L10.24 4.23L9.6 4.43L8.48 4.95L7.76 5.43L7.03 6.08L6.48 6.7L6.07 7.28L5.68 8L5.26 9.12L5.03 10.32L4.99 16.16L3.59 18.08L3.5 18.56L3.55 18.8L3.66 19.04L4 19.36L4.24 19.46L4.48 19.5L19.44 19.5L19.76 19.46L20 19.36L20.24 19.17L20.4 18.93L20.49 18.64L20.48 18.32L20.31 17.92L19.01 16.16L18.97 10.32L18.87 9.68L18.67 8.88L18.32 8L18.02 7.44L17.47 6.64L16.73 5.84L16.08 5.32L15.04 4.7L14.24 4.37L13.04 4.08L12.24 4.01Z" fill-rule="evenodd"/><path d="M9.52 20.52L9.39 20.64L9.39 20.8L9.69 21.12L10.16 21.47L10.64 21.72L11.04 21.86L11.44 21.95L12 22L12.64 21.94L13.36 21.72L14.12 21.28L14.49 20.96L14.63 20.72L14.56 20.57L14.4 20.5Z" fill-rule="evenodd" class="wm-a"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M6 16.5 V11 A6 6 0 0 1 18 11 V16.5 L19.5 18.5 H4.5 Z"/><path d="M9.5 18.5 A2.5 2.5 0 0 0 14.5 18.5" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M6 16.5 V11 A6 6 0 0 1 18 11 V16.5 L19.5 18.5 H4.5 Z"/><path d="M9.5 18.5 A2.5 2.5 0 0 0 14.5 18.5" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M6 16.5 V11 A6 6 0 0 1 18 11 V16.5 L19.5 18.5 H4.5 Z"/><path d="M9.5 18.5 A2.5 2.5 0 0 0 14.5 18.5" class="wm-a"/></svg>
@endswitch
