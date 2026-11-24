{{-- with icons "file-down" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "document-arrow-down". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M6.72 1.51L6.16 1.62L5.6 1.85L4.95 2.32L4.53 2.8L4.31 3.2L4.05 4L4 4.56L4.01 19.68L4.06 20.08L4.2 20.56L4.48 21.12L4.94 21.68L5.6 22.15L6.4 22.44L6.96 22.5L17.2 22.49L17.84 22.38L18.48 22.11L19.05 21.68L19.41 21.28L19.77 20.64L19.96 19.92L20 19.36L20 8.16L19.96 8L19.84 7.88L19.68 7.88L19.36 8.16L19.04 8.25L15.28 8.23L14.64 8.08L14.21 7.84L13.92 7.6L13.66 7.28L13.44 6.9L13.27 6.24L13.25 2.48L13.34 2.16L13.59 1.84L13.61 1.76L13.59 1.68L13.44 1.53ZM14.88 2.16L14.79 2.24L14.74 2.4L14.75 6L14.8 6.25L14.96 6.51L15.2 6.68L15.6 6.75L18.96 6.75L19.12 6.73L19.23 6.64L19.31 6.48L19.23 6.32L15.2 2.29L15.04 2.16ZM11.74 10.8L12 10.75L12.32 10.82L12.59 11.04L12.73 11.36L12.75 15.68L12.83 15.84L12.96 15.89L13.09 15.84L14.48 14.46L14.8 14.28L15.12 14.26L15.44 14.4L15.66 14.64L15.75 14.96L15.68 15.31L15.46 15.6L12.49 18.56L12.24 18.71L12 18.75L11.68 18.68L11.42 18.48L8.48 15.54L8.32 15.31L8.25 15.04L8.34 14.64L8.56 14.4L8.88 14.26L9.2 14.28L9.52 14.46L10.91 15.84L11.04 15.89L11.2 15.81L11.25 15.68L11.25 11.44L11.31 11.2L11.41 11.04Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M14 2.5 H7 A2 2 0 0 0 5 4.5 V19.5 A2 2 0 0 0 7 21.5 H17 A2 2 0 0 0 19 19.5 V7.5 Z"/><path d="M14 2.5 V6 A1.5 1.5 0 0 0 15.5 7.5 H19" class="wm-a"/><path d="M12 11.5 V18" class="wm-a"/><path d="M9 15 L12 18 L15 15" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M14 2.5 H7 A2 2 0 0 0 5 4.5 V19.5 A2 2 0 0 0 7 21.5 H17 A2 2 0 0 0 19 19.5 V7.5 Z"/><path d="M14 2.5 V6 A1.5 1.5 0 0 0 15.5 7.5 H19" class="wm-a"/><path d="M12 11.5 V18" class="wm-a"/><path d="M9 15 L12 18 L15 15" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M14 2.5 H7 A2 2 0 0 0 5 4.5 V19.5 A2 2 0 0 0 7 21.5 H17 A2 2 0 0 0 19 19.5 V7.5 Z"/><path d="M14 2.5 V6 A1.5 1.5 0 0 0 15.5 7.5 H19" class="wm-a"/><path d="M12 11.5 V18" class="wm-a"/><path d="M9 15 L12 18 L15 15" class="wm-a"/></svg>
@endswitch
