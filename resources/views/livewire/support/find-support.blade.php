@php
    $pathway = [
        ['heart', 'bg-child-soft', __('Talk to your child\'s clinic doctor'), __('Your Klinik Kesihatan or family doctor can check your child and, if needed, write a referral letter. Bring your Cognitia report.'), __('Usually the first step')],
        ['clipboard-check', 'bg-screen-soft', __('Specialist assessment'), __('A developmental paediatrician or child psychiatrist assesses your child. Only a specialist can diagnose autism.'), __('Usually needs a referral')],
        ['message-circle-more', 'bg-obs-soft', __('Therapy and support'), __('Speech, occupational therapy, psychology and hearing checks help with communication, everyday skills and behaviour.'), __('Some need a referral')],
        ['sprout', 'bg-signal-soft', __('Early intervention'), __('Programmes for young children and families. Support can start before or alongside a diagnosis.'), __('Ask the centre')],
    ];
    $typeLabels = [
        'clinic' => __('Klinik Kesihatan and child health clinics'),
        'hospital' => __('Hospitals with specialist services'),
        'paediatrics' => __('Paediatricians and developmental paediatrics'),
        'psychology' => __('Clinical psychologists'),
        'speech' => __('Speech-language therapists'),
        'occupational' => __('Occupational therapists'),
        'audiology' => __('Audiologists'),
        'early_intervention' => __('Early intervention centres'),
        'pdk' => __('PDK community rehabilitation'),
        'pks' => __('PKS one-stop centres'),
        'community' => __('Welfare offices and community organisations'),
    ];
    $stageNotes = [
        'initial_screening' => __('A usual first stop to discuss developmental concerns. Ask whether developmental screening is available and whether you need a referral.'),
        'specialist_assessment' => __('Specialist assessment is usually arranged here by referral. Ask whether paediatric, developmental or child psychiatry assessment is available.'),
        'allied_health' => __('Therapy and assessment support. Ask whether they see young children and whether you need a referral.'),
        'early_intervention' => __('A programme for young children and families. Ask about places, fees and whether a diagnosis is needed.'),
        'community_support' => __('Community or welfare support, not a healthcare or diagnostic service. It cannot assess or diagnose autism.'),
    ];

    // Each step has its own look: step 1 is warm marigold ("start here"), step 2 is sky ("specialist").
    $steps = [
        'initial_screening' => [
            'number' => 1,
            'kicker' => __('Start here'),
            'title' => __('First check at a clinic'),
            'text' => __('A nurse or doctor checks how your child talks, plays and moves, and refers you on if needed.'),
            'where' => __('Klinik Kesihatan, KKIA and community clinics'),
            'flag' => __('Usually no referral needed'),
            'flagIcon' => 'check-circle',
            'art' => 'heart',
            'icon' => 'heart',
            'tone' => 'child',
            'soft' => 'bg-child-soft',
            'solid' => 'bg-child',
            'ink' => 'text-child-ink',
            'ring' => 'has-checked:border-child-ink',
        ],
        'specialist_assessment' => [
            'number' => 2,
            'kicker' => __('After a referral'),
            'title' => __('Specialist assessment'),
            'text' => __('A developmental paediatrician or child psychiatrist assesses your child. Only a specialist can diagnose autism.'),
            'where' => __('Government hospitals with specialist services'),
            'flag' => __('Referral letter usually needed'),
            'flagIcon' => 'document-text',
            'art' => 'clipboard-check',
            'icon' => 'building-library',
            'tone' => 'screening',
            'soft' => 'bg-screen-soft',
            'solid' => 'bg-screen',
            'ink' => 'text-screen-ink',
            'ring' => 'has-checked:border-screen-ink',
        ],
        'allied_health' => [
            'number' => 3,
            'title' => __('Therapy and support'),
            'where' => __('Therapists, psychologists and hearing services'),
            'flag' => __('Some need a referral'),
            'flagIcon' => 'document-text',
            'icon' => 'chat-bubble-left-ellipsis',
            'tone' => 'obs',
            'soft' => 'bg-obs-soft',
            'solid' => 'bg-obs',
            'ink' => 'text-obs-ink',
        ],
        'early_intervention' => [
            'number' => 4,
            'title' => __('Early intervention'),
            'where' => __('Programmes for young children and families'),
            'flag' => __('Ask the centre'),
            'flagIcon' => 'information-circle',
            'icon' => 'sparkles',
            'tone' => 'obs',
            'soft' => 'bg-obs-soft',
            'solid' => 'bg-obs',
            'ink' => 'text-obs-ink',
        ],
        'community_support' => [
            'number' => null,
            'title' => __('Community and family support'),
            'where' => __('Not a healthcare or diagnostic service'),
            'flag' => __('Community support'),
            'flagIcon' => 'users',
            'icon' => 'user-group',
            'tone' => 'home',
            'soft' => 'bg-signal-soft',
            'solid' => 'bg-signal',
            'ink' => 'text-ink-soft',
        ],
    ];
@endphp

<div class="mx-auto w-full max-w-5xl space-y-10">
    {{-- Header and search --}}
    <section x-data="tilt(3)" aria-labelledby="support-heading" class="c-tilt relative overflow-hidden rounded-[2rem] bg-screen-soft px-5 py-7 sm:px-10 sm:py-10">
        <div class="pointer-events-none absolute -end-2 -bottom-4 hidden items-end gap-2 md:flex" aria-hidden="true">
            <x-illustration name="map-pin" class="c-bob size-20 -rotate-6" />
            <x-illustration name="heart" class="c-bob size-14 [animation-delay:-3s]" />
        </div>
        <div class="relative max-w-2xl">
            <h1 id="support-heading" class="text-3xl text-ink sm:text-4xl">{{ __('Find professional support') }}</h1>
            <p class="mt-3 text-ink-soft">{{ __('Government clinics and hospitals near you where families start the autism pathway, from the Ministry of Health facility list. Cognitia lists them; it does not recommend, assess or book them.') }}</p>
        </div>

        <form wire:submit="search" class="relative mt-6 flex max-w-2xl flex-col gap-3 sm:flex-row sm:items-start">
            <div class="min-w-0 flex-1">
                <flux:input wire:model="place" icon="magnifying-glass" :placeholder="__('Postcode, district or town, e.g. 43650 or Hulu Langat')" :aria-label="__('Postcode, district or town')" autocomplete="postal-code" />
                <flux:error name="place" />
            </div>
            <flux:button type="submit" variant="primary">{{ __('Search') }}</flux:button>
        </form>

        <div x-data="nearMe" class="relative mt-3 flex flex-wrap items-center gap-x-4 gap-y-2 text-sm">
            @if ($nearLatitude !== null)
                <span class="flex items-center gap-2 text-ink"><flux:icon.map-pin variant="micro" class="size-4" aria-hidden="true" />{{ __('Searching near your approximate location (rounded to about 1 km).') }}</span>
                <button type="button" wire:click="clearLocation" class="inline-flex min-h-11 items-center font-medium text-ink underline underline-offset-4">{{ __('Stop using my location') }}</button>
            @else
                <button type="button" x-on:click="locate()" x-bind:disabled="busy" class="inline-flex min-h-11 items-center gap-2 rounded-full bg-surface px-4 font-medium text-ink shadow-xs hover:bg-surface-muted disabled:opacity-60">
                    <flux:icon.map-pin variant="micro" class="size-4" aria-hidden="true" />
                    <span x-show="! busy">{{ __('Use my location (optional)') }}</span>
                    <span x-show="busy" x-cloak>{{ __('Finding you…') }}</span>
                </button>
                <span class="text-ink-muted">{{ __('Only used for this search, rounded to about 1 km, and never saved.') }}</span>
                <span x-show="error === 'denied'" x-cloak class="w-full text-watch-ink" role="status">{{ __('Location was not shared. You can search by postcode or district instead.') }}</span>
                <span x-show="error === 'unsupported'" x-cloak class="w-full text-watch-ink" role="status">{{ __('This browser cannot share a location. Search by postcode or district instead.') }}</span>
            @endif
        </div>

        <ul class="relative mt-6 flex flex-wrap gap-x-6 gap-y-2 text-sm text-ink-soft md:pe-40">
            <li class="flex items-center gap-2"><flux:icon.shield-check variant="micro" class="size-4 text-signal" aria-hidden="true" />{{ __('Official Ministry of Health facility list') }}</li>
            <li class="flex items-center gap-2"><flux:icon.bolt variant="micro" class="size-4 text-screen-ink" aria-hidden="true" />{{ __('Searched on Cognitia itself, no outside service') }}</li>
            <li class="flex items-center gap-2"><flux:icon.lock-closed variant="micro" class="size-4 text-ink-muted" aria-hidden="true" />{{ __('Your child\'s information is never shared') }}</li>
        </ul>
    </section>

    {{-- How the pathway usually works --}}
    <section aria-labelledby="pathway-heading">
        <h2 id="pathway-heading" class="text-xl text-ink">{{ __('How the autism pathway usually works') }}</h2>
        <p class="mt-1 text-ink-soft">{{ __('Every family\'s path is different. These are the usual steps in Malaysia.') }}</p>
        <ol class="mt-5 grid gap-4 md:grid-cols-4">
            @foreach ($pathway as [$art, $tint, $title, $text, $note])
                <li class="relative flex gap-4 rounded-[1.5rem] border border-line bg-surface p-5 md:flex-col md:gap-3">
                    @unless ($loop->last)
                        <span class="absolute top-1/2 -end-3 hidden h-0.5 w-4 bg-line-strong md:block" aria-hidden="true"></span>
                    @endunless
                    <span class="relative flex size-14 shrink-0 items-center justify-center rounded-2xl {{ $tint }}">
                        <x-illustration :name="$art" class="size-9" />
                        <span class="absolute -end-1.5 -top-1.5 flex size-6 items-center justify-center rounded-full bg-primary font-display text-sm text-on-primary">{{ $loop->iteration }}</span>
                    </span>
                    <div class="min-w-0">
                        <h3 class="font-display text-lg leading-tight text-ink">{{ $title }}</h3>
                        <p class="mt-1 text-[0.9375rem] leading-relaxed text-ink-soft">{{ $text }}</p>
                        <p class="mt-2"><x-meta>{{ $note }}</x-meta></p>
                    </div>
                </li>
            @endforeach
        </ol>
        <div class="mt-4 flex flex-wrap items-center gap-3">
            <flux:button :href="route('child.report')" size="sm" icon="document-arrow-down" wire:navigate>{{ __('Prepare your Cognitia report') }}</flux:button>
            <span class="text-sm text-ink-muted">{{ __('Doctors and therapists find it useful to see the screening and observations.') }}</span>
        </div>
    </section>

    {{-- What to know before contacting anyone --}}
    <p class="flex gap-3 rounded-2xl bg-watch-soft p-4 text-[0.9375rem] leading-relaxed text-ink" role="note">
        <flux:icon.information-circle variant="mini" class="mt-0.5 size-5 shrink-0 text-watch-ink" aria-hidden="true" />
        <span>{{ __('Contact the provider to confirm which services are available, fees, waiting times and whether you need a referral. Not every clinic offers developmental screening, and not every paediatrician carries out developmental or autism assessments.') }}</span>
    </p>

    {{-- Filters --}}
    <section aria-label="{{ __('Filter the results') }}" class="space-y-5">
        <fieldset>
            <div class="mb-3 flex flex-wrap items-baseline justify-between gap-3">
                <legend class="font-medium text-ink">{{ __('Which step are you looking for?') }}</legend>
                <label class="inline-flex min-h-11 cursor-pointer items-center gap-2 rounded-full border-2 border-line bg-surface px-4 text-[0.9375rem] font-medium text-ink-soft transition-colors hover:border-line-strong has-checked:border-primary has-checked:bg-primary has-checked:text-on-primary has-focus-visible:outline-3 has-focus-visible:outline-offset-2 has-focus-visible:outline-focus">
                    <input type="radio" wire:model.live="stage" value="" class="sr-only">
                    {{ __('Show both steps') }}
                </label>
            </div>
            <div class="grid items-stretch gap-3 md:grid-cols-[1fr_auto_1fr]">
                @foreach ($stages as $stageOption)
                    @php $step = $steps[$stageOption->value]; @endphp
                    @if (! $loop->first)
                        <span class="flex items-center justify-center text-ink-muted" aria-hidden="true">
                            <flux:icon.arrow-right class="size-6 max-md:rotate-90" />
                        </span>
                    @endif
                    <label wire:key="stage-{{ $stageOption->value }}"
                        class="relative flex cursor-pointer gap-4 overflow-hidden rounded-[1.5rem] border-2 border-transparent {{ $step['soft'] }} p-5 transition hover:-translate-y-px hover:shadow-sm {{ $step['ring'] }} has-checked:shadow-md has-focus-visible:outline-3 has-focus-visible:outline-offset-2 has-focus-visible:outline-focus">
                        <input type="radio" wire:model.live="stage" value="{{ $stageOption->value }}" class="sr-only">
                        <span class="absolute inset-y-0 start-0 w-2 {{ $step['solid'] }}" aria-hidden="true"></span>
                        <span class="relative flex size-16 shrink-0 items-center justify-center rounded-2xl bg-surface">
                            <x-illustration :name="$step['art']" class="size-10" />
                            <span class="absolute -end-2 -top-2 flex size-7 items-center justify-center rounded-full bg-primary font-display text-on-primary">{{ $step['number'] }}</span>
                        </span>
                        <span class="min-w-0">
                            <span class="block text-sm font-medium {{ $step['ink'] }}">{{ __('Step :n', ['n' => $step['number']]) }}: {{ $step['kicker'] }}</span>
                            <span class="mt-0.5 block font-display text-xl leading-tight text-ink">{{ $step['title'] }}</span>
                            <span class="mt-1 block text-[0.9375rem] text-ink-soft">{{ $step['text'] }}</span>
                            <span class="mt-3 flex flex-wrap items-center gap-x-3 gap-y-1 text-sm">
                                <span class="inline-flex items-center gap-1.5 font-medium {{ $step['ink'] }}"><flux:icon :name="$step['flagIcon']" variant="micro" class="size-4" aria-hidden="true" />{{ $step['flag'] }}</span>
                                @if (isset($stageCounts[$stageOption->value]))
                                    <x-meta class="tabular-nums">{{ trans_choice(':count nearby|:count nearby', $stageCounts[$stageOption->value]) }}</x-meta>
                                @endif
                            </span>
                        </span>
                    </label>
                @endforeach
            </div>
        </fieldset>

        <div class="flex flex-col gap-4">
            <fieldset class="flex flex-wrap items-center gap-3">
                <legend class="mb-2 w-full text-sm font-medium text-ink-muted">{{ __('Healthcare') }}</legend>
                @foreach (collect($typeFilters)->except($communityFilters) as $key => $specialties)
                    <label wire:key="type-{{ $key }}" class="inline-flex min-h-11 cursor-pointer items-center gap-2 rounded-full border-2 border-dashed border-line-strong px-4 text-[0.9375rem] font-medium text-ink-muted transition-colors select-none hover:text-ink has-checked:border-solid has-checked:border-primary has-checked:bg-surface has-checked:text-ink has-focus-visible:outline-3 has-focus-visible:outline-offset-2 has-focus-visible:outline-focus">
                        <input type="checkbox" value="{{ $key }}" wire:model.live="types" class="sr-only">
                        <flux:icon :name="$specialties[0]->icon()" variant="micro" class="size-4" aria-hidden="true" />
                        {{ $typeLabels[$key] }}
                    </label>
                @endforeach
            </fieldset>
            <fieldset class="flex flex-wrap items-center gap-3">
                <legend class="mb-2 w-full text-sm font-medium text-ink-muted">{{ __('Community support (not healthcare)') }}</legend>
                @foreach (collect($typeFilters)->only($communityFilters) as $key => $specialties)
                    <label wire:key="type-{{ $key }}" class="inline-flex min-h-11 cursor-pointer items-center gap-2 rounded-full border-2 border-dashed border-line-strong px-4 text-[0.9375rem] font-medium text-ink-muted transition-colors select-none hover:text-ink has-checked:border-solid has-checked:border-primary has-checked:bg-surface has-checked:text-ink has-focus-visible:outline-3 has-focus-visible:outline-offset-2 has-focus-visible:outline-focus">
                        <input type="checkbox" value="{{ $key }}" wire:model.live="types" class="sr-only">
                        <flux:icon :name="$specialties[0]->icon()" variant="micro" class="size-4" aria-hidden="true" />
                        {{ $typeLabels[$key] }}
                    </label>
                @endforeach
            </fieldset>
            <flux:select wire:model.live="radius" class="w-44" :aria-label="__('Distance')">
                <flux:select.option value="10">{{ __('Within 10 km') }}</flux:select.option>
                <flux:select.option value="25">{{ __('Within 25 km') }}</flux:select.option>
                <flux:select.option value="50">{{ __('Within 50 km') }}</flux:select.option>
            </flux:select>
        </div>
    </section>

    {{-- Results --}}
    <section aria-labelledby="results-heading" wire:loading.class="opacity-60" class="transition-opacity">
        @if (! $searched)
            <x-empty-state illustration="map-pin" :heading="__('Search to see places near you')" :description="__('Enter a postcode, district or town, or use your location.')" />
        @elseif ($origin === null)
            <x-empty-state illustration="search" :heading="__('We could not find that place')" :description="__('Try a 5-digit postcode, or a district such as Petaling or Johor Bahru.')" />
        @else
            <div x-data="supportMap(@js($mapPoints), @js($origin), @js($mapTiles))" wire:key="map-{{ md5(json_encode($mapPoints).json_encode($origin)) }}">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 id="results-heading" class="text-xl text-ink" aria-live="polite">
                            @if ($hasMore)
                                {{ __('The nearest :count places within :km km of :place', ['count' => $results->count(), 'km' => $radius, 'place' => $origin['label']]) }}
                            @else
                                {{ trans_choice(':count place within :km km of :place|:count places within :km km of :place', $results->count(), ['km' => $radius, 'place' => $origin['label']]) }}
                            @endif
                        </h2>
                        @if ($hasMore)
                            <p class="mt-1 text-sm text-ink-muted">{{ __('There are more further away. Choose a smaller distance, a step or a type to narrow the list.') }}</p>
                        @endif
                    </div>
                    @if ($results->isNotEmpty())
                        <flux:button size="sm" icon="map" x-show="! open" x-on:click="show()">{{ __('Show map') }}</flux:button>
                        <flux:button size="sm" icon="list-bullet" x-show="open" x-cloak x-on:click="hide()">{{ __('Hide map') }}</flux:button>
                    @endif
                </div>

                <div x-show="open" x-cloak class="mt-4 overflow-hidden rounded-[1.5rem] border border-line">
                    <div x-ref="map" class="h-[26rem] w-full bg-surface-muted" role="img" aria-label="{{ __('Map of the places listed below') }}"></div>
                    <div class="flex flex-wrap items-center gap-x-5 gap-y-1 bg-surface px-4 py-2 text-xs text-ink-muted">
                        <span class="flex items-center gap-1.5"><span class="size-3 rounded-full border-2 border-primary bg-child" aria-hidden="true"></span>{{ __('Step 1: first check at a clinic') }}</span>
                        <span class="flex items-center gap-1.5"><span class="size-3 rounded-full border-2 border-primary bg-screen" aria-hidden="true"></span>{{ __('Step 2: specialist assessment') }}</span>
                        <span>{{ __('Map loaded from OpenStreetMap only after you opened it. Your search details are not sent to the map.') }}</span>
                    </div>
                </div>

                @if ($results->isEmpty())
                    <div class="mt-4 rounded-[1.5rem] border border-line bg-surface p-6 text-center">
                        <x-illustration name="search" class="mx-auto size-14" />
                        <h3 class="mt-3 font-display text-lg text-ink">{{ __('Nothing listed nearby with these filters') }}</h3>
                        <p class="mx-auto mt-1 max-w-prose text-ink-soft">{{ __('Try a wider distance, another step, or fewer types. You can also search the official registers below, or ask your clinic doctor for a referral.') }}</p>
                        @if ($radius < 50)
                            <flux:button size="sm" class="mt-4" wire:click="$set('radius', 50)">{{ __('Search within 50 km') }}</flux:button>
                        @endif
                    </div>
                @else
                    <div class="mt-6 grid gap-6 lg:grid-cols-[minmax(0,1fr)_17rem] lg:items-start">
                        <div class="space-y-8">
                            @foreach ($resultsByStage as $stageValue => $rows)
                                @php $step = $steps[$stageValue]; @endphp
                                <section aria-labelledby="group-{{ $stageValue }}" wire:key="group-{{ $stageValue }}">
                                    <header class="flex items-center gap-3 rounded-2xl {{ $step['soft'] }} px-4 py-3">
                                        <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-primary font-display text-lg text-on-primary">
                                            @if ($step['number'])
                                                {{ $step['number'] }}
                                            @else
                                                <flux:icon.user-group variant="micro" class="size-4" aria-hidden="true" />
                                            @endif
                                        </span>
                                        <div class="min-w-0">
                                            <h3 id="group-{{ $stageValue }}" class="font-display text-lg leading-tight text-ink">{{ $step['title'] }}</h3>
                                            <p class="text-sm {{ $step['ink'] }}">{{ $step['where'] }} · {{ trans_choice(':count place|:count places', $rows->count()) }}</p>
                                        </div>
                                    </header>

                                    <ul class="mt-3 space-y-3">
                                        @foreach ($rows as $row)
                                            @php
                                                $provider = $row['provider'];
                                                $service = $provider->services->first();
                                                $tel = $provider->phone ? preg_replace('/[^\d+]/', '', $provider->phone) : null;
                                                $directions = 'https://www.google.com/maps/dir/?api=1&destination='.$provider->latitude.','.$provider->longitude;
                                                $lastVerified = $provider->lastVerifiedOn();
                                            @endphp
                                            <li wire:key="provider-{{ $provider->id }}" class="relative overflow-hidden rounded-[1.5rem] border border-line bg-surface">
                                                <span class="absolute inset-y-0 start-0 w-1.5 {{ $step['solid'] }}" aria-hidden="true"></span>
                                                <div class="flex gap-4 p-5 ps-6 sm:p-6 sm:ps-7">
                                                    <x-icon-circle :icon="$step['icon']" :tone="$step['tone']" size="lg" class="max-sm:hidden" />
                                                    <div class="min-w-0 flex-1">
                                                        <div class="flex flex-wrap items-start justify-between gap-x-4 gap-y-2">
                                                            <div class="min-w-0">
                                                                <h4 class="font-display text-lg text-ink">{{ $provider->name }}</h4>
                                                                <p class="text-sm text-ink-muted">{{ $provider->provider_type->label() }}</p>
                                                            </div>
                                                            <x-meta class="shrink-0 tabular-nums">{{ __(':km km away', ['km' => number_format($row['distance'], 1)]) }}</x-meta>
                                                        </div>

                                                        <p class="mt-3 flex flex-wrap items-center gap-x-3 gap-y-1 text-sm">
                                                            <span class="inline-flex items-center gap-1.5 rounded-md {{ $step['soft'] }} px-2 py-0.5 font-medium {{ $step['ink'] }}">{{ $step['number'] ? __('Step :n', ['n' => $step['number']]).': ' : '' }}{{ $step['title'] }}</span>
                                                            <span class="inline-flex items-center gap-1.5 font-medium {{ $step['ink'] }}"><flux:icon :name="$step['flagIcon']" variant="micro" class="size-4" aria-hidden="true" />{{ $step['flag'] }}</span>
                                                        </p>

                                                        <p class="mt-2 text-[0.9375rem] text-ink-soft">
                                                            {{ $stageNotes[$stageValue] }}
                                                        </p>
                                                        @if ($provider->services_summary)
                                                            <p class="mt-1 text-sm text-ink-soft"><span class="font-medium text-ink">{{ __('Services listed:') }}</span> {{ $provider->services_summary }}</p>
                                                        @elseif ($service)
                                                            <p class="mt-1 text-xs text-ink-muted">{{ $provider->services->map(fn ($item) => $item->specialty->label())->implode(', ') }}. {{ $provider->source->key === \App\Models\SupportSource::MOH ? __('Services offered are not stated in the MoH list.') : __('Services offered are not stated in the source.') }}</p>
                                                        @endif

                                                        <dl class="mt-4 grid gap-x-6 gap-y-2 text-[0.9375rem] sm:grid-cols-2">
                                                            <div class="flex gap-2">
                                                                <dt class="sr-only">{{ __('Address') }}</dt>
                                                                <flux:icon.map-pin variant="micro" class="mt-1 size-4 shrink-0 text-ink-muted" aria-hidden="true" />
                                                                <dd class="text-ink-soft">{{ collect([$provider->address, trim(($provider->postcode ?? '').' '.($provider->district ?? '')), $provider->state])->filter()->implode(', ') }}</dd>
                                                            </div>
                                                            <div class="flex gap-2">
                                                                <dt class="sr-only">{{ __('Telephone') }}</dt>
                                                                <flux:icon.phone variant="micro" class="mt-1 size-4 shrink-0 text-ink-muted" aria-hidden="true" />
                                                                <dd class="text-ink-soft">{{ $provider->phone ?? __('Phone not listed in the source') }}</dd>
                                                            </div>
                                                            @if ($provider->operating_hours)
                                                                <div class="flex gap-2">
                                                                    <dt class="sr-only">{{ __('Opening hours') }}</dt>
                                                                    <flux:icon.clock variant="micro" class="mt-1 size-4 shrink-0 text-ink-muted" aria-hidden="true" />
                                                                    <dd class="text-ink-soft">{{ $provider->operating_hours }}</dd>
                                                                </div>
                                                            @endif
                                                        </dl>
                                                        <p class="mt-3 flex flex-wrap items-center gap-x-3 gap-y-1 text-sm text-ink-muted">
                                                            <x-status :tone="$provider->verification_status->tone()" :label="$provider->verification_status->label()" />
                                                            <span>{{ __('Source: :source', ['source' => $provider->source->name]) }}</span>
                                                            @if ($lastVerified)
                                                                <span>{{ __('Last verified :date', ['date' => $lastVerified->translatedFormat('j M Y')]) }}</span>
                                                            @endif
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="flex flex-wrap gap-2 border-t border-line bg-surface-muted px-5 py-3 ps-6 sm:px-6 sm:ps-7">
                                                    @if ($tel)
                                                        <flux:button size="sm" variant="primary" icon="phone" href="tel:{{ $tel }}">{{ __('Call') }}</flux:button>
                                                    @endif
                                                    <flux:button size="sm" icon="map" :href="$directions" target="_blank" rel="noopener noreferrer">{{ __('Directions') }}<span class="sr-only"> ({{ __('opens Google Maps in a new tab') }})</span></flux:button>
                                                    @if ($provider->website)
                                                        <flux:button size="sm" icon="globe-alt" :href="$provider->website" target="_blank" rel="noopener noreferrer">{{ __('Website') }}<span class="sr-only"> ({{ __('opens in a new tab') }})</span></flux:button>
                                                    @endif
                                                    @php $isSaved = in_array($provider->id, $savedIds, true); @endphp
                                                    <flux:button size="sm" :icon="$isSaved ? 'bookmark-slash' : 'bookmark'" wire:click="toggleSaved({{ $provider->id }})" :aria-pressed="$isSaved ? 'true' : 'false'">{{ $isSaved ? __('Saved') : __('Save') }}</flux:button>
                                                    <flux:modal.trigger name="report-provider">
                                                        <flux:button size="sm" variant="ghost" icon="flag" wire:click="startReport({{ $provider->id }})">{{ __('Report a problem') }}</flux:button>
                                                    </flux:modal.trigger>
                                                </div>
                                            </li>
                                        @endforeach
                                    </ul>
                                </section>
                            @endforeach
                        </div>

                        <aside class="rounded-[1.5rem] bg-child-soft p-5 lg:sticky lg:top-24" aria-labelledby="before-call-heading">
                            <x-illustration name="lightbulb" class="size-10" />
                            <h3 id="before-call-heading" class="mt-2 font-display text-lg text-ink">{{ __('Before you call') }}</h3>
                            <ul class="mt-3 space-y-2 text-[0.9375rem] text-ink-soft">
                                @foreach ([
                                    __('Ask whether they see young children and assess or support autism.'),
                                    __('Ask about waiting times and fees.'),
                                    __('Ask whether you need a referral letter.'),
                                    __('Mention your child\'s age and the screening result.'),
                                    __('Bring your Cognitia report and your child\'s health record book.'),
                                ] as $tip)
                                    <li class="flex gap-2"><flux:icon.check variant="mini" class="mt-0.5 size-5 shrink-0 text-child-ink" aria-hidden="true" />{{ $tip }}</li>
                                @endforeach
                            </ul>
                        </aside>
                    </div>
                @endif
            </div>
        @endif
    </section>

    {{-- Places the parent saved --}}
    @if ($savedProviders->isNotEmpty())
        <section aria-labelledby="saved-heading" class="rounded-[1.75rem] border border-line bg-surface p-5 sm:p-6">
            <h2 id="saved-heading" class="flex items-center gap-2 text-xl text-ink"><flux:icon.bookmark variant="mini" class="size-5 text-ink-muted" aria-hidden="true" />{{ __('Your saved places') }}</h2>
            <ul class="mt-3 divide-y divide-line">
                @foreach ($savedProviders as $saved)
                    <li wire:key="saved-{{ $saved->id }}" class="flex flex-wrap items-center justify-between gap-3 py-3">
                        <div class="min-w-0">
                            <p class="font-medium text-ink">{{ $saved->name }}</p>
                            <p class="text-sm text-ink-muted">{{ $saved->provider_type->label() }}@if ($saved->phone) · {{ $saved->phone }}@endif</p>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            @if ($saved->phone)
                                <flux:button size="sm" icon="phone" href="tel:{{ preg_replace('/[^\d+]/', '', $saved->phone) }}">{{ __('Call') }}</flux:button>
                            @endif
                            <flux:button size="sm" variant="ghost" icon="bookmark-slash" wire:click="toggleSaved({{ $saved->id }})">{{ __('Remove') }}</flux:button>
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    {{-- Who can help --}}
    <section aria-labelledby="who-heading">
        <h2 id="who-heading" class="text-xl text-ink">{{ __('Who can help, and how') }}</h2>
        <p class="mt-1 text-ink-soft">{{ __('General descriptions. Each provider\'s own services must be confirmed with them.') }}</p>
        <ul class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($professionals as $professional)
                <li class="rounded-[1.25rem] border border-line bg-surface p-4">
                    <x-icon-circle :icon="$professional->icon()" tone="screening" size="sm" />
                    <h3 class="mt-2 font-medium text-ink">{{ $professional->label() }}</h3>
                    <p class="mt-1 text-sm text-ink-soft">{{ $professional->howTheyHelp() }}</p>
                    <p class="mt-2"><x-meta soft>{{ $professional->defaultStage()->label() }}</x-meta></p>
                </li>
            @endforeach
        </ul>
    </section>

    {{-- Official registers and directories, linked rather than copied --}}
    <section aria-labelledby="registers-heading" class="rounded-[1.75rem] bg-surface-muted p-5 sm:p-8">
        <h2 id="registers-heading" class="text-xl text-ink">{{ __('Search official registers and directories yourself') }}</h2>
        <p class="mt-1 text-ink-soft">{{ __('Use the official registers to find and check specialists and therapists. Directories are run by other organisations; Cognitia links to them but does not copy or check their listings.') }}</p>
        <ul class="mt-4 grid gap-3 md:grid-cols-2">
            @foreach ($directories as $directory)
                <li wire:key="directory-{{ $directory->id }}">
                    <a href="{{ $directory->url }}" target="_blank" rel="noopener noreferrer" class="c-card-link flex h-full gap-3 p-4">
                        <x-icon-circle :icon="$directory->is_register ? 'shield-check' : 'book-open'" :tone="$directory->is_register ? 'done' : 'paper'" />
                        <span class="min-w-0">
                            <span class="flex flex-wrap items-center gap-x-2 font-medium text-ink">{{ $directory->name }}<flux:icon.arrow-top-right-on-square variant="micro" class="size-4 text-ink-muted" aria-hidden="true" /></span>
                            <span class="mt-0.5 block text-sm text-ink-soft">{{ $directory->description }}</span>
                            <span class="mt-1 block text-xs text-ink-muted">{{ $directory->is_register ? __('Official register') : __('Third-party directory: not checked by Cognitia') }}</span>
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
    </section>

    {{-- Community and welfare support, linked rather than copied --}}
    @if ($communityDirectories->isNotEmpty())
        <section aria-labelledby="community-heading" class="rounded-[1.75rem] bg-signal-soft p-5 sm:p-8">
            <h2 id="community-heading" class="text-xl text-ink">{{ __('Community and family support') }}</h2>
            <p class="mt-1 max-w-[65ch] text-ink-soft">{{ __('Welfare and community services can help with daily life, OKU registration and support for your family. They are not healthcare services and do not assess or diagnose autism.') }}</p>
            <ul class="mt-4 grid gap-3 md:grid-cols-2">
                @foreach ($communityDirectories as $directory)
                    <li wire:key="community-{{ $directory->id }}" class="flex flex-col gap-2">
                        <a href="{{ $directory->url }}" target="_blank" rel="noopener noreferrer" class="c-card-link flex flex-1 gap-3 p-4">
                            <x-icon-circle icon="user-group" tone="paper" />
                            <span class="min-w-0">
                                <span class="flex flex-wrap items-center gap-x-2 font-medium text-ink">{{ $directory->name }}<flux:icon.arrow-top-right-on-square variant="micro" class="size-4 text-ink-muted" aria-hidden="true" /></span>
                                <span class="mt-0.5 block text-sm text-ink-soft">{{ $directory->description }}</span>
                                <span class="mt-1 block text-xs text-ink-muted">{{ __('Official list on the publisher\'s website. Cognitia links to it and does not copy it.') }}</span>
                            </span>
                        </a>
                        <x-share-links :url="$directory->url" :title="$directory->name" />
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    <flux:modal name="report-provider" class="w-full max-w-lg">
        <form wire:submit="submitReport" class="space-y-5">
            <div>
                <flux:heading size="lg">{{ __('Report a problem with this listing') }}</flux:heading>
                @if ($reportingProvider)
                    <flux:text class="mt-1">{{ $reportingProvider->name }}</flux:text>
                @endif
                <flux:text class="mt-2">{{ __('An administrator checks every report before changing the directory. Please do not include any information about your child.') }}</flux:text>
            </div>
            <flux:radio.group wire:model="reportIssue" :label="__('What is wrong?')">
                @foreach ($issues as $issue)
                    <flux:radio :value="$issue->value" :label="$issue->label()" />
                @endforeach
            </flux:radio.group>
            <flux:textarea wire:model="reportDetails" :label="__('Details (optional)')" :placeholder="__('For example, the correct phone number.')" rows="3" maxlength="1000" />
            <div class="flex justify-end gap-2">
                <flux:modal.close><flux:button variant="ghost">{{ __('Cancel') }}</flux:button></flux:modal.close>
                <flux:button type="submit" variant="primary" icon="paper-airplane">{{ __('Send report') }}</flux:button>
            </div>
        </form>
    </flux:modal>

    <p class="text-xs text-ink-muted">
        {{ __('Government facility data: Ministry of Health Malaysia (Kementerian Kesihatan Malaysia), public facilities list. Map data © OpenStreetMap contributors. Cognitia does not book appointments or make clinical recommendations.') }}
    </p>
</div>
