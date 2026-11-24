{{-- with icons "arrow-left-right" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "arrows-right-left". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M8.32 5.52L8.08 5.59L7.83 5.76L2.31 11.28L2.08 11.6L2 12L2.08 12.4L2.31 12.72L7.76 18.17L8.06 18.4L8.48 18.5L8.93 18.4L9.28 18.13L9.47 17.76L9.5 17.52L9.52 13.01L14.48 13.01L14.52 17.68L14.63 18L14.88 18.28L15.2 18.45L15.52 18.5L15.84 18.44L16.17 18.24L21.69 12.72L21.88 12.48L21.97 12.24L22 11.92L21.92 11.6L21.76 11.35L16.17 5.76L15.92 5.59L15.6 5.51L15.2 5.55L14.88 5.72L14.63 6L14.52 6.32L14.48 10.99L9.52 10.99L9.48 6.32L9.36 5.99L9.07 5.68L8.72 5.52Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M3 12 H21"/><path d="M8.5 6.5 L3 12 L8.5 17.5" class="wm-a"/><path d="M15.5 6.5 L21 12 L15.5 17.5" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M3 12 H21"/><path d="M8.5 6.5 L3 12 L8.5 17.5" class="wm-a"/><path d="M15.5 6.5 L21 12 L15.5 17.5" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M3 12 H21"/><path d="M8.5 6.5 L3 12 L8.5 17.5" class="wm-a"/><path d="M15.5 6.5 L21 12 L15.5 17.5" class="wm-a"/></svg>
@endswitch
