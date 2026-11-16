<div class="mx-auto w-full max-w-5xl animate-enter">
    <x-page-header :heading="$isParent ? __('Observations') : __('My observations')"
        :subheading="$isParent
            ? __('Independent observations about :name from you and the people you invited.', ['name' => $child->display_name])
            : __('Your own observations about :name. Other observers cannot see them, and you cannot see theirs.', ['name' => $child->display_name])">
        <x-slot:actions>
            @if ($isParent)
                <flux:button :href="route('observations.compare')" icon="scale" wire:navigate>{{ __('Compare') }}</flux:button>
            @endif
            <flux:button :href="route('observations.create')" variant="primary" icon="plus" wire:navigate>{{ __('New observation') }}</flux:button>
        </x-slot:actions>
    </x-page-header>

    <div class="mb-4 flex flex-wrap items-center gap-2">
        <div class="min-w-56 flex-1">
            <flux:input wire:model.live.debounce.400ms="search" icon="magnifying-glass" :placeholder="__('Search observations…')" clearable />
        </div>
        @if ($isParent)
            <flux:select wire:model.live="role" class="w-44">
                <flux:select.option value="">{{ __('All observers') }}</flux:select.option>
                @foreach ($roles as $roleOption)
                    <flux:select.option :value="$roleOption->value">{{ $roleOption->label() }}</flux:select.option>
                @endforeach
            </flux:select>
        @endif
        <flux:select wire:model.live="environment" class="w-52">
            <flux:select.option value="">{{ __('All environments') }}</flux:select.option>
            @foreach ($environments as $environmentOption)
                <flux:select.option :value="$environmentOption->value">{{ $environmentOption->label() }}</flux:select.option>
            @endforeach
        </flux:select>
        <flux:select wire:model.live="sort" class="w-40">
            <flux:select.option value="newest">{{ __('Newest first') }}</flux:select.option>
            <flux:select.option value="oldest">{{ __('Oldest first') }}</flux:select.option>
        </flux:select>
        @if ($hasFilters)
            <flux:button wire:click="clearFilters" variant="ghost" size="sm" icon="x-mark">{{ __('Clear') }}</flux:button>
        @endif
    </div>

    <div class="space-y-3" wire:loading.class="opacity-60" wire:target="search,role,environment,sort,clearFilters">
        @forelse ($reports as $report)
            <a href="{{ route('observations.show', $report) }}" wire:navigate wire:key="report-{{ $report->id }}"
                class="block rounded-xl border border-zinc-200 bg-white p-5 transition hover:border-zinc-300 hover:shadow-sm dark:border-zinc-700 dark:bg-zinc-900 dark:hover:border-zinc-600">
                <div class="flex flex-wrap items-center gap-2 text-sm">
                    <flux:badge size="sm" color="teal">{{ $report->observer_role->label() }}</flux:badge>
                    <span class="font-medium text-zinc-800 dark:text-zinc-100">{{ $report->observer_name }}</span>
                    @if ($report->relationship_label)
                        <span class="text-zinc-500">({{ $report->relationship_label }})</span>
                    @endif
                    <span class="text-zinc-500">· {{ $report->environment->label() }}</span>
                    @if ($report->supersedes_id)
                        <flux:badge size="sm" color="amber">{{ __('Amendment') }}</flux:badge>
                    @endif
                    <span class="ms-auto text-zinc-500">{{ $report->observed_on->format('j M Y') }}</span>
                </div>
                <flux:text class="mt-2 line-clamp-2">{{ $report->responses->first()?->response ?? $report->content }}</flux:text>
                @if ($report->responses_count > 0)
                    <div class="mt-2 flex flex-wrap gap-1">
                        @foreach ($report->responses as $response)
                            <span class="rounded bg-zinc-100 px-1.5 py-0.5 text-[11px] text-zinc-600 dark:bg-zinc-800 dark:text-zinc-300">{{ $response->area_snapshot }}</span>
                        @endforeach
                    </div>
                @endif
            </a>
        @empty
            @if ($hasFilters)
                <x-empty-state icon="magnifying-glass" :heading="__('No observations match your filters')">
                    <flux:button wire:click="clearFilters" size="sm">{{ __('Clear filters') }}</flux:button>
                </x-empty-state>
            @else
                <x-empty-state icon="document-text" :heading="__('No observations yet')"
                    :description="__('Observations from home, childcare and other settings build a fuller picture of the child over time.')">
                    <flux:button :href="route('observations.create')" variant="primary" wire:navigate>{{ __('Record the first observation') }}</flux:button>
                </x-empty-state>
            @endif
        @endforelse
    </div>

    <div class="mt-6">
        {{ $reports->links() }}
    </div>
</div>
