<div class="mx-auto w-full max-w-6xl animate-enter">
    <x-page-header :heading="__('Compare observations')"
        :subheading="__('See what different people noticed about :name in different environments, side by side.', ['name' => $child->display_name])">
        <x-slot:actions>
            <flux:select wire:model.live="period" class="w-44">
                <flux:select.option value="30">{{ __('Last 30 days') }}</flux:select.option>
                <flux:select.option value="90">{{ __('Last 90 days') }}</flux:select.option>
                <flux:select.option value="180">{{ __('Last 6 months') }}</flux:select.option>
                <flux:select.option value="all">{{ __('All time') }}</flux:select.option>
            </flux:select>
        </x-slot:actions>
    </x-page-header>

    <flux:callout icon="scale" class="mb-6">
        <flux:callout.text>
            {{ __('This view only places observations next to each other. It does not score or interpret them, and observations are never combined with the M-CHAT-R result. "Noted in several environments" means the same area was described in more than one setting; "Only noted in one environment" means it was described in a single setting so far.') }}
        </flux:callout.text>
    </flux:callout>

    @if ($comparison['total'] === 0)
        <x-empty-state icon="scale" :heading="__('No observations in this period')"
            :description="__('Invite a caregiver or educator and record observations from different settings to compare them here.')">
            <flux:button :href="route('child.members')" size="sm" wire:navigate>{{ __('Invite an observer') }}</flux:button>
        </x-empty-state>
    @else
        {{-- Coverage summary --}}
        <div class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($comparison['environments'] as $environment)
                <div class="rounded-xl border border-zinc-200 bg-white p-4 dark:border-zinc-700 dark:bg-zinc-900">
                    <flux:text class="text-xs">{{ $environment->label() }}</flux:text>
                    <div class="mt-1 text-2xl font-semibold text-zinc-900 dark:text-white">{{ $comparison['reportCounts'][$environment->value] }}</div>
                    <flux:text class="text-xs">{{ trans_choice('observation|observations', $comparison['reportCounts'][$environment->value]) }}</flux:text>
                </div>
            @endforeach
        </div>

        <div class="mb-8 flex flex-wrap items-center gap-2 text-sm">
            <flux:text class="text-sm">{{ __('Observers in this period:') }}</flux:text>
            @foreach ($comparison['observers'] as $observer)
                <flux:badge size="sm" color="teal">{{ $observer['name'] }} · {{ $observer['role'] }} ({{ $observer['count'] }})</flux:badge>
            @endforeach
        </div>

        {{-- Area-by-environment comparison --}}
        <div class="space-y-5">
            @foreach ($comparison['areas'] as $row)
                <div wire:key="area-{{ $loop->index }}" class="rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-zinc-200 px-4 py-3 dark:border-zinc-700">
                        <flux:heading>{{ $row['area'] }}</flux:heading>
                        @if ($row['pattern'] === 'similar')
                            <flux:badge size="sm" color="teal" icon="arrows-right-left">{{ __('Noted in :n environments', ['n' => count($row['environments'])]) }}</flux:badge>
                        @else
                            <flux:badge size="sm" color="amber" icon="map-pin">{{ __('Only noted in one environment') }}</flux:badge>
                        @endif
                    </div>
                    <div class="grid gap-px bg-zinc-200 sm:grid-cols-2 xl:grid-cols-4 dark:bg-zinc-700">
                        @foreach ($comparison['environments'] as $environment)
                            @php($entries = $row['cells'][$environment->value])
                            <div class="bg-white p-4 dark:bg-zinc-900">
                                <div class="mb-2 text-xs font-semibold uppercase tracking-wide text-zinc-500">{{ $environment->label() }}</div>
                                @forelse ($entries as $entry)
                                    <div class="mb-3 last:mb-0">
                                        <p class="text-sm text-zinc-800 dark:text-zinc-200">{{ \App\Services\Observations\ObservationComparison::excerpt($entry['text']) }}</p>
                                        <a href="{{ route('observations.show', $entry['report']) }}" wire:navigate class="mt-0.5 block text-xs text-teal-700 hover:underline dark:text-teal-300">
                                            {{ $entry['report']->observer_name }} · {{ $entry['report']->observer_role->label() }} · {{ $entry['report']->observed_on->format('j M Y') }}
                                        </a>
                                    </div>
                                @empty
                                    <p class="text-sm italic text-zinc-400">{{ __('Nothing recorded') }}</p>
                                @endforelse
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
