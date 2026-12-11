<div class="mx-auto w-full max-w-4xl space-y-8">
    {{-- Header --}}
    <section x-data="tilt(3)" class="c-tilt relative overflow-hidden rounded-[2rem] bg-obs-soft px-5 py-7 sm:px-10 sm:py-10">
        <div class="pointer-events-none absolute -end-2 -bottom-4 hidden items-end gap-1 sm:flex" aria-hidden="true">
            <x-illustration name="file-text" class="c-bob size-24 -rotate-6" />
            <x-illustration name="heart" class="c-bob size-14" />
        </div>
        <div class="relative max-w-2xl">
            <h1 class="text-3xl text-ink sm:text-4xl">{{ $isParent ? __('Observations') : __('My observations') }}</h1>
            <p class="mt-3 text-ink-soft">
                {{ $isParent
                    ? __('Independent observations about :name from you and the people you invited.', ['name' => $child->display_name])
                    : __('Your own observations about :name. Other observers cannot see them, and you cannot see theirs.', ['name' => $child->display_name]) }}
            </p>
            <div class="mt-5 flex flex-wrap gap-2">
                <flux:button :href="route('observations.create')" variant="primary" icon="plus" wire:navigate>{{ __('New observation') }}</flux:button>
                @if ($isParent)
                    <flux:button :href="route('observations.compare')" icon="arrows-right-left" wire:navigate>{{ __('Compare') }}</flux:button>
                @endif
            </div>
        </div>
    </section>

    {{-- Filters --}}
    <section aria-label="{{ __('Filter observations') }}" class="space-y-3">
        <flux:input wire:model.live.debounce.400ms="search" icon="magnifying-glass" :placeholder="__('Search observations…')" clearable :aria-label="__('Search observations')" />

        @if ($isParent)
            <div class="flex flex-wrap gap-2" role="radiogroup" aria-label="{{ __('Observer') }}">
                @foreach (['' => __('All observers'), ...collect($roles)->mapWithKeys(fn ($roleOption) => [$roleOption->value => $roleOption->label()])->all()] as $value => $label)
                    <label wire:key="role-{{ $value ?: 'all' }}" class="inline-flex min-h-11 cursor-pointer items-center gap-2 rounded-full border-2 border-line bg-surface px-4 text-[0.9375rem] font-medium text-ink-soft transition-colors hover:border-line-strong has-checked:border-primary has-checked:bg-primary has-checked:text-on-primary has-focus-visible:outline-3 has-focus-visible:outline-offset-2 has-focus-visible:outline-focus">
                        <input type="radio" wire:model.live="role" value="{{ $value }}" class="sr-only">
                        @if ($value !== '')
                            <flux:icon :name="\App\Enums\ChildMemberRole::from($value)->icon()" variant="micro" class="size-4" aria-hidden="true" />
                        @endif
                        {{ $label }}
                    </label>
                @endforeach
            </div>
        @endif

        <div class="flex flex-wrap items-center gap-2">
            <flux:select wire:model.live="environment" class="sm:w-60" :aria-label="__('Environment')">
                <flux:select.option value="">{{ __('All environments') }}</flux:select.option>
                @foreach ($environments as $environmentOption)
                    <flux:select.option :value="$environmentOption->value">{{ $environmentOption->label() }}</flux:select.option>
                @endforeach
            </flux:select>
            <flux:select wire:model.live="sort" class="sm:w-44" :aria-label="__('Order')">
                <flux:select.option value="newest">{{ __('Newest first') }}</flux:select.option>
                <flux:select.option value="oldest">{{ __('Oldest first') }}</flux:select.option>
            </flux:select>
            @if ($hasFilters)
                <flux:button wire:click="clearFilters" variant="ghost" size="sm" icon="x-mark">{{ __('Clear') }}</flux:button>
            @endif
        </div>
    </section>

    {{-- The notes --}}
    <ul class="space-y-3 transition-opacity" wire:loading.class="opacity-60" wire:target="search,role,environment,sort,clearFilters">
        @forelse ($reports as $report)
            <li wire:key="report-{{ $report->id }}">
                <a href="{{ route('observations.show', $report) }}" wire:navigate class="group relative flex gap-4 overflow-hidden rounded-[1.5rem] border border-line bg-surface p-5 ps-6 transition hover:-translate-y-px hover:border-line-strong hover:shadow-sm">
                    <span class="absolute inset-y-0 start-0 w-1.5 bg-obs" aria-hidden="true"></span>
                    <span class="flex w-14 shrink-0 flex-col items-center justify-center rounded-2xl bg-obs-soft py-2 text-center text-obs-ink max-sm:hidden">
                        <span class="text-xs font-semibold">{{ $report->observed_on->translatedFormat('M') }}</span>
                        <span class="font-display text-2xl leading-tight text-ink tabular-nums">{{ $report->observed_on->format('j') }}</span>
                    </span>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                            <x-source-badge :role="$report->observer_role" class="text-sm" />
                            <span class="font-medium text-ink">{{ $report->observer_name }}</span>
                            @if ($report->relationship_label)
                                <span class="text-sm text-ink-muted">({{ $report->relationship_label }})</span>
                            @endif
                            @if ($report->supersedes_id)
                                <x-meta>{{ __('Amendment') }}</x-meta>
                            @endif
                            <time class="ms-auto text-sm text-ink-muted sm:hidden" datetime="{{ $report->observed_on->toDateString() }}">{{ $report->observed_on->translatedFormat('j M Y') }}</time>
                        </div>
                        <p class="mt-1 flex items-center gap-1.5 text-sm text-ink-muted"><flux:icon :name="$report->environment->icon()" variant="micro" class="size-4" aria-hidden="true" />{{ $report->environment->label() }}@if ($report->environment_detail), {{ $report->environment_detail }}@endif</p>
                        <p class="mt-2 line-clamp-2 text-[0.9375rem] leading-relaxed text-ink-soft">{{ $report->responses->first()?->response ?? $report->content ?? ($report->hasVoiceNote() ? __('Voice note (:length)', ['length' => $report->voiceNoteLength()]) : '') }}</p>
                        @if ($report->hasVoiceNote() && ($report->responses->isNotEmpty() || $report->content))
                            <p class="mt-1 flex items-center gap-1.5 text-sm text-ink-muted"><flux:icon.microphone variant="micro" class="size-4" aria-hidden="true" />{{ __('Voice note (:length)', ['length' => $report->voiceNoteLength()]) }}</p>
                        @endif
                        @if ($report->responses_count > 0)
                            <ul class="mt-3 flex flex-wrap gap-1.5">
                                @foreach ($report->responses as $response)
                                    <li><x-meta soft>{{ $response->area_snapshot }}</x-meta></li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                    <flux:icon.chevron-right variant="mini" class="mt-1 size-5 shrink-0 text-ink-muted transition-transform group-hover:translate-x-0.5" aria-hidden="true" />
                </a>
            </li>
        @empty
            <li>
                @if ($hasFilters)
                    <x-empty-state illustration="search" :heading="__('No observations match your filters')">
                        <flux:button wire:click="clearFilters" size="sm">{{ __('Clear filters') }}</flux:button>
                    </x-empty-state>
                @else
                    <x-empty-state scene="playing-together" illustration="file-text" :heading="__('No observations yet')"
                        :description="__('Observations from home, childcare and other settings build a fuller picture of the child over time.')">
                        <flux:button :href="route('observations.create')" variant="primary" wire:navigate>{{ __('Record the first observation') }}</flux:button>
                    </x-empty-state>
                @endif
            </li>
        @endforelse
    </ul>

    <div>
        {{ $reports->links() }}
    </div>
</div>
