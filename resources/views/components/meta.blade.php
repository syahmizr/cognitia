{{-- A small rectangular label for details (instrument, age, date, appointment status). Use `soft` for a filled look instead of a border. --}}
@props(['soft' => false])

<span {{ $attributes->class(['c-meta', 'c-meta-soft' => $soft]) }}>{{ $slot }}</span>
