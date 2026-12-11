<x-layouts::public :title="__('Learn how to support your child')">
    <x-learn-nav :sections="$sections" :index="$searchIndex" current="support-your-child" />

    @php
        $topics = [
            ['chat-bubble-left-right', __('Supporting communication'), __('Ways to help your child understand you and share what they want, with words, gestures or pictures.')],
            ['users', __('Social engagement'), __('Getting and keeping your child\'s attention, and enjoying time together face to face.')],
            ['puzzle-piece', __('Everyday play'), __('Using play your child already enjoys to share attention, take turns and learn.')],
            ['clock', __('Daily routines'), __('Turning meals, bath time and dressing into chances to connect and practise skills.')],
            ['hand-raised', __('Caregiver skills'), __('Responding to challenging behaviour calmly and setting small goals with your child.')],
            ['heart', __('Caregiver well-being'), __('Looking after yourself, because caring for a child with extra needs can be tiring.')],
        ];
    @endphp

    <div class="mx-auto max-w-5xl px-4 py-10 sm:px-6 sm:py-14">
        <h1 class="text-4xl text-ink sm:text-5xl">{{ __('Learn how to support your child') }}</h1>
        <div id="cst-intro" class="mt-3 max-w-2xl space-y-3 text-lg text-ink-soft">
            <p>{{ __('The World Health Organization\'s Caregiver Skills Training (CST) teaches families everyday ways to support children with developmental delays or disabilities, including autism. It is designed for caregivers of children aged 2 to 9, and is run in groups by trained facilitators.') }}</p>
            <p>{{ __('Below are the main topics it covers, in our own words, with links to WHO\'s official materials. Cognitia does not run the programme and does not copy its materials.') }}</p>
        </div>
        <div class="mt-5 flex flex-wrap gap-2">
            <x-read-aloud target="#cst-intro" />
        </div>

        <h2 class="mt-12 text-2xl text-ink">{{ __('What the programme covers') }}</h2>
        <ul class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($topics as [$icon, $topic, $text])
                <li class="rounded-[1.5rem] bg-surface p-5 shadow-xs">
                    <x-icon-circle :icon="$icon" tone="child" />
                    <h3 class="mt-3 font-display text-lg text-ink">{{ $topic }}</h3>
                    <p class="mt-1 text-[0.9375rem] text-ink-soft">{{ $text }}</p>
                </li>
            @endforeach
        </ul>

        <h2 class="mt-12 text-2xl text-ink">{{ __('Official WHO materials') }}</h2>
        <ul class="mt-5 space-y-4">
            @foreach ($resources as $resource)
                <li class="rounded-[1.5rem] bg-surface p-5 shadow-xs sm:p-6">
                    <h3 class="font-display text-xl text-ink">{{ $resource->localized('title') }}</h3>
                    <p class="mt-2 text-ink-soft">{{ $resource->localized('description') }}</p>
                    <dl class="mt-3 grid gap-x-6 gap-y-1 text-sm sm:grid-cols-2">
                        @if ($resource->audience)
                            <div><dt class="inline font-medium text-ink">{{ __('For:') }}</dt> <dd class="inline text-ink-soft">{{ $resource->localized('audience') }}</dd></div>
                        @endif
                        <div><dt class="inline font-medium text-ink">{{ __('Source:') }}</dt> <dd class="inline text-ink-soft">{{ $resource->publisher }}</dd></div>
                        <div><dt class="inline font-medium text-ink">{{ __('Language:') }}</dt> <dd class="inline text-ink-soft">{{ $resource->languageLabel() }}</dd></div>
                        <div><dt class="inline font-medium text-ink">{{ __('Last reviewed:') }}</dt> <dd class="inline text-ink-soft">{{ $resource->verified_on->translatedFormat('j M Y') }}</dd></div>
                    </dl>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <a href="{{ $resource->url }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-10 items-center gap-1.5 rounded-full bg-primary px-4 text-sm font-medium text-on-primary">
                            {{ __('Open on who.int') }}<flux:icon.arrow-top-right-on-square variant="micro" class="size-4" aria-hidden="true" /><span class="sr-only"> ({{ __('opens in a new tab') }})</span>
                        </a>
                        <x-learning-save type="resource" :key="$resource->learningKey()" :title="$resource->localized('title')" :url="$resource->url" />
                    </div>
                </li>
            @endforeach
        </ul>

        <p class="mt-8 flex gap-3 rounded-2xl bg-watch-soft p-4 text-[0.9375rem] text-ink" role="note">
            <flux:icon.information-circle variant="mini" class="mt-0.5 size-5 shrink-0 text-watch-ink" aria-hidden="true" />
            <span>{{ __('This is general education, not personalised therapy or treatment. WHO materials are in English and are licensed CC BY-NC-SA 3.0 IGO. To join a programme, ask your child\'s doctor or therapist what is available near you.') }}</span>
        </p>
        <p class="mt-6"><a href="{{ route('learn.activities') }}" class="font-medium text-ink underline underline-offset-4">{{ __('Try everyday activities you can do at home') }}</a></p>
    </div>
</x-layouts::public>
