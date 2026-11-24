{{-- with icons "menu" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "bars-2". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M3.28 5.02L2.96 5.16L2.67 5.44L2.53 5.76L2.5 6.08L2.58 6.4L2.8 6.71L3.12 6.92L3.44 7L20.56 7L20.88 6.92L21.2 6.71L21.42 6.4L21.5 6.08L21.45 5.68L21.27 5.36L20.96 5.11L20.56 5ZM3.28 11.02L2.96 11.16L2.67 11.44L2.53 11.76L2.5 12.08L2.58 12.4L2.8 12.71L3.12 12.92L3.44 13L20.56 13L20.88 12.92L21.2 12.71L21.42 12.4L21.5 12.08L21.45 11.68L21.27 11.36L20.96 11.11L20.56 11ZM3.28 17.02L2.96 17.16L2.67 17.44L2.53 17.76L2.5 18.08L2.58 18.4L2.8 18.71L3.12 18.92L3.44 19L20.56 19L20.88 18.92L21.2 18.71L21.42 18.4L21.5 18.08L21.45 17.68L21.27 17.36L20.96 17.11L20.56 17Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M3.5 6 H20.5"/><path d="M3.5 12 H20.5"/><path d="M3.5 18 H20.5"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M3.5 6 H20.5"/><path d="M3.5 12 H20.5"/><path d="M3.5 18 H20.5"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M3.5 6 H20.5"/><path d="M3.5 12 H20.5"/><path d="M3.5 18 H20.5"/></svg>
@endswitch
