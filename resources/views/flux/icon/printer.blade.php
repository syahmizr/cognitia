{{-- with icons "printer" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "printer". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M4.08 7.04L3.6 7.14L3.12 7.34L2.4 7.86L2.02 8.32L1.83 8.64L1.68 9L1.54 9.6L1.5 10L1.5 15.44L1.56 16.08L1.8 16.8L2.03 17.2L2.4 17.64L2.96 18.07L3.36 18.27L3.76 18.4L3.84 18.38L3.98 18.24L4.01 12.16L4.08 11.92L4.24 11.71L4.48 11.55L4.72 11.5L19.2 11.5L19.52 11.55L19.73 11.68L19.87 11.84L19.96 12L20 12.24L20.02 18.24L20.16 18.38L20.32 18.38L20.64 18.27L21.12 18.02L21.78 17.44L22.16 16.88L22.4 16.24L22.5 15.52L22.48 9.68L22.37 9.12L22.08 8.48L21.6 7.86L21.04 7.43L20.32 7.12L19.52 7L4.56 7Z" fill-rule="evenodd"/><path d="M7.28 1.52L6.72 1.66L6.32 1.89L5.89 2.32L5.66 2.72L5.54 3.12L5.5 3.44L5.5 5.2L5.54 5.36L5.68 5.48L18.24 5.5L18.4 5.44L18.46 5.36L18.5 5.2L18.5 3.44L18.37 2.8L18.17 2.4L17.92 2.1L17.6 1.83L17.2 1.63L16.88 1.54L16.48 1.5ZM6.24 13.04L6 13.14L5.74 13.36L5.59 13.6L5.51 13.92L5.5 20.48L5.56 20.96L5.7 21.36L6 21.81L6.32 22.11L6.8 22.37L7.44 22.5L16.56 22.5L17.04 22.42L17.52 22.22L17.9 21.92L18.11 21.68L18.37 21.2L18.5 20.56L18.5 14.08L18.41 13.6L18.26 13.36L18.08 13.19L17.84 13.06L17.44 13L6.56 13Z" fill-rule="evenodd" class="wm-a"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M6.5 8 V3.5 A1 1 0 0 1 7.5 2.5 H16.5 A1 1 0 0 1 17.5 3.5 V8" class="wm-a"/><path d="M6.5 17.5 H4.5 A2 2 0 0 1 2.5 15.5 V10 A2 2 0 0 1 4.5 8 H19.5 A2 2 0 0 1 21.5 10 V15.5 A2 2 0 0 1 19.5 17.5 H17.5"/><path d="M6.5 14 H17.5 V20.5 A1 1 0 0 1 16.5 21.5 H7.5 A1 1 0 0 1 6.5 20.5 Z" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M6.5 8 V3.5 A1 1 0 0 1 7.5 2.5 H16.5 A1 1 0 0 1 17.5 3.5 V8" class="wm-a"/><path d="M6.5 17.5 H4.5 A2 2 0 0 1 2.5 15.5 V10 A2 2 0 0 1 4.5 8 H19.5 A2 2 0 0 1 21.5 10 V15.5 A2 2 0 0 1 19.5 17.5 H17.5"/><path d="M6.5 14 H17.5 V20.5 A1 1 0 0 1 16.5 21.5 H7.5 A1 1 0 0 1 6.5 20.5 Z" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M6.5 8 V3.5 A1 1 0 0 1 7.5 2.5 H16.5 A1 1 0 0 1 17.5 3.5 V8" class="wm-a"/><path d="M6.5 17.5 H4.5 A2 2 0 0 1 2.5 15.5 V10 A2 2 0 0 1 4.5 8 H19.5 A2 2 0 0 1 21.5 10 V15.5 A2 2 0 0 1 19.5 17.5 H17.5"/><path d="M6.5 14 H17.5 V20.5 A1 1 0 0 1 16.5 21.5 H7.5 A1 1 0 0 1 6.5 20.5 Z" class="wm-a"/></svg>
@endswitch
