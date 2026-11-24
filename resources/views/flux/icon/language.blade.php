{{-- with icons "language" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "language". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M7.12 2.08L6.88 2.22L6.72 2.37L6.52 2.8L6.48 4.99L2.4 5.01L2.16 5.06L1.9 5.2L1.68 5.43L1.55 5.68L1.5 5.92L1.53 6.24L1.62 6.48L1.84 6.75L2.08 6.91L2.32 6.98L3.12 7L3.22 7.04L3.76 8.65L4.44 10.08L4.88 10.8L5.36 11.48L6.3 12.56L5.68 12.95L5.04 13.27L3.68 13.79L2.64 14.07L2.32 14.27L2.15 14.48L2.04 14.72L2.02 15.2L2.1 15.44L2.27 15.68L2.48 15.85L2.72 15.96L3.2 15.98L4.24 15.71L5.04 15.44L5.92 15.07L6.64 14.71L7.92 13.91L8.88 14.5L9.6 14.86L10.32 15.16L11.28 15.48L11.68 15.48L12 15.37L12.28 15.12L12.45 14.8L12.5 14.48L12.44 14.16L12.31 13.92L12.08 13.69L11.84 13.56L10.48 13.07L9.41 12.48L9.98 11.76L10.4 11.12L11.09 9.76L11.5 8.64L11.87 7.04L11.92 7L12.72 6.98L12.96 6.89L13.19 6.72L13.38 6.48L13.49 6.16L13.49 5.84L13.42 5.6L13.12 5.22L12.88 5.08L12.64 5.01L8.56 5L8.5 4.88L8.5 2.96L8.4 2.56L8.16 2.25L7.84 2.06L7.44 2ZM5.31 7.04L5.36 7L9.76 7L9.82 7.04L9.47 8.4L9 9.52L8.38 10.56L7.84 11.24L7.39 10.8L6.96 10.28L6.2 9.12L5.62 7.92ZM17.12 10.08L16.8 10.29L16.57 10.64L12.57 20.64L12.5 21.04L12.57 21.36L12.7 21.6L12.85 21.76L13.28 21.98L13.76 21.97L14.16 21.75L14.4 21.44L15.6 18.51L19.36 18.5L19.44 18.54L20.57 21.36L20.7 21.6L20.96 21.84L21.2 21.95L21.52 22L21.84 21.94L22.23 21.68L22.43 21.36L22.5 20.96L22.4 20.56L18.4 10.56L18.16 10.25L17.84 10.06L17.44 10ZM17.51 13.76L18.6 16.48L16.4 16.5L17.44 13.84Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M2.5 6 H12.5"/><path d="M7.5 3 V6"/><path d="M11 6 C10.5 11 7.5 14 3 15"/><path d="M4 6 C5 10.75 8 13.5 11.5 14.5"/><path d="M13.5 21 L17.5 11 L21.5 21" class="wm-a"/><path d="M15 17.5 H20" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M2.5 6 H12.5"/><path d="M7.5 3 V6"/><path d="M11 6 C10.5 11 7.5 14 3 15"/><path d="M4 6 C5 10.75 8 13.5 11.5 14.5"/><path d="M13.5 21 L17.5 11 L21.5 21" class="wm-a"/><path d="M15 17.5 H20" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M2.5 6 H12.5"/><path d="M7.5 3 V6"/><path d="M11 6 C10.5 11 7.5 14 3 15"/><path d="M4 6 C5 10.75 8 13.5 11.5 14.5"/><path d="M13.5 21 L17.5 11 L21.5 21" class="wm-a"/><path d="M15 17.5 H20" class="wm-a"/></svg>
@endswitch
