<div class="mx-auto w-full max-w-4xl animate-enter">
    <x-page-header :heading="__('Developmental history')"
        :subheading="__('Every screening, Follow-Up, observation and appointment for :name, in date order. Each record keeps its own source.', ['name' => $child->display_name])">
        <x-slot:actions>
            <flux:button :href="route('child.report')" icon="document-arrow-down" wire:navigate>{{ __('Download report') }}</flux:button>
        </x-slot:actions>
    </x-page-header>

    <div class="mb-6 flex flex-wrap items-center gap-x-5 gap-y-3 rounded-xl border border-zinc-200 bg-white p-4 dark:border-zinc-700 dark:bg-zinc-900">
        <flux:checkbox.group wire:model.live="kinds" class="flex flex-wrap gap-x-5 gap-y-2">
            @foreach ($kindLabels as $key => $label)
                <flux:checkbox :value="$key" :label="$label" />
            @endforeach
        </flux:checkbox.group>
        <div class="ms-auto w-48">
            <flux:select wire:model.live="observer" size="sm">
                <flux:select.option value="">{{ __('Observations from everyone') }}</flux:select.option>
                @foreach ($roles as $role)
                    <flux:select.option :value="$role->value">{{ __('Only :role', ['role' => mb_strtolower($role->label())]) }}</flux:select.option>
                @endforeach
            </flux:select>
        </div>
    </div>

    <div wire:loading.class="opacity-60">
        @forelse ($entriesByYear as $year => $entries)
            <div class="mb-8" wire:key="year-{{ $year }}">
                <flux:heading size="lg" class="mb-4">{{ $year }}</flux:heading>
                <ol class="relative space-y-4 border-s-2 border-zinc-200 ps-6 dark:border-zinc-700">
                    @foreach ($entries as $entry)
                        <li class="relative" wire:key="entry-{{ $entry['kind'] }}-{{ $loop->parent->index }}-{{ $loop->index }}">
                            <span @class([
                                'absolute -start-[2.15rem] flex size-7 items-center justify-center rounded-full border-2 border-white dark:border-zinc-900',
                                'bg-teal-100 text-teal-700 dark:bg-teal-900 dark:text-teal-200' => $entry['tone'] === 'teal',
                                'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-200' => $entry['tone'] === 'green',
                                'bg-amber-100 text-amber-700 dark:bg-amber-900 dark:text-amber-200' => $entry['tone'] === 'amber',
                                'bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-200' => $entry['tone'] === 'red',
                                'bg-blue-100 text-blue-700 dark:bg-blue-900 dark:text-blue-200' => $entry['tone'] === 'blue',
                                'bg-zinc-100 text-zinc-600 dark:bg-zinc-800 dark:text-zinc-300' => ! in_array($entry['tone'], ['teal', 'green', 'amber', 'red', 'blue'], true),
                            ])>
                                <flux:icon :name="$entry['icon']" variant="micro" />
                            </span>

                            @php($tag = $entry['url'] ? 'a' : 'div')
                            <{{ $tag }} @if ($entry['url']) href="{{ $entry['url'] }}" wire:navigate @endif
                                class="block rounded-xl border border-zinc-200 bg-white p-4 transition dark:border-zinc-700 dark:bg-zinc-900 {{ $entry['url'] ? 'hover:border-zinc-300 hover:shadow-sm dark:hover:border-zinc-600' : '' }}">
                                <div class="flex flex-wrap items-baseline justify-between gap-2">
                                    <span class="font-medium text-zinc-900 dark:text-white">{{ $entry['title'] }}</span>
                                    <span class="text-xs text-zinc-500">{{ $entry['date']->format('j M Y') }}</span>
                                </div>
                                <div class="mt-1 text-xs font-medium text-teal-700 dark:text-teal-300">{{ __('Source: :source', ['source' => $entry['source']]) }}</div>
                                @if ($entry['detail'])
                                    <flux:text class="mt-1 text-sm">{{ $entry['detail'] }}</flux:text>
                                @endif
                            </{{ $tag }}>
                        </li>
                    @endforeach
                </ol>
            </div>
        @empty
            <x-empty-state icon="clock" :heading="__('Nothing to show')" :description="__('Change the filters above, or start adding screenings and observations.')" />
        @endforelse
    </div>
</div>
