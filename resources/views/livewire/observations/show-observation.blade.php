<div class="mx-auto w-full max-w-3xl">
    <flux:breadcrumbs class="mb-4">
        <flux:breadcrumbs.item :href="route('observations.index')" wire:navigate>{{ __('Observations') }}</flux:breadcrumbs.item>
        <flux:breadcrumbs.item>{{ $report->observed_on->format('j M Y') }}</flux:breadcrumbs.item>
    </flux:breadcrumbs>

    <x-page-header :heading="__('Observation of :name', ['name' => $report->child->display_name])">
        <x-slot:actions>
            @if ($canAmend)
                <flux:button :href="route('observations.create', ['amend' => $report->id])" icon="pencil" wire:navigate>{{ __('Submit amendment') }}</flux:button>
            @endif
        </x-slot:actions>
    </x-page-header>

    <flux:card class="space-y-5">
        <dl class="grid gap-3 text-sm sm:grid-cols-2">
            <div>
                <dt class="text-zinc-500">{{ __('Observer') }}</dt>
                <dd class="font-medium">{{ $report->observer_name }} · {{ $report->observer_role->label() }}@if ($report->relationship_label) ({{ $report->relationship_label }})@endif</dd>
            </div>
            <div>
                <dt class="text-zinc-500">{{ __('Environment') }}</dt>
                <dd class="font-medium">{{ $report->environment->label() }}@if ($report->environment_detail) · {{ $report->environment_detail }}@endif</dd>
            </div>
            <div>
                <dt class="text-zinc-500">{{ __('Date observed') }}</dt>
                <dd class="font-medium">{{ $report->observed_on->format('j M Y') }}</dd>
            </div>
            <div>
                <dt class="text-zinc-500">{{ __('Submitted') }}</dt>
                <dd class="font-medium">{{ $report->submitted_at->format('j M Y, g:i a') }}</dd>
            </div>
        </dl>

        <flux:separator />

        <div class="whitespace-pre-line text-zinc-800 dark:text-zinc-100">{{ $report->content }}</div>
    </flux:card>

    @if ($report->supersedes)
        <flux:callout icon="arrow-uturn-left" class="mt-6">
            <flux:callout.text>
                {{ __('This is an amendment of an observation submitted on :date.', ['date' => $report->supersedes->submitted_at->format('j M Y')]) }}
                <flux:link :href="route('observations.show', $report->supersedes)" wire:navigate>{{ __('View original') }}</flux:link>
            </flux:callout.text>
        </flux:callout>
    @endif

    @if ($report->amendments->isNotEmpty())
        <flux:callout icon="arrow-path" variant="warning" class="mt-6">
            <flux:callout.text>
                {{ __('This observation has been amended.') }}
                @foreach ($report->amendments as $amendment)
                    <flux:link :href="route('observations.show', $amendment)" wire:navigate>{{ __('View amendment of :date', ['date' => $amendment->submitted_at->format('j M Y')]) }}</flux:link>
                @endforeach
            </flux:callout.text>
        </flux:callout>
    @endif
</div>
