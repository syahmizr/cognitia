<x-layouts::public :title="__('Everyday activities')">
    <x-learn-nav :sections="$sections" :index="$searchIndex" current="activities" />

    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 sm:py-14"
        x-data="{ age: '', area: '', setting: '', materials: '', duration: '',
            matches(el) {
                const age = this.age === '' ? null : Number(this.age);
                return (age === null || (Number(el.dataset.min) <= age && Number(el.dataset.max) >= age))
                    && (this.area === '' || el.dataset.area === this.area)
                    && (this.setting === '' || el.dataset.setting === this.setting || el.dataset.setting === 'anywhere')
                    && (this.materials === '' || el.dataset.materials === this.materials)
                    && (this.duration === '' || Number(el.dataset.duration) <= Number(this.duration));
            } }">
        <h1 class="text-4xl text-ink sm:text-5xl">{{ __('Everyday activities') }}</h1>
        <p class="mt-3 max-w-2xl text-lg text-ink-soft">{{ __('Simple ideas for playing, talking and spending time together at home. Each one is adapted from a named public source.') }}</p>
        <p class="mt-4 flex max-w-3xl gap-3 rounded-2xl bg-watch-soft p-4 text-[0.9375rem] text-ink" role="note">
            <flux:icon.information-circle variant="mini" class="mt-0.5 size-5 shrink-0 text-watch-ink" aria-hidden="true" />
            <span>{{ __('These are ideas for everyday play and connection, not therapy or treatment. They do not test, diagnose or treat autism, and no activity can promise a particular result. If you are worried about your child\'s development, talk to a doctor.') }}</span>
        </p>
        <div class="mt-5 flex flex-wrap gap-2">
            <x-offline-save :url="route('learn.activities')" :title="__('Everyday activities')" />
            <x-share-links :url="route('learn.activities')" :title="__('Everyday activities')" />
        </div>

        <div class="mt-8 grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
            <flux:select x-model="age" :label="__('Child\'s age')">
                <flux:select.option value="">{{ __('Any age') }}</flux:select.option>
                @foreach ([12 => __('1 year'), 18 => __('18 months'), 24 => __('2 years'), 30 => __('30 months'), 36 => __('3 years'), 48 => __('4 years'), 60 => __('5 years'), 72 => __('6 years')] as $months => $label)
                    <flux:select.option :value="$months">{{ $label }}</flux:select.option>
                @endforeach
            </flux:select>
            <flux:select x-model="area" :label="__('Activity type')">
                <flux:select.option value="">{{ __('Every type') }}</flux:select.option>
                @foreach ($areas as $area)
                    <flux:select.option :value="$area->value">{{ $area->label() }}</flux:select.option>
                @endforeach
            </flux:select>
            <flux:select x-model="setting" :label="__('Setting')">
                <flux:select.option value="">{{ __('Anywhere') }}</flux:select.option>
                <flux:select.option value="home">{{ __('At home') }}</flux:select.option>
                <flux:select.option value="outdoors">{{ __('Outdoors') }}</flux:select.option>
            </flux:select>
            <flux:select x-model="materials" :label="__('Materials')">
                <flux:select.option value="">{{ __('Any') }}</flux:select.option>
                <flux:select.option value="none">{{ __('Nothing needed') }}</flux:select.option>
                <flux:select.option value="some">{{ __('Simple household items') }}</flux:select.option>
            </flux:select>
            <flux:select x-model="duration" :label="__('Time')">
                <flux:select.option value="">{{ __('Any length') }}</flux:select.option>
                <flux:select.option value="5">{{ __('5 minutes or less') }}</flux:select.option>
                <flux:select.option value="10">{{ __('10 minutes or less') }}</flux:select.option>
                <flux:select.option value="15">{{ __('15 minutes or less') }}</flux:select.option>
            </flux:select>
        </div>

        <ul class="mt-8 grid gap-4 md:grid-cols-2">
            @foreach ($activities as $activity)
                @php
                    $materials = $activity->localizedList('materials');
                    $activityUrl = route('learn.activities').'#'.$activity->slug;
                @endphp
                <li id="{{ $activity->slug }}" x-show="matches($el)" class="scroll-mt-36"
                    data-min="{{ $activity->min_age_months }}" data-max="{{ $activity->max_age_months }}" data-area="{{ $activity->area->value }}"
                    data-setting="{{ $activity->setting }}" data-materials="{{ $materials === [] ? 'none' : 'some' }}" data-duration="{{ $activity->duration_minutes }}">
                    <article class="flex h-full flex-col rounded-[1.75rem] bg-surface p-5 shadow-xs sm:p-6" aria-labelledby="{{ $activity->slug }}-title">
                        <div class="flex items-start gap-3">
                            <x-icon-circle :icon="$activity->area->icon()" tone="obs" />
                            <div class="min-w-0">
                                <h2 id="{{ $activity->slug }}-title" class="font-display text-xl leading-tight text-ink">{{ $activity->localized('title') }}</h2>
                                <p class="mt-1 flex flex-wrap gap-x-3 gap-y-1 text-sm text-ink-muted">
                                    <span>{{ $activity->area->label() }}</span><span>{{ $activity->ageLabel() }}</span>
                                    <span>{{ trans_choice(':count minute|:count minutes', $activity->duration_minutes) }}</span><span>{{ $activity->settingLabel() }}</span>
                                </p>
                            </div>
                        </div>
                        <p class="mt-3 leading-relaxed text-ink-soft">{{ $activity->localized('summary') }}</p>

                        <details class="group mt-4" x-on:toggle="$el.open && $store.learning.viewed({ type: 'activity', key: @js($activity->learningKey()), title: @js($activity->localized('title')), url: @js($activityUrl) })">
                            <summary class="inline-flex min-h-10 cursor-pointer items-center gap-1.5 font-medium text-ink">
                                <flux:icon.chevron-down variant="micro" class="size-4 transition group-open:rotate-180" aria-hidden="true" />{{ __('How to do it') }}
                            </summary>
                            <div id="{{ $activity->slug }}-body" class="mt-3 space-y-4 text-[0.9375rem] text-ink-soft">
                                <div>
                                    <h3 class="font-medium text-ink">{{ __('You need') }}</h3>
                                    <p class="mt-1">{{ $materials === [] ? __('Nothing extra') : implode(', ', $materials) }}</p>
                                </div>
                                <div>
                                    <h3 class="font-medium text-ink">{{ __('Steps') }}</h3>
                                    <ol class="mt-1 list-decimal space-y-1 ps-5">
                                        @foreach ($activity->localizedList('instructions') as $step)
                                            <li>{{ $step }}</li>
                                        @endforeach
                                    </ol>
                                </div>
                                <div>
                                    <h3 class="font-medium text-ink">{{ __('For parents') }}</h3>
                                    <p class="mt-1">{{ $activity->localized('guidance') }}</p>
                                </div>
                                <div>
                                    <h3 class="font-medium text-ink">{{ __('Safety') }}</h3>
                                    <p class="mt-1">{{ $activity->localized('safety') }}</p>
                                </div>
                                <x-read-aloud :target="'#'.$activity->slug.'-body'" />
                                <p class="text-xs text-ink-muted">
                                    {{ __('Adapted from:') }} <a href="{{ $activity->source_url }}" target="_blank" rel="noopener noreferrer" class="underline">{{ $activity->source_title }}</a>.
                                    {{ __('Source: CDC. Use of this material does not imply endorsement by CDC or HHS; the original is free on the CDC website.') }}
                                    @if ($activity->reviewed_on) {{ __('Checked :date', ['date' => $activity->reviewed_on->translatedFormat('j M Y')]) }}.@endif
                                </p>
                            </div>
                        </details>

                        <div class="mt-auto flex flex-wrap gap-2 pt-5">
                            <x-learning-save type="activity" :key="$activity->learningKey()" :title="$activity->localized('title')" :url="$activityUrl" />
                            <x-share-links :url="$activityUrl" :title="$activity->localized('title')" />
                        </div>
                    </article>
                </li>
            @endforeach
        </ul>
    </div>
</x-layouts::public>
