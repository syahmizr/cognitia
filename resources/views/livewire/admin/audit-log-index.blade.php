<div class="mx-auto w-full max-w-6xl animate-enter">
    <x-page-header :heading="__('Audit log')"
        :subheading="__('Security-relevant activity across Cognitia. Entries record who did what and when, never observation or screening content.')" />

    <div class="mb-4 flex flex-wrap items-center gap-2">
        <div class="min-w-56 flex-1">
            <flux:input wire:model.live.debounce.400ms="search" icon="magnifying-glass" :placeholder="__('Search action or user…')" clearable />
        </div>
        <flux:select wire:model.live="category" class="w-56">
            <flux:select.option value="">{{ __('All activity') }}</flux:select.option>
            @foreach ($categories as $key => $label)
                <flux:select.option :value="$key">{{ __($label) }}</flux:select.option>
            @endforeach
        </flux:select>
    </div>

    <div class="overflow-x-auto rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900" wire:loading.class="opacity-60">
        <flux:table :paginate="$logs">
            <flux:table.columns>
                <flux:table.column class="ps-4">{{ __('When') }}</flux:table.column>
                <flux:table.column>{{ __('Action') }}</flux:table.column>
                <flux:table.column>{{ __('By') }}</flux:table.column>
                <flux:table.column>{{ __('Record') }}</flux:table.column>
                <flux:table.column>{{ __('Details') }}</flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @forelse ($logs as $log)
                    <flux:table.row :key="'log-'.$log->id">
                        <flux:table.cell class="ps-4 whitespace-nowrap">
                            <flux:tooltip :content="$log->created_at->format('j M Y, g:i:s a')">
                                <span>{{ $log->created_at->diffForHumans() }}</span>
                            </flux:tooltip>
                        </flux:table.cell>
                        <flux:table.cell><code class="text-xs">{{ $log->action }}</code></flux:table.cell>
                        <flux:table.cell>{{ $log->actor?->name ?? __('System / deleted account') }}</flux:table.cell>
                        <flux:table.cell class="text-xs text-zinc-500">
                            {{ $log->subject_type ? class_basename($log->subject_type).' #'.$log->subject_id : '—' }}
                        </flux:table.cell>
                        <flux:table.cell class="max-w-xs whitespace-normal text-xs text-zinc-500">
                            @foreach ($log->metadata ?? [] as $key => $value)
                                <span class="me-2">{{ $key }}: {{ is_array($value) ? implode(', ', $value) : $value }}</span>
                            @endforeach
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="5" class="py-10 text-center text-zinc-500">{{ __('No activity matches your filters.') }}</flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </div>
</div>
