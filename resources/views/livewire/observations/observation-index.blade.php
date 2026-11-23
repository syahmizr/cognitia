<div class="mx-auto w-full max-w-5xl animate-enter">
    <x-page-header :eyebrow="$isParent ? __('Independent records') : __('Your records')" :heading="$isParent ? __('Observations') : __('My observations')"
        :subheading="$isParent
            ? __('Independent observations about :name from you and the people you invited.', ['name' => $child->display_name])
            : __('Your own observations about :name. Other observers cannot see them, and you cannot see theirs.', ['name' => $child->display_name])">
        <x-slot:actions>
            @if ($isParent)
                <flux:button :href="route('observations.compare')" icon="arrows-right-left" wire:navigate>{{ __('Compare') }}</flux:button>
            @endif
            <flux:button :href="route('observations.create')" variant="primary" icon="plus" wire:navigate>{{ __('New observation') }}</flux:button>
        </x-slot:actions>
    </x-page-header>

    <div class="c-card mb-5 flex flex-wrap items-center gap-2 p-3">
        <div class="min-w-56 flex-1">
            <flux:input wire:model.live.debounce.400ms="search" icon="magnifying-glass" :placeholder="__('Search observations…')" clearable :aria-label="__('Search observations')" />
        </div>
        @if ($isParent)
            <flux:select wire:model.live="role" class="sm:w-44" :aria-label="__('Observer')">
                <flux:select.option value="">{{ __('All observers') }}</flux:select.option>
                @foreach ($roles as $roleOption)
                    <flux:select.option :value="$roleOption->value">{{ $roleOption->label() }}</flux:select.option>
                @endforeach
            </flux:select>
        @endif
        <flux:select wire:model.live="environment" class="sm:w-52" :aria-label="__('Environment')">
            <flux:select.option value="">{{ __('All environments') }}</flux:select.option>
            @foreach ($environments as $environmentOption)
                <flux:select.option :value="$environmentOption->value">{{ $environmentOption->label() }}</flux:select.option>
            @endforeach
        </flux:select>
        <flux:select wire:model.live="sort" class="sm:w-40" :aria-label="__('Order')">
            <flux:select.option value="newest">{{ __('Newest first') }}</flux:select.option>
            <flux:select.option value="oldest">{{ __('Oldest first') }}</flux:select.option>
        </flux:select>
        @if ($hasFilters)
            <flux:button wire:click="clearFilters" variant="ghost" size="sm" icon="x-mark">{{ __('Clear') }}</flux:button>
        @endif
    </div>

    <div class="space-y-3 transition-opacity" wire:loading.class="opacity-60" wire:target="search,role,environment,sort,clearFilters">
        @forelse ($reports as $report)
            <a href="{{ route('observations.show', $report) }}" wire:navigate wire:key="report-{{ $report->id }}" class="c-card-link flex gap-4 p-5">
                <x-notice-icon :tone="match ($report->observer_role) { \App\Enums\ChildMemberRole::Educator => 'lavender', \App\Enums\ChildMemberRole::Caregiver => 'peach', \App\Enums\ChildMemberRole::OtherObserver => 'sage', default => 'teal' }" :icon="$report->environment->icon()" class="max-sm:hidden" />
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2 text-sm">
                        <x-source-badge :role="$report->observer_role" />
                        <span class="font-medium text-ink">{{ $report->observer_name }}</span>
                        @if ($report->relationship_label)
                            <span class="text-ink-muted">({{ $report->relationship_label }})</span>
                        @endif
                        @if ($report->supersedes_id)
                            <flux:badge size="sm" color="amber" icon="arrow-path">{{ __('Amendment') }}</flux:badge>
                        @endif
                        <time class="ms-auto text-xs text-ink-muted" datetime="{{ $report->observed_on->toDateString() }}">{{ $report->observed_on->format('j M Y') }}</time>
                    </div>
                    <div class="mt-1 text-xs text-ink-muted">{{ $report->environment->label() }}@if ($report->environment_detail) · {{ $report->environment_detail }}@endif</div>
                    <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-ink-soft">{{ $report->responses->first()?->response ?? $report->content }}</p>
                    @if ($report->responses_count > 0)
                        <div class="mt-3 flex flex-wrap gap-1.5">
                            @foreach ($report->responses as $response)
                                <span class="rounded-md bg-surface-sunken px-2 py-0.5 text-[11px] font-medium text-ink-soft">{{ $response->area_snapshot }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>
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
