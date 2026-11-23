<div class="mx-auto w-full max-w-6xl animate-enter">
    <x-page-header :eyebrow="__('Multi-observer comparison')" :heading="__('Compare observations')"
        :subheading="__('See what different people noticed about :name in different environments, side by side.', ['name' => $child->display_name])">
        <x-slot:actions>
            <div class="inline-flex flex-wrap gap-1 rounded-xl border border-line bg-surface p-1" role="radiogroup" aria-label="{{ __('Period') }}">
                @foreach (['30' => __('30 days'), '90' => __('90 days'), '180' => __('6 months'), 'all' => __('All time')] as $value => $label)
                    <button type="button" role="radio" wire:click="$set('period', '{{ $value }}')" aria-checked="{{ $period === (string) $value ? 'true' : 'false' }}"
                        @class(['rounded-lg px-3 py-1.5 text-xs font-medium transition', 'bg-accent text-accent-foreground shadow-sm' => $period === (string) $value, 'text-ink-muted hover:text-ink' => $period !== (string) $value])>{{ $label }}</button>
                @endforeach
            </div>
        </x-slot:actions>
    </x-page-header>

    <div class="c-card mb-6 flex gap-4 p-5">
        <x-notice-icon tone="info" icon="scale" />
        <p class="text-sm leading-relaxed text-ink-soft">
            {{ __('This view only places observations next to each other. It does not score or interpret them, and observations are never combined with the M-CHAT-R result. "Noted in several environments" means the same area was described in more than one setting; "Only noted in one environment" means it was described in a single setting so far.') }}
        </p>
    </div>

    @if ($comparison['total'] === 0)
        <x-empty-state icon="arrows-right-left" :heading="__('No observations in this period')"
            :description="__('Invite a caregiver or educator and record observations from different settings to compare them here.')">
            <flux:button :href="route('child.members')" size="sm" wire:navigate>{{ __('Invite an observer') }}</flux:button>
        </x-empty-state>
    @else
        @php($shownEnvironments = collect($comparison['environments'])->filter(fn ($environment) => $comparison['reportCounts'][$environment->value] > 0)->values())

        {{-- Coverage summary --}}
        <div class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($comparison['environments'] as $environment)
                @php($reportCount = $comparison['reportCounts'][$environment->value])
                <div @class(['c-card p-4', 'opacity-60' => $reportCount === 0])>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-sm font-medium text-ink-muted">{{ $environment->label() }}</span>
                        <x-notice-icon :tone="$reportCount > 0 ? 'teal' : 'zinc'" :icon="$environment->icon()" size="sm" />
                    </div>
                    <div class="mt-2 font-display text-2xl font-semibold text-ink">{{ $reportCount }}</div>
                    <div class="text-xs text-ink-muted">{{ trans_choice('observation|observations', $reportCount) }}</div>
                </div>
            @endforeach
        </div>

        <div class="c-card mb-8 flex flex-wrap items-center gap-2 p-4 text-sm">
            <span class="me-1 text-ink-muted">{{ __('Observers in this period:') }}</span>
            @foreach ($comparison['observers'] as $observer)
                <span class="inline-flex items-center gap-1.5 rounded-full border border-line bg-surface-muted py-0.5 ps-0.5 pe-2.5 text-xs">
                    <x-source-badge :role="$observer['role_value']" />
                    <span class="font-medium text-ink">{{ $observer['name'] }}</span>
                    <span class="text-ink-muted">({{ $observer['count'] }})</span>
                </span>
            @endforeach
        </div>

        {{-- Area-by-environment comparison --}}
        <div class="space-y-5">
            @foreach ($comparison['areas'] as $row)
                <section wire:key="area-{{ $loop->index }}" class="c-card overflow-hidden">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-line px-5 py-3.5">
                        <h2 class="font-display text-base font-semibold text-ink">{{ $row['area'] }}</h2>
                        @if ($row['pattern'] === 'similar')
                            <flux:badge size="sm" color="teal" icon="arrows-right-left">{{ __('Noted in :n environments', ['n' => count($row['environments'])]) }}</flux:badge>
                        @else
                            <flux:badge size="sm" color="zinc" icon="map-pin">{{ __('Only noted in one environment') }}</flux:badge>
                        @endif
                    </div>
                    <div class="grid gap-px bg-line" style="grid-template-columns: repeat(auto-fit, minmax(min(100%, 15rem), 1fr))">
                        @foreach ($shownEnvironments as $environment)
                            @php($entries = $row['cells'][$environment->value])
                            <div class="bg-surface p-4">
                                <div class="mb-3 flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wide text-ink-muted">
                                    <flux:icon :name="$environment->icon()" variant="micro" />{{ $environment->label() }}
                                </div>
                                @forelse ($entries as $entry)
                                    <div class="mb-4 last:mb-0">
                                        <p class="text-sm leading-relaxed text-ink-soft">{{ \App\Services\Observations\ObservationComparison::excerpt($entry['text']) }}</p>
                                        <a href="{{ route('observations.show', $entry['report']) }}" wire:navigate class="mt-1.5 flex flex-wrap items-center gap-1.5 text-xs text-ink-muted hover:text-ink">
                                            <x-source-badge :role="$entry['report']->observer_role" />
                                            <span>{{ $entry['report']->observer_name }} · {{ $entry['report']->observed_on->format('j M Y') }}</span>
                                        </a>
                                    </div>
                                @empty
                                    <p class="text-sm italic text-ink-muted">{{ __('Nothing recorded') }}</p>
                                @endforelse
                            </div>
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>
    @endif
</div>
