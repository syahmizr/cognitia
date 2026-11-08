<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head', ['title' => __('Early autism screening support')])
    </head>
    <body class="min-h-screen bg-white text-zinc-800 antialiased dark:bg-zinc-950 dark:text-zinc-100">
        <header class="sticky top-0 z-30 border-b border-zinc-200/70 bg-white/85 backdrop-blur dark:border-zinc-800 dark:bg-zinc-950/85">
            <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4">
                <x-app-logo href="{{ route('home') }}" />

                <nav class="flex items-center gap-1 sm:gap-2">
                    <a href="#how-it-works" class="hidden rounded-md px-3 py-2 text-sm text-zinc-600 hover:text-zinc-900 md:block dark:text-zinc-300 dark:hover:text-white">{{ __('How it works') }}</a>
                    <a href="{{ route('about-screening') }}" class="hidden rounded-md px-3 py-2 text-sm text-zinc-600 hover:text-zinc-900 md:block dark:text-zinc-300 dark:hover:text-white">{{ __('About the screening') }}</a>
                    @auth
                        <flux:button :href="auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard')" variant="primary" size="sm">{{ __('Open dashboard') }}</flux:button>
                    @else
                        <flux:button :href="route('login')" variant="ghost" size="sm">{{ __('Log in') }}</flux:button>
                        <flux:button :href="route('register')" variant="primary" size="sm">{{ __('Get started') }}</flux:button>
                    @endauth
                </nav>
            </div>
        </header>

        <main>
            {{-- Hero --}}
            <section class="relative overflow-hidden">
                <div aria-hidden="true" class="pointer-events-none absolute -right-40 -top-40 size-[34rem] rounded-full bg-teal-50 dark:bg-teal-950/40"></div>
                <div class="relative mx-auto grid max-w-6xl items-center gap-12 px-6 py-16 lg:grid-cols-2 lg:py-24">
                    <div class="animate-enter">
                        <span class="inline-flex items-center gap-2 rounded-full border border-teal-200 bg-white px-3 py-1 text-xs font-medium text-teal-800 dark:border-teal-800 dark:bg-zinc-900 dark:text-teal-200">
                            <span class="size-1.5 rounded-full bg-teal-600"></span>{{ __('Web-based expert system for early detection') }}
                        </span>
                        <h1 class="mt-6 text-4xl font-semibold leading-tight tracking-tight text-zinc-900 sm:text-5xl dark:text-white">
                            {{ __('Notice early signs sooner, together.') }}
                        </h1>
                        <p class="mt-5 max-w-xl text-lg leading-relaxed text-zinc-600 dark:text-zinc-300">
                            {{ __('Cognitia guides parents through the M-CHAT-R toddler screening, explains every result with transparent rules, and brings observations from caregivers and educators into one secure, parent-controlled place.') }}
                        </p>
                        <div class="mt-8 flex flex-wrap gap-3">
                            <flux:button :href="route('register')" variant="primary" icon-trailing="arrow-right">{{ __('Create a free account') }}</flux:button>
                            <flux:button href="#how-it-works" variant="ghost">{{ __('See how it works') }}</flux:button>
                        </div>
                        <p class="mt-6 flex items-center gap-2 text-sm text-zinc-500">
                            <flux:icon.shield-check variant="mini" class="text-teal-600" />{{ __('Preliminary screening support only. Cognitia does not diagnose.') }}
                        </p>
                    </div>

                    {{-- Illustrative result card --}}
                    <div class="animate-enter rounded-2xl border border-zinc-200 bg-white p-6 shadow-xl shadow-zinc-200/60 dark:border-zinc-700 dark:bg-zinc-900 dark:shadow-none" aria-hidden="true">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-zinc-500">{{ __('Example: how a result is explained') }}</span>
                            <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-medium text-amber-800 dark:bg-amber-950 dark:text-amber-200">{{ __('Medium risk') }}</span>
                        </div>
                        <div class="mt-5 flex items-end gap-2">
                            <span class="text-5xl font-bold text-zinc-900 dark:text-white">4</span><span class="pb-1.5 text-zinc-500">/20</span>
                        </div>
                        <div class="mt-5 space-y-2 rounded-lg bg-zinc-50 p-4 font-mono text-xs leading-relaxed dark:bg-zinc-800">
                            <div><span class="font-semibold text-teal-700 dark:text-teal-300">IF</span> {{ __('total score is 3–7') }}</div>
                            <div><span class="font-semibold text-teal-700 dark:text-teal-300">THEN</span> {{ __('medium risk → Follow-Up interview') }}</div>
                        </div>
                        <div class="mt-4 text-sm text-zinc-600 dark:text-zinc-300">{{ __('Next step: arrange the Follow-Up interview with a qualified professional.') }}</div>
                    </div>
                </div>
            </section>

            {{-- Why --}}
            <section class="border-y border-zinc-200 bg-zinc-50 py-16 dark:border-zinc-800 dark:bg-zinc-900">
                <div class="mx-auto max-w-6xl px-6">
                    <h2 class="max-w-2xl text-2xl font-semibold text-zinc-900 sm:text-3xl dark:text-white">{{ __('Why structured observations matter') }}</h2>
                    <p class="mt-3 max-w-2xl text-zinc-600 dark:text-zinc-300">{{ __('Early signs are often noticed by different people in different places, and written down inconsistently, if at all. Cognitia gives everyone around the child one structured way to record what they see.') }}</p>
                    <div class="mt-10 grid gap-6 md:grid-cols-3">
                        @foreach ([
                            ['icon' => 'home', 'title' => __('At home'), 'text' => __('Parents see the child\'s everyday routines, play and communication.')],
                            ['icon' => 'academic-cap', 'title' => __('At childcare'), 'text' => __('Educators see how the child joins in with other children and group activities.')],
                            ['icon' => 'heart', 'title' => __('In daily care'), 'text' => __('Caregivers and family members see the child across many moments of the day.')],
                        ] as $setting)
                            <div class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-950">
                                <div class="flex size-10 items-center justify-center rounded-lg bg-teal-50 text-teal-700 dark:bg-teal-950 dark:text-teal-300"><flux:icon :name="$setting['icon']" /></div>
                                <h3 class="mt-4 font-semibold text-zinc-900 dark:text-white">{{ $setting['title'] }}</h3>
                                <p class="mt-1.5 text-sm text-zinc-600 dark:text-zinc-300">{{ $setting['text'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- How it works (interactive) --}}
            <section id="how-it-works" class="scroll-mt-20 py-16" x-data="{ tab: 'parent' }">
                <div class="mx-auto max-w-6xl px-6">
                    <h2 class="text-2xl font-semibold text-zinc-900 sm:text-3xl dark:text-white">{{ __('How Cognitia works') }}</h2>
                    <p class="mt-3 max-w-2xl text-zinc-600 dark:text-zinc-300">{{ __('Choose a perspective to see each step.') }}</p>

                    <div class="mt-8 inline-flex flex-wrap gap-1 rounded-xl bg-zinc-100 p-1 dark:bg-zinc-800" role="tablist">
                        @foreach (['parent' => __('Parent'), 'observer' => __('Caregiver & educator'), 'system' => __('Expert system')] as $key => $label)
                            <button type="button" role="tab" @click="tab = '{{ $key }}'" :aria-selected="tab === '{{ $key }}'"
                                :class="tab === '{{ $key }}' ? 'bg-white text-zinc-900 shadow-sm dark:bg-zinc-950 dark:text-white' : 'text-zinc-600 hover:text-zinc-900 dark:text-zinc-300'"
                                class="rounded-lg px-4 py-2 text-sm font-medium transition">{{ $label }}</button>
                        @endforeach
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
                        <ol x-show="tab === '{{ $key }}'" @if (! $loop->first) x-cloak @endif x-transition.opacity class="mt-8 grid gap-4 md:grid-cols-4" role="tabpanel">
                            @foreach ($steps as [$icon, $title, $text])
                                <li class="relative rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
                                    <div class="flex items-center gap-3">
                                        <span class="flex size-7 items-center justify-center rounded-full bg-accent text-xs font-semibold text-accent-foreground">{{ $loop->iteration }}</span>
                                        <flux:icon :name="$icon" class="size-5 text-zinc-400" />
                                    </div>
                                    <h3 class="mt-4 font-semibold text-zinc-900 dark:text-white">{{ $title }}</h3>
                                    <p class="mt-1.5 text-sm text-zinc-600 dark:text-zinc-300">{{ $text }}</p>
                                </li>
                            @endforeach
                        </ol>
                    @endforeach
                </div>
            </section>

            {{-- Results & professional assessment --}}
            <section class="bg-teal-900 py-16 text-teal-50">
                <div class="mx-auto grid max-w-6xl gap-10 px-6 lg:grid-cols-2">
                    <div>
                        <h2 class="text-2xl font-semibold text-white sm:text-3xl">{{ __('A preliminary result is a starting point, not a diagnosis') }}</h2>
                        <p class="mt-4 leading-relaxed text-teal-100">{{ __('Screening tools are designed to find as many children as possible who might need support, so many children who screen positive do not have ASD. Only a qualified professional can diagnose ASD. Cognitia helps you understand when to seek that professional evaluation, and gives you an organised record to bring along.') }}</p>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-3">
                        @foreach ([
                            ['green', __('Low risk'), __('Continue routine monitoring. Rescreen after 24 months if younger.')],
                            ['amber', __('Medium risk'), __('A Follow-Up interview with a professional is needed.')],
                            ['red', __('High risk'), __('Refer for a diagnostic evaluation as soon as possible.')],
                        ] as [$color, $title, $text])
                            <div class="rounded-xl bg-white/10 p-4">
                                <flux:badge :color="$color" size="sm">{{ $title }}</flux:badge>
                                <p class="mt-3 text-sm text-teal-50">{{ $text }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- FAQ --}}
            <section class="py-16">
                <div class="mx-auto max-w-3xl px-6">
                    <h2 class="text-2xl font-semibold text-zinc-900 sm:text-3xl dark:text-white">{{ __('Common questions') }}</h2>
                    <div class="mt-8 divide-y divide-zinc-200 rounded-xl border border-zinc-200 dark:divide-zinc-800 dark:border-zinc-800">
                        @foreach ([
                            [__('Who is the M-CHAT-R for?'), __('Toddlers aged 16 to 30 months. Outside this range the instrument is not appropriate, and Cognitia will not produce an M-CHAT-R result. Observations can still be recorded.')],
                            [__('Can caregivers or educators complete the screening?'), __('No. The M-CHAT-R is a parent-report instrument, so only the parent completes it. Caregivers and educators contribute separate observations, which are never added to the score.')],
                            [__('Who can see my child\'s information?'), __('Only you, the parent, see the full profile, all observations and every screening result. Observers see the child\'s name and age and their own observations. Administrators see anonymous statistics only.')],
                            [__('Does Cognitia use artificial intelligence?'), __('No. Cognitia is a rule-based expert system. Results come from published IF–THEN rules, and every result shows exactly which rules were applied.')],
                            [__('What if my child has more than one sibling to screen?'), __('Each account is linked to one child, so use a separate account for each child.')],
                        ] as [$question, $answer])
                            <div x-data="{ open: false }">
                                <button type="button" @click="open = ! open" :aria-expanded="open"
                                    class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left font-medium text-zinc-900 hover:bg-zinc-50 dark:text-white dark:hover:bg-zinc-900">
                                    {{ $question }}
                                    <flux:icon.chevron-down variant="mini" class="shrink-0 text-zinc-400 transition" ::class="open && 'rotate-180'" />
                                </button>
                                <div x-show="open" x-cloak x-collapse class="px-5 pb-4 text-sm leading-relaxed text-zinc-600 dark:text-zinc-300">{{ $answer }}</div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-12 rounded-2xl border border-zinc-200 bg-zinc-50 p-8 text-center dark:border-zinc-800 dark:bg-zinc-900">
                        <h2 class="text-xl font-semibold text-zinc-900 dark:text-white">{{ __('Ready to begin?') }}</h2>
                        <p class="mt-2 text-zinc-600 dark:text-zinc-300">{{ __('Create your account, add your child\'s profile, and complete the screening at your own pace.') }}</p>
                        <div class="mt-6 flex flex-wrap justify-center gap-3">
                            <flux:button :href="route('register')" variant="primary">{{ __('Create an account') }}</flux:button>
                            <flux:button :href="route('about-screening')" variant="ghost">{{ __('Learn about the screening') }}</flux:button>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <footer class="border-t border-zinc-200 py-8 dark:border-zinc-800">
            <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-6 text-xs text-zinc-500">
                <span>{{ __('Cognitia: Web-Based Expert System for Autism Spectrum Disorder (Early Detection)') }}</span>
                <span>{{ __('Final Year Project · Universiti Tun Hussein Onn Malaysia') }}</span>
            </div>
        </footer>

        @livewireScripts
        @fluxScripts
    </body>
</html>
