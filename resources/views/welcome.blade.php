<x-layouts::public :title="__('Understanding every child, together')">
    {{-- Hero --}}
    <section class="relative overflow-hidden">
        <div class="pointer-events-none absolute inset-0 hidden md:block" aria-hidden="true">
            <div class="c-parallax absolute top-[12%] left-[46%]"><x-illustration name="sparkles" class="c-bob size-10" /></div>
            <div class="c-parallax-slow absolute bottom-[14%] left-[4%]"><x-illustration name="balloon" class="c-bob size-16 [animation-delay:-2s]" /></div>
            <div class="c-parallax absolute bottom-[6%] left-[40%]"><x-illustration name="heart" class="c-bob size-12 [animation-delay:-4s]" /></div>
        </div>
        <div class="relative mx-auto grid max-w-6xl items-center gap-12 px-4 pt-10 pb-20 sm:px-6 lg:grid-cols-[1fr_1.05fr] lg:pt-16 lg:pb-28">
            <div>
                <h1 class="text-[2.75rem] leading-[1.05] text-ink sm:text-6xl">{{ __('Understanding every child, together.') }}</h1>
                <p class="mt-6 max-w-xl text-lg leading-relaxed text-ink-soft">
                    {{ __('A structured platform that brings together screening information and developmental observations from the people who know your child best.') }}
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <flux:button :href="route('register')" variant="primary" icon-trailing="arrow-right">{{ __('Create a free account') }}</flux:button>
                    <flux:button :href="route('learn.index')" icon="book-open">{{ __('Explore the Learning Hub') }}</flux:button>
                </div>
                <ul class="mt-8 flex flex-wrap gap-x-6 gap-y-3 text-[0.9375rem] text-ink-soft">
                    @foreach ([['shield-check', __('Parent-controlled access')], ['scale', __('Transparent IF–THEN rules')], ['no-symbol', __('Not a diagnostic tool')]] as [$icon, $label])
                        <li class="flex items-center gap-2"><flux:icon :name="$icon" variant="mini" class="size-5 text-home-ink" aria-hidden="true" />{{ $label }}</li>
                    @endforeach
                </ul>
            </div>

            <div class="c-tilt relative" x-data="tilt(8)">
                <div class="absolute -inset-4 -z-10 rotate-3 rounded-[2.5rem] bg-child-soft" aria-hidden="true"></div>
                <img src="{{ asset('images/landing/mother-baby.jpg') }}" width="900" height="600" fetchpriority="high"
                    alt="{{ __('A mother holding her baby close outdoors, among yellow autumn trees') }}"
                    class="aspect-[4/3] w-full rounded-[2rem] object-cover shadow-xl">

                {{-- Small example cards about the product (illustrative, not real records) --}}
                <div data-depth style="--c-depth: 70" class="absolute -bottom-8 -start-3 hidden w-64 rounded-2xl border border-line bg-surface p-4 shadow-lg sm:block lg:-start-10" aria-hidden="true">
                    <div class="flex items-center justify-between text-sm">
                        <span class="font-medium text-ink">{{ __('M-CHAT-R screening') }}</span>
                        <span class="text-ink-muted tabular-nums">12 / 20</span>
                    </div>
                    <div class="mt-2.5 h-2 rounded-full bg-surface-sunken"><div class="h-2 w-3/5 rounded-full bg-screen"></div></div>
                    <div class="mt-2 text-xs text-ink-muted">{{ __('Answers saved automatically') }}</div>
                </div>
                <div data-depth style="--c-depth: 50" class="absolute -end-3 -top-5 hidden items-center gap-3 rounded-2xl border border-line bg-surface px-4 py-3 shadow-lg sm:flex lg:-end-6" aria-hidden="true">
                    <x-illustration name="users" class="size-9" />
                    <div>
                        <div class="text-sm font-medium text-ink">{{ __('Three observers') }}</div>
                        <div class="text-xs text-ink-muted">{{ __('Home, childcare and daily care') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- How it works: a real sequence --}}
    <section id="how-it-works" x-data="reveal" class="c-reveal scroll-mt-20 bg-surface py-20 sm:py-24">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <h2 class="max-w-2xl text-3xl text-ink sm:text-4xl">{{ __('Four calm steps from first concern to a clear next step') }}</h2>

            <ol class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    ['baby', 'bg-child-soft', __('Create a profile'), __('The parent creates the child\'s profile and stays in control of it.')],
                    ['user-plus', 'bg-home-soft', __('Invite observers'), __('Caregivers and educators join through secure, expiring invitations.')],
                    ['clipboard-check', 'bg-screen-soft', __('Screen and observe'), __('Complete the M-CHAT-R at your own pace while observers add notes.')],
                    ['file-text', 'bg-obs-soft', __('Review and share'), __('See an explained result, the timeline and a report for professionals.')],
                ] as [$art, $tint, $title, $text])
                    <li class="rounded-[1.75rem] bg-paper p-6 transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                        <span class="c-parallax-slow relative flex size-16 items-center justify-center rounded-2xl {{ $tint }}">
                            <x-illustration :name="$art" class="size-10" />
                            <span class="absolute -end-2 -top-2 flex size-7 items-center justify-center rounded-full bg-primary font-display text-sm text-on-primary">{{ $loop->iteration }}</span>
                        </span>
                        <h3 class="mt-5 text-xl text-ink">{{ $title }}</h3>
                        <p class="mt-2 leading-relaxed text-ink-soft">{{ $text }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- Different people see different moments --}}
    <section x-data="reveal" class="c-reveal py-20 sm:py-24">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <div class="max-w-2xl">
                <h2 class="text-3xl text-ink sm:text-4xl">{{ __('Different people see different moments') }}</h2>
                <p class="mt-4 text-lg leading-relaxed text-ink-soft">{{ __('Early signs are often noticed by different people in different places. Cognitia gives everyone around the child one structured way to record what they see, while the parent stays in control.') }}</p>
            </div>

            <div class="mt-12 grid gap-6 md:grid-cols-3">
                @foreach ([
                    ['parent', 'father-daughter.jpg', 900, 1350, __('A father carrying his young daughter on his shoulders'), __('At home'), __('Parents see everyday routines, play and communication, and complete the M-CHAT-R.'), 'bg-child-soft'],
                    ['educator', 'blocks.jpg', 900, 600, __('A teacher showing colourful blocks to young children'), __('At childcare'), __('Educators see how the child joins in with other children and group activities.'), 'bg-screen-soft'],
                    ['caregiver', 'grandma-cat.jpg', 900, 572, __('A grandmother and a child gently petting a white cat'), __('In daily care'), __('Caregivers and family members see the child across many moments of the day.'), 'bg-obs-soft'],
                ] as [$role, $photo, $w, $h, $alt, $title, $text, $tint])
                    <figure class="group overflow-hidden rounded-[1.75rem] transition duration-300 hover:-translate-y-1 hover:shadow-lg {{ $tint }}">
                        <img src="{{ asset('images/landing/'.$photo) }}" width="{{ $w }}" height="{{ $h }}" loading="lazy" alt="{{ $alt }}" class="aspect-[4/3] w-full object-cover transition duration-500 group-hover:scale-105">
                        <figcaption class="p-6">
                            <x-source-badge :role="$role" />
                            <h3 class="mt-3 text-xl text-ink">{{ $title }}</h3>
                            <p class="mt-2 leading-relaxed text-ink-soft">{{ $text }}</p>
                        </figcaption>
                    </figure>
                @endforeach
            </div>

            <p class="mx-auto mt-8 flex max-w-3xl gap-3 rounded-2xl bg-surface-muted p-5 leading-relaxed text-ink-soft">
                <flux:icon.arrows-right-left variant="mini" class="mt-0.5 size-5 shrink-0 text-ink-muted" aria-hidden="true" />
                {{ __('Every observation stays independent and labelled with who wrote it. The parent can compare settings side by side, but observations are never combined into a score or used to diagnose.') }}
            </p>
        </div>
    </section>

    {{-- The screening process --}}
    <section id="screening" x-data="reveal" class="c-reveal scroll-mt-20 bg-screen-soft py-20 sm:py-24">
        <div class="mx-auto grid max-w-6xl gap-12 px-4 sm:px-6 lg:grid-cols-[0.9fr_1.1fr] lg:items-start">
            <div class="lg:sticky lg:top-28">
                <h2 class="text-3xl text-ink sm:text-4xl">{{ __('A preliminary result is a starting point, not a diagnosis') }}</h2>
                <p class="mt-4 text-lg leading-relaxed text-ink-soft">{{ __('Cognitia uses the M-CHAT-R/F, a published parent-report screening instrument for toddlers aged 16 to 30 months. Screening tools are designed to find as many children as possible who might need support, so many children who screen positive do not have ASD. Only a qualified professional can diagnose ASD.') }}</p>
                <flux:button :href="route('learn.show', 'understanding-screening')" class="mt-6" icon-trailing="arrow-right">{{ __('Learn about the screening') }}</flux:button>
            </div>

            <ol class="space-y-4">
                @foreach ([
                    [__('Parent questionnaire'), __('20 yes-or-no questions about the child\'s usual behaviour, answered one at a time. Each answer is saved, so you can stop and continue later.'), false],
                    [__('Official scoring'), __('Each answer that indicates risk scores one point. The total (0–20) is interpreted using the published algorithm.'), true],
                    [__('Follow-Up interview'), __('For a medium-risk score, the M-CHAT-R/F Follow-Up is carried out by a professional. You can record the results in Cognitia.'), false],
                    [__('Next steps and referral'), __('Cognitia explains the recommended next step, where to go in Malaysia, and prepares a report you can bring along.'), false],
                ] as [$title, $text, $showBands])
                    <li class="rounded-[1.5rem] bg-surface p-6">
                        <div class="flex gap-4">
                            <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-primary font-display text-on-primary">{{ $loop->iteration }}</span>
                            <div class="min-w-0">
                                <h3 class="text-xl text-ink">{{ $title }}</h3>
                                <p class="mt-1 leading-relaxed text-ink-soft">{{ $text }}</p>
                                @if ($showBands)
                                    <ul class="mt-4 grid gap-2 sm:grid-cols-3">
                                        @foreach ([['low', __('Low risk'), '0–2', __('Routine monitoring')], ['med', __('Medium risk'), '3–7', __('Follow-Up interview')], ['high', __('High risk'), '8–20', __('Refer for evaluation')]] as [$tone, $label, $range, $action])
                                            <li class="rounded-xl bg-surface-muted p-3">
                                                <x-status :tone="$tone" :label="$label" class="text-sm" />
                                                <div class="mt-1 font-display text-xl text-ink">{{ $range }}</div>
                                                <div class="text-sm text-ink-muted">{{ $action }}</div>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- Features --}}
    <section id="features" x-data="reveal" class="c-reveal scroll-mt-20 py-20 sm:py-24">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <h2 class="max-w-2xl text-3xl text-ink sm:text-4xl">{{ __('Everything in one calm, organised place') }}</h2>
            <ul class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ([
                    ['clipboard-check', 'bg-screen-soft', __('Guided screening'), __('One question at a time, with a progress bar, save and resume, and a review before you submit.')],
                    ['lightbulb', 'bg-child-soft', __('Explained results'), __('See the score, the rule that fired, its source and a clear, non-alarming next step.')],
                    ['map-pin', 'bg-child-soft', __('Developmental timeline'), __('Screenings, observations and appointments in one chronological history.')],
                    ['users', 'bg-obs-soft', __('Compare settings'), __('Review observations from home and childcare side by side, clearly labelled by source.')],
                    ['calendar-clock', 'bg-home-soft', __('Follow-up tracking'), __('Record Follow-Up interviews and appointments, with reminders and preparation tips.')],
                    ['file-text', 'bg-signal-soft', __('Professional report'), __('Download a formal PDF summary to bring to your clinic or specialist.')],
                ] as [$art, $tint, $title, $text])
                    <li class="flex gap-4 rounded-[1.5rem] border border-line bg-surface p-6 transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                        <span class="c-hop flex size-14 shrink-0 items-center justify-center rounded-2xl {{ $tint }}"><x-illustration :name="$art" class="size-9" /></span>
                        <div>
                            <h3 class="text-xl text-ink">{{ $title }}</h3>
                            <p class="mt-1.5 leading-relaxed text-ink-soft">{{ $text }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- Privacy and security --}}
    <section id="privacy" x-data="reveal" class="c-reveal scroll-mt-20 px-4 sm:px-6">
        <div class="mx-auto max-w-6xl overflow-hidden rounded-[2.5rem] bg-primary px-6 py-14 text-on-primary sm:px-12">
            <div class="grid gap-10 lg:grid-cols-[0.9fr_1.1fr]">
                <div>
                    <div class="c-parallax-slow w-fit"><x-illustration name="shield-check" class="c-bob size-16" /></div>
                    <h2 class="mt-4 text-3xl text-on-primary sm:text-4xl">{{ __('The parent decides who sees what') }}</h2>
                    <p class="mt-4 text-lg leading-relaxed text-on-primary/85">{{ __('Child information is sensitive. Cognitia is designed so that access is always deliberate, limited and visible.') }}</p>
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
                        <li class="rounded-2xl bg-on-primary/10 p-4">
                            <flux:icon :name="$icon" class="size-6 text-child" aria-hidden="true" />
                            <div class="mt-3 font-medium text-on-primary">{{ $title }}</div>
                            <p class="mt-1 text-[0.9375rem] leading-relaxed text-on-primary/80">{{ $text }}</p>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- The public Learning Hub --}}
    <section id="learn" x-data="reveal" class="c-reveal scroll-mt-20 bg-signal-soft py-20 sm:py-24">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <div class="grid gap-6 lg:grid-cols-[1fr_auto] lg:items-end">
                <div class="max-w-2xl">
                    <h2 class="text-3xl text-ink sm:text-4xl">{{ __('Learn first, no account needed') }}</h2>
                    <p class="mt-4 text-lg leading-relaxed text-ink-soft">{{ __('The Learning Hub explains autism, child development, screening and what happens next in plain words, from trusted health sources.') }}</p>
                </div>
                <flux:button :href="route('learn.index')" variant="primary" icon-trailing="arrow-right">{{ __('Open the Learning Hub') }}</flux:button>
            </div>
            <ul class="mt-10 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                @foreach (\App\Support\LearningHub::sections() as $learnSection)
                    <li>
                        <a href="{{ route('learn.show', $learnSection['slug']) }}" class="c-card-link group flex h-full items-center gap-4 p-4">
                            <span class="flex size-14 shrink-0 items-center justify-center rounded-2xl {{ $learnSection['tint'] }}"><x-illustration :name="$learnSection['art']" class="size-9 transition group-hover:scale-110" /></span>
                            <span class="min-w-0">
                                <span class="block font-display text-lg leading-tight text-ink">{{ $learnSection['title'] }}</span>
                                <span class="mt-0.5 block text-sm text-ink-soft">{{ $learnSection['summary'] }}</span>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- FAQ --}}
    <section id="faq" x-data="reveal" class="c-reveal scroll-mt-20 py-20 sm:py-24">
        <div class="mx-auto max-w-3xl px-4 sm:px-6">
            <h2 class="text-center text-3xl text-ink sm:text-4xl">{{ __('Common questions') }}</h2>
            <div class="mt-10 space-y-3">
                @foreach ([
                    [__('Does Cognitia diagnose autism?'), __('No. Cognitia provides preliminary screening support only. A screening result can suggest that a professional evaluation would help, but only a qualified healthcare professional can diagnose ASD.')],
                    [__('Who is the M-CHAT-R for?'), __('Toddlers aged 16 to 30 months. Outside this range the instrument is not appropriate, and Cognitia will not produce an M-CHAT-R result. Observations can still be recorded.')],
                    [__('Can caregivers or educators complete the screening?'), __('No. The M-CHAT-R is a parent-report instrument, so only the parent completes it. Caregivers and educators contribute separate observations, which are never added to the score.')],
                    [__('Who can see my child\'s information?'), __('Only you, the parent, see the full profile, all observations and every screening result. Observers see the child\'s name and age and their own observations. Administrators see anonymous statistics only.')],
                    [__('Does Cognitia use artificial intelligence?'), __('No. Cognitia is a rule-based expert system. Results come from published IF–THEN rules, and every result shows exactly which rules were applied.')],
                    [__('What if I have more than one child to screen?'), __('Each account is linked to one child, so use a separate account for each child.')],
                ] as [$question, $answer])
                    <details class="c-help rounded-2xl border border-line bg-surface" @if ($loop->first) open @endif>
                        <summary class="flex min-h-14 cursor-pointer items-center gap-4 rounded-2xl px-5 py-3 font-medium text-ink hover:bg-surface-muted">
                            <span class="flex-1">{{ $question }}</span>
                            <flux:icon.chevron-down variant="mini" class="c-help-chevron size-5 text-ink-muted" aria-hidden="true" />
                        </summary>
                        <p class="px-5 pb-5 leading-relaxed text-ink-soft">{{ $answer }}</p>
                    </details>
                @endforeach
            </div>
            <p class="mt-6 text-center"><a href="{{ route('help') }}" class="font-medium text-ink underline underline-offset-4 hover:decoration-transparent">{{ __('More answers in the Help centre') }}</a></p>
        </div>
    </section>

    {{-- Call to action --}}
    <section x-data="reveal" class="c-reveal px-4 pb-16 sm:px-6">
        <div class="mx-auto grid max-w-6xl items-center overflow-hidden rounded-[2.5rem] bg-child-soft md:grid-cols-[1.1fr_0.9fr]">
            <div class="px-6 py-12 sm:px-12">
                <h2 class="text-3xl text-ink sm:text-4xl">{{ __('Ready to begin?') }}</h2>
                <p class="mt-4 text-lg leading-relaxed text-ink-soft">{{ __('Create your account, add your child\'s profile, and complete the screening at your own pace.') }}</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <flux:button :href="route('register')" variant="primary" icon-trailing="arrow-right">{{ __('Create an account') }}</flux:button>
                    <flux:button :href="route('learn.index')">{{ __('Explore the Learning Hub') }}</flux:button>
                </div>
            </div>
            <img data-parallax-photo src="{{ asset('images/landing/bike.jpg') }}" width="900" height="1349" loading="lazy"
                alt="{{ __('A mother gently pushing her toddler along on a small bike') }}"
                class="h-72 w-full object-cover md:h-full md:max-h-[28rem]">
        </div>
        <p class="mx-auto mt-6 max-w-6xl text-xs text-ink-muted">
            {{ __('Photos from Unsplash, used under the Unsplash License: Dragon Pan, kabita Darlami, AMONWAT DUMKRUT, Nguyen Mazic and Jerry Wang.') }}
        </p>
    </section>
</x-layouts::public>
