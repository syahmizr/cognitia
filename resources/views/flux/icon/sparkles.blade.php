{{-- with icons "sparkles" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "sparkles". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M9.12 4.08L8.77 4.32L8.54 4.72L8.38 6.72L8.25 7.44L7.92 8.56L7.55 9.36L6.97 10.24L6.6 10.64L6.16 11.02L5.28 11.54L4.24 11.87L2.88 12.01L2.48 12.15L2.15 12.48L2.04 12.72L2 13.04L2.04 13.28L2.16 13.54L2.32 13.73L2.56 13.89L2.88 13.99L4.24 14.13L5.28 14.46L6.16 14.98L6.56 15.32L6.97 15.76L7.32 16.24L7.64 16.8L8.11 18L8.39 19.36L8.51 21.12L8.57 21.36L8.72 21.62L8.96 21.84L9.2 21.95L9.52 22L9.84 21.94L10.08 21.81L10.3 21.6L10.43 21.36L10.49 21.12L10.61 19.36L10.89 18L11.36 16.8L11.68 16.24L12.03 15.76L12.8 15.01L13.28 14.69L13.76 14.44L14.8 14.12L16.08 14L16.48 13.87L16.72 13.69L16.88 13.47L16.98 13.2L17 12.96L16.96 12.72L16.85 12.48L16.64 12.24L16.48 12.13L16.08 12L14.8 11.88L13.76 11.56L13.28 11.31L12.8 10.99L12.1 10.32L11.68 9.76L11.36 9.2L10.89 8L10.61 6.64L10.49 4.88L10.4 4.56L10.16 4.25L9.84 4.06L9.44 4Z" fill-rule="evenodd"/><path d="M17.68 2.06L17.28 2.31L17.07 2.64L16.89 4.08L16.8 4.37L16.64 4.62L16.4 4.79L16.16 4.87L15.68 4.96L14.88 5.01L14.56 5.1L14.31 5.28L14.13 5.52L14.02 5.84L14.01 6.08L14.05 6.32L14.18 6.56L14.32 6.73L14.56 6.9L14.88 6.99L15.68 7.04L16.16 7.12L16.4 7.21L16.64 7.38L16.79 7.6L16.87 7.84L16.96 8.32L17.01 9.12L17.1 9.44L17.28 9.69L17.52 9.87L17.84 9.98L18.08 9.99L18.32 9.95L18.56 9.82L18.73 9.68L18.9 9.44L18.99 9.12L19.04 8.32L19.12 7.84L19.21 7.6L19.38 7.36L19.6 7.21L19.84 7.13L20.32 7.04L21.12 6.99L21.44 6.9L21.69 6.72L21.87 6.48L21.98 6.16L21.99 5.92L21.95 5.68L21.82 5.44L21.68 5.27L21.44 5.1L21.12 5.01L20.32 4.96L19.84 4.88L19.38 4.64L19.21 4.4L19.13 4.16L19.04 3.68L18.97 2.8L18.8 2.4L18.56 2.17L18.32 2.06L18 2ZM18.4 13.51L18.16 13.56L17.92 13.69L17.53 14.32L17.41 15.28L17.21 15.68L17.04 15.81L16.8 15.91L15.84 16.02L15.47 16.16L15.27 16.32L15.1 16.56L15 17.04L15.04 17.28L15.15 17.52L15.36 17.76L15.52 17.87L15.84 17.98L16.8 18.09L17.04 18.19L17.2 18.31L17.41 18.72L17.52 19.68L17.64 20L17.83 20.24L18.07 20.4L18.32 20.48L18.56 20.5L18.8 20.45L19.04 20.34L19.36 20L19.48 19.68L19.59 18.72L19.79 18.32L20.16 18.11L21.2 17.97L21.52 17.85L21.73 17.68L21.9 17.44L22 16.96L21.96 16.72L21.85 16.48L21.52 16.15L21.12 16.01L20.24 15.92L19.84 15.72L19.68 15.52L19.59 15.28L19.48 14.32L19.36 13.99L19.17 13.76L18.96 13.61L18.64 13.51Z" fill-rule="evenodd" class="wm-a"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M9.5 5 C9.5 9.96 11.97 13 16 13 C11.97 13 9.5 16.04 9.5 21 C9.5 16.04 7.03 13 3 13 C7.03 13 9.5 9.96 9.5 5 Z"/><path d="M18 3 C18 5.25 18.75 6 21 6 C18.75 6 18 6.75 18 9 C18 6.75 17.25 6 15 6 C17.25 6 18 5.25 18 3 Z" class="wm-a"/><path d="M18.5 14.5 C18.5 16.25 19.25 17 21 17 C19.25 17 18.5 17.75 18.5 19.5 C18.5 17.75 17.75 17 16 17 C17.75 17 18.5 16.25 18.5 14.5 Z" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M9.5 5 C9.5 9.96 11.97 13 16 13 C11.97 13 9.5 16.04 9.5 21 C9.5 16.04 7.03 13 3 13 C7.03 13 9.5 9.96 9.5 5 Z"/><path d="M18 3 C18 5.25 18.75 6 21 6 C18.75 6 18 6.75 18 9 C18 6.75 17.25 6 15 6 C17.25 6 18 5.25 18 3 Z" class="wm-a"/><path d="M18.5 14.5 C18.5 16.25 19.25 17 21 17 C19.25 17 18.5 17.75 18.5 19.5 C18.5 17.75 17.75 17 16 17 C17.75 17 18.5 16.25 18.5 14.5 Z" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M9.5 5 C9.5 9.96 11.97 13 16 13 C11.97 13 9.5 16.04 9.5 21 C9.5 16.04 7.03 13 3 13 C7.03 13 9.5 9.96 9.5 5 Z"/><path d="M18 3 C18 5.25 18.75 6 21 6 C18.75 6 18 6.75 18 9 C18 6.75 17.25 6 15 6 C17.25 6 18 5.25 18 3 Z" class="wm-a"/><path d="M18.5 14.5 C18.5 16.25 19.25 17 21 17 C19.25 17 18.5 17.75 18.5 19.5 C18.5 17.75 17.75 17 16 17 C17.75 17 18.5 16.25 18.5 14.5 Z" class="wm-a"/></svg>
@endswitch
