{{-- with icons "file-text" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "document-text". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M6.72 1.51L6.16 1.62L5.6 1.85L4.95 2.32L4.53 2.8L4.31 3.2L4.05 4L4 4.56L4.01 19.68L4.06 20.08L4.2 20.56L4.48 21.12L4.94 21.68L5.6 22.15L6.4 22.44L6.96 22.5L17.2 22.49L17.84 22.38L18.48 22.11L19.05 21.68L19.41 21.28L19.77 20.64L19.96 19.92L20 19.36L20 8.16L19.96 8L19.84 7.88L19.68 7.88L19.36 8.16L19.04 8.25L15.28 8.23L14.64 8.08L14.21 7.84L13.92 7.6L13.66 7.28L13.44 6.9L13.27 6.24L13.25 2.48L13.34 2.16L13.59 1.84L13.61 1.76L13.59 1.68L13.44 1.53ZM14.88 2.16L14.79 2.24L14.74 2.4L14.75 6L14.8 6.25L14.96 6.51L15.2 6.68L15.6 6.75L18.96 6.75L19.12 6.73L19.23 6.64L19.31 6.48L19.23 6.32L15.2 2.29L15.04 2.16ZM8.2 8.32L8.48 8.25L11.2 8.28L11.44 8.4L11.66 8.64L11.75 8.96L11.72 9.2L11.52 9.54L11.31 9.68L11.12 9.74L8.32 9.73L8.08 9.62L7.92 9.47L7.81 9.28L7.76 9.04L7.85 8.64L8 8.45ZM8.2 12.32L8.48 12.25L15.6 12.26L15.84 12.33L16.08 12.53L16.22 12.8L16.24 13.04L16.19 13.28L16.04 13.52L15.84 13.67L15.6 13.74L8.4 13.74L8.16 13.67L7.96 13.52L7.84 13.35L7.76 13.12L7.76 12.88L7.84 12.65L8 12.45ZM8.2 16.32L8.48 16.25L15.6 16.26L15.84 16.33L16.08 16.53L16.22 16.8L16.24 17.04L16.19 17.28L16.04 17.52L15.84 17.67L15.6 17.74L8.4 17.74L8.16 17.67L7.96 17.52L7.84 17.35L7.76 17.12L7.76 16.88L7.84 16.65L8 16.45Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M14 2.5 H7 A2 2 0 0 0 5 4.5 V19.5 A2 2 0 0 0 7 21.5 H17 A2 2 0 0 0 19 19.5 V7.5 Z"/><path d="M14 2.5 V6 A1.5 1.5 0 0 0 15.5 7.5 H19" class="wm-a"/><path d="M8.5 9 H11" class="wm-a"/><path d="M8.5 13 H15.5" class="wm-a"/><path d="M8.5 17 H15.5" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M14 2.5 H7 A2 2 0 0 0 5 4.5 V19.5 A2 2 0 0 0 7 21.5 H17 A2 2 0 0 0 19 19.5 V7.5 Z"/><path d="M14 2.5 V6 A1.5 1.5 0 0 0 15.5 7.5 H19" class="wm-a"/><path d="M8.5 9 H11" class="wm-a"/><path d="M8.5 13 H15.5" class="wm-a"/><path d="M8.5 17 H15.5" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M14 2.5 H7 A2 2 0 0 0 5 4.5 V19.5 A2 2 0 0 0 7 21.5 H17 A2 2 0 0 0 19 19.5 V7.5 Z"/><path d="M14 2.5 V6 A1.5 1.5 0 0 0 15.5 7.5 H19" class="wm-a"/><path d="M8.5 9 H11" class="wm-a"/><path d="M8.5 13 H15.5" class="wm-a"/><path d="M8.5 17 H15.5" class="wm-a"/></svg>
@endswitch
