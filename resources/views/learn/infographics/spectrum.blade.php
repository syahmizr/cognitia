{{-- "Abilities vary significantly": CDC's example of conversation skills, drawn as a band. --}}
<figure x-data="reveal" class="c-reveal rounded-[1.75rem] bg-surface-muted p-6">
    <div class="relative">
        <div class="absolute inset-x-6 top-1/2 h-3 -translate-y-1/2 rounded-full bg-linear-to-r from-screen-soft via-home-soft to-obs-soft" aria-hidden="true"></div>
        <ul class="c-stagger relative flex items-end justify-between gap-2">
            @foreach ([
                ['avatar-owl', 'lg', __('Advanced conversation skills')],
                ['avatar-fox', 'md', null],
                ['avatar-panda', 'sm', null],
                ['avatar-bunny', 'none', __('Nonverbal')],
            ] as [$avatar, $bubble, $label])
                <li class="flex flex-col items-center gap-2">
                    <span class="flex h-12 items-end" aria-hidden="true">
                        @if ($bubble === 'lg')
                            <span class="flex items-center gap-0.5 rounded-2xl rounded-bl-sm bg-surface px-3 py-2 shadow-xs"><span class="h-1.5 w-8 rounded-full bg-screen"></span><span class="h-1.5 w-5 rounded-full bg-screen/60"></span><span class="h-1.5 w-6 rounded-full bg-screen/40"></span></span>
                        @elseif ($bubble === 'md')
                            <span class="flex items-center gap-0.5 rounded-2xl rounded-bl-sm bg-surface px-3 py-2 shadow-xs"><span class="h-1.5 w-6 rounded-full bg-child"></span><span class="h-1.5 w-3 rounded-full bg-child/60"></span></span>
                        @elseif ($bubble === 'sm')
                            <span class="rounded-2xl rounded-bl-sm bg-surface px-2.5 py-2 shadow-xs"><span class="block h-1.5 w-3 rounded-full bg-obs"></span></span>
                        @else
                            <span class="flex size-9 items-center justify-center rounded-full bg-surface shadow-xs"><flux:icon.hand-raised variant="micro" class="size-4 text-obs-ink" /></span>
                        @endif
                    </span>
                    <span class="flex size-16 items-center justify-center rounded-full bg-surface shadow-sm sm:size-20"><x-illustration :name="$avatar" class="size-12 sm:size-14" /></span>
                    <span class="min-h-10 max-w-24 text-center text-sm font-medium text-ink">{{ $label }}</span>
                </li>
            @endforeach
        </ul>
    </div>
    <figcaption class="mt-3 text-center text-ink">{{ __('All of these children could be autistic. Abilities vary significantly from one person to another.') }}</figcaption>
</figure>
