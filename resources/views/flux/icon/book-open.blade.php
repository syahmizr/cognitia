{{-- with icons "book-open" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "book-open". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12 7 C10.5 5.5 8 4.5 4.5 4.5 A1.5 1.5 0 0 0 3 6 V16.5 A1.5 1.5 0 0 0 4.5 18 C8 18 10.5 19 12 20.5 C13.5 19 16 18 19.5 18 A1.5 1.5 0 0 0 21 16.5 V6 A1.5 1.5 0 0 0 19.5 4.5 C16 4.5 13.5 5.5 12 7 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M12 7 V20.5" stroke="currentColor" class="wm-a"/><path d="M12 7 C10.5 5.5 8 4.5 4.5 4.5 A1.5 1.5 0 0 0 3 6 V16.5 A1.5 1.5 0 0 0 4.5 18 C8 18 10.5 19 12 20.5 C13.5 19 16 18 19.5 18 A1.5 1.5 0 0 0 21 16.5 V6 A1.5 1.5 0 0 0 19.5 4.5 C16 4.5 13.5 5.5 12 7 Z"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12 7 C10.5 5.5 8 4.5 4.5 4.5 A1.5 1.5 0 0 0 3 6 V16.5 A1.5 1.5 0 0 0 4.5 18 C8 18 10.5 19 12 20.5 C13.5 19 16 18 19.5 18 A1.5 1.5 0 0 0 21 16.5 V6 A1.5 1.5 0 0 0 19.5 4.5 C16 4.5 13.5 5.5 12 7 Z"/><path d="M12 7 V20.5" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12 7 C10.5 5.5 8 4.5 4.5 4.5 A1.5 1.5 0 0 0 3 6 V16.5 A1.5 1.5 0 0 0 4.5 18 C8 18 10.5 19 12 20.5 C13.5 19 16 18 19.5 18 A1.5 1.5 0 0 0 21 16.5 V6 A1.5 1.5 0 0 0 19.5 4.5 C16 4.5 13.5 5.5 12 7 Z"/><path d="M12 7 V20.5" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12 7 C10.5 5.5 8 4.5 4.5 4.5 A1.5 1.5 0 0 0 3 6 V16.5 A1.5 1.5 0 0 0 4.5 18 C8 18 10.5 19 12 20.5 C13.5 19 16 18 19.5 18 A1.5 1.5 0 0 0 21 16.5 V6 A1.5 1.5 0 0 0 19.5 4.5 C16 4.5 13.5 5.5 12 7 Z"/><path d="M12 7 V20.5" class="wm-a"/></svg>
@endswitch
