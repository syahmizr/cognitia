{{--
    A child's friendly animal avatar. No photographs of children are used inside the app: the animal
    is picked from the child's ID, so it stays the same everywhere without storing anything new.
--}}
@props(['child', 'size' => 'md'])

@php
    $animals = ['fox', 'owl', 'bear', 'panda', 'bunny', 'koala', 'penguin', 'cat', 'dog', 'frog', 'tiger'];
    $tints = ['bg-child-soft', 'bg-screen-soft', 'bg-obs-soft', 'bg-signal-soft', 'bg-home-soft'];
    $id = (int) ($child->id ?? 0);
    $animal = $animals[$id % count($animals)];
    $tint = $tints[$id % count($tints)];

    [$box, $art] = match ($size) {
        'sm' => ['size-10', 'size-7'],
        'lg' => ['size-20', 'size-14'],
        'xl' => ['size-24', 'size-16'],
        default => ['size-14', 'size-10'],
    };
@endphp

<span {{ $attributes->class(['inline-flex shrink-0 items-center justify-center rounded-full', $box, $tint]) }} role="img" aria-label="{{ __(':name\'s avatar', ['name' => $child->display_name ?? __('Child')]) }}">
    <x-illustration :name="'avatar-'.$animal" class="{{ $art }}" />
</span>
