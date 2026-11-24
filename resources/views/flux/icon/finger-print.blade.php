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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M4 18 V11.5 A8 9 0 0 1 20 11.5 V14"/><path d="M9 21 C8.5 19.75 8 18.25 8 16.5 V11.5 A4 5 0 0 1 16 11.5 V16" class="wm-a"/><path d="M12 11 V15 C12 17.25 12.5 19 13.5 20.5" class="wm-a"/><path d="M20 18 C19.5 19.25 19 20.25 18 21" class="wm-a"/></svg>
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
