{{-- with icons "link" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "link". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M11.29 17.66 L9.35 19.6 A3.5 3.5 0 0 1 4.4 14.65 L8.29 10.76 A3.5 3.5 0 0 1 13.63 11.23"/><path d="M12.71 6.34 L14.65 4.4 A3.5 3.5 0 0 1 19.6 9.35 L15.71 13.24 A3.5 3.5 0 0 1 10.37 12.77" class="wm-a"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M11.29 17.66 L9.35 19.6 A3.5 3.5 0 0 1 4.4 14.65 L8.29 10.76 A3.5 3.5 0 0 1 13.63 11.23"/><path d="M12.71 6.34 L14.65 4.4 A3.5 3.5 0 0 1 19.6 9.35 L15.71 13.24 A3.5 3.5 0 0 1 10.37 12.77" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M11.29 17.66 L9.35 19.6 A3.5 3.5 0 0 1 4.4 14.65 L8.29 10.76 A3.5 3.5 0 0 1 13.63 11.23"/><path d="M12.71 6.34 L14.65 4.4 A3.5 3.5 0 0 1 19.6 9.35 L15.71 13.24 A3.5 3.5 0 0 1 10.37 12.77" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M11.29 17.66 L9.35 19.6 A3.5 3.5 0 0 1 4.4 14.65 L8.29 10.76 A3.5 3.5 0 0 1 13.63 11.23"/><path d="M12.71 6.34 L14.65 4.4 A3.5 3.5 0 0 1 19.6 9.35 L15.71 13.24 A3.5 3.5 0 0 1 10.37 12.77" class="wm-a"/></svg>
@endswitch
