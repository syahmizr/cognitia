@php
    $steps = [
        ['label' => __('When'), 'icon' => 'calendar'],
        ['label' => __('Where'), 'icon' => 'map-pin'],
        ['label' => __('What you saw'), 'icon' => 'eye'],
        ['label' => __('Anything else'), 'icon' => 'pencil-square'],
        ['label' => __('Check & send'), 'icon' => 'paper-airplane'],
    ];
    // After a failed submit, open the wizard on the first step with an error.
    $startStep = match (true) {
        $errors->has('observed_on') => 1,
        $errors->has('environment') || $errors->has('environment_detail') => 2,
        $errors->has('responses.*') || $errors->has('voiceNote') || $errors->has('mode') => 3,
        $errors->has('content') => 4,
        default => 1,
    };
    $environmentLabels = collect($environments)->mapWithKeys(fn ($environment) => [$environment->value => $environment->label()]);
@endphp

<div class="mx-auto w-full max-w-3xl space-y-6"
    x-data="{
        step: {{ $startStep }},
        total: {{ count($steps) }},
        go(to) { this.step = Math.min(Math.max(to, 1), this.total); this.$nextTick(() => this.$refs['step' + this.step]?.focus()); },
        environments: @js($environmentLabels),
    }">
    {{-- Header --}}
    <section x-data="tilt(3)" class="c-tilt relative overflow-hidden rounded-[2rem] bg-obs-soft px-5 py-6 sm:px-8 sm:py-8">
        <x-illustration name="file-text" class="c-bob pointer-events-none absolute -end-2 -bottom-3 hidden size-24 rotate-6 sm:block" aria-hidden="true" />
        <div class="relative flex flex-col items-start gap-4 sm:flex-row sm:items-center sm:pe-24">
            <x-child-avatar :child="$child" size="md" class="ring-4 ring-surface" />
            <div class="min-w-0">
                <h1 class="text-2xl text-ink sm:text-3xl">{{ $amendsId ? __('Amend observation') : __('New observation') }}</h1>
                <p class="mt-1 text-ink-soft">{{ __('Record what you observed about :name. Submitted observations cannot be edited; you can submit an amendment instead.', ['name' => $child->display_name]) }}</p>
            </div>
        </div>
    </section>

    {{-- Step indicator --}}
    <nav aria-label="{{ __('Observation steps') }}">
        <ol class="grid grid-cols-5 gap-1.5 sm:gap-2">
            @foreach ($steps as $index => $item)
                @php
                    $number = $index + 1;
                @endphp
                <li>
                    <button type="button" x-on:click="if ({{ $number }} < step) go({{ $number }})"
                        x-bind:aria-current="step === {{ $number }} ? 'step' : null"
                        x-bind:disabled="{{ $number }} > step"
                        class="group flex w-full flex-col items-center gap-1.5 text-center disabled:cursor-default">
                        <span class="h-2 w-full rounded-full transition-colors"
                            x-bind:class="step >= {{ $number }} ? 'bg-obs' : 'bg-surface-sunken'"></span>
                        <span class="flex items-center gap-1 text-xs font-medium sm:text-sm"
                            x-bind:class="step === {{ $number }} ? 'text-ink' : (step > {{ $number }} ? 'text-ink-soft group-hover:text-ink' : 'text-ink-muted')">
                            <span class="font-display tabular-nums">{{ $number }}</span><span class="max-sm:sr-only">{{ $item['label'] }}</span>
                        </span>
                    </button>
                </li>
            @endforeach
        </ol>
        <p class="mt-2 text-sm text-ink-muted sm:hidden" aria-live="polite">
            @foreach ($steps as $index => $item)
                <span x-show="step === {{ $index + 1 }}">{{ __('Step :n of :total: :label', ['n' => $index + 1, 'total' => count($steps), 'label' => $item['label']]) }}</span>
            @endforeach
        </p>
    </nav>

    @if ($amendsId)
        <p class="flex gap-3 rounded-2xl bg-screen-soft p-4 text-[0.9375rem] text-ink-soft">
            <flux:icon.information-circle variant="mini" class="mt-0.5 size-5 shrink-0 text-screen-ink" aria-hidden="true" />
            {{ __('This will be saved as a new observation linked to your original one. The original is kept unchanged.') }}
        </p>
    @endif

    <form wire:submit="save" class="rounded-[1.75rem] border border-line bg-surface p-5 sm:p-8"
        x-on:keydown.enter="if (step < total && $event.target.tagName !== 'TEXTAREA') { $event.preventDefault(); go(step + 1); }">
        @if ($errors->any())
            <div x-init="go({{ $startStep }})" wire:key="errors-{{ md5(implode(',', $errors->keys())) }}" class="mb-5 flex gap-3 rounded-2xl bg-error-soft p-4 text-error-ink" role="alert">
                <flux:icon.exclamation-circle variant="mini" class="mt-0.5 size-5 shrink-0" aria-hidden="true" />{{ __('Please check the highlighted answer before sending.') }}
            </div>
        @endif
        {{-- 1. When --}}
        <section x-show="step === 1" aria-labelledby="step1-heading" class="space-y-5">
            <h2 id="step1-heading" x-ref="step1" tabindex="-1" class="text-xl text-ink focus:outline-none">{{ __('When did you see this?') }}</h2>
            <flux:input wire:model="observed_on" type="date" :label="__('Date observed')" required max="{{ now()->toDateString() }}" class="sm:max-w-64" />
            <p class="text-sm text-ink-muted">{{ __('Write it down soon after, while you still remember the details.') }}</p>
        </section>

        {{-- 2. Where --}}
        <section x-show="step === 2" x-cloak aria-labelledby="step2-heading" class="space-y-5">
            <h2 id="step2-heading" x-ref="step2" tabindex="-1" class="text-xl text-ink focus:outline-none">{{ __('Where were you?') }}</h2>
            <fieldset>
                <legend class="mb-3 font-medium text-ink">{{ __('Environment') }} <span class="text-error-ink" aria-hidden="true">*</span></legend>
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                    @foreach ($environments as $environment)
                        @php
                            [$art, $tint] = match ($environment) {
                                \App\Enums\ObservationEnvironment::Home => ['home', 'bg-home-soft'],
                                \App\Enums\ObservationEnvironment::ChildcareSchool => ['blocks', 'bg-child-soft'],
                                \App\Enums\ObservationEnvironment::Community => ['map-pin', 'bg-signal-soft'],
                                default => ['sparkles', 'bg-screen-soft'],
                            };
                        @endphp
                        <label class="group/env flex min-h-36 cursor-pointer flex-col items-center justify-between gap-3 rounded-2xl border-2 border-line bg-surface p-3 text-center transition-[border-color,background-color,transform] duration-200 hover:-translate-y-0.5 hover:border-line-strong has-checked:border-primary has-checked:bg-obs-soft has-focus-visible:outline-3 has-focus-visible:outline-offset-2 has-focus-visible:outline-focus motion-reduce:hover:translate-y-0">
                            <input type="radio" wire:model="environment" value="{{ $environment->value }}" class="sr-only" />
                            <span class="relative flex size-20 items-center justify-center rounded-[45%_55%_50%_50%/55%_45%_55%_45%] {{ $tint }} transition-transform duration-200 group-has-checked/env:scale-105 group-has-checked/env:bg-surface motion-reduce:transition-none" aria-hidden="true">
                                <x-illustration :name="$art" class="size-14" />
                                <span class="absolute -end-1 -top-1 hidden size-6 items-center justify-center rounded-full bg-primary text-on-primary group-has-checked/env:flex"><flux:icon.check variant="micro" class="size-4" /></span>
                            </span>
                            <span class="font-medium leading-snug text-ink">{{ $environment->label() }}</span>
                        </label>
                    @endforeach
                </div>
                <flux:error name="environment" />
            </fieldset>
            <flux:input wire:model="environment_detail" :label="__('Activity or setting (optional)')" :placeholder="__('e.g. group play time, meal time, outdoor play')" />
        </section>

        {{-- 3. What you saw --}}
        <section x-show="step === 3" x-cloak aria-labelledby="step3-heading" class="space-y-5">
            <div>
                <h2 id="step3-heading" x-ref="step3" tabindex="-1" class="text-xl text-ink focus:outline-none">{{ __('What did you observe?') }}</h2>
                <p class="mt-1 text-[0.9375rem] text-ink-soft">{{ __('Describe what the child did rather than drawing conclusions. Observations add context for the parent and professionals and are not scored.') }}</p>
            </div>

            <fieldset>
                <legend class="mb-3 font-medium text-ink">{{ __('How would you like to record it?') }}</legend>
                <div class="grid gap-3 sm:grid-cols-2">
                    @foreach ([
                        ['written', 'pencil-square', __('Write it'), __('Answer short questions about play, communication and behaviour.')],
                        ['voice', 'microphone', __('Record a voice note'), __('Describe what you saw in your own voice, up to three minutes.')],
                    ] as [$value, $icon, $title, $text])
                        <label wire:key="mode-{{ $value }}" class="flex cursor-pointer gap-3 rounded-2xl border-2 border-line bg-surface p-4 transition-colors hover:border-line-strong has-checked:border-primary has-checked:bg-obs-soft has-focus-visible:outline-3 has-focus-visible:outline-offset-2 has-focus-visible:outline-focus">
                            <input type="radio" wire:model.live="mode" value="{{ $value }}" class="sr-only" />
                            <x-icon-circle :icon="$icon" tone="obs" />
                            <span class="min-w-0">
                                <span class="block font-medium text-ink">{{ $title }}</span>
                                <span class="mt-0.5 block text-sm text-ink-soft">{{ $text }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>
                <flux:error name="mode" />
            </fieldset>

            @if ($mode === 'voice')
                <x-voice-note wire:key="voice-recorder" />
            @else
                <p class="text-[0.9375rem] text-ink-soft">{{ __('Answer the areas that apply; leave the others blank.') }}</p>
                @forelse ($prompts as $prompt)
                    <div wire:key="prompt-{{ $prompt->id }}" class="rounded-2xl bg-surface-muted p-4">
                        <flux:textarea wire:model="responses.{{ $prompt->id }}" rows="3"
                            :label="$prompt->area"
                            :description="$prompt->prompt.($prompt->help_text ? ' '.$prompt->help_text : '')" />
                        <flux:error name="responses.{{ $prompt->id }}" />
                    </div>
                @empty
                    <p class="text-ink-muted">{{ __('No structured prompts are configured; use the general notes in the next step.') }}</p>
                @endforelse
            @endif
        </section>

        {{-- 4. Anything else --}}
        <section x-show="step === 4" x-cloak aria-labelledby="step4-heading" class="space-y-5">
            <h2 id="step4-heading" x-ref="step4" tabindex="-1" class="text-xl text-ink focus:outline-none">{{ __('Anything else to add?') }}</h2>
            <flux:textarea wire:model="content" :label="$mode === 'voice' ? __('Written notes to go with your voice note (optional)') : __('General notes (optional)')" rows="5" />
            <flux:error name="content" />

            <div class="rounded-2xl bg-child-soft p-4">
                <p class="flex items-center gap-2 font-medium text-ink"><x-illustration name="lightbulb" class="size-7" />{{ __('Writing a useful observation') }}</p>
                <ul class="mt-2 space-y-1.5 text-[0.9375rem] text-ink-soft">
                    @foreach ([
                        __('Describe what you saw and heard, in the child\'s own actions.'),
                        __('Note the situation: who was there and what was happening.'),
                        __('Avoid labels or conclusions. Professionals will interpret.'),
                        __('Short and specific is better than long and general.'),
                    ] as $tip)
                        <li class="flex gap-2"><flux:icon.check variant="mini" class="mt-0.5 size-5 shrink-0 text-child-ink" aria-hidden="true" />{{ $tip }}</li>
                    @endforeach
                </ul>
            </div>
        </section>

        {{-- 5. Check & send --}}
        <section x-show="step === 5" x-cloak aria-labelledby="step5-heading" class="space-y-5">
            <h2 id="step5-heading" x-ref="step5" tabindex="-1" class="text-xl text-ink focus:outline-none">{{ __('Check and send') }}</h2>
            <dl class="divide-y divide-line rounded-2xl border border-line">
                <div class="flex flex-wrap items-start justify-between gap-x-4 gap-y-1 p-4">
                    <dt class="text-sm text-ink-muted">{{ __('Date observed') }}</dt>
                    <dd class="font-medium text-ink" x-text="$wire.observed_on || '{{ __('Not set') }}'"></dd>
                </div>
                <div class="flex flex-wrap items-start justify-between gap-x-4 gap-y-1 p-4">
                    <dt class="text-sm text-ink-muted">{{ __('Environment') }}</dt>
                    <dd class="text-end font-medium text-ink"><span x-text="environments[$wire.environment] || '{{ __('Not chosen') }}'"></span><span x-show="$wire.environment_detail" class="block text-sm font-normal text-ink-soft" x-text="$wire.environment_detail"></span></dd>
                </div>
                @foreach ($prompts as $prompt)
                    <div class="p-4" x-show="($wire.responses?.[{{ $prompt->id }}] || '').trim() !== ''" wire:key="review-{{ $prompt->id }}">
                        <dt class="text-sm text-ink-muted">{{ $prompt->area }}</dt>
                        <dd class="mt-1 whitespace-pre-line text-ink" x-text="$wire.responses?.[{{ $prompt->id }}]"></dd>
                    </div>
                @endforeach
                <div class="p-4" x-show="($wire.content || '').trim() !== ''">
                    <dt class="text-sm text-ink-muted">{{ __('General notes') }}</dt>
                    <dd class="mt-1 whitespace-pre-line text-ink" x-text="$wire.content"></dd>
                </div>
                <div class="flex flex-wrap items-start justify-between gap-x-4 gap-y-1 p-4">
                    <dt class="text-sm text-ink-muted">{{ __('Recorded as') }}</dt>
                    <dd class="font-medium text-ink">
                        @if ($mode === 'voice')
                            <span x-text="$wire.voiceNoteSeconds ? @js(__('Voice note')) : @js(__('Voice note (not recorded yet)'))"></span>
                        @else
                            {{ __('Written observation') }}
                        @endif
                    </dd>
                </div>
            </dl>

            <p class="flex gap-3 rounded-2xl bg-surface-muted p-4 text-[0.9375rem] text-ink-soft">
                <flux:icon.lock-closed variant="mini" class="mt-0.5 size-5 shrink-0 text-ink-muted" aria-hidden="true" />
                {{ __('The child\'s parent can read every observation. Other observers cannot see yours. Once submitted, an observation cannot be changed.') }}
            </p>
        </section>

        {{-- Navigation --}}
        <div class="mt-8 flex flex-wrap items-center justify-between gap-3 border-t border-line pt-5">
            <div>
                <flux:button x-show="step === 1" :href="route('observations.index')" variant="ghost" wire:navigate>{{ __('Cancel') }}</flux:button>
                <flux:button x-show="step > 1" x-cloak type="button" variant="ghost" icon="chevron-left" x-on:click="go(step - 1)">{{ __('Back') }}</flux:button>
            </div>
            <flux:button x-show="step < total" type="button" variant="primary" icon-trailing="chevron-right" x-on:click="go(step + 1)">{{ __('Continue') }}</flux:button>
            <flux:button x-show="step === total" x-cloak type="submit" variant="primary" icon="paper-airplane" wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="save">{{ __('Submit observation') }}</span>
                <span wire:loading wire:target="save">{{ __('Submitting…') }}</span>
            </flux:button>
        </div>
    </form>
</div>
