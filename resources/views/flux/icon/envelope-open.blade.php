{{-- with icons "mail-open" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "envelope-open". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon"><path d="M1.5 10.2Q1.5 9.4 2.2 8.9L11.1 2.8Q12 2.2 12.9 2.8L21.8 8.9Q22.5 9.4 22.5 10.2V19.5Q22.5 22 20 22H4Q1.5 22 1.5 19.5ZM4.75 10.5H19.25Q20.3 10.5 19.5 11.1L12.75 15.95Q12 16.5 11.25 15.95L4.5 11.1Q3.7 10.5 4.75 10.5Z" fill-rule="evenodd" class="wm-k"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12 3.5 L21.5 10 V19 A2 2 0 0 1 19.5 21 H4.5 A2 2 0 0 1 2.5 19 V10 Z"/><path d="M2.5 10 L12 16.5 L21.5 10" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12 3.5 L21.5 10 V19 A2 2 0 0 1 19.5 21 H4.5 A2 2 0 0 1 2.5 19 V10 Z"/><path d="M2.5 10 L12 16.5 L21.5 10" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M12 3.5 L21.5 10 V19 A2 2 0 0 1 19.5 21 H4.5 A2 2 0 0 1 2.5 19 V10 Z"/><path d="M2.5 10 L12 16.5 L21.5 10" class="wm-a"/></svg>
@endswitch
