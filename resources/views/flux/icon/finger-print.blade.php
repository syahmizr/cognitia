{{-- with icons "fingerprint" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "finger-print". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M11.52 1.52L10.56 1.63L9.36 1.94L8.24 2.41L7.09 3.12L6.24 3.81L5.38 4.72L4.56 5.87L4.02 6.88L3.49 8.24L3.26 9.12L3.1 10L3.02 10.88L3 18.08L3.05 18.32L3.17 18.56L3.36 18.77L3.6 18.92L3.84 18.99L4.08 19L4.48 18.88L4.83 18.56L4.99 18.16L5.02 10.96L5.22 9.52L5.41 8.8L5.82 7.76L6.24 6.96L6.73 6.24L7.28 5.6L7.84 5.07L8.48 4.59L9.12 4.21L9.68 3.96L10.48 3.69L11.28 3.54L12.16 3.5L13.04 3.59L13.92 3.81L14.72 4.13L15.48 4.56L15.92 4.88L16.64 5.51L17.28 6.25L17.86 7.12L18.36 8.16L18.7 9.2L18.89 10.08L18.98 10.96L19 14L19.08 14.4L19.23 14.64L19.44 14.83L19.68 14.95L20 15L20.32 14.95L20.56 14.83L20.77 14.64L20.92 14.4L21 14L21 11.44L20.95 10.4L20.77 9.28L20.46 8.08L19.98 6.88L19.56 6.08L18.88 5.05L18.04 4.08L17.2 3.34L16.56 2.88L15.52 2.3L14.56 1.91L13.44 1.63L12.24 1.5ZM11.68 5.52L11.04 5.61L10.24 5.88L9.52 6.29L8.72 6.96L8.08 7.77L7.72 8.4L7.41 9.12L7.1 10.32L7 11.52L7 16.48L7.04 17.44L7.16 18.32L7.41 19.44L7.68 20.32L8.1 21.44L8.4 21.8L8.8 21.98L9.2 21.98L9.6 21.8L9.9 21.44L10 21.04L9.96 20.72L9.58 19.68L9.31 18.8L9.13 18L9.04 17.28L9 16.48L9 11.52L9.06 10.72L9.31 9.76L9.7 8.96L10.16 8.35L10.64 7.95L11.04 7.72L11.52 7.55L11.92 7.5L12.4 7.54L12.87 7.68L13.28 7.89L13.68 8.2L14.02 8.56L14.49 9.28L14.7 9.76L14.86 10.32L14.96 10.88L15 11.52L15 16L15.08 16.4L15.28 16.69L15.52 16.88L15.84 16.99L16.16 16.99L16.47 16.88L16.69 16.72L16.88 16.48L16.99 16.16L16.98 10.96L16.84 10L16.72 9.52L16.28 8.4L15.92 7.77L15.35 7.04L14.94 6.64L14.32 6.18L13.6 5.82L12.96 5.61L12.48 5.53ZM11.68 10.05L11.44 10.17L11.2 10.4L11.07 10.64L11 10.96L11.01 15.44L11.04 16.16L11.21 17.44L11.44 18.4L11.68 19.12L12.06 20L12.36 20.56L12.72 21.12L12.96 21.34L13.28 21.48L13.68 21.48L14 21.37L14.28 21.12L14.45 20.8L14.49 20.4L14.41 20.08L13.86 19.12L13.54 18.4L13.3 17.6L13.13 16.8L13.01 15.44L12.98 10.8L12.8 10.4L12.48 10.12L12.08 10ZM19.76 17.03L19.44 17.17L19.2 17.4L18.66 18.56L18.31 19.2L17.88 19.76L17.28 20.31L17.1 20.56L17 20.96L17.07 21.36L17.28 21.69L17.6 21.92L17.92 22L18.32 21.95L18.56 21.83L18.96 21.51L19.56 20.88L19.92 20.39L20.5 19.36L20.97 18.24L21 17.92L20.95 17.68L20.77 17.36L20.48 17.12L20.16 17.01Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4 18 V11.5 A8 9 0 0 1 20 11.5 V14"/><path d="M9 21 C8.5 19.75 8 18.25 8 16.5 V11.5 A4 5 0 0 1 16 11.5 V16" class="wm-a"/><path d="M12 11 V15 C12 17.25 12.5 19 13.5 20.5" class="wm-a"/><path d="M20 18 C19.5 19.25 19 20.25 18 21" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4 18 V11.5 A8 9 0 0 1 20 11.5 V14"/><path d="M9 21 C8.5 19.75 8 18.25 8 16.5 V11.5 A4 5 0 0 1 16 11.5 V16" class="wm-a"/><path d="M12 11 V15 C12 17.25 12.5 19 13.5 20.5" class="wm-a"/><path d="M20 18 C19.5 19.25 19 20.25 18 21" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4 18 V11.5 A8 9 0 0 1 20 11.5 V14"/><path d="M9 21 C8.5 19.75 8 18.25 8 16.5 V11.5 A4 5 0 0 1 16 11.5 V16" class="wm-a"/><path d="M12 11 V15 C12 17.25 12.5 19 13.5 20.5" class="wm-a"/><path d="M20 18 C19.5 19.25 19 20.25 18 21" class="wm-a"/></svg>
@endswitch
