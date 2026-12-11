<x-layouts::public :title="__('Parent resource library')">
    <x-learn-nav :sections="$sections" :index="$searchIndex" current="library" />

    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 sm:py-14"
        x-data="{ query: '', category: '', language: '', savedOnly: false,
            matches(el) {
                return (this.query === '' || el.dataset.search.includes(this.query.toLowerCase()))
                    && (this.category === '' || el.dataset.category === this.category)
                    && (this.language === '' || el.dataset.language.split(',').includes(this.language))
                    && (! this.savedOnly || $store.learning.has('saved', 'resource', el.dataset.key));
            } }">
        <h1 class="text-4xl text-ink sm:text-5xl">{{ __('Parent resource library') }}</h1>
        <p class="mt-3 max-w-2xl text-lg text-ink-soft">{{ __('Trusted organisations\' own pages about autism, child development and support in Malaysia. Cognitia describes each one and links to it; the publisher\'s page is always the full and current version.') }}</p>
        <div class="mt-5 flex flex-wrap gap-2">
            <x-offline-save :url="route('learn.library')" :title="__('Parent resource library')" />
            <x-share-links :url="route('learn.library')" :title="__('Parent resource library')" />
        </div>

        <div class="mt-8 grid gap-3 sm:grid-cols-[1fr_auto_auto_auto] sm:items-center">
            <flux:input x-model="query" icon="magnifying-glass" :placeholder="__('Search resources')" :aria-label="__('Search resources')" />
            <flux:select x-model="category" :aria-label="__('Category')" class="sm:w-56">
                <flux:select.option value="">{{ __('Every category') }}</flux:select.option>
                @foreach ($categories as $category)
                    <flux:select.option :value="$category->value">{{ $category->label() }}</flux:select.option>
                @endforeach
            </flux:select>
            <flux:select x-model="language" :aria-label="__('Language')" class="sm:w-44">
                <flux:select.option value="">{{ __('Any language') }}</flux:select.option>
                <flux:select.option value="ms">Bahasa Melayu</flux:select.option>
                <flux:select.option value="en">English</flux:select.option>
            </flux:select>
            <flux:checkbox x-model="savedOnly" :label="__('Saved only')" />
        </div>

        <ul class="mt-8 grid gap-4 md:grid-cols-2">
            @foreach ($resources as $resource)
                <li x-show="matches($el)"
                    data-key="{{ $resource->learningKey() }}" data-category="{{ $resource->category->value }}" data-language="{{ $resource->language }}"
                    data-search="{{ mb_strtolower($resource->localized('title').' '.$resource->localized('description').' '.$resource->publisher) }}"
                    class="flex flex-col rounded-[1.75rem] bg-surface p-5 shadow-xs sm:p-6">
                    <p class="flex flex-wrap gap-2 text-sm"><x-meta soft>{{ $resource->category->label() }}</x-meta><x-meta soft>{{ $resource->languageLabel() }}</x-meta></p>
                    <h2 class="mt-3 font-display text-xl leading-tight text-ink">{{ $resource->localized('title') }}</h2>
                    <p class="mt-1 text-sm font-medium text-ink-muted">{{ $resource->publisher }}</p>
                    <p class="mt-3 leading-relaxed text-ink-soft">{{ $resource->localized('description') }}</p>
                    @if ($resource->audience)
                        <p class="mt-2 text-sm text-ink-soft"><span class="font-medium text-ink">{{ __('For:') }}</span> {{ $resource->localized('audience') }}</p>
                    @endif
                    <p class="mt-3 text-xs text-ink-muted">
                        @if ($resource->published_on){{ __('Published :date', ['date' => $resource->published_on->translatedFormat('j M Y')]) }} · @endif
                        {{ __('Link checked :date', ['date' => $resource->verified_on->translatedFormat('j M Y')]) }}
                        @if ($resource->licence_note) · {{ $resource->licence_note }}@endif
                    </p>
                    <div class="mt-auto flex flex-wrap items-center gap-2 pt-5">
                        <a href="{{ $resource->url }}" target="_blank" rel="noopener noreferrer"
                            x-on:click="$store.learning.viewed({ type: 'resource', key: @js($resource->learningKey()), title: @js($resource->localized('title')), url: @js($resource->url) })"
                            class="inline-flex min-h-10 items-center gap-1.5 rounded-full bg-primary px-4 text-sm font-medium text-on-primary">
                            {{ __('Open on :site', ['site' => parse_url($resource->url, PHP_URL_HOST)]) }}<flux:icon.arrow-top-right-on-square variant="micro" class="size-4" aria-hidden="true" /><span class="sr-only"> ({{ __('opens in a new tab') }})</span>
                        </a>
                        <x-learning-save type="resource" :key="$resource->learningKey()" :title="$resource->localized('title')" :url="$resource->url" />
                        <x-share-links :url="$resource->url" :title="$resource->localized('title')" />
                    </div>
                </li>
            @endforeach
        </ul>
        <p class="mt-8 text-sm text-ink-muted">{{ __('Cognitia is not responsible for the content of other websites. Resources from other countries describe their own health systems; in Malaysia, start with your Klinik Kesihatan or family doctor.') }}</p>
    </div>
</x-layouts::public>
