<div class="mx-auto w-full max-w-3xl animate-enter">
    <x-page-header :heading="__('M-CHAT-R screening')"
        :subheading="__('A guided, parent-report screening checklist for :name.', ['name' => $child->display_name])" />

    <flux:error name="screening" class="mb-4" />

    <div class="grid gap-4 sm:grid-cols-3">
        <div class="rounded-xl border border-zinc-200 bg-white p-4 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:text class="text-xs uppercase tracking-wide">{{ __('Child') }}</flux:text>
            <div class="mt-1 font-semibold text-zinc-900 dark:text-white">{{ $child->display_name }}</div>
            <flux:text class="text-sm">{{ __(':age months old', ['age' => $ageInMonths]) }}</flux:text>
        </div>
        <div class="rounded-xl border border-zinc-200 bg-white p-4 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:text class="text-xs uppercase tracking-wide">{{ __('Eligibility') }}</flux:text>
            @if ($instrument)
                <div class="mt-1 flex items-center gap-1.5 font-semibold {{ $isEligible ? 'text-teal-700 dark:text-teal-300' : 'text-amber-700 dark:text-amber-400' }}">
                    <flux:icon :name="$isEligible ? 'check-circle' : 'exclamation-triangle'" variant="mini" />
                    {{ $isEligible ? __('Eligible') : __('Not eligible') }}
                </div>
                <flux:text class="text-sm">{{ __('Valid for :min–:max months', ['min' => $instrument->min_age_months, 'max' => $instrument->max_age_months]) }}</flux:text>
            @else
                <div class="mt-1 font-semibold">—</div>
            @endif
        </div>
        <div class="rounded-xl border border-zinc-200 bg-white p-4 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:text class="text-xs uppercase tracking-wide">{{ __('Last screening') }}</flux:text>
            @if ($lastCompleted)
                <div class="mt-1 font-semibold text-zinc-900 dark:text-white">{{ $lastCompleted->risk_level?->label() }}</div>
                <flux:text class="text-sm">{{ $lastCompleted->completed_at?->format('j M Y') }}</flux:text>
            @else
                <div class="mt-1 font-semibold text-zinc-900 dark:text-white">{{ __('None yet') }}</div>
            @endif
        </div>
    </div>

    @if (! $isAvailable)
        <flux:callout variant="warning" icon="exclamation-triangle" class="mt-6">
            <flux:callout.heading>{{ __('Screening is not available') }}</flux:callout.heading>
            <flux:callout.text>{{ __('The administrator has not published an active screening instrument and rule set yet.') }}</flux:callout.text>
        </flux:callout>
    @elseif (! $isEligible && ! $draft)
        <flux:callout variant="warning" icon="exclamation-triangle" class="mt-6">
            <flux:callout.heading>{{ __('The M-CHAT-R is not appropriate at this age') }}</flux:callout.heading>
            <flux:callout.text>
                {{ __('The M-CHAT-R is validated only for children aged :min to :max months. :name is :age months old, so an official M-CHAT-R result cannot be produced. You can still record observations, and if you are concerned about your child\'s development please seek guidance from a qualified healthcare professional.', ['min' => $instrument->min_age_months, 'max' => $instrument->max_age_months, 'name' => $child->display_name, 'age' => $ageInMonths]) }}
            </flux:callout.text>
            <x-slot:actions>
                <flux:button :href="route('observations.create')" size="sm" wire:navigate>{{ __('Record an observation') }}</flux:button>
            </x-slot:actions>
        </flux:callout>
    @elseif ($draft)
        <flux:card class="mt-6 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <flux:heading size="lg">{{ __('You have an unfinished screening') }}</flux:heading>
                    <flux:text>{{ __('Started :date. Your answers have been saved.', ['date' => $draft->started_at?->format('j M Y, g:i a')]) }}</flux:text>
                </div>
                <flux:badge color="amber">{{ __(':done of :total answered', ['done' => $draft->responses_count, 'total' => $itemCount]) }}</flux:badge>
            </div>
            <div class="h-2 overflow-hidden rounded-full bg-zinc-100 dark:bg-zinc-800">
                <div class="h-2 rounded-full bg-accent transition-all" style="width: {{ $itemCount ? round($draft->responses_count / $itemCount * 100) : 0 }}%"></div>
            </div>
            <div class="flex flex-wrap gap-2">
                <flux:button wire:click="start" variant="primary" icon="play">{{ __('Continue screening') }}</flux:button>
                <flux:modal.trigger name="discard-draft">
                    <flux:button variant="ghost" icon="trash">{{ __('Discard and start again') }}</flux:button>
                </flux:modal.trigger>
            </div>
        </flux:card>

        <flux:modal name="discard-draft" class="md:w-96">
            <div class="space-y-6">
                <div>
                    <flux:heading size="lg">{{ __('Discard the unfinished screening?') }}</flux:heading>
                    <flux:text class="mt-2">{{ __('Your saved answers will be deleted. You can start a new screening afterwards.') }}</flux:text>
                </div>
                <div class="flex justify-end gap-2">
                    <flux:modal.close><flux:button variant="ghost">{{ __('Keep it') }}</flux:button></flux:modal.close>
                    <flux:button wire:click="discard" variant="danger">{{ __('Discard') }}</flux:button>
                </div>
            </div>
        </flux:modal>
    @else
        <flux:card class="mt-6 space-y-5">
            <div>
                <flux:heading size="lg">{{ $instrument->name }}</flux:heading>
                <flux:text class="text-sm">{{ __(':count questions · about 5 minutes · answers are saved as you go', ['count' => $itemCount]) }}</flux:text>
            </div>

            @if ($instrument->instructions)
                <div class="rounded-lg bg-zinc-50 p-4 text-sm whitespace-pre-line text-zinc-700 dark:bg-zinc-800 dark:text-zinc-200">{{ $instrument->instructions }}</div>
            @endif

            <ol class="grid gap-3 text-sm sm:grid-cols-3">
                @foreach ([__('Answer each question about how your child usually behaves.'), __('Move back and forward freely; you can stop and resume later.'), __('Review your answers, then submit for an explained preliminary result.')] as $step)
                    <li class="flex gap-3 rounded-lg border border-zinc-200 p-3 dark:border-zinc-700">
                        <span class="flex size-6 shrink-0 items-center justify-center rounded-full bg-teal-50 text-xs font-semibold text-teal-700 dark:bg-teal-950 dark:text-teal-300">{{ $loop->iteration }}</span>
                        <span class="text-zinc-700 dark:text-zinc-300">{{ $step }}</span>
                    </li>
                @endforeach
            </ol>

            <form wire:submit="start" class="space-y-4">
                <flux:checkbox wire:model="confirmed" :label="__('I am :name\'s parent and I will answer about my child\'s usual behaviour.', ['name' => $child->display_name])" />
                <flux:error name="confirmed" />
                <flux:button type="submit" variant="primary" icon="play">{{ __('Start screening') }}</flux:button>
            </form>
        </flux:card>
    @endif

    <x-screening-disclaimer class="mt-6" />
</div>
