<x-layouts::public :title="__('Learning Hub')">
    <x-learn-nav :sections="$sections" :index="$searchIndex" />

    {{-- Hero: what the hub is, and a search across every guide --}}
    <section class="relative">
        <div class="mx-auto grid max-w-6xl items-center gap-10 px-4 pt-10 pb-12 sm:px-6 lg:grid-cols-[1.1fr_0.9fr] lg:pt-14">
            <div>
                <p class="flex flex-wrap items-center gap-2 text-sm text-ink-soft">
                    <x-meta soft>{{ __('Free to read') }}</x-meta>
                    <x-meta soft>{{ __('No account needed') }}</x-meta>
                    <x-meta soft>{{ __('English and Bahasa Malaysia') }}</x-meta>
                </p>
                <h1 class="mt-5 text-4xl leading-[1.05] text-ink sm:text-6xl">{{ __('Learning Hub') }}</h1>
                <p class="mt-5 max-w-xl text-lg leading-relaxed text-ink-soft sm:text-xl">{{ __('Short, plain-language guides about autism, how young children grow and what to do if you are worried. Written from trusted health sources for Malaysian families.') }}</p>
                <div class="mt-5 flex flex-wrap gap-2">
                    <x-offline-save :url="route('learn.index')" :title="__('Learning Hub')" />
                    <x-share-links :url="route('learn.index')" :title="__('Learning Hub')" />
                </div>
                <x-learn-search :index="$searchIndex" class="mt-8 max-w-xl" />
            </div>

            <div class="group relative mx-auto w-full max-w-md" aria-hidden="true">
                <div class="absolute -inset-4 -rotate-3 rounded-[2.5rem] bg-signal-soft"></div>
                <img src="{{ asset('images/landing/mother-baby.jpg') }}" width="900" height="600" fetchpriority="high" alt=""
                    class="relative aspect-[5/4] w-full rounded-[2rem] object-cover shadow-lg">
                <x-illustration name="book-open" class="c-bob absolute -start-6 -bottom-6 size-20" />
                <x-illustration name="sprout" class="c-bob absolute -end-4 -top-6 size-16 [animation-delay:-3s]" />
            </div>
        </div>
    </section>

    {{-- What's on your mind? Pick one and get a short reading path. --}}
    @php
        $firstJourney = $journeys[0]['key'];
    @endphp
    <section aria-labelledby="mind-heading" class="mx-auto max-w-6xl px-4 pb-16 sm:px-6" x-data="{ journey: @js($firstJourney) }">
        <div class="rounded-[2.5rem] bg-surface p-6 shadow-xs sm:p-10">
            <h2 id="mind-heading" class="text-2xl text-ink sm:text-3xl">{{ __('What\'s on your mind?') }}</h2>
            <p class="mt-1 text-ink-soft">{{ __('Choose one and we will suggest three short guides to read first.') }}</p>

            <div class="mt-6 grid gap-6 lg:grid-cols-[0.9fr_1.1fr]">
                <div class="grid gap-2 sm:grid-cols-2 lg:grid-cols-1" role="group" aria-label="{{ __('What\'s on your mind?') }}">
                    @foreach ($journeys as $journey)
                        <button type="button" x-on:click="journey = '{{ $journey['key'] }}'" x-bind:aria-pressed="journey === '{{ $journey['key'] }}'"
                            class="group flex min-h-14 items-center gap-3 rounded-2xl border-2 border-transparent bg-surface-muted px-3 py-2 text-start font-medium text-ink-soft transition hover:text-ink aria-pressed:border-primary aria-pressed:bg-surface aria-pressed:text-ink aria-pressed:shadow-md">
                            <x-illustration :name="$journey['art']" class="size-9 shrink-0 transition group-aria-pressed:scale-110" />
                            {{ $journey['label'] }}
                        </button>
                    @endforeach
                </div>

                <div>
                    @foreach ($journeys as $journey)
                        <div x-show="journey === '{{ $journey['key'] }}'" @unless ($loop->first) x-cloak @endunless
                            x-transition:enter="transition duration-200" x-transition:enter-start="opacity-0 translate-y-1" aria-live="polite">
                            <p class="font-display text-xl text-ink">{{ $journey['text'] }}</p>
                            <ol class="mt-4 space-y-3">
                                @foreach ($journey['links'] as $link)
                                    <li>
                                        <a href="{{ $link['url'] }}" class="c-card-link group flex items-center gap-4 p-3 pe-4">
                                            <span class="relative flex size-14 shrink-0 items-center justify-center rounded-2xl {{ $link['tint'] }}">
                                                <x-illustration :name="$link['art']" class="size-9 transition group-hover:scale-110" />
                                                <span class="absolute -end-1.5 -top-1.5 flex size-6 items-center justify-center rounded-full bg-primary font-display text-xs text-on-primary">{{ $loop->iteration }}</span>
                                            </span>
                                            <span class="min-w-0 flex-1 font-medium text-ink">{{ $link['title'] }}</span>
                                            <flux:icon.arrow-right variant="micro" class="size-4 shrink-0 text-ink-muted transition group-hover:translate-x-0.5 rtl:rotate-180" aria-hidden="true" />
                                        </a>
                                    </li>
                                @endforeach
                            </ol>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Your learning: progress, recommended next topic, saved and recent items (kept in the account, or in this browser for visitors) --}}
    @php
        $sectionList = collect($sections)->map(fn (array $section): array => ['slug' => $section['slug'], 'title' => $section['title'], 'url' => route('learn.show', $section['slug'])])->values();
    @endphp
    <section aria-labelledby="your-learning-heading" class="mx-auto max-w-6xl px-4 pb-16 sm:px-6"
        x-data="{ sections: @js($sectionList),
            get read() { return this.sections.filter((s) => $store.learning.has('viewed', 'section', s.slug)); },
            get next() { return this.sections.find((s) => ! $store.learning.has('viewed', 'section', s.slug)); } }">
        <div class="grid gap-6 rounded-[2.5rem] bg-surface p-6 shadow-xs sm:p-10 lg:grid-cols-3">
            <div>
                <h2 id="your-learning-heading" class="text-2xl text-ink">{{ __('Your learning') }}</h2>
                <p class="mt-2 text-ink-soft" x-text="@js(__('You have opened :read of :total topics.')).replace(':read', read.length).replace(':total', sections.length)"></p>
                <div class="mt-3 h-2 overflow-hidden rounded-full bg-surface-muted" role="progressbar" aria-valuemin="0" :aria-valuemax="sections.length" :aria-valuenow="read.length" aria-label="{{ __('Topics opened') }}">
                    <div class="h-full rounded-full bg-signal transition-all" :style="`width: ${Math.round(read.length / sections.length * 100)}%`"></div>
                </div>
                <template x-if="next">
                    <a :href="next.url" class="c-card-link mt-4 flex items-center gap-3 p-3">
                        <span class="min-w-0 flex-1"><span class="block text-sm text-ink-muted">{{ __('Recommended next') }}</span><span class="block font-medium text-ink" x-text="next.title"></span></span>
                        <flux:icon.arrow-right variant="micro" class="size-4 text-ink-muted rtl:rotate-180" aria-hidden="true" />
                    </a>
                </template>
                <p class="mt-3 text-xs text-ink-muted">
                    @auth {{ __('Saved to your account.') }} @else {{ __('Kept only in this browser. Nothing about your child is stored.') }} @endauth
                </p>
            </div>
            <div>
                <h3 class="font-display text-lg text-ink">{{ __('Saved') }}</h3>
                <ul class="mt-2 space-y-1.5" x-show="$store.learning.items.saved.length > 0">
                    <template x-for="item in $store.learning.items.saved.slice(0, 6)" :key="item.type + item.key">
                        <li><a :href="item.url" class="font-medium text-ink underline decoration-line underline-offset-4 hover:decoration-ink" x-text="item.title"></a></li>
                    </template>
                </ul>
                <p class="mt-2 text-sm text-ink-muted" x-show="$store.learning.items.saved.length === 0">{{ __('Use "Save" on a topic, resource or activity to keep it here.') }}</p>
            </div>
            <div>
                <h3 class="font-display text-lg text-ink">{{ __('Recently viewed') }}</h3>
                <ul class="mt-2 space-y-1.5" x-show="$store.learning.items.viewed.length > 0">
                    <template x-for="item in $store.learning.items.viewed.slice(0, 6)" :key="item.type + item.key">
                        <li><a :href="item.url" class="font-medium text-ink underline decoration-line underline-offset-4 hover:decoration-ink" x-text="item.title"></a></li>
                    </template>
                </ul>
                <p class="mt-2 text-sm text-ink-muted" x-show="$store.learning.items.viewed.length === 0">{{ __('Topics you open appear here.') }}</p>
            </div>
        </div>

        <ul class="mt-6 grid gap-4 md:grid-cols-3">
            @foreach ([
                [route('learn.support-your-child'), 'heart', 'bg-child-soft', __('Learn how to support your child'), __('WHO Caregiver Skills Training topics, with links to the official materials.')],
                [route('learn.activities'), 'blocks', 'bg-obs-soft', __('Everyday activities'), __('Simple ideas for play and connection at home, by age.')],
                [route('learn.library'), 'book-open', 'bg-screen-soft', __('Parent resource library'), __('Trusted pages from WHO, CDC, JKM, NASOM and others.')],
            ] as [$url, $art, $tint, $title, $text])
                <li>
                    <a href="{{ $url }}" class="group flex h-full items-start gap-4 rounded-[1.75rem] {{ $tint }} p-5 transition hover:-translate-y-0.5 hover:shadow-md">
                        <span class="flex size-14 shrink-0 items-center justify-center rounded-2xl bg-surface"><x-illustration :name="$art" class="size-9" /></span>
                        <span class="min-w-0"><span class="block font-display text-lg leading-tight text-ink">{{ $title }}</span><span class="mt-1 block text-[0.9375rem] text-ink-soft">{{ $text }}</span></span>
                    </a>
                </li>
            @endforeach
        </ul>
    </section>

    {{-- Quick facts --}}
    <section aria-labelledby="facts-heading" class="bg-surface py-14">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <h2 id="facts-heading" class="text-2xl text-ink sm:text-3xl">{{ __('Good to know') }}</h2>
            <ul class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($quickFacts as $fact)
                    <li x-data="tilt(5)" class="c-tilt">
                        <a href="{{ $fact['url'] }}" class="group flex h-full flex-col rounded-[1.75rem] bg-canvas p-5 transition hover:-translate-y-0.5 hover:shadow-md">
                            <span class="font-display text-4xl leading-none text-ink tabular-nums">{{ $fact['figure'] }}</span>
                            <span class="mt-3 text-[0.9375rem] leading-relaxed text-ink-soft">{{ $fact['text'] }}</span>
                            <span class="mt-auto flex items-center justify-between pt-4 text-sm">
                                <x-meta>{{ $fact['source'] }}</x-meta>
                                <span class="inline-flex items-center gap-1 font-medium text-ink">{{ __('Read more') }}<flux:icon.arrow-right variant="micro" class="size-4 transition group-hover:translate-x-0.5 rtl:rotate-180" aria-hidden="true" /></span>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- The six sections --}}
    <section aria-labelledby="sections-heading" class="mx-auto max-w-6xl px-4 py-16 sm:px-6">
        <h2 id="sections-heading" class="text-2xl text-ink sm:text-3xl">{{ __('All topics') }}</h2>
        <ul class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($sections as $section)
                <li>
                    <a href="{{ route('learn.show', $section['slug']) }}" class="group flex h-full items-start gap-4 rounded-[1.75rem] {{ $section['tint'] }} p-5 transition hover:-translate-y-0.5 hover:shadow-md">
                        <span class="flex size-16 shrink-0 items-center justify-center rounded-2xl bg-surface"><x-illustration :name="$section['art']" class="size-10 transition duration-300 group-hover:scale-110 group-hover:-rotate-6" /></span>
                        <span class="min-w-0">
                            <span class="block font-display text-xl leading-tight text-ink">{{ $section['title'] }}</span>
                            <span class="mt-1 block text-[0.9375rem] leading-relaxed text-ink-soft">{{ $section['summary'] }}</span>
                            <span class="mt-2 inline-flex items-center gap-1 text-sm font-medium text-ink">{{ trans_choice(':count guide|:count guides', count($section['articles'])) }}<flux:icon.arrow-right variant="micro" class="size-4 transition group-hover:translate-x-0.5 rtl:rotate-180" aria-hidden="true" /></span>
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
    </section>

    {{-- Words you may hear --}}
    <section aria-labelledby="words-heading" class="mx-auto max-w-6xl px-4 pb-16 sm:px-6"
        x-data="{ word: 0, filter: '', terms: @js(collect($glossary)->pluck('term')->map(fn ($term) => mb_strtolower($term))->all()),
            shows(index) { return this.filter === '' || this.terms[index].includes(this.filter.toLowerCase()); } }">
        <div class="rounded-[2.5rem] bg-surface p-6 shadow-xs sm:p-10">
            <div class="flex items-start gap-4">
                <x-illustration name="message-circle-more" class="size-12 shrink-0" />
                <div>
                    <h2 id="words-heading" class="text-2xl text-ink sm:text-3xl">{{ __('Words you may hear') }}</h2>
                    <p class="mt-1 text-ink-soft">{{ __('Tap a word to see what it means.') }}</p>
                </div>
            </div>
            <flux:input x-model="filter" icon="magnifying-glass" :placeholder="__('Find a word')" :aria-label="__('Find a word')" class="mt-6 max-w-sm" />
            <div class="mt-4 flex flex-wrap gap-2" role="group" aria-label="{{ __('Words you may hear') }}">
                @foreach ($glossary as $index => $entry)
                    <button type="button" x-show="shows({{ $index }})" x-on:click="word = {{ $index }}" x-bind:aria-pressed="word === {{ $index }}"
                        class="inline-flex min-h-11 items-center rounded-full border-2 border-line px-4 text-[0.9375rem] font-medium text-ink-soft transition hover:border-line-strong hover:text-ink aria-pressed:border-primary aria-pressed:bg-primary aria-pressed:text-on-primary">
                        {{ $entry['term'] }}
                    </button>
                @endforeach
            </div>
            @foreach ($glossary as $index => $entry)
                <div x-show="word === {{ $index }}" @if ($index > 0) x-cloak @endif class="mt-5 flex flex-col gap-3 rounded-[1.5rem] bg-surface-muted p-5 sm:flex-row sm:items-center" aria-live="polite">
                    <p class="min-w-0 flex-1 text-ink"><span class="font-display text-lg">{{ $entry['term'] }}:</span> {{ $entry['meaning'] }}</p>
                    <button type="button" x-data="speakText(@js(app()->getLocale() === 'ms' ? 'ms' : 'en'))" x-show="supported" x-cloak x-on:click="speak(@js($entry['term'].'. '.$entry['meaning']))"
                        class="inline-flex min-h-11 shrink-0 items-center gap-1.5 rounded-full bg-surface px-3.5 text-sm font-medium text-ink shadow-xs hover:bg-surface-sunken">
                        <flux:icon.speaker-wave variant="micro" class="size-4" aria-hidden="true" />{{ __('Listen') }}
                    </button>
                    <x-learning-save type="term" :key="\Illuminate\Support\Str::slug($entry['term']) ?: 'term-'.$index" :title="$entry['term']" :url="$entry['url']" class="shrink-0" />
                    <a href="{{ $entry['url'] }}" class="inline-flex min-h-11 shrink-0 items-center gap-1.5 font-medium text-ink underline underline-offset-4 hover:decoration-transparent">{{ __('Read more') }}<flux:icon.arrow-right variant="micro" class="size-4 rtl:rotate-180" aria-hidden="true" /></a>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Where the information comes from, and help now --}}
    <div class="mx-auto max-w-6xl space-y-6 px-4 pb-12 sm:px-6">
        <section aria-labelledby="trust-heading" class="grid gap-6 rounded-[2.5rem] bg-surface-muted p-6 sm:p-10 lg:grid-cols-[0.9fr_1.1fr]">
            <div>
                <x-illustration name="shield-check" class="size-12" />
                <h2 id="trust-heading" class="mt-3 text-2xl text-ink">{{ __('Where this information comes from') }}</h2>
                <p class="mt-2 leading-relaxed text-ink-soft">{{ __('Every guide lists its sources with the date shown on each source, and the day the Cognitia team last checked them. Guides explain; they do not test, score or diagnose your child.') }}</p>
                <p class="mt-4 flex flex-wrap gap-2">
                    <x-meta>{{ __('Sources checked :date', ['date' => \Illuminate\Support\Carbon::parse($checkedOn)->translatedFormat('j M Y')]) }}</x-meta>
                    <x-meta>{{ __('Professional review: not yet reviewed') }}</x-meta>
                </p>
            </div>
            <ul class="grid gap-3 sm:grid-cols-2">
                @foreach ([
                    ['globe-alt', __('World Health Organization (WHO)'), __('What autism is, how common it is, myths and early support.')],
                    ['academic-cap', __('CDC: Learn the Signs. Act Early.'), __('Milestones by age, signs of autism and when to act early.')],
                    ['clipboard-document-check', __('M-CHAT-R/F authors'), __('The screening tool, its age range and its published scoring.')],
                    ['clipboard-document-check', __('Malay AQ-Child researchers, Universiti Malaysia Sabah'), __('The 41-item Malay AQ-Child, its age range and its cut-off.')],
                    ['building-office-2', __('JKM and NASOM, Malaysia'), __('OKU registration, community rehabilitation and early intervention.')],
                ] as [$icon, $name, $text])
                    <li class="flex gap-3 rounded-[1.25rem] bg-surface p-4">
                        <x-icon-circle :icon="$icon" tone="screening" />
                        <span class="min-w-0">
                            <span class="block font-medium text-ink">{{ $name }}</span>
                            <span class="mt-0.5 block text-sm text-ink-soft">{{ $text }}</span>
                        </span>
                    </li>
                @endforeach
            </ul>
        </section>

        <section class="flex flex-col items-start gap-4 rounded-[2rem] bg-child-soft p-6 sm:flex-row sm:items-center sm:gap-6 sm:p-8">
            <x-scene name="parent-calm" decorative class="w-28 shrink-0 sm:w-36" />
            <div class="min-w-0 flex-1">
                <h2 class="text-xl text-ink">{{ __('Worried about your child right now?') }}</h2>
                <p class="mt-1 text-ink-soft">{{ __('You know your child best. Talk to the doctor at your Klinik Kesihatan or your family doctor. You do not need to finish reading or do a screening first.') }}</p>
            </div>
            <flux:button :href="route('learn.show', 'child-development').'#act-early'">{{ __('When to talk to a doctor') }}</flux:button>
        </section>

        <x-screening-disclaimer />
        <p class="text-xs text-ink-muted">{{ __('Photos from Unsplash, used under the Unsplash License: Dragon Pan, kabita Darlami, AMONWAT DUMKRUT, Nguyen Mazic and Jerry Wang.') }}</p>
    </div>
</x-layouts::public>
