<div class="mx-auto w-full max-w-3xl animate-enter">
    <flux:breadcrumbs class="mb-4 print:hidden">
        <flux:breadcrumbs.item :href="route('observations.index')" wire:navigate>{{ __('Observations') }}</flux:breadcrumbs.item>
        <flux:breadcrumbs.item>{{ $report->observed_on->format('j M Y') }}</flux:breadcrumbs.item>
    </flux:breadcrumbs>

    <x-page-header :heading="__('Observation of :name', ['name' => $report->child->display_name])">
        <x-slot:actions>
            <flux:button icon="printer" onclick="window.print()" class="print:hidden">{{ __('Print') }}</flux:button>
            @if ($canAmend)
                <flux:button :href="route('observations.create', ['amend' => $report->id])" icon="pencil" wire:navigate class="print:hidden">{{ __('Submit amendment') }}</flux:button>
            @endif
        </x-slot:actions>
    </x-page-header>

    <flux:card class="space-y-6">
        <dl class="grid gap-4 text-sm sm:grid-cols-2">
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

        @foreach ($report->responses as $response)
            <div class="border-t border-zinc-200 pt-5 dark:border-zinc-700">
                <p class="text-sm font-semibold text-zinc-900 dark:text-white">{{ $response->area_snapshot }}</p>
                <p class="text-xs text-zinc-500">{{ $response->prompt_snapshot }}</p>
                <p class="mt-2 whitespace-pre-line text-zinc-800 dark:text-zinc-100">{{ $response->response }}</p>
            </div>
        @endforeach

        @if ($report->content)
            <div class="border-t border-zinc-200 pt-5 dark:border-zinc-700">
                <p class="text-sm font-semibold text-zinc-900 dark:text-white">{{ __('General notes') }}</p>
                <p class="mt-2 whitespace-pre-line text-zinc-800 dark:text-zinc-100">{{ $report->content }}</p>
            </div>
        @endif
    </flux:card>

    <flux:text class="mt-3 text-xs">{{ __('Supplementary observation. Not part of the M-CHAT-R and not used in screening scores.') }}</flux:text>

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
