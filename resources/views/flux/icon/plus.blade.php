{{-- with icons "plus" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "plus". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M11.68 4.05L11.44 4.17L11.2 4.4L11.07 4.64L11.01 4.88L11 10.96L10.96 11L4.88 11.01L4.53 11.12L4.24 11.35L4.05 11.68L4 12L4.05 12.32L4.24 12.65L4.53 12.88L4.88 12.99L10.96 13L11 13.04L11.01 19.12L11.12 19.47L11.35 19.76L11.68 19.95L12 20L12.32 19.95L12.65 19.76L12.88 19.47L12.99 19.12L13 13.04L13.04 13L19.12 12.99L19.47 12.88L19.76 12.65L19.95 12.32L20 12L19.95 11.68L19.76 11.35L19.47 11.12L19.12 11.01L13.04 11L13 10.96L12.98 4.8L12.8 4.4L12.48 4.12L12.08 4Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12 5 V19"/><path d="M5 12 H19"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12 5 V19"/><path d="M5 12 H19"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12 5 V19"/><path d="M5 12 H19"/></svg>
@endswitch
