{{--
    The decorative world behind every page: drifting colour fields and a few floating pastel 3D
    shapes kept to the margins, so they never sit under text. Purely visual and hidden from
    assistive technology; motion stops when reduced motion is requested.
    `variant` is "app" (quieter, shapes only on wide screens) or "public" (fuller).
--}}
@props(['variant' => 'app'])

@php
    $isPublic = $variant === 'public';
    $shapes = $isPublic
        ? [
            ['balloon', 'top-[14%] left-[3%] size-20', '-8deg', '0s'],
            ['blocks', 'top-[46%] right-[2%] size-24', '6deg', '-3s'],
            ['sprout', 'bottom-[12%] left-[17%] size-20', '-4deg', '-5s'],
            ['heart', 'top-[8%] right-[30%] size-12', '10deg', '-2s'],
            ['sparkles', 'bottom-[30%] right-[22%] size-14', '0deg', '-6s'],
        ]
        : [
            ['balloon', 'top-[18%] left-[1.5%] size-16', '-8deg', '0s'],
            ['blocks', 'top-[55%] right-[1.5%] size-20', '6deg', '-3s'],
            ['sprout', 'bottom-[8%] left-[2%] size-16', '-4deg', '-5s'],
            ['heart', 'top-[12%] right-[2.5%] size-12', '10deg', '-2s'],
        ];

    // Faint, still illustrations tucked half off the edges of wide screens (Storyset, credited in the footer).
    $stickers = $isPublic
        ? [
            ['bg-rainbow-baby.png', 470, 480, 'top-[26%] -left-20 w-60', '-6deg'],
            ['bg-teddy-green.png', 480, 415, '-bottom-6 -left-12 w-52', '4deg'],
            ['bg-teddy-coral.png', 480, 417, 'top-[62%] -right-16 w-56', '-8deg'],
        ]
        : [
            ['bg-baby-shoes.png', 480, 254, 'bottom-[24%] -left-16 w-48', '-10deg'],
            ['bg-teddy-blue.png', 480, 297, '-bottom-4 -right-12 w-56', '6deg'],
        ];
@endphp

<div {{ $attributes->class('c-ambient') }} aria-hidden="true">
    <div class="c-ambient-blob -top-40 -right-32 size-[34rem] bg-child-soft"></div>
    <div class="c-ambient-blob top-1/3 -left-40 size-[30rem] bg-screen-soft [animation-delay:-8s]"></div>
    <div class="c-ambient-blob -bottom-48 right-1/4 size-[32rem] bg-obs-soft [animation-delay:-14s]"></div>
    @if ($isPublic)
        <div class="c-ambient-blob top-[60%] left-1/3 size-[22rem] bg-signal-soft [animation-delay:-4s]"></div>
    @endif

    {{-- A faint dotted paper texture. --}}
    <div class="absolute inset-0 opacity-[0.35] [background-image:radial-gradient(var(--color-rule)_1px,transparent_1px)] [background-size:26px_26px] [mask-image:linear-gradient(to_bottom,black,transparent_70%)]"></div>

    @foreach ($stickers as [$file, $width, $height, $position, $rotation])
        <img src="{{ asset(\App\Support\Scenes::FOLDER.'/'.$file) }}" width="{{ $width }}" height="{{ $height }}" alt="" loading="lazy" decoding="async"
            class="c-ambient-sticker {{ $position }}" style="--c-rot: {{ $rotation }}">
    @endforeach

    @foreach ($shapes as [$name, $position, $rotation, $delay])
        <x-illustration :name="$name"
            @class(['c-ambient-shape', $position, 'hidden xl:block' => ! $isPublic, 'hidden md:block' => $isPublic])
            style="--c-rot: {{ $rotation }}; animation-delay: {{ $delay }}" />
    @endforeach
</div>
