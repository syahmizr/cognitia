<x-layouts::public :title="$section['title'].' · '.__('Learning Hub')">
    @php
        $checked = \Illuminate\Support\Carbon::parse($checkedOn)->translatedFormat('j M Y');
        $tabIds = $section['tabs']['ids'] ?? [];
        $tabArticles = collect($section['articles'])->whereIn('id', $tabIds)->values();
        // The chips list stand-alone guides, plus the tab group as one entry.
        $chips = [];
        foreach ($section['articles'] as $article) {
            if (! in_array($article['id'], $tabIds, true)) {
                $chips[] = ['id' => $article['id'], 'title' => $article['title']];
            } elseif ($article['id'] === ($tabIds[0] ?? null)) {
                $chips[] = ['id' => 'explore', 'title' => $section['tabs']['chip']];
            }
        }
    @endphp

    <x-learn-nav :sections="$sections" :index="$searchIndex" :current="$section['slug']" />

    <div x-data="learnSpy" class="contents">
        {{-- Section hero with every guide one tap away --}}
        <section class="{{ $section['tint'] }}">
            <div class="mx-auto grid max-w-6xl items-center gap-8 px-4 py-8 sm:px-6 sm:py-12 lg:grid-cols-[1.25fr_0.75fr]">
                <div class="min-w-0">
                    <h1 class="text-4xl leading-tight text-ink sm:text-5xl">{{ $section['title'] }}</h1>
                    <p class="mt-3 max-w-xl text-lg leading-relaxed text-ink-soft">{{ $section['summary'] }}</p>
                    <nav aria-label="{{ __('In this section') }}" class="mt-6">
                        <ul class="flex flex-wrap gap-2">
                            @foreach ($chips as $chip)
                                <li>
                                    <a href="#{{ $chip['id'] }}" x-bind:aria-current="active === '{{ $chip['id'] }}' ? 'true' : null"
                                        class="inline-flex min-h-11 items-center rounded-full bg-surface/80 px-4 text-[0.9375rem] font-medium text-ink shadow-xs transition hover:bg-surface aria-[current=true]:bg-primary aria-[current=true]:text-on-primary">
                                        {{ $chip['title'] }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </nav>
                </div>
                <div class="relative mx-auto w-full max-w-xs max-lg:hidden" aria-hidden="true">
                    @if ($section['photo'])
                        @php
                            [$photo, $width, $height] = $section['photo'];
                        @endphp
                        <img src="{{ asset('images/landing/'.$photo) }}" width="{{ $width }}" height="{{ $height }}" alt="" fetchpriority="high"
                            class="aspect-[4/3] w-full rotate-2 rounded-[2rem] object-cover shadow-lg">
                        <span class="absolute -start-5 -bottom-5 flex size-20 items-center justify-center rounded-[1.5rem] bg-surface shadow-md">
                            <x-illustration :name="$section['art']" class="c-bob size-12" />
                        </span>
                    @else
                        <span class="mx-auto flex size-48 items-center justify-center rounded-[3rem] bg-surface shadow-md">
                            <x-illustration :name="$section['art']" class="c-bob size-28" />
                        </span>
                    @endif
                </div>
            </div>
        </section>

        <div class="mx-auto max-w-4xl space-y-8 px-4 py-10 sm:px-6 sm:py-14">
            @foreach ($section['articles'] as $article)
                @if (in_array($article['id'], $tabIds, true))
                    @if ($article['id'] === $tabIds[0])
                        @include('learn.partials.tabs', ['articles' => $tabArticles, 'label' => $section['tabs']['label']])
                    @endif
                @else
                    <article id="{{ $article['id'] }}" data-spy="{{ $article['id'] }}" class="scroll-mt-36 rounded-[2rem] bg-surface p-6 shadow-xs sm:p-10" aria-labelledby="{{ $article['id'] }}-heading">
                        @include('learn.partials.article', ['article' => $article])
                    </article>
                @endif
            @endforeach

            {{-- The private feature this section leads to --}}
            @if ($accountStep)
                <section class="flex flex-col items-start gap-4 rounded-[2rem] bg-primary p-6 text-on-primary sm:flex-row sm:items-center sm:p-8" aria-labelledby="try-heading">
                    <span class="flex size-14 shrink-0 items-center justify-center rounded-2xl bg-on-primary"><x-illustration :name="$section['art']" class="size-9" /></span>
                    <div class="min-w-0 flex-1">
                        <h2 id="try-heading" class="font-display text-xl text-on-primary">{{ $accountStep['label'] }}</h2>
                        <p class="mt-1 text-on-primary/80">{{ $accountStep['text'] }}</p>
                        @if ($accountStep['needsAccount'])
                            <p class="mt-2 text-sm text-on-primary/70">{{ __('This needs a free account, because it keeps your child\'s information private. Reading the Learning Hub never does.') }}</p>
                        @endif
                    </div>
                    <flux:button :href="$accountStep['url']" class="!bg-on-primary !text-primary" icon-trailing="arrow-right">
                        {{ $accountStep['needsAccount'] ? __('Create a free account') : $accountStep['label'] }}
                    </flux:button>
                </section>
            @endif

            {{-- Keep reading --}}
            <nav aria-label="{{ __('More from the Learning Hub') }}" class="grid gap-3 sm:grid-cols-2">
                @if ($previousSection)
                    <a href="{{ route('learn.show', $previousSection['slug']) }}" class="c-card-link flex items-center gap-4 p-4">
                        <span class="flex size-12 shrink-0 items-center justify-center rounded-2xl {{ $previousSection['tint'] }}"><x-illustration :name="$previousSection['art']" class="size-8" /></span>
                        <span class="min-w-0"><span class="block text-sm text-ink-muted">{{ __('Previous') }}</span><span class="block font-medium text-ink">{{ $previousSection['title'] }}</span></span>
                    </a>
                @else
                    <span class="max-sm:hidden"></span>
                @endif
                @if ($nextSection)
                    <a href="{{ route('learn.show', $nextSection['slug']) }}" class="c-card-link flex items-center gap-4 p-4 sm:flex-row-reverse sm:text-end">
                        <span class="flex size-12 shrink-0 items-center justify-center rounded-2xl {{ $nextSection['tint'] }}"><x-illustration :name="$nextSection['art']" class="size-8" /></span>
                        <span class="min-w-0"><span class="block text-sm text-ink-muted">{{ __('Read next') }}</span><span class="block font-medium text-ink">{{ $nextSection['title'] }}</span></span>
                    </a>
                @endif
            </nav>

            <x-screening-disclaimer />
            @if ($section['photo'])
                <p class="text-xs text-ink-muted">{{ __('Photos from Unsplash, used under the Unsplash License: Dragon Pan, kabita Darlami, AMONWAT DUMKRUT, Nguyen Mazic and Jerry Wang.') }}</p>
            @endif
        </div>
    </div>
</x-layouts::public>
