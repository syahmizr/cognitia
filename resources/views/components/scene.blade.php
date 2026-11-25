{{--
    An illustrated scene. Shows the scene's Storyset illustration when it has one, otherwise
    Cognitia's pastel illustrations on a soft organic shape. See App\Support\Scenes.
    Set `decorative` when the picture only repeats what the text already says, `eager` above the fold.
--}}
@props(['name', 'decorative' => false, 'eager' => false])

@php
    $scene = \App\Support\Scenes::find($name);
    $image = $scene['image'] ?? null;
@endphp

@if ($scene)
    <figure {{ $attributes->class('c-scene relative isolate') }} data-scene="{{ $name }}">
        @if ($image)
            {{-- In dark mode the drawing sits on a light card, so its white parts frame it rather than glare. --}}
            <img src="{{ asset(\App\Support\Scenes::FOLDER.'/'.$image[0]) }}" width="{{ $image[1] }}" height="{{ $image[2] }}"
                alt="{{ $decorative ? '' : $scene['alt'] }}" @if (! $eager) loading="lazy" @endif decoding="async"
                class="h-auto w-full object-contain dark:rounded-[1.5rem] dark:bg-milk dark:p-3 dark:shadow-md">
        @else
            <div class="relative flex aspect-[4/3] h-full w-full items-center justify-center" @if ($decorative) aria-hidden="true" @else role="img" aria-label="{{ $scene['alt'] }}" @endif>
                <svg class="absolute inset-0 -z-10 h-full w-full" style="color: var(--color-{{ \Illuminate\Support\Str::after($scene['tint'], 'bg-') }})" viewBox="0 0 400 300" preserveAspectRatio="none" aria-hidden="true">
                    <path fill="currentColor" d="M62 52C112 8 214 -6 290 26s116 92 98 158-86 104-170 110S42 270 18 206 12 96 62 52z" />
                </svg>
                <svg class="absolute -end-2 top-2 -z-10 size-1/4 text-surface" viewBox="0 0 100 100" aria-hidden="true"><circle cx="50" cy="50" r="50" fill="currentColor" opacity=".7" /></svg>
                @foreach ($scene['art'] as $index => $art)
                    <x-illustration :name="$art" @class([
                        'c-scene-art absolute drop-shadow-sm',
                        'size-[42%] start-[29%] top-[22%]' => $index === 0,
                        'size-[24%] start-[10%] top-[12%] -rotate-12' => $index === 1,
                        'size-[22%] end-[10%] bottom-[12%] rotate-12' => $index === 2,
                    ]) style="--i: {{ $index }}" />
                @endforeach
            </div>
        @endif
    </figure>
@endif
