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
<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-slot="icon"><path d="M9.5 5 C9.5 9.96 11.97 13 16 13 C11.97 13 9.5 16.04 9.5 21 C9.5 16.04 7.03 13 3 13 C7.03 13 9.5 9.96 9.5 5 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd"/><path d="M18 3 C18 5.25 18.75 6 21 6 C18.75 6 18 6.75 18 9 C18 6.75 17.25 6 15 6 C17.25 6 18 5.25 18 3 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd" class="wm-a"/><path d="M18.5 14.5 C18.5 16.25 19.25 17 21 17 C19.25 17 18.5 17.75 18.5 19.5 C18.5 17.75 17.75 17 16 17 C17.75 17 18.5 16.25 18.5 14.5 Z" fill="currentColor" fill-opacity="0.2" stroke="none" fill-rule="evenodd" class="wm-a"/><path d="M9.5 5 C9.5 9.96 11.97 13 16 13 C11.97 13 9.5 16.04 9.5 21 C9.5 16.04 7.03 13 3 13 C7.03 13 9.5 9.96 9.5 5 Z"/><path d="M18 3 C18 5.25 18.75 6 21 6 C18.75 6 18 6.75 18 9 C18 6.75 17.25 6 15 6 C17.25 6 18 5.25 18 3 Z" class="wm-a"/><path d="M18.5 14.5 C18.5 16.25 19.25 17 21 17 C19.25 17 18.5 17.75 18.5 19.5 C18.5 17.75 17.75 17 16 17 C17.75 17 18.5 16.25 18.5 14.5 Z" class="wm-a"/></svg>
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
