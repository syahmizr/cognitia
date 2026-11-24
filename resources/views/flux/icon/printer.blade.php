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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4.5 8 H19.5 A2 2 0 0 1 21.5 10 V15.5 A2 2 0 0 1 19.5 17.5 H17.5 V14 H6.5 V17.5 H4.5 A2 2 0 0 1 2.5 15.5 V10 A2 2 0 0 1 4.5 8 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M6.5 8 V3.5 A1 1 0 0 1 7.5 2.5 H16.5 A1 1 0 0 1 17.5 3.5 V8 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd" class="wm-a"/><path d="M6.5 14 H17.5 V20.5 A1 1 0 0 1 16.5 21.5 H7.5 A1 1 0 0 1 6.5 20.5 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd" class="wm-a"/><path d="M6.5 8 V3.5 A1 1 0 0 1 7.5 2.5 H16.5 A1 1 0 0 1 17.5 3.5 V8" stroke="currentColor" class="wm-a"/><path d="M6.5 17.5 H4.5 A2 2 0 0 1 2.5 15.5 V10 A2 2 0 0 1 4.5 8 H19.5 A2 2 0 0 1 21.5 10 V15.5 A2 2 0 0 1 19.5 17.5 H17.5"/><path d="M6.5 14 H17.5 V20.5 A1 1 0 0 1 16.5 21.5 H7.5 A1 1 0 0 1 6.5 20.5 Z" class="wm-a"/></svg>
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
