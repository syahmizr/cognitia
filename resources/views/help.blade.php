<x-layouts::public :title="__('Help centre')">
    @php
        $topics = [
            ['id' => 'start', 'title' => __('Getting started'), 'art' => 'sprout', 'tint' => 'bg-home-soft', 'items' => [
                [__('What is Cognitia?'), __('Cognitia helps parents keep their child\'s developmental screening, observations and appointments in one place. It offers two published screening questionnaires: the M-CHAT-R/F for toddlers aged 16 to 30 months and the AQ-Child for children aged 6 to 12 years. It supports early screening only and does not diagnose autism or any other condition.')],
                [__('Who can use it?'), __('A parent creates an account and a profile for their child. The parent can then invite a caregiver (for example a grandparent) or an educator (for example a taska teacher) to add their own observations.')],
                [__('Where do I start?'), __('Open Home after you sign in. It always shows one next step, such as starting the first screening or recording an appointment you have booked.')],
            ]],
            ['id' => 'screening', 'title' => __('Screening'), 'art' => 'clipboard-check', 'tint' => 'bg-screen-soft', 'items' => [
                [__('Which questionnaire does my child use?'), __('Cognitia picks it from your child\'s age: the M-CHAT-R/F for toddlers aged 16 to 30 months, or the AQ-Child for children aged 6 to 12 years. The two are scored separately and their results are never combined.')],
                [__('What is each questionnaire like?'), __('The M-CHAT-R has 20 Yes/No questions, in Bahasa Melayu or English, and takes about 5 minutes. The AQ-Child has 41 statements, also in Bahasa Melayu or English, each answered from definitely agree to definitely disagree. For both, your answers are saved as you go, so you can stop and continue later.')],
                [__('What do the results mean?'), __('The M-CHAT-R gives a low, medium or high risk result from the total score (0 to 20); a medium result leads to the M-CHAT-R/F Follow-Up interview with a trained professional. The AQ-Child gives a total from 0 to 123; 63 or more reaches the cut-off reported for the Malay version, and the result suggests sharing it with a doctor. Neither result is a diagnosis.')],
                [__('Can I change my answers after submitting?'), __('No. Submitted answers are kept exactly as they were so the result can be trusted later. You can screen again when it is appropriate, and every screening stays in your child\'s Journey.')],
                [__('Why can\'t I screen my child?'), __('Each questionnaire is used only within its own age range: 16 to 30 months for the M-CHAT-R and 6 to 12 years for the AQ-Child. At other ages Cognitia does not produce a screening result, but you can still record observations and speak to a healthcare professional.')],
            ]],
            ['id' => 'observations', 'title' => __('Observations and observers'), 'art' => 'file-text', 'tint' => 'bg-obs-soft', 'items' => [
                [__('What is an observation?'), __('A short note about something you saw your child do, for example during play or at meal times. Observations add context for you and for professionals. They are not scored and are never combined with the screening result.')],
                [__('How do I invite a caregiver or teacher?'), __('Go to My child, then Observers & access, and choose Invite observer. They receive a single-use link that only works with the email address you entered.')],
                [__('What can observers see?'), __('Only the child\'s name and age, and their own observations. They cannot see screening results, your notes or other observers\' reports. You can remove their access at any time.')],
                [__('Can an observation be edited?'), __('No. Once submitted it is kept unchanged. The person who wrote it can submit an amendment, which is linked to the original.')],
            ]],
            ['id' => 'appointments', 'title' => __('Appointments and reports'), 'art' => 'calendar', 'tint' => 'bg-child-soft', 'items' => [
                [__('Does Cognitia book appointments?'), __('No. Cognitia does not book clinic, hospital or government appointments. Book with the clinic yourself, then record the date in Cognitia to get reminders and a place for the results.')],
                [__('How do I find autism-related support near me?'), __('Parents can open Screening, then Find support. Search by postcode, district, town or your location (optional). Places come from the Ministry of Health facility list and are grouped into two steps: step 1, a first check at a clinic, and step 2, a specialist assessment at a hospital, which usually needs a referral. Always contact the provider to confirm services, fees and referral requirements.')],
                [__('What is in the PDF report?'), __('Your child\'s details, the official screening results, recorded appointments and, if you choose, observations and screening answers. Each part is labelled with where it came from. It is meant to be given to a doctor or therapist.')],
            ]],
            ['id' => 'privacy', 'title' => __('Privacy and your account'), 'art' => 'shield-check', 'tint' => 'bg-signal-soft', 'items' => [
                [__('Who can see my child\'s information?'), __('Only you, the parent, can see the full profile and the screening results. Administrators see anonymous statistics only.')],
                [__('How do I change my password or turn on two-factor authentication?'), __('Open the menu with your name in the top bar and choose Settings.')],
                [__('Can I delete my account?'), __('Yes, from Settings. Deleting your account removes your access; read the message on that page carefully before you confirm.')],
            ]],
        ];
    @endphp

    <div x-data="{ query: '' }">
        <section class="bg-home-soft">
            <div class="mx-auto max-w-4xl px-4 py-14 sm:px-6 sm:py-16">
                <div class="flex items-start justify-between gap-6">
                    <div>
                        <h1 class="text-4xl text-ink sm:text-5xl">{{ __('Help centre') }}</h1>
                        <p class="mt-4 max-w-xl text-lg text-ink-soft">{{ __('Short answers about screening, observations, appointments and privacy.') }}</p>
                    </div>
                    <x-illustration name="lightbulb" class="hidden size-24 shrink-0 sm:block" />
                </div>
                <div class="mt-8 max-w-xl">
                    <label for="help-search" class="sr-only">{{ __('Search the help centre') }}</label>
                    <div class="relative">
                        <flux:icon.magnifying-glass class="pointer-events-none absolute start-4 top-1/2 size-5 -translate-y-1/2 text-ink-muted" aria-hidden="true" />
                        <input id="help-search" type="search" x-model.debounce.150ms="query" placeholder="{{ __('Search, for example “observer” or “report”') }}"
                            class="h-14 w-full rounded-full border-2 border-transparent bg-surface ps-12 pe-5 text-ink shadow-sm outline-none placeholder:text-ink-muted focus:border-primary">
                    </div>
                </div>
                <nav class="mt-6 flex flex-wrap gap-2" aria-label="{{ __('Topics') }}">
                    @foreach ($topics as $topic)
                        <a href="#{{ $topic['id'] }}" class="inline-flex min-h-11 items-center rounded-full bg-surface px-4 text-[0.9375rem] font-medium text-ink-soft hover:text-ink">{{ $topic['title'] }}</a>
                    @endforeach
                </nav>
            </div>
        </section>

        <div class="mx-auto max-w-4xl space-y-12 px-4 py-12 sm:px-6 sm:py-16">
            @foreach ($topics as $topic)
                <section id="{{ $topic['id'] }}" class="scroll-mt-24" aria-labelledby="{{ $topic['id'] }}-heading"
                    x-show="query === '' || $el.textContent.toLowerCase().includes(query.toLowerCase())">
                    <div class="flex items-center gap-4">
                        <span class="flex size-14 items-center justify-center rounded-2xl {{ $topic['tint'] }}"><x-illustration :name="$topic['art']" class="size-9" /></span>
                        <h2 id="{{ $topic['id'] }}-heading" class="text-2xl text-ink">{{ $topic['title'] }}</h2>
                    </div>
                    <div class="mt-5 space-y-3">
                        @foreach ($topic['items'] as [$question, $answer])
                            <details class="c-help rounded-2xl border border-line bg-surface"
                                x-show="query === '' || $el.textContent.toLowerCase().includes(query.toLowerCase())"
                                x-bind:open="query.length > 1 ? true : null">
                                <summary class="flex min-h-14 cursor-pointer items-center gap-3 rounded-2xl px-5 py-3 font-medium text-ink hover:bg-surface-muted">
                                    <span class="flex-1">{{ $question }}</span>
                                    <flux:icon.chevron-down variant="mini" class="c-help-chevron size-5 text-ink-muted" aria-hidden="true" />
                                </summary>
                                <p class="px-5 pb-5 leading-relaxed text-ink-soft">{{ $answer }}</p>
                            </details>
                        @endforeach
                    </div>
                </section>
            @endforeach

            <p x-cloak x-show="query !== '' && ! [...$root.querySelectorAll('section[id]')].some((section) => section.textContent.toLowerCase().includes(query.toLowerCase()))" class="rounded-2xl bg-surface-muted p-5 text-ink-soft">
                {{ __('No answers match your search. Try a shorter word.') }}
            </p>

            @auth
                @if (auth()->user()->activeMembership?->isParent())
                    <section class="flex flex-col items-start gap-4 rounded-[1.5rem] bg-child-soft p-6 sm:flex-row sm:items-center">
                        <x-illustration name="map-pin" class="size-14 shrink-0" />
                        <div class="min-w-0 flex-1">
                            <h2 class="text-xl text-ink">{{ __('Take the short tour again') }}</h2>
                            <p class="mt-1 text-ink-soft">{{ __('Four quick tips about your home page.') }}</p>
                        </div>
                        <flux:button :href="route('dashboard', ['tour' => 1])">{{ __('Start the tour') }}</flux:button>
                    </section>
                @endif
            @endauth

            <section class="flex flex-col items-start gap-4 rounded-[1.5rem] bg-surface-muted p-6 sm:flex-row sm:items-center">
                <x-illustration name="book-open" class="size-14 shrink-0" />
                <div class="min-w-0 flex-1">
                    <h2 class="text-xl text-ink">{{ __('Learn about autism and screening') }}</h2>
                    <p class="mt-1 text-ink-soft">{{ __('The Learning Hub explains autism, child development, the M-CHAT-R/F and the AQ-Child, and what happens next, with sources.') }}</p>
                </div>
                <flux:button :href="route('learn.index')">{{ __('Open the Learning Hub') }}</flux:button>
            </section>

            <x-screening-disclaimer />
        </div>
    </div>
</x-layouts::public>
