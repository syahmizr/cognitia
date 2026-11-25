<div class="mx-auto w-full max-w-6xl space-y-8">
    {{-- Header --}}
    <section x-data="tilt(3)" class="c-tilt relative overflow-hidden rounded-[2rem] bg-obs-soft px-5 py-7 sm:px-10 sm:py-10">
        <x-illustration name="users" class="c-bob pointer-events-none absolute -end-2 -bottom-4 hidden size-28 sm:block" aria-hidden="true" />
        <div class="relative max-w-2xl">
            <h1 class="text-3xl text-ink sm:text-4xl">{{ __('Compare observations') }}</h1>
            <p class="mt-3 text-ink-soft">{{ __('See what different people noticed about :name in different environments, side by side.', ['name' => $child->display_name]) }}</p>
        </div>
        <div class="relative mt-5 flex flex-wrap gap-2" role="radiogroup" aria-label="{{ __('Period') }}">
            @foreach (['30' => __('30 days'), '90' => __('90 days'), '180' => __('6 months'), 'all' => __('All time')] as $value => $label)
                <button type="button" role="radio" wire:click="$set('period', '{{ $value }}')" aria-checked="{{ $period === (string) $value ? 'true' : 'false' }}"
                    @class([
                        'inline-flex min-h-11 items-center rounded-full border-2 px-4 text-[0.9375rem] font-medium transition-colors',
                        'border-primary bg-primary text-on-primary' => $period === (string) $value,
                        'border-transparent bg-surface text-ink-soft hover:border-line-strong' => $period !== (string) $value,
                    ])>{{ $label }}</button>
            @endforeach
        </div>
    </section>

    <p class="flex gap-3 rounded-2xl bg-surface-muted p-4 text-[0.9375rem] leading-relaxed text-ink-soft" role="note">
        <flux:icon.scale variant="mini" class="mt-0.5 size-5 shrink-0 text-ink-muted" aria-hidden="true" />
        <span>{{ __('This view only places observations next to each other. It does not score or interpret them, and observations are never combined with an M-CHAT-R or AQ-Child result. "Noted in several environments" means the same area was described in more than one setting; "Only noted in one environment" means it was described in a single setting so far.') }}</span>
    </p>

    @if ($comparison['total'] === 0)
        <x-empty-state illustration="users" :heading="__('No observations in this period')"
            :description="__('Invite a caregiver or educator and record observations from different settings to compare them here.')">
            <flux:button :href="route('child.members')" size="sm" wire:navigate>{{ __('Invite an observer') }}</flux:button>
        </x-empty-state>
    @else
        @php($shownEnvironments = collect($comparison['environments'])->filter(fn ($environment) => $comparison['reportCounts'][$environment->value] > 0)->values())

        {{-- Who and where --}}
        <section aria-labelledby="who-heading" class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)]">
            <div>
                <h2 id="who-heading" class="text-xl text-ink">{{ __('Observers in this period:') }}</h2>
                <ul class="mt-3 space-y-2">
                    @foreach ($comparison['observers'] as $observer)
                        <li class="flex items-center gap-3 rounded-2xl bg-surface-muted p-3">
                            <flux:avatar size="sm" circle :name="$observer['name']" />
                            <span class="min-w-0 flex-1">
                                <span class="block truncate font-medium text-ink">{{ $observer['name'] }}</span>
                                <x-source-badge :role="$observer['role_value']" class="text-sm" />
                            </span>
                            <span class="font-display text-xl text-ink tabular-nums">{{ $observer['count'] }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div>
                <h2 class="text-xl text-ink">{{ __('Settings covered') }}</h2>
                <ul class="mt-3 grid grid-cols-2 gap-2">
                    @foreach ($comparison['environments'] as $environment)
                        @php($reportCount = $comparison['reportCounts'][$environment->value])
                        <li @class(['flex items-center gap-3 rounded-2xl p-3', 'bg-obs-soft' => $reportCount > 0, 'border-2 border-dashed border-line' => $reportCount === 0])>
                            <flux:icon :name="$environment->icon()" variant="solid" @class(['size-6 shrink-0', 'text-obs-ink' => $reportCount > 0, 'text-ink-muted' => $reportCount === 0]) aria-hidden="true" />
                            <span class="min-w-0 flex-1 text-sm leading-tight text-ink">{{ $environment->label() }}</span>
                            <span class="font-display text-lg text-ink tabular-nums">{{ $reportCount }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        {{-- The map: areas down, settings across, who noticed it in each cell --}}
        <section aria-labelledby="map-heading">
            <h2 id="map-heading" class="text-xl text-ink">{{ __('Where each area was noticed') }}</h2>
            <div class="mt-4 overflow-x-auto rounded-[1.5rem] border border-line bg-surface">
                <table class="w-full min-w-[36rem] text-[0.9375rem]">
                    <thead>
                        <tr class="border-b border-line text-left text-sm text-ink-muted">
                            <th scope="col" class="px-4 py-3 font-medium">{{ __('Area') }}</th>
                            @foreach ($shownEnvironments as $environment)
                                <th scope="col" class="px-4 py-3 font-medium"><span class="inline-flex items-center gap-1.5"><flux:icon :name="$environment->icon()" variant="micro" class="size-4" aria-hidden="true" />{{ $environment->label() }}</span></th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($comparison['areas'] as $row)
                            <tr wire:key="map-{{ $loop->index }}">
                                <th scope="row" class="px-4 py-3 text-left font-medium text-ink">
                                    <a href="#area-{{ $loop->index }}" class="underline-offset-4 hover:underline">{{ $row['area'] }}</a>
                                </th>
                                @foreach ($shownEnvironments as $environment)
                                    @php($entries = $row['cells'][$environment->value])
                                    <td class="px-4 py-3">
                                        @if (count($entries) > 0)
                                            <span class="flex flex-wrap gap-1.5">
                                                @foreach ($entries as $entry)
                                                    <span class="inline-flex size-8 items-center justify-center rounded-full bg-obs-soft text-obs-ink" title="{{ $entry['report']->observer_name }}, {{ $entry['report']->observed_on->translatedFormat('j M Y') }}">
                                                        <flux:icon :name="$entry['report']->observer_role->icon()" variant="micro" class="size-4" aria-hidden="true" />
                                                        <span class="sr-only">{{ $entry['report']->observer_role->label() }}: {{ $entry['report']->observer_name }}</span>
                                                    </span>
                                                @endforeach
                                            </span>
                                        @else
                                            <span class="text-ink-muted" aria-label="{{ __('Nothing recorded') }}">–</span>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <p class="mt-2 text-sm text-ink-muted">{{ __('Each circle is one observation, marked with the observer\'s role. Select an area to read what was written.') }}</p>
        </section>

        {{-- What was written, area by area --}}
        <section aria-labelledby="detail-heading" class="space-y-5">
            <h2 id="detail-heading" class="text-xl text-ink">{{ __('What each person wrote') }}</h2>
            @foreach ($comparison['areas'] as $row)
                <article id="area-{{ $loop->index }}" wire:key="area-{{ $loop->index }}" class="scroll-mt-28 overflow-hidden rounded-[1.5rem] border border-line bg-surface">
                    <header class="flex flex-wrap items-center justify-between gap-2 border-b border-line px-5 py-4">
                        <h3 class="font-display text-lg text-ink">{{ $row['area'] }}</h3>
                        @if ($row['pattern'] === 'similar')
                            <x-meta>{{ __('Noted in :n environments', ['n' => count($row['environments'])]) }}</x-meta>
                        @else
                            <x-meta>{{ __('Only noted in one environment') }}</x-meta>
                        @endif
                    </header>
                    <div class="grid gap-px bg-line" style="grid-template-columns: repeat(auto-fit, minmax(min(100%, 15rem), 1fr))">
                        @foreach ($shownEnvironments as $environment)
                            @php($entries = $row['cells'][$environment->value])
                            <div class="bg-surface p-5">
                                <p class="mb-3 flex items-center gap-1.5 text-sm font-medium text-ink-muted">
                                    <flux:icon :name="$environment->icon()" variant="micro" class="size-4" aria-hidden="true" />{{ $environment->label() }}
                                </p>
                                @forelse ($entries as $entry)
                                    <div class="mb-4 last:mb-0">
                                        <p class="leading-relaxed text-ink">{{ \App\Services\Observations\ObservationComparison::excerpt($entry['text']) }}</p>
                                        <a href="{{ route('observations.show', $entry['report']) }}" wire:navigate class="mt-1 flex min-h-8 flex-wrap items-center gap-x-2 text-sm text-ink-muted hover:text-ink">
                                            <x-source-badge :role="$entry['report']->observer_role" />
                                            <span>{{ $entry['report']->observer_name }}, {{ $entry['report']->observed_on->translatedFormat('j M Y') }}</span>
                                        </a>
                                    </div>
                                @empty
                                    <p class="text-ink-muted">{{ __('Nothing recorded') }}</p>
                                @endforelse
                            </div>
                        @endforeach
                    </div>
                </article>
            @endforeach
        </section>
    @endif
</div>
