{{-- with icons "chevron-right" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "chevron-right". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M8.72 5.04L8.31 5.28L8.05 5.68L8.01 6.16L8.17 6.56L13.59 12L8.17 17.44L8.05 17.68L8 17.92L8.03 18.24L8.12 18.48L8.31 18.72L8.48 18.85L8.72 18.96L9.04 19L9.36 18.93L9.69 18.72L15.68 12.73L15.92 12.4L16 12L15.92 11.6L15.69 11.28L9.69 5.28L9.44 5.1L9.2 5.02Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M9 6 L15 12 L9 18"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M9 6 L15 12 L9 18"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M9 6 L15 12 L9 18"/></svg>
@endswitch
