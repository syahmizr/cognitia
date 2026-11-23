<x-layouts::public :title="__('Understanding every child, together')">
    {{-- ─── Hero ─── --}}
    <section class="relative overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 -top-24">
            <div class="absolute -end-40 -top-20 size-[38rem] rounded-full bg-lavender-200/60 blur-3xl dark:bg-lavender-500/10"></div>
            <div class="absolute -start-40 top-64 size-[30rem] rounded-full bg-peach-200/45 blur-3xl dark:bg-peach-500/10"></div>
            <div class="c-dots absolute inset-0 opacity-50 [mask-image:radial-gradient(ellipse_at_top,black,transparent_70%)]"></div>
        </div>

        <div class="relative mx-auto grid max-w-6xl items-center gap-14 px-4 pb-20 pt-10 sm:px-6 lg:grid-cols-[1.05fr_1fr] lg:pb-28 lg:pt-16">
            <div class="animate-enter">
                <span class="inline-flex items-center gap-2 rounded-full border border-line bg-surface/80 px-3 py-1 text-xs font-medium text-ink-soft shadow-xs backdrop-blur">
                    <span class="size-1.5 rounded-full bg-accent"></span>{{ __('Rule-based expert system for early detection support') }}
                </span>
                <h1 class="mt-6 font-display text-[2.6rem] font-semibold leading-[1.05] tracking-tight text-ink sm:text-6xl">
                    {{ __('Understanding every child,') }} <span class="bg-linear-to-r from-teal-700 to-teal-500 bg-clip-text text-transparent dark:from-teal-300 dark:to-lavender-300">{{ __('together.') }}</span>
                </h1>
                <p class="mt-6 max-w-xl text-lg leading-relaxed text-ink-muted">
                    {{ __('A structured platform that brings together screening information and developmental observations from the people who know your child best.') }}
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <flux:button :href="route('register')" variant="primary" icon-trailing="arrow-right" class="!h-11 !px-5">{{ __('Create a free account') }}</flux:button>
                    <flux:button href="#how-it-works" class="!h-11 !px-5">{{ __('Learn how it works') }}</flux:button>
                </div>
                <ul class="mt-8 flex flex-wrap gap-x-6 gap-y-2 text-sm text-ink-muted">
                    @foreach ([['shield-check', __('Parent-controlled access')], ['scale', __('Transparent IF–THEN rules')], ['no-symbol', __('Not a diagnostic tool')]] as [$icon, $label])
                        <li class="flex items-center gap-2"><flux:icon :name="$icon" variant="mini" class="text-accent-content" />{{ $label }}</li>
                    @endforeach
                </ul>
            </div>

            {{-- Interface preview (illustration with example content, not real records) --}}
            <div class="relative animate-enter [animation-delay:80ms]" aria-hidden="true">
                <div class="relative rounded-3xl border border-line bg-surface p-5 shadow-xl sm:p-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <span class="flex size-10 items-center justify-center rounded-full bg-teal-100 font-display font-semibold text-teal-800 dark:bg-teal-400/15 dark:text-teal-200">A</span>
                            <div>
                                <div class="font-display font-semibold text-ink">{{ __('Developmental timeline') }}</div>
                                <div class="text-xs text-ink-muted">{{ __('Three observers · three settings') }}</div>
                            </div>
                        </div>
                        <span class="rounded-full bg-surface-sunken px-2.5 py-1 text-[11px] font-medium text-ink-muted">{{ __('Illustration') }}</span>
                    </div>

                    <ol class="mt-6 space-y-3">
                        @foreach ([
                            ['parent', __('Rarely turns when name is called during play'), __('At home · evening play')],
                            ['educator', __('Stays at the edge of group circle time'), __('At childcare · morning')],
                            ['caregiver', __('Leads an adult by the hand to ask for things'), __('At home · lunch routine')],
                        ] as [$role, $text, $where])
                            <li class="flex gap-3 rounded-2xl border border-line bg-surface-muted p-3.5">
                                <x-source-badge :role="$role" class="self-start" />
                                <div class="min-w-0">
                                    <div class="text-sm font-medium text-ink">{{ $text }}</div>
                                    <div class="mt-0.5 text-xs text-ink-muted">{{ $where }}</div>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>

                <div class="absolute -bottom-20 -start-4 hidden w-60 rounded-2xl border border-line bg-surface p-4 shadow-lg sm:block lg:-start-10">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-semibold text-ink">{{ __('M-CHAT-R screening') }}</span>
                        <span class="text-ink-muted">12 / 20</span>
                    </div>
                    <div class="mt-2.5 h-2 rounded-full bg-surface-sunken"><div class="h-2 w-3/5 rounded-full bg-linear-to-r from-teal-500 to-teal-700"></div></div>
                    <div class="mt-2 text-[11px] text-ink-muted">{{ __('Answers saved automatically') }}</div>
                </div>

                <div class="absolute -end-3 -top-6 hidden rounded-2xl border border-line bg-surface px-4 py-3 shadow-lg sm:block lg:-end-8">
                    <div class="flex items-center gap-2 text-xs font-semibold text-ink"><flux:icon.check-circle variant="micro" class="text-success" />{{ __('Next step suggested') }}</div>
                    <div class="mt-0.5 text-[11px] text-ink-muted">{{ __('Explained by the rule that fired') }}</div>
                </div>
            </div>
        </div>
    </section>

    {{-- ─── How it works ─── --}}
    <section id="how-it-works" class="scroll-mt-20 border-y border-line bg-surface py-20 sm:py-24" x-data="{ tab: 'parent' }">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <div class="max-w-2xl">
                <div class="c-eyebrow text-accent-content">{{ __('How Cognitia works') }}</div>
                <h2 class="mt-3 font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">{{ __('Four calm steps from first concern to a clear next step') }}</h2>
            </div>

            <ol class="mt-12 grid gap-5 md:grid-cols-4">
                @foreach ([
                    ['user-plus', __('Create a profile'), __('The parent creates the child\'s profile and stays in control of it.')],
                    ['envelope', __('Invite observers'), __('Caregivers and educators join through secure, expiring invitations.')],
                    ['clipboard-document-check', __('Screen and observe'), __('Complete the M-CHAT-R at your own pace while observers add notes.')],
                    ['document-arrow-down', __('Review and share'), __('See an explained result, the timeline and a report for professionals.')],
                ] as [$icon, $title, $text])
                    <li class="relative">
                        @unless ($loop->last)
                            <span class="absolute start-14 top-6 hidden h-px w-[calc(100%-2.5rem)] bg-linear-to-r from-line-strong to-transparent md:block" aria-hidden="true"></span>
                        @endunless
                        <div class="relative flex size-12 items-center justify-center rounded-2xl border border-line bg-canvas text-accent-content shadow-xs">
                            <flux:icon :name="$icon" />
                            <span class="absolute -end-2 -top-2 flex size-5 items-center justify-center rounded-full bg-accent text-[11px] font-semibold text-accent-foreground">{{ $loop->iteration }}</span>
                        </div>
                        <h3 class="mt-5 font-display text-lg font-semibold text-ink">{{ $title }}</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-ink-muted">{{ $text }}</p>
                    </li>
                @endforeach
            </ol>

            {{-- Perspectives --}}
            <div class="mt-16 rounded-3xl border border-line bg-canvas p-5 sm:p-8">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <h3 class="font-display text-xl font-semibold text-ink">{{ __('See it from each perspective') }}</h3>
                    <div class="inline-flex flex-wrap gap-1 rounded-xl border border-line bg-surface p-1" role="tablist" aria-label="{{ __('Perspectives') }}">
                        @foreach (['parent' => __('Parent'), 'observer' => __('Caregiver & educator'), 'system' => __('Expert system')] as $key => $label)
                            <button type="button" role="tab" id="tab-{{ $key }}" aria-controls="panel-{{ $key }}" @click="tab = '{{ $key }}'" :aria-selected="tab === '{{ $key }}'"
                                :class="tab === '{{ $key }}' ? 'bg-accent text-accent-foreground shadow-sm' : 'text-ink-muted hover:text-ink'"
                                class="rounded-lg px-4 py-2 text-sm font-medium transition">{{ $label }}</button>
                        @endforeach
                    </div>
                </div>

                @php
                    $flows = [
                        'parent' => [
                            ['user-plus', __('Create your child\'s profile'), __('You are the primary owner. Only you can see and edit the full profile.')],
                            ['envelope', __('Invite observers'), __('Send secure, expiring invitations to a caregiver or educator. Revoke access at any time.')],
                            ['clipboard-document-check', __('Complete the M-CHAT-R'), __('Answer 20 questions one at a time. Your answers save automatically so you can resume later.')],
                            ['light-bulb', __('Get an explained result'), __('See your child\'s score, the rules that fired and the recommended next step.')],
                        ],
                        'observer' => [
                            ['envelope-open', __('Accept the invitation'), __('Register or log in with the invited email and agree to the privacy terms.')],
                            ['eye', __('See only what you need'), __('You see the child\'s name and age, never the parent\'s notes or screening results.')],
                            ['pencil-square', __('Record observations'), __('Describe what you saw in structured areas such as communication, play and social interaction.')],
                            ['clock', __('Build a history'), __('Each observation is kept separately and can never be overwritten by anyone else.')],
                        ],
                        'system' => [
                            ['calculator', __('Official item scoring'), __('Each answer indicating risk scores one point, exactly as the instrument specifies.')],
                            ['cpu-chip', __('Rule-based inference'), __('IF–THEN rules from the published algorithm classify the score. No machine learning is used.')],
                            ['document-magnifying-glass', __('Explanation'), __('Every result lists the facts and the rules that fired, with their source.')],
                            ['archive-box', __('Reproducible history'), __('Results store the exact instrument and rule versions used, so they never change later.')],
                        ],
                    ];
                @endphp

                @foreach ($flows as $key => $steps)
                    <ol id="panel-{{ $key }}" role="tabpanel" aria-labelledby="tab-{{ $key }}" x-show="tab === '{{ $key }}'" @if (! $loop->first) x-cloak @endif
                        x-transition:enter="transition duration-200 ease-out" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0"
                        class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ($steps as [$icon, $title, $text])
                            <li class="c-card p-5">
                                <x-notice-icon tone="teal" :icon="$icon" />
                                <h4 class="mt-4 font-semibold text-ink">{{ $title }}</h4>
                                <p class="mt-1.5 text-sm leading-relaxed text-ink-muted">{{ $text }}</p>
                            </li>
                        @endforeach
                    </ol>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ─── Screening process ─── --}}
    <section id="screening" class="scroll-mt-20 py-20 sm:py-24">
        <div class="mx-auto grid max-w-6xl gap-12 px-4 sm:px-6 lg:grid-cols-[0.9fr_1.1fr] lg:items-start">
            <div class="lg:sticky lg:top-28">
                <div class="c-eyebrow text-accent-content">{{ __('The screening process') }}</div>
                <h2 class="mt-3 font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">{{ __('A preliminary result is a starting point, not a diagnosis') }}</h2>
                <p class="mt-4 leading-relaxed text-ink-muted">{{ __('Cognitia uses the M-CHAT-R/F, a published parent-report screening instrument for toddlers aged 16 to 30 months. Screening tools are designed to find as many children as possible who might need support, so many children who screen positive do not have ASD. Only a qualified professional can diagnose ASD.') }}</p>
                <flux:button :href="route('about-screening')" class="mt-6" icon-trailing="arrow-right">{{ __('Learn about the screening') }}</flux:button>
            </div>

            <ol class="space-y-4">
                @foreach ([
                    ['1', __('Parent questionnaire'), __('20 yes-or-no questions about the child\'s usual behaviour, answered one at a time. Each answer is saved, so you can stop and continue later.'), null],
                    ['2', __('Official scoring'), __('Each answer that indicates risk scores one point. The total (0–20) is interpreted using the published algorithm.'), 'bands'],
                    ['3', __('Follow-Up interview'), __('For a medium-risk score, the M-CHAT-R/F Follow-Up is carried out by a professional. You can record the results in Cognitia.'), null],
                    ['4', __('Next steps and referral'), __('Cognitia explains the recommended next step, where to go in Malaysia, and prepares a report you can bring along.'), null],
                ] as [$number, $title, $text, $extra])
                    <li class="c-card p-6">
                        <div class="flex gap-4">
                            <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-accent-soft font-display font-semibold text-accent-content">{{ $number }}</span>
                            <div class="min-w-0">
                                <h3 class="font-display text-lg font-semibold text-ink">{{ $title }}</h3>
                                <p class="mt-1 text-sm leading-relaxed text-ink-muted">{{ $text }}</p>
                                @if ($extra === 'bands')
                                    <div class="mt-4 grid gap-2 sm:grid-cols-3">
                                        @foreach ([
                                            ['green', 'check-circle', __('Low risk'), '0–2', __('Routine monitoring')],
                                            ['amber', 'exclamation-circle', __('Medium risk'), '3–7', __('Follow-Up interview')],
                                            ['red', 'exclamation-triangle', __('High risk'), '8–20', __('Refer for evaluation')],
                                        ] as [$color, $icon, $label, $range, $action])
                                            <div class="rounded-xl border border-line bg-surface-muted p-3">
                                                <flux:badge size="sm" :color="$color" :icon="$icon">{{ $label }}</flux:badge>
                                                <div class="mt-2 font-display text-lg font-semibold text-ink">{{ $range }}</div>
                                                <div class="text-xs text-ink-muted">{{ $action }}</div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- ─── Collaboration ─── --}}
    <section class="border-y border-line bg-surface py-20 sm:py-24">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <div class="mx-auto max-w-2xl text-center">
                <div class="c-eyebrow text-accent-content">{{ __('Parent and observer collaboration') }}</div>
                <h2 class="mt-3 font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">{{ __('Different people see different moments') }}</h2>
                <p class="mt-4 leading-relaxed text-ink-muted">{{ __('Early signs are often noticed by different people in different places. Cognitia gives everyone around the child one structured way to record what they see, while the parent stays in control.') }}</p>
            </div>

            <div class="mt-14 grid gap-5 md:grid-cols-3">
                @foreach ([
                    ['parent', __('At home'), __('Parents see everyday routines, play and communication, and complete the M-CHAT-R.'), 'from-teal-50 dark:from-teal-400/10'],
                    ['educator', __('At childcare'), __('Educators see how the child joins in with other children and group activities.'), 'from-lavender-50 dark:from-lavender-400/10'],
                    ['caregiver', __('In daily care'), __('Caregivers and family members see the child across many moments of the day.'), 'from-peach-50 dark:from-peach-400/10'],
                ] as [$role, $title, $text, $gradient])
                    <div class="rounded-2xl border border-line bg-linear-to-b {{ $gradient }} to-surface p-6">
                        <x-source-badge :role="$role" />
                        <h3 class="mt-5 font-display text-xl font-semibold text-ink">{{ $title }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-ink-muted">{{ $text }}</p>
                    </div>
                @endforeach
            </div>

            <div class="mx-auto mt-8 flex max-w-3xl flex-col items-center gap-3 rounded-2xl border border-dashed border-line-strong bg-canvas p-5 text-center sm:flex-row sm:text-start">
                <x-notice-icon tone="teal" icon="arrows-right-left" />
                <p class="text-sm leading-relaxed text-ink-soft">{{ __('Every observation stays independent and labelled with who wrote it. The parent can compare settings side by side, but observations are never combined into a score or used to diagnose.') }}</p>
            </div>
        </div>
    </section>

    {{-- ─── Features ─── --}}
    <section id="features" class="scroll-mt-20 py-20 sm:py-24">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <div class="max-w-2xl">
                <div class="c-eyebrow text-accent-content">{{ __('Key features') }}</div>
                <h2 class="mt-3 font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">{{ __('Everything in one calm, organised place') }}</h2>
            </div>
            <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ([
                    ['clipboard-document-check', 'teal', __('Guided screening'), __('One question at a time, with a progress bar, save and resume, and a review before you submit.')],
                    ['scale', 'lavender', __('Explained results'), __('See the score, the rule that fired, its source and a clear, non-alarming next step.')],
                    ['clock', 'peach', __('Developmental timeline'), __('Screenings, observations and appointments in one chronological history.')],
                    ['arrows-right-left', 'sage', __('Compare settings'), __('Review observations from home and childcare side by side, clearly labelled by source.')],
                    ['calendar-days', 'teal', __('Follow-up tracking'), __('Record Follow-Up interviews and appointments, with reminders and preparation tips.')],
                    ['document-arrow-down', 'lavender', __('Professional report'), __('Download a formal PDF summary to bring to your clinic or specialist.')],
                ] as [$icon, $tone, $title, $text])
                    <div class="c-card group p-6 transition hover:-translate-y-0.5 hover:shadow-md">
                        <x-notice-icon :tone="$tone" :icon="$icon" size="lg" />
                        <h3 class="mt-5 font-display text-lg font-semibold text-ink">{{ $title }}</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-ink-muted">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ─── Privacy and security ─── --}}
    <section id="privacy" class="scroll-mt-20 px-4 sm:px-6">
        <div class="relative mx-auto max-w-6xl overflow-hidden rounded-3xl bg-teal-900 px-6 py-14 text-teal-50 sm:px-12 dark:bg-teal-950 dark:ring-1 dark:ring-white/10">
            <div aria-hidden="true" class="pointer-events-none absolute -end-24 -top-24 size-96 rounded-full bg-lavender-400/20 blur-3xl"></div>
            <div class="relative grid gap-10 lg:grid-cols-[0.9fr_1.1fr]">
                <div>
                    <div class="c-eyebrow !text-teal-200">{{ __('Privacy and security') }}</div>
                    <h2 class="mt-3 font-display text-3xl font-semibold tracking-tight text-white sm:text-4xl">{{ __('The parent decides who sees what') }}</h2>
                    <p class="mt-4 leading-relaxed text-teal-100/85">{{ __('Child information is sensitive. Cognitia is designed so that access is always deliberate, limited and visible.') }}</p>
                </div>
                <ul class="grid gap-4 sm:grid-cols-2">
                    @foreach ([
                        ['key', __('Parent-controlled access'), __('Only the parent invites observers, and can revoke access at any time.')],
                        ['envelope-open', __('Secure invitations'), __('Single-use links that expire after 7 days and only work for the invited email.')],
                        ['eye-slash', __('Need-to-know views'), __('Observers see the child\'s name, age and their own notes only.')],
                        ['chart-bar-square', __('Anonymous administration'), __('Administrators see aggregate statistics, never child names.')],
                        ['finger-print', __('Audit trail'), __('Important actions are logged without screening or observation content.')],
                        ['cpu-chip', __('No AI classification'), __('Results come from published rules, never from machine learning.')],
                    ] as [$icon, $title, $text])
                        <li class="rounded-2xl border border-white/10 bg-white/[0.06] p-4">
                            <flux:icon :name="$icon" class="text-teal-200" />
                            <div class="mt-3 font-semibold text-white">{{ $title }}</div>
                            <p class="mt-1 text-sm leading-relaxed text-teal-100/80">{{ $text }}</p>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- ─── FAQ ─── --}}
    <section id="faq" class="scroll-mt-20 py-20 sm:py-24">
        <div class="mx-auto max-w-3xl px-4 sm:px-6">
            <div class="text-center">
                <div class="c-eyebrow text-accent-content">{{ __('FAQ') }}</div>
                <h2 class="mt-3 font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">{{ __('Common questions') }}</h2>
            </div>
            <div class="mt-10 space-y-3">
                @foreach ([
                    [__('Does Cognitia diagnose autism?'), __('No. Cognitia provides preliminary screening support only. A screening result can suggest that a professional evaluation would help, but only a qualified healthcare professional can diagnose ASD.')],
                    [__('Who is the M-CHAT-R for?'), __('Toddlers aged 16 to 30 months. Outside this range the instrument is not appropriate, and Cognitia will not produce an M-CHAT-R result. Observations can still be recorded.')],
                    [__('Can caregivers or educators complete the screening?'), __('No. The M-CHAT-R is a parent-report instrument, so only the parent completes it. Caregivers and educators contribute separate observations, which are never added to the score.')],
                    [__('Who can see my child\'s information?'), __('Only you, the parent, see the full profile, all observations and every screening result. Observers see the child\'s name and age and their own observations. Administrators see anonymous statistics only.')],
                    [__('Does Cognitia use artificial intelligence?'), __('No. Cognitia is a rule-based expert system. Results come from published IF–THEN rules, and every result shows exactly which rules were applied.')],
                    [__('What if I have more than one child to screen?'), __('Each account is linked to one child, so use a separate account for each child.')],
                ] as [$question, $answer])
                    <div x-data="{ open: {{ $loop->first ? 'true' : 'false' }} }" class="c-card overflow-hidden">
                        <h3>
                            <button type="button" @click="open = ! open" :aria-expanded="open" aria-controls="faq-{{ $loop->index }}"
                                class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left font-medium text-ink transition hover:bg-surface-muted">
                                {{ $question }}
                                <span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-surface-sunken text-ink-muted transition" :class="open && 'rotate-45 bg-accent-soft text-accent-content'">
                                    <flux:icon.plus variant="micro" />
                                </span>
                            </button>
                        </h3>
                        <div id="faq-{{ $loop->index }}" x-show="open" @if (! $loop->first) x-cloak @endif x-collapse class="px-5 pb-5 text-sm leading-relaxed text-ink-muted">{{ $answer }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ─── Call to action ─── --}}
    <section class="px-4 pb-20 sm:px-6 sm:pb-24">
        <div class="c-hero-gradient relative mx-auto max-w-6xl overflow-hidden rounded-3xl border border-line px-6 py-14 text-center sm:px-12">
            <div class="c-dots pointer-events-none absolute inset-0 opacity-40 [mask-image:radial-gradient(ellipse_at_center,black,transparent_70%)]" aria-hidden="true"></div>
            <div class="relative mx-auto max-w-2xl">
                <h2 class="font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">{{ __('Ready to begin?') }}</h2>
                <p class="mt-4 text-lg leading-relaxed text-ink-muted">{{ __('Create your account, add your child\'s profile, and complete the screening at your own pace.') }}</p>
                <div class="mt-8 flex flex-wrap justify-center gap-3">
                    <flux:button :href="route('register')" variant="primary" icon-trailing="arrow-right" class="!h-11 !px-5">{{ __('Create an account') }}</flux:button>
                    <flux:button :href="route('about-screening')" class="!h-11 !px-5">{{ __('Learn about the screening') }}</flux:button>
                </div>
            </div>
        </div>
    </section>
</x-layouts::public>
