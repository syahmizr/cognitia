{{-- A friendly pastel illustration from with icons, by name (see components/illustrations). Decorative: hidden from screen readers. --}}
@props(['name'])

<x-dynamic-component :component="'illustrations.'.$name" {{ $attributes }} />
