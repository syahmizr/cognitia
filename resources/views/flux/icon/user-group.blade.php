{{-- with icons "users" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "user-group". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M8.64 3.52L7.68 3.7L6.88 4.03L6.1 4.56L5.55 5.12L5.06 5.84L4.77 6.48L4.55 7.36L4.51 8.32L4.69 9.28L5.06 10.16L5.48 10.8L6.08 11.42L6.88 11.97L7.6 12.27L8.64 12.48L9.36 12.48L10.4 12.27L11.12 11.97L11.8 11.52L12.45 10.88L12.99 10.08L13.26 9.44L13.47 8.48L13.49 7.68L13.31 6.72L13.03 6L12.48 5.15L11.84 4.52L11.36 4.17L10.89 3.92L10.16 3.65L9.36 3.52ZM17.68 14.04L17.55 14.16L17.52 14.48L17.68 15.52L18.03 17.28L18.19 18.4L18.25 19.28L18.25 20.72L18.3 20.88L18.36 20.96L18.48 21L21.36 20.98L21.46 20.88L21.5 20.72L21.48 17.6L21.26 16.64L21 16.08L20.49 15.36L20.18 15.04L19.6 14.6L18.88 14.25L18.48 14.13L18.08 14.05ZM5.84 14.55L5.28 14.65L4.56 14.89L4.1 15.12L3.52 15.49L3.04 15.9L2.52 16.48L2 17.33L1.79 17.84L1.61 18.48L1.51 19.28L1.51 21.12L1.65 21.52L1.96 21.84L2.16 21.94L2.48 22L2.96 21.89L3.3 21.6L3.43 21.36L3.51 21.04L3.6 21L14.4 21L14.49 21.04L14.61 21.44L14.86 21.76L15.2 21.95L15.52 22L16 21.86L16.35 21.52L16.43 21.36L16.5 21.04L16.5 19.44L16.37 18.4L16.15 17.68L15.76 16.89L15.28 16.23L14.72 15.68L14.16 15.27L13.44 14.89L13.04 14.75L12 14.53L6.56 14.5Z" fill-rule="evenodd"/><path d="M15.2 2.08L14.56 2.24L14.15 2.4L13.9 2.56L13.61 2.96L13.54 3.28L13.56 3.52L13.69 3.84L14.21 4.56L14.59 5.2L14.89 5.92L15.1 6.64L15.19 7.2L15.25 8L15.17 8.96L14.98 9.84L14.99 10.16L15.05 10.4L15.28 10.72L15.68 10.95L15.92 11L16.4 10.98L16.96 10.89L17.92 10.57L18.56 10.2L19.2 9.66L19.82 8.88L20.24 8L20.41 7.36L20.5 6.48L20.41 5.6L20.23 4.96L20.02 4.48L19.74 4L19.14 3.28L18.64 2.86L17.76 2.36L16.96 2.11L16.4 2.02L15.92 2Z" fill-rule="evenodd" class="wm-a"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12.5 8 A3.5 3.5 0 1 1 5.5 8 A3.5 3.5 0 1 1 12.5 8 Z"/><path d="M2.5 21 V19.5 A4 4 0 0 1 6.5 15.5 H11.5 A4 4 0 0 1 15.5 19.5 V21"/><path d="M14.54 3.32 A3.5 3.5 0 1 1 15.97 10" class="wm-a"/><path d="M17.5 14 A4 4 0 0 1 21.5 18 V21" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12.5 8 A3.5 3.5 0 1 1 5.5 8 A3.5 3.5 0 1 1 12.5 8 Z"/><path d="M2.5 21 V19.5 A4 4 0 0 1 6.5 15.5 H11.5 A4 4 0 0 1 15.5 19.5 V21"/><path d="M14.54 3.32 A3.5 3.5 0 1 1 15.97 10" class="wm-a"/><path d="M17.5 14 A4 4 0 0 1 21.5 18 V21" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12.5 8 A3.5 3.5 0 1 1 5.5 8 A3.5 3.5 0 1 1 12.5 8 Z"/><path d="M2.5 21 V19.5 A4 4 0 0 1 6.5 15.5 H11.5 A4 4 0 0 1 15.5 19.5 V21"/><path d="M14.54 3.32 A3.5 3.5 0 1 1 15.97 10" class="wm-a"/><path d="M17.5 14 A4 4 0 0 1 21.5 18 V21" class="wm-a"/></svg>
@endswitch
