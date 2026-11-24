{{-- with icons "clipboard-list" (https://withicons.com, MIT licence: see WITHICONS-LICENSE.txt). Replaces the Heroicon "clipboard-document-list". Generated; do not edit by hand. --}}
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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M6.5 4.5 H8.5 V3.5 A1 1 0 0 1 9.5 2.5 H14.5 A1 1 0 0 1 15.5 3.5 V4.5 H17.5 A2 2 0 0 1 19.5 6.5 V19.5 A2 2 0 0 1 17.5 21.5 H6.5 A2 2 0 0 1 4.5 19.5 V6.5 A2 2 0 0 1 6.5 4.5 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M9.5 2.5 H14.5 A1 1 0 0 1 15.5 3.5 V5.5 A1 1 0 0 1 14.5 6.5 H9.5 A1 1 0 0 1 8.5 5.5 V3.5 A1 1 0 0 1 9.5 2.5 Z" stroke="currentColor" class="wm-a"/><path d="M8.5 11.5 H9" stroke="currentColor" class="wm-a"/><path d="M12 11.5 H15.5" stroke="currentColor" class="wm-a"/><path d="M8.5 16.5 H9" stroke="currentColor" class="wm-a"/><path d="M12 16.5 H15.5" stroke="currentColor" class="wm-a"/><path d="M8.5 4.5 H6.5 A2 2 0 0 0 4.5 6.5 V19.5 A2 2 0 0 0 6.5 21.5 H17.5 A2 2 0 0 0 19.5 19.5 V6.5 A2 2 0 0 0 17.5 4.5 H15.5"/></svg>
        @break
    @case('mini')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M8.5 4.5 H6.5 A2 2 0 0 0 4.5 6.5 V19.5 A2 2 0 0 0 6.5 21.5 H17.5 A2 2 0 0 0 19.5 19.5 V6.5 A2 2 0 0 0 17.5 4.5 H15.5"/><path d="M9.5 2.5 H14.5 A1 1 0 0 1 15.5 3.5 V5.5 A1 1 0 0 1 14.5 6.5 H9.5 A1 1 0 0 1 8.5 5.5 V3.5 A1 1 0 0 1 9.5 2.5 Z" class="wm-a"/><path d="M8.5 11.5 H9" class="wm-a"/><path d="M12 11.5 H15.5" class="wm-a"/><path d="M8.5 16.5 H9" class="wm-a"/><path d="M12 16.5 H15.5" class="wm-a"/></svg>
        @break
    @case('micro')
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M8.5 4.5 H6.5 A2 2 0 0 0 4.5 6.5 V19.5 A2 2 0 0 0 6.5 21.5 H17.5 A2 2 0 0 0 19.5 19.5 V6.5 A2 2 0 0 0 17.5 4.5 H15.5"/><path d="M9.5 2.5 H14.5 A1 1 0 0 1 15.5 3.5 V5.5 A1 1 0 0 1 14.5 6.5 H9.5 A1 1 0 0 1 8.5 5.5 V3.5 A1 1 0 0 1 9.5 2.5 Z" class="wm-a"/><path d="M8.5 11.5 H9" class="wm-a"/><path d="M12 11.5 H15.5" class="wm-a"/><path d="M8.5 16.5 H9" class="wm-a"/><path d="M12 16.5 H15.5" class="wm-a"/></svg>
        @break
    @default
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M8.5 4.5 H6.5 A2 2 0 0 0 4.5 6.5 V19.5 A2 2 0 0 0 6.5 21.5 H17.5 A2 2 0 0 0 19.5 19.5 V6.5 A2 2 0 0 0 17.5 4.5 H15.5"/><path d="M9.5 2.5 H14.5 A1 1 0 0 1 15.5 3.5 V5.5 A1 1 0 0 1 14.5 6.5 H9.5 A1 1 0 0 1 8.5 5.5 V3.5 A1 1 0 0 1 9.5 2.5 Z" class="wm-a"/><path d="M8.5 11.5 H9" class="wm-a"/><path d="M12 11.5 H15.5" class="wm-a"/><path d="M8.5 16.5 H9" class="wm-a"/><path d="M12 16.5 H15.5" class="wm-a"/></svg>
@endswitch
