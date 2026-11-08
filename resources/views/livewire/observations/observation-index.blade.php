<div class="mx-auto w-full max-w-5xl">
    <x-page-header :heading="__('Observations')"
        :subheading="$isParent
            ? __('Independent observations about :name from you and the people you invited.', ['name' => $child->display_name])
            : __('Your own observations about :name.', ['name' => $child->display_name])">
        <x-slot:actions>
            @if ($isParent)
                <flux:select wire:model.live="role" size="sm" class="w-48">
                    <flux:select.option value="">{{ __('All observers') }}</flux:select.option>
                    @foreach ($roles as $roleOption)
                        <flux:select.option :value="$roleOption->value">{{ $roleOption->label() }}</flux:select.option>
                    @endforeach
                </flux:select>
            @endif
            <flux:button :href="route('observations.create')" variant="primary" icon="plus" wire:navigate>{{ __('New observation') }}</flux:button>
        </x-slot:actions>
    </x-page-header>

    <flux:text class="mb-6 text-sm">
        {{ __('Observations give additional context about the child in different environments. They are kept separately from the M-CHAT-R screening and are not used in its score.') }}
    </flux:text>

    <div class="space-y-3">
        @forelse ($reports as $report)
            <a href="{{ route('observations.show', $report) }}" wire:navigate wire:key="report-{{ $report->id }}"
                class="block rounded-xl border border-zinc-200 p-5 transition hover:bg-zinc-50 dark:border-zinc-700 dark:hover:bg-zinc-800">
                <div class="flex flex-wrap items-center gap-2 text-sm">
                    <flux:badge size="sm">{{ $report->observer_role->label() }}</flux:badge>
                    <span class="font-medium text-zinc-800 dark:text-zinc-100">{{ $report->observer_name }}</span>
                    @if ($report->relationship_label)
                        <span class="text-zinc-500">({{ $report->relationship_label }})</span>
                    @endif
                    <span class="text-zinc-500">· {{ $report->environment->label() }}</span>
                    <span class="ms-auto text-zinc-500">{{ __('Observed :date', ['date' => $report->observed_on->format('j M Y')]) }}</span>
                </div>
                @if ($report->supersedes_id)
                    <flux:badge size="sm" color="amber" class="mt-2">{{ __('Amendment') }}</flux:badge>
                @endif
                <flux:text class="mt-2 line-clamp-3">{{ $report->content }}</flux:text>
            </a>
        @empty
            <flux:card>
                <flux:text>{{ __('No observations have been recorded yet.') }}</flux:text>
            </flux:card>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $reports->links() }}
    </div>
</div>
