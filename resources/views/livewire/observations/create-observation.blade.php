<div class="mx-auto w-full max-w-5xl animate-enter">
    <x-page-header :eyebrow="__('Observation for :name', ['name' => $child->display_name])" :heading="$amendsId ? __('Amend observation') : __('New observation')" icon="pencil-square"
        :subheading="__('Record what you observed about :name. Submitted observations cannot be edited; you can submit an amendment instead.', ['name' => $child->display_name])" />

    <div class="grid gap-6 lg:grid-cols-[1fr_18rem] lg:items-start">
        <form wire:submit="save" class="space-y-5">
            @if ($amendsId)
                <flux:callout icon="information-circle">
                    <flux:callout.text>{{ __('This will be saved as a new observation linked to your original one. The original is kept unchanged.') }}</flux:callout.text>
                </flux:callout>
            @endif

            <section class="c-card space-y-5 p-6">
                <div class="flex items-center gap-3">
                    <span class="flex size-7 items-center justify-center rounded-full bg-accent-soft text-xs font-semibold text-accent-content">1</span>
                    <h2 class="font-display text-base font-semibold text-ink">{{ __('When and where') }}</h2>
                </div>

                <flux:input wire:model="observed_on" type="date" :label="__('Date observed')" required max="{{ now()->toDateString() }}" class="sm:max-w-56" />

                <fieldset>
                    <legend class="mb-2 text-sm font-medium text-ink">{{ __('Environment') }} <span class="text-danger" aria-hidden="true">*</span></legend>
                    <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
                        @foreach ($environments as $environment)
                            <label class="flex cursor-pointer flex-col items-start gap-2 rounded-xl border border-line bg-surface p-3 transition hover:border-line-strong has-[:checked]:border-accent has-[:checked]:bg-accent-soft has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-accent/40">
                                <input type="radio" wire:model="environment" value="{{ $environment->value }}" class="sr-only" />
                                <flux:icon :name="$environment->icon()" variant="mini" class="text-accent-content" />
                                <span class="text-sm font-medium leading-snug text-ink">{{ $environment->label() }}</span>
                            </label>
                        @endforeach
                    </div>
                    <flux:error name="environment" />
                </fieldset>

                <flux:input wire:model="environment_detail" :label="__('Activity or setting (optional)')" :placeholder="__('e.g. group play time, meal time, outdoor play')" />
            </section>

            <section class="c-card space-y-5 p-6">
                <div class="flex items-start gap-3">
                    <span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-accent-soft text-xs font-semibold text-accent-content">2</span>
                    <div>
                        <h2 class="font-display text-base font-semibold text-ink">{{ __('What did you observe?') }}</h2>
                        <p class="mt-1 text-sm text-ink-muted">{{ __('Answer the areas that apply; leave the others blank. Describe what the child did rather than drawing conclusions. These observations add context for the parent and professionals and are not scored.') }}</p>
                    </div>
                </div>

                @forelse ($prompts as $prompt)
                    <div wire:key="prompt-{{ $prompt->id }}" class="rounded-xl border border-line bg-surface-muted p-4">
                        <flux:textarea wire:model="responses.{{ $prompt->id }}" rows="3"
                            :label="$prompt->area"
                            :description="$prompt->prompt.($prompt->help_text ? ' '.$prompt->help_text : '')" />
                        <flux:error name="responses.{{ $prompt->id }}" />
                    </div>
                @empty
                    <p class="text-sm text-ink-muted">{{ __('No structured prompts are configured; use the general notes below.') }}</p>
                @endforelse

                <flux:textarea wire:model="content" :label="__('General notes (optional)')" rows="4" />
                <flux:error name="content" />
            </section>

            <div class="flex flex-wrap items-center justify-end gap-2">
                <flux:button :href="route('observations.index')" variant="ghost" wire:navigate>{{ __('Cancel') }}</flux:button>
                <flux:button type="submit" variant="primary" icon="paper-airplane" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="save">{{ __('Submit observation') }}</span>
                    <span wire:loading wire:target="save">{{ __('Submitting…') }}</span>
                </flux:button>
            </div>
        </form>

        <aside class="space-y-4 lg:sticky lg:top-20">
            <div class="c-card p-5">
                <h2 class="flex items-center gap-2 text-sm font-semibold text-ink"><flux:icon.light-bulb variant="mini" class="text-accent-content" />{{ __('Writing a useful observation') }}</h2>
                <ul class="mt-3 space-y-2.5 text-sm text-ink-soft">
                    @foreach ([
                        __('Describe what you saw and heard, in the child\'s own actions.'),
                        __('Note the situation: who was there and what was happening.'),
                        __('Avoid labels or conclusions. Professionals will interpret.'),
                        __('Short and specific is better than long and general.'),
                    ] as $tip)
                        <li class="flex gap-2"><flux:icon.check variant="micro" class="mt-0.5 shrink-0 text-accent-content" />{{ $tip }}</li>
                    @endforeach
                </ul>
            </div>
            <div class="rounded-xl border border-line bg-surface-muted p-4 text-xs leading-relaxed text-ink-muted">
                <div class="mb-1 flex items-center gap-1.5 font-semibold text-ink-soft"><flux:icon.lock-closed variant="micro" />{{ __('Who will see this') }}</div>
                {{ __('The child\'s parent can read every observation. Other observers cannot see yours. Once submitted, an observation cannot be changed.') }}
            </div>
        </aside>
    </div>
</div>
