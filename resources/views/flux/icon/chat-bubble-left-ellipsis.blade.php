{{-- with icons "message-circle-more" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "chat-bubble-left-ellipsis". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M8 19.29 A9 9 0 1 0 4.71 16 L2.5 21.5 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M8 11.5 H8.01 M12.5 11.5 H12.51 M17 11.5 H17.01" stroke="currentColor" class="wm-a"/><path d="M8 19.29 A9 9 0 1 0 4.71 16 L2.5 21.5 Z"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M8 19.29 A9 9 0 1 0 4.71 16 L2.5 21.5 Z"/><path d="M8 11.5 H8.01 M12.5 11.5 H12.51 M17 11.5 H17.01" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M8 19.29 A9 9 0 1 0 4.71 16 L2.5 21.5 Z"/><path d="M8 11.5 H8.01 M12.5 11.5 H12.51 M17 11.5 H17.01" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M8 19.29 A9 9 0 1 0 4.71 16 L2.5 21.5 Z"/><path d="M8 11.5 H8.01 M12.5 11.5 H12.51 M17 11.5 H17.01" class="wm-a"/></svg>
@endswitch
