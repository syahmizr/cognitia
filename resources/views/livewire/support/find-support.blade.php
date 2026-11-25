@php
    $pathway = [
        ['heart', 'bg-child-soft', __('Talk to your child\'s clinic doctor'), __('Your Klinik Kesihatan or family doctor can check your child and, if needed, write a referral letter. Bring your Cognitia report.'), __('Usually the first step')],
        ['clipboard-check', 'bg-screen-soft', __('Specialist assessment'), __('A developmental paediatrician or child psychiatrist assesses your child. Only a specialist can diagnose autism.'), __('Usually needs a referral')],
        ['message-circle-more', 'bg-obs-soft', __('Therapy and support'), __('Speech, occupational therapy, psychology and hearing checks help with communication, everyday skills and behaviour.'), __('Some need a referral')],
        ['sprout', 'bg-signal-soft', __('Early intervention'), __('Programmes for young children and families. Support can start before or alongside a diagnosis.'), __('Ask the centre')],
    ];
    $typeLabels = [
        'developmental_paediatrics' => __('Developmental paediatrician'),
        'child_psychiatry' => __('Child psychiatrist'),
        'psychology' => __('Clinical psychologist'),
        'speech' => __('Speech-language therapist'),
        'occupational' => __('Occupational therapist'),
        'audiology' => __('Audiologist'),
        'early_intervention' => __('Early intervention centre'),
        'other' => __('Other developmental support'),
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
            <p class="mt-3 text-ink-soft">{{ __('Autism-related services near you that our team has checked on an official register. Cognitia lists them; it does not recommend, assess or book them.') }}</p>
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
            <li class="flex items-center gap-2"><flux:icon.shield-check variant="micro" class="size-4 text-signal" aria-hidden="true" />{{ __('Every listing checked on an official register') }}</li>
            <li class="flex items-center gap-2"><flux:icon.document-text variant="micro" class="size-4 text-screen-ink" aria-hidden="true" />{{ __('Each service shown with its evidence') }}</li>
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
    <section aria-label="{{ __('Filter the results') }}" class="space-y-4">
        <fieldset>
            <legend class="mb-2 font-medium text-ink">{{ __('Step') }}</legend>
            <div class="grid gap-2 sm:grid-cols-2 lg:grid-cols-4">
                <label class="flex min-h-14 cursor-pointer items-center gap-3 rounded-2xl border-2 border-line bg-surface px-4 py-2 transition-colors hover:border-line-strong has-checked:border-primary has-checked:bg-surface-muted has-focus-visible:outline-3 has-focus-visible:outline-offset-2 has-focus-visible:outline-focus">
                    <input type="radio" wire:model.live="stage" value="" class="sr-only">
                    <span class="font-medium text-ink">{{ __('All steps') }}</span>
                </label>
                @foreach ($stages as $stageOption)
                    <label wire:key="stage-{{ $stageOption->value }}" title="{{ $stageOption->description() }}"
                        class="flex min-h-14 cursor-pointer items-center gap-3 rounded-2xl border-2 border-line bg-surface px-4 py-2 transition-colors hover:border-line-strong has-checked:border-primary has-checked:bg-surface-muted has-focus-visible:outline-3 has-focus-visible:outline-offset-2 has-focus-visible:outline-focus">
                        <input type="radio" wire:model.live="stage" value="{{ $stageOption->value }}" class="sr-only">
                        <x-illustration :name="$stageOption->illustration()" class="size-8 shrink-0" />
                        <span class="text-[0.9375rem] leading-tight font-medium text-ink">{{ $stageOption->label() }}</span>
                    </label>
                @endforeach
            </div>
        </fieldset>

        <fieldset>
            <legend class="mb-2 font-medium text-ink">{{ __('Type of support') }}</legend>
            <div class="flex flex-wrap gap-2">
                @foreach ($typeFilters as $key => $specialties)
                    <label wire:key="type-{{ $key }}" class="inline-flex min-h-11 cursor-pointer items-center gap-2 rounded-full border-2 border-dashed border-line-strong px-4 text-[0.9375rem] font-medium text-ink-muted transition-colors select-none hover:text-ink has-checked:border-solid has-checked:border-primary has-checked:bg-surface has-checked:text-ink has-focus-visible:outline-3 has-focus-visible:outline-offset-2 has-focus-visible:outline-focus">
                        <input type="checkbox" value="{{ $key }}" wire:model.live="types" class="sr-only">
                        <flux:icon :name="$specialties[0]->icon()" variant="micro" class="size-4" aria-hidden="true" />
                        {{ $typeLabels[$key] }}
                    </label>
                @endforeach
            </div>
        </fieldset>

        <flux:select wire:model.live="radius" class="w-44" :aria-label="__('Distance')">
            <flux:select.option value="10">{{ __('Within 10 km') }}</flux:select.option>
            <flux:select.option value="25">{{ __('Within 25 km') }}</flux:select.option>
            <flux:select.option value="50">{{ __('Within 50 km') }}</flux:select.option>
            <flux:select.option value="100">{{ __('Within 100 km') }}</flux:select.option>
        </flux:select>
    </section>

    {{-- Results --}}
    <section aria-labelledby="results-heading" wire:loading.class="opacity-60" class="transition-opacity">
        @if ($verifiedCount === 0)
            <div class="grid gap-6 rounded-[1.75rem] border border-line bg-surface p-6 sm:grid-cols-[auto_1fr] sm:p-8">
                <span class="flex size-20 items-center justify-center rounded-3xl bg-screen-soft"><x-illustration name="shield-check" class="size-12" /></span>
                <div>
                    <h2 id="results-heading" class="text-xl text-ink">{{ __('Verified autism services are still being added') }}</h2>
                    <p class="mt-2 max-w-prose text-ink-soft">{{ __('We only list services after checking them on an official register, so this list is empty for now. Meanwhile, you can:') }}</p>
                    <ul class="mt-3 space-y-2 text-ink-soft">
                        <li class="flex gap-2"><flux:icon.check variant="mini" class="mt-0.5 size-5 shrink-0 text-signal" aria-hidden="true" />{{ __('Start with your child\'s clinic doctor (Klinik Kesihatan or family doctor) and ask for a developmental check or a referral.') }}</li>
                        <li class="flex gap-2"><flux:icon.check variant="mini" class="mt-0.5 size-5 shrink-0 text-signal" aria-hidden="true" />{{ __('Search the official registers below for a developmental paediatrician or child psychiatrist near you.') }}</li>
                        <li class="flex gap-2"><flux:icon.check variant="mini" class="mt-0.5 size-5 shrink-0 text-signal" aria-hidden="true" />{{ __('Prepare your Cognitia report to bring to the appointment.') }}</li>
                    </ul>
                </div>
            </div>
        @elseif (! $searched)
            <x-empty-state illustration="map-pin" :heading="__('Search to see services near you')" :description="trans_choice(':count verified service is listed across Malaysia. Enter a postcode, district or town, or use your location.|:count verified services are listed across Malaysia. Enter a postcode, district or town, or use your location.', $verifiedCount)" />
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
                                {{ trans_choice(':count verified service within :km km of :place|:count verified services within :km km of :place', $results->count(), ['km' => $radius, 'place' => $origin['label']]) }}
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
                    <p class="bg-surface px-4 py-2 text-xs text-ink-muted">{{ __('Map loaded from OpenStreetMap only after you opened it. Your search details are not sent to the map.') }}</p>
                </div>

                @if ($results->isEmpty())
                    <div class="mt-4 rounded-[1.5rem] border border-line bg-surface p-6 text-center">
                        <x-illustration name="search" class="mx-auto size-14" />
                        <h3 class="mt-3 font-display text-lg text-ink">{{ __('No verified services nearby with these filters') }}</h3>
                        <p class="mx-auto mt-1 max-w-prose text-ink-soft">{{ __('Try a wider distance, another step, or fewer types. You can also search the official registers below, or ask your clinic doctor for a referral.') }}</p>
                        @if ($radius < 100)
                            <flux:button size="sm" class="mt-4" wire:click="$set('radius', 100)">{{ __('Search within 100 km') }}</flux:button>
                        @endif
                    </div>
                @else
                    <div class="mt-4 grid gap-6 lg:grid-cols-[minmax(0,1fr)_17rem] lg:items-start">
                        <ul class="space-y-4">
                            @foreach ($results as $row)
                                @php
                                    $provider = $row['provider'];
                                    $autismServices = $provider->services->filter(fn ($service) => $service->specialty->isAutismRelated());
                                    $main = $autismServices->first()?->specialty;
                                    $tel = $provider->phone ? preg_replace('/[^\d+]/', '', $provider->phone) : null;
                                    $directions = 'https://www.google.com/maps/dir/?api=1&destination='.$provider->latitude.','.$provider->longitude;
                                @endphp
                                <li wire:key="provider-{{ $provider->id }}" class="overflow-hidden rounded-[1.5rem] border border-line bg-surface">
                                    <div class="flex gap-4 p-5 sm:p-6">
                                        @if ($main)
                                            <x-icon-circle :icon="$main->icon()" tone="screening" size="lg" class="max-sm:hidden" />
                                        @endif
                                        <div class="min-w-0 flex-1">
                                            <div class="flex flex-wrap items-start justify-between gap-x-4 gap-y-2">
                                                <div class="min-w-0">
                                                    <h3 class="font-display text-lg text-ink">{{ $provider->name }}</h3>
                                                    <p class="text-sm text-ink-muted">{{ $provider->provider_type->label() }}</p>
                                                </div>
                                                <x-meta class="shrink-0 tabular-nums">{{ __(':km km away', ['km' => number_format($row['distance'], 1)]) }}</x-meta>
                                            </div>

                                            <p class="mt-3 flex flex-wrap items-center gap-x-3 gap-y-1 text-sm">
                                                <x-status :tone="$provider->verification_status->tone()" :label="$provider->verification_status->label()" />
                                                @if ($provider->register_name)
                                                    <span class="text-ink-muted">{{ $provider->register_name }}@if ($provider->register_number), {{ __('No. :number', ['number' => $provider->register_number]) }}@endif</span>
                                                @endif
                                                @if ($provider->verified_at)
                                                    <span class="text-ink-muted">{{ __('Checked :date', ['date' => $provider->verified_at->translatedFormat('j M Y')]) }}</span>
                                                @endif
                                            </p>

                                            <h4 class="mt-4 text-sm font-medium text-ink">{{ __('Autism-related services') }}</h4>
                                            <ul class="mt-2 space-y-2">
                                                @foreach ($autismServices as $service)
                                                    <li class="rounded-xl bg-surface-muted p-3">
                                                        <p class="flex flex-wrap items-center gap-x-3 gap-y-1">
                                                            <span class="font-medium text-ink">{{ $service->specialty->label() }}</span>
                                                            <x-meta>{{ $service->stage->label() }}</x-meta>
                                                        </p>
                                                        <p class="mt-1 text-sm text-ink-soft">{{ $service->specialty->howTheyHelp() }}</p>
                                                        @if ($service->evidence)
                                                            <p class="mt-1 text-xs text-ink-muted">{{ __('Evidence: :evidence', ['evidence' => $service->evidence]) }}</p>
                                                        @endif
                                                    </li>
                                                @endforeach
                                            </ul>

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
                                            </dl>
                                            <p class="mt-2 text-xs text-ink-muted">{{ __('Source: :source', ['source' => $provider->source->name]) }}</p>
                                        </div>
                                    </div>
                                    <div class="flex flex-wrap gap-2 border-t border-line bg-surface-muted px-5 py-3 sm:px-6">
                                        @if ($tel)
                                            <flux:button size="sm" variant="primary" icon="phone" href="tel:{{ $tel }}">{{ __('Call') }}</flux:button>
                                        @endif
                                        <flux:button size="sm" icon="map" :href="$directions" target="_blank" rel="noopener noreferrer">{{ __('Directions') }}<span class="sr-only"> ({{ __('opens Google Maps in a new tab') }})</span></flux:button>
                                        @if ($provider->website)
                                            <flux:button size="sm" variant="ghost" icon="arrow-top-right-on-square" :href="$provider->website" target="_blank" rel="noopener noreferrer">{{ __('Website') }}</flux:button>
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ul>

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
        <p class="mt-1 text-ink-soft">{{ __('Use the official registers to check a practitioner\'s registration. Directories are run by other organisations; Cognitia links to them but does not copy or check their listings.') }}</p>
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

    <p class="text-xs text-ink-muted">
        {{ __('Postcode locations: Ministry of Health Malaysia (Kementerian Kesihatan Malaysia), public facilities list. Map data © OpenStreetMap contributors. Cognitia does not book appointments or make clinical recommendations.') }}
    </p>
</div>
