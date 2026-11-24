{{-- with icons "list" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "queue-list". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M3.84 4.3L3.28 4.55L2.98 4.8L2.74 5.12L2.57 5.52L2.51 5.84L2.57 6.48L2.72 6.85L2.91 7.12L3.38 7.52L3.76 7.68L4.08 7.74L4.32 7.75L4.72 7.69L5.12 7.52L5.36 7.35L5.76 6.88L5.93 6.48L5.99 6.16L5.93 5.52L5.76 5.12L5.59 4.88L5.12 4.48L4.56 4.28L4.24 4.25ZM8.72 5.04L8.4 5.2L8.16 5.46L8.03 5.76L8.01 6.16L8.12 6.48L8.32 6.73L8.64 6.93L8.96 7L21.04 7L21.36 6.93L21.69 6.72L21.92 6.4L22 6.08L21.95 5.68L21.76 5.35L21.44 5.1L21.04 5L9.04 5ZM3.84 10.3L3.28 10.55L2.98 10.8L2.74 11.12L2.57 11.52L2.51 11.84L2.57 12.48L2.72 12.85L2.91 13.12L3.38 13.52L3.76 13.68L4.08 13.74L4.32 13.75L4.72 13.69L5.12 13.52L5.36 13.35L5.76 12.88L5.93 12.48L5.99 12.16L5.93 11.52L5.76 11.12L5.59 10.88L5.12 10.48L4.56 10.28L4.24 10.25ZM8.72 11.04L8.4 11.2L8.16 11.46L8.03 11.76L8.01 12.16L8.12 12.48L8.32 12.73L8.64 12.93L8.96 13L21.04 13L21.36 12.93L21.69 12.72L21.92 12.4L22 12.08L21.95 11.68L21.76 11.35L21.44 11.1L21.04 11L9.04 11ZM3.84 16.3L3.28 16.55L2.98 16.8L2.74 17.12L2.57 17.52L2.51 17.84L2.57 18.48L2.72 18.85L2.91 19.12L3.38 19.52L3.76 19.68L4.08 19.74L4.32 19.75L4.72 19.69L5.12 19.52L5.36 19.35L5.76 18.88L5.93 18.48L5.99 18.16L5.93 17.52L5.76 17.12L5.59 16.88L5.12 16.48L4.56 16.28L4.24 16.25ZM8.8 17.02L8.48 17.15L8.23 17.36L8.05 17.68L8 18.08L8.08 18.4L8.31 18.72L8.64 18.93L8.96 19L21.04 19L21.36 18.93L21.69 18.72L21.92 18.4L22 18.08L21.95 17.68L21.76 17.35L21.44 17.1L21.04 17Z" fill-rule="evenodd"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M9 6 H21"/><path d="M9 12 H21"/><path d="M9 18 H21"/><path d="M5 6 A0.75 0.75 0 1 1 3.5 6 A0.75 0.75 0 1 1 5 6 Z M4 6 H4.5" class="wm-a"/><path d="M5 12 A0.75 0.75 0 1 1 3.5 12 A0.75 0.75 0 1 1 5 12 Z M4 12 H4.5" class="wm-a"/><path d="M5 18 A0.75 0.75 0 1 1 3.5 18 A0.75 0.75 0 1 1 5 18 Z M4 18 H4.5" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M9 6 H21"/><path d="M9 12 H21"/><path d="M9 18 H21"/><path d="M5 6 A0.75 0.75 0 1 1 3.5 6 A0.75 0.75 0 1 1 5 6 Z M4 6 H4.5" class="wm-a"/><path d="M5 12 A0.75 0.75 0 1 1 3.5 12 A0.75 0.75 0 1 1 5 12 Z M4 12 H4.5" class="wm-a"/><path d="M5 18 A0.75 0.75 0 1 1 3.5 18 A0.75 0.75 0 1 1 5 18 Z M4 18 H4.5" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M9 6 H21"/><path d="M9 12 H21"/><path d="M9 18 H21"/><path d="M5 6 A0.75 0.75 0 1 1 3.5 6 A0.75 0.75 0 1 1 5 6 Z M4 6 H4.5" class="wm-a"/><path d="M5 12 A0.75 0.75 0 1 1 3.5 12 A0.75 0.75 0 1 1 5 12 Z M4 12 H4.5" class="wm-a"/><path d="M5 18 A0.75 0.75 0 1 1 3.5 18 A0.75 0.75 0 1 1 5 18 Z M4 18 H4.5" class="wm-a"/></svg>
@endswitch
