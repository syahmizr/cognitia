{{-- One content block of a Learning Hub guide. The block's first item names its kind. --}}
@switch($block[0])
    @case('text')
        <p>{{ $block[1] }}</p>
        @break

    @case('list')
        <ul class="space-y-2.5">
            @foreach ($block[1] as $item)
                <li class="flex gap-3"><flux:icon.check-circle variant="mini" class="mt-0.5 size-5 shrink-0 text-signal" aria-hidden="true" /><span>{{ $item }}</span></li>
            @endforeach
        </ul>
        @break

    @case('callout')
        <p class="flex gap-3 rounded-2xl bg-watch-soft p-4 text-ink" role="note">
            <x-illustration name="lightbulb" class="size-8 shrink-0" />
            <span class="self-center">{{ $block[1] }}</span>
        </p>
        @break

    @case('link')
        <p>
            <a href="{{ route('learn.show', $block[2]).(isset($block[3]) ? '#'.$block[3] : '') }}" class="inline-flex min-h-11 items-center gap-2 rounded-full bg-surface-muted px-4 font-medium text-ink hover:bg-surface-sunken">
                {{ $block[1] }}<flux:icon.arrow-right variant="micro" class="size-4 rtl:rotate-180" aria-hidden="true" />
            </a>
        </p>
        @break

    @case('infographic')
        @include('learn.infographics.'.$block[1])
        @break

    @case('stat')
        <div class="flex flex-wrap items-center gap-x-6 gap-y-3 rounded-[1.5rem] {{ $section['tint'] }} p-5 sm:p-6">
            <span class="font-display text-5xl leading-none text-ink tabular-nums sm:text-6xl">{{ $block[1] }}</span>
            <span class="min-w-48 flex-1 text-ink">{{ $block[2] }}</span>
        </div>
        @break

    @case('myths')
        {{-- Myth or fact: tap a card to see what the evidence says. --}}
        <div x-data="{ all: false }">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <p class="font-medium text-ink">{{ __('Tap a card to see what the evidence says.') }}</p>
                <flux:button size="sm" variant="ghost" x-on:click="all = ! all; $dispatch('myths-all', all)">
                    <span x-text="all ? @js(__('Hide all answers')) : @js(__('Show all answers'))">{{ __('Show all answers') }}</span>
                </flux:button>
            </div>
            <ul class="mt-4 grid gap-3 md:grid-cols-2">
                @foreach ($block[1] as [$myth, $fact, $sourceKey])
                    <li x-data="{ shown: false }" @myths-all.window="shown = $event.detail">
                        <button type="button" x-on:click="shown = ! shown" x-bind:aria-expanded="shown"
                            class="flex h-full min-h-40 w-full flex-col rounded-[1.5rem] p-5 text-start transition duration-300 hover:-translate-y-0.5 focus-visible:outline-3 focus-visible:outline-offset-2 focus-visible:outline-focus"
                            x-bind:class="shown ? 'bg-signal-soft' : 'bg-error-soft'">
                            <span class="flex items-start gap-2.5 font-medium text-ink">
                                <flux:icon.question-mark-circle variant="mini" class="mt-0.5 size-5 shrink-0 text-error-ink" aria-hidden="true" />
                                <span><span class="sr-only">{{ __('Myth:') }} </span>“{{ $myth }}”</span>
                            </span>
                            <span x-show="! shown" class="mt-auto inline-flex items-center gap-1.5 pt-4 text-sm font-medium text-ink-soft">
                                <flux:icon.hand-raised variant="micro" class="size-4" aria-hidden="true" />{{ __('True or not? Tap to find out') }}
                            </span>
                            <span x-show="shown" x-cloak x-transition.opacity class="mt-3 flex gap-2.5 text-[0.9375rem] text-ink">
                                <flux:icon.check-circle variant="mini" class="mt-0.5 size-5 shrink-0 text-signal" aria-hidden="true" />
                                <span><span class="font-medium">{{ __('Not true.') }}</span> {{ $fact }} <span class="text-sm text-ink-muted">({{ $sources[$sourceKey]['short'] }})</span></span>
                            </span>
                        </button>
                    </li>
                @endforeach
            </ul>
        </div>
        @break

    @case('areas')
        <ul class="grid gap-3 sm:grid-cols-2">
            @foreach ([
                ['face-smile', 'child', __('Social and emotional'), __('Feelings, relationships and getting along with people.')],
                ['chat-bubble-left-right', 'screening', __('Language and communication'), __('Sounds, words, gestures and understanding.')],
                ['light-bulb', 'home', __('Learning and thinking'), __('Exploring, problem-solving and play.')],
                ['hand-raised', 'observation', __('Movement and physical'), __('Sitting, walking, using hands and fingers.')],
            ] as [$icon, $tone, $name, $text])
                <li class="flex gap-3 rounded-[1.25rem] bg-surface-muted p-4">
                    <x-icon-circle :icon="$icon" :tone="$tone" size="lg" />
                    <span><span class="block font-medium text-ink">{{ $name }}</span><span class="block text-[0.9375rem]">{{ $text }}</span></span>
                </li>
            @endforeach
        </ul>
        @break

    @case('milestones')
        {{-- An age timeline: pick an age, see what most children can do by then. --}}
        @php
            $ages = \App\Support\LearningHub::milestones();
            $areaStyle = [['face-smile', 'child'], ['chat-bubble-left-right', 'screening'], ['light-bulb', 'home'], ['hand-raised', 'observation']];
        @endphp
        <div x-data="{ age: 3, last: {{ count($ages) - 1 }} }">
            <div class="flex items-center gap-2">
                <button type="button" x-on:click="age = Math.max(0, age - 1)" x-bind:disabled="age === 0" class="flex size-11 shrink-0 max-sm:hidden items-center justify-center rounded-full bg-surface-muted text-ink hover:bg-surface-sunken disabled:opacity-40" aria-label="{{ __('Younger') }}">
                    <flux:icon.chevron-left variant="mini" class="size-5 rtl:rotate-180" aria-hidden="true" />
                </button>
                <div class="relative min-w-0 flex-1 overflow-x-auto [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                    <div class="relative flex min-w-max justify-between gap-1 sm:px-2" role="group" aria-label="{{ __('Choose an age') }}">
                        <span class="absolute inset-x-4 top-4 h-1 sm:inset-x-6 sm:top-5 rounded-full bg-line" aria-hidden="true"></span>
                        <span class="absolute start-4 top-4 h-1 rounded-full bg-signal transition-all duration-300 sm:start-6 sm:top-5 [--rail:2rem] sm:[--rail:3rem]" aria-hidden="true" x-bind:style="`width: calc((100% - var(--rail)) * ${age / last})`"></span>
                        @foreach ($ages as $index => $group)
                            <button type="button" x-on:click="age = {{ $index }}" x-bind:aria-pressed="age === {{ $index }}"
                                class="group relative flex w-9 flex-col items-center gap-1.5 text-sm sm:w-16 font-medium text-ink-soft aria-pressed:text-ink">
                                <span class="flex size-9 items-center justify-center rounded-full border-4 border-canvas sm:size-11 transition group-hover:scale-110 group-aria-pressed:scale-110 group-aria-pressed:bg-primary" x-bind:class="age >= {{ $index }} ? 'bg-signal' : 'bg-surface-sunken'">
                                    <span class="size-2 rounded-full bg-surface" aria-hidden="true"></span>
                                </span>
                                <span class="whitespace-nowrap max-sm:invisible max-sm:group-aria-pressed:visible">{{ $group['age'] }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>
                <button type="button" x-on:click="age = Math.min(last, age + 1)" x-bind:disabled="age === last" class="flex size-11 shrink-0 max-sm:hidden items-center justify-center rounded-full bg-surface-muted text-ink hover:bg-surface-sunken disabled:opacity-40" aria-label="{{ __('Older') }}">
                    <flux:icon.chevron-right variant="mini" class="size-5 rtl:rotate-180" aria-hidden="true" />
                </button>
            </div>

            @foreach ($ages as $index => $group)
                <div x-show="age === {{ $index }}" @if ($index !== 3) x-cloak @endif x-transition:enter="transition duration-200" x-transition:enter-start="opacity-0 translate-y-1" class="mt-6">
                    <h3 class="font-display text-2xl text-ink" aria-live="polite">{{ __('By :age, most children:', ['age' => $group['age']]) }}</h3>
                    <div class="mt-4 grid gap-3 sm:grid-cols-2">
                        @foreach ($group['areas'] as $area => $items)
                            <section class="rounded-[1.25rem] bg-surface-muted p-4" aria-label="{{ $area }}">
                                <h4 class="flex items-center gap-2 font-medium text-ink"><x-icon-circle :icon="$areaStyle[$loop->index][0]" :tone="$areaStyle[$loop->index][1]" size="sm" />{{ $area }}</h4>
                                <ul class="mt-2.5 space-y-2 text-[0.9375rem]">
                                    @foreach ($items as $item)
                                        <li class="flex gap-2.5"><span class="mt-2 size-1.5 shrink-0 rounded-full bg-ink-muted" aria-hidden="true"></span><span>{{ $item }}</span></li>
                                    @endforeach
                                </ul>
                            </section>
                        @endforeach
                    </div>
                    <a href="{{ $group['url'] }}" target="_blank" rel="noopener noreferrer" class="mt-4 inline-flex min-h-11 items-center gap-2 rounded-full bg-screen-soft px-4 text-[0.9375rem] font-medium text-ink hover:bg-surface-sunken">
                        <flux:icon.play-circle variant="mini" class="size-5" aria-hidden="true" />{{ __('See photos and videos for :age on the CDC website', ['age' => $group['age']]) }}<span class="sr-only"> ({{ __('opens in a new tab') }})</span>
                    </a>
                </div>
            @endforeach
            <p class="mt-4 text-sm text-ink-muted">{{ __('Most children (75% or more) can do these by the age shown. This is not a test: there is nothing to tick or score. If your child is not doing one or more of these, talk to their doctor.') }}</p>
        </div>
        @break

    @case('signs')
        <ul class="grid gap-3 sm:grid-cols-2">
            @foreach ($block[1] as [$age, $sign])
                <li class="flex flex-col gap-2 rounded-[1.25rem] bg-surface-muted p-4">
                    @if ($age)
                        <span class="inline-flex w-fit items-center gap-1.5 rounded-full bg-surface px-2.5 py-0.5 text-xs font-medium text-ink"><flux:icon.cake variant="micro" class="size-3.5" aria-hidden="true" />{{ $age }}</span>
                    @endif
                    <span class="text-ink">{{ $sign }}</span>
                </li>
            @endforeach
        </ul>
        @break

    @case('compare')
        <div class="grid items-stretch gap-3 sm:grid-cols-[1fr_auto_1fr]">
            @foreach ($block[1] as [$name, $text, $icon, $tone])
                @if (! $loop->first)
                    <span class="flex items-center justify-center font-display text-ink-muted" aria-hidden="true">{{ __('vs') }}</span>
                @endif
                <div class="rounded-[1.25rem] bg-surface-muted p-5">
                    <x-icon-circle :icon="$icon" :tone="$tone" size="lg" />
                    <h3 class="mt-3 font-display text-lg text-ink">{{ $name }}</h3>
                    <p class="mt-1 text-[0.9375rem]">{{ $text }}</p>
                </div>
            @endforeach
        </div>
        @break

    @case('scores')
        {{-- The published M-CHAT-R bands on a 0 to 20 scale. Tap a band to read its recommended action. --}}
        @php
            $bands = [
                ['0–2', __('Low'), 3, 'bg-signal', 'bg-signal-soft', __('No further action unless surveillance indicates risk. If the child is younger than 24 months, screen again after 24 months.')],
                ['3–7', __('Medium'), 5, 'bg-watch', 'bg-watch-soft', __('The M-CHAT-R/F Follow-Up interview is required. If 2 or more items are still failed, the child screens positive and should be referred for evaluation.')],
                ['8–20', __('High'), 13, 'bg-error', 'bg-error-soft', __('Refer immediately for diagnostic evaluation and early-intervention eligibility. The Follow-Up may be bypassed.')],
            ];
        @endphp
        <p>M-CHAT-R: {{ __('Each answer that indicates risk scores one point. For most questions "Tidak" (No) indicates risk; for questions 2, 5 and 12 "Ya" (Yes) indicates risk. The total score is then interpreted using the published algorithm:') }}</p>
        <div x-data="{ band: 0 }">
            <div class="flex gap-1 overflow-hidden rounded-full" role="group" aria-label="{{ __('Score bands') }}">
                @foreach ($bands as $index => [$range, $risk, $width, $solid])
                    <button type="button" x-on:click="band = {{ $index }}" x-bind:aria-pressed="band === {{ $index }}" style="flex-grow: {{ $width }}"
                        class="flex min-h-14 min-w-20 basis-0 flex-col items-center justify-center {{ $solid }} px-2 text-sm font-medium text-ink opacity-50 transition hover:opacity-80 aria-pressed:opacity-100">
                        <span class="font-display text-base tabular-nums">{{ $range }}</span>
                        <span>{{ $risk }}</span>
                    </button>
                @endforeach
            </div>
            <div class="mt-1 flex justify-between px-1 text-xs text-ink-muted tabular-nums" aria-hidden="true"><span>0</span><span>20</span></div>
            @foreach ($bands as $index => [$range, $risk, $width, $solid, $soft, $action])
                <div x-show="band === {{ $index }}" @if ($index > 0) x-cloak @endif class="mt-3 rounded-[1.25rem] {{ $soft }} p-5" aria-live="polite">
                    <p class="font-display text-lg text-ink">{{ __('Score') }} {{ $range }} · {{ $risk }}</p>
                    <p class="mt-1 text-ink">{{ __('Recommended action') }}: {{ $action }}</p>
                </div>
            @endforeach
        </div>
        <p class="text-xs text-ink-muted">{{ __('Source: M-CHAT-R/F scoring algorithm (Robins, Fein & Barton, 2009).') }}</p>
        @break

    @case('rule')
        <div class="space-y-1.5 rounded-xl bg-surface-muted p-4 font-mono text-xs leading-relaxed text-ink-soft" aria-label="{{ __('Example rule') }}">
            <div><span class="font-semibold text-accent-content">IF</span> {{ __('total score is 3–7') }}</div>
            <div><span class="font-semibold text-accent-content">THEN</span> {{ __('medium risk → Follow-Up interview') }}</div>
        </div>
        @break

    @case('path')
        {{-- The usual path as a stepper: tap a step, or go step by step. --}}
        @php
            $steps = [
                ['heart', 'bg-child-soft', __('Notice and talk'), __('You notice something, or a milestone is missed. Talk to your child\'s doctor and ask about developmental screening.'), __('Ask about developmental screening.')],
                ['clipboard-check', 'bg-screen-soft', __('Screening'), __('A short, standard check such as the M-CHAT-R/F. A positive result should be followed by a thorough assessment.'), __('Ask what the result means for your child.')],
                ['search', 'bg-obs-soft', __('Specialist assessment'), __('An experienced professional looks at your child\'s behaviour and development. Only a professional can diagnose autism.'), __('Ask for a referral to a specialist.')],
                ['sprout', 'bg-signal-soft', __('Early intervention and support'), __('Early, evidence-based support can improve communication and social interaction. Ask about it early.'), __('Ask about early intervention services.')],
            ];
        @endphp
        <div x-data="{ step: 0, last: {{ count($steps) - 1 }} }">
            <ol class="relative grid grid-cols-4 gap-2">
                <span class="absolute inset-x-[12.5%] top-7 h-1 rounded-full bg-line" aria-hidden="true"></span>
                <span class="absolute start-[12.5%] top-7 h-1 rounded-full bg-primary transition-all duration-300" aria-hidden="true" x-bind:style="`width: ${step * 25}%`"></span>
                @foreach ($steps as $index => [$art, $tint, $name])
                    <li class="relative">
                        <button type="button" x-on:click="step = {{ $index }}" x-bind:aria-current="step === {{ $index }} ? 'step' : null"
                            class="group flex w-full flex-col items-center gap-2 text-center text-sm font-medium leading-tight text-ink-soft aria-[current=step]:text-ink">
                            <span class="relative flex size-14 items-center justify-center rounded-2xl border-4 border-surface {{ $tint }} transition group-hover:scale-105 group-aria-[current=step]:scale-110 group-aria-[current=step]:shadow-md">
                                <x-illustration :name="$art" class="size-8" />
                                <span class="absolute -end-2 -top-2 flex size-6 items-center justify-center rounded-full bg-primary font-display text-xs text-on-primary">{{ $index + 1 }}</span>
                            </span>
                            <span class="max-sm:sr-only">{{ $name }}</span>
                        </button>
                    </li>
                @endforeach
            </ol>
            @foreach ($steps as $index => [$art, $tint, $name, $text, $ask])
                <div x-show="step === {{ $index }}" @if ($index > 0) x-cloak @endif x-transition:enter="transition duration-200" x-transition:enter-start="opacity-0 translate-y-1"
                    class="mt-5 rounded-[1.5rem] {{ $tint }} p-5 sm:p-6" aria-live="polite">
                    <p class="text-sm font-medium text-ink-soft">{{ __('Step :n of :total', ['n' => $index + 1, 'total' => count($steps)]) }}</p>
                    <h3 class="mt-1 font-display text-xl text-ink">{{ $name }}</h3>
                    <p class="mt-2 text-ink">{{ $text }}</p>
                    <p class="mt-4 inline-flex items-center gap-2 rounded-full bg-surface px-3 py-1.5 text-sm font-medium text-ink"><flux:icon.chat-bubble-left-ellipsis variant="micro" class="size-4" aria-hidden="true" />{{ $ask }}</p>
                </div>
            @endforeach
            <div class="mt-3 flex justify-between gap-3">
                <flux:button size="sm" variant="ghost" icon="arrow-left" x-on:click="step = Math.max(0, step - 1)" x-bind:disabled="step === 0">{{ __('Previous') }}</flux:button>
                <flux:button size="sm" icon-trailing="arrow-right" x-on:click="step = Math.min(last, step + 1)" x-bind:disabled="step === last">{{ __('Next step') }}</flux:button>
            </div>
        </div>
        @break

    @case('resources')
        <ul class="grid gap-3">
            @foreach ($block[1] as [$name, $text, $url, $icon])
                <li>
                    <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="c-card-link flex gap-4 p-4">
                        <x-icon-circle :icon="$icon" tone="screening" size="lg" />
                        <span class="min-w-0">
                            <span class="flex flex-wrap items-center gap-x-2 font-medium text-ink">{{ $name }}<flux:icon.arrow-top-right-on-square variant="micro" class="size-4 text-ink-muted" aria-hidden="true" /></span>
                            <span class="mt-0.5 block text-[0.9375rem] text-ink-soft">{{ $text }}</span>
                            <span class="mt-1 block text-xs text-ink-muted">{{ parse_url($url, PHP_URL_HOST) }}<span class="sr-only"> ({{ __('opens in a new tab') }})</span></span>
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
        @break
@endswitch
