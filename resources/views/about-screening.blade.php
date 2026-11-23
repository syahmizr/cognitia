<x-layouts::public :title="__('About the screening')">
    <section class="c-hero-gradient border-b border-line">
        <div class="mx-auto max-w-3xl px-4 py-14 sm:px-6 sm:py-16">
            <div class="c-eyebrow text-accent-content">{{ __('About the screening') }}</div>
            <h1 class="mt-3 font-display text-4xl font-semibold tracking-tight text-ink sm:text-5xl">{{ __('How Cognitia uses the M-CHAT-R') }}</h1>
            <p class="mt-4 text-lg leading-relaxed text-ink-muted">{{ __('How Cognitia uses the M-CHAT-R and how results are produced.') }}</p>
            @auth
                <flux:button :href="auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard')" class="mt-6" icon="arrow-left">{{ __('Back to dashboard') }}</flux:button>
            @endauth
        </div>
    </section>

    <div class="mx-auto max-w-3xl space-y-6 px-4 py-12 sm:px-6 sm:py-16">
        <x-screening-disclaimer />

        <section class="c-card p-6 sm:p-8">
            <div class="flex items-center gap-3">
                <x-notice-icon tone="teal" icon="clipboard-document-check" />
                <h2 class="font-display text-xl font-semibold text-ink">{{ __('The instrument') }}</h2>
            </div>
            <p class="mt-4 leading-relaxed text-ink-soft">{{ __('Cognitia uses the Modified Checklist for Autism in Toddlers, Revised, with Follow-Up (M-CHAT-R/F), developed by Diana L. Robins, Deborah Fein and Marianne Barton (© 2009). It is a parent-report screening tool for children aged 16 to 30 months, with 20 Yes/No questions about the child\'s usual behaviour.') }}</p>
        </section>

        <section class="c-card p-6 sm:p-8">
            <div class="flex items-center gap-3">
                <x-notice-icon tone="lavender" icon="calculator" />
                <h2 class="font-display text-xl font-semibold text-ink">{{ __('How the score is interpreted') }}</h2>
            </div>
            <p class="mt-4 leading-relaxed text-ink-soft">{{ __('Each answer that indicates risk scores one point. For most questions "Tidak" (No) indicates risk; for questions 2, 5 and 12 "Ya" (Yes) indicates risk. The total score is then interpreted using the published algorithm:') }}</p>
            <div class="mt-5 overflow-hidden rounded-xl border border-line">
                <table class="w-full text-sm">
                    <thead class="bg-surface-muted text-left text-xs uppercase tracking-wide text-ink-muted">
                        <tr>
                            <th scope="col" class="px-4 py-3">{{ __('Score') }}</th>
                            <th scope="col" class="px-4 py-3">{{ __('Risk') }}</th>
                            <th scope="col" class="px-4 py-3">{{ __('Recommended action') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line text-ink-soft">
                        <tr>
                            <td class="px-4 py-3 font-display font-semibold text-ink">0–2</td>
                            <td class="px-4 py-3"><flux:badge size="sm" color="green" icon="check-circle">{{ __('Low') }}</flux:badge></td>
                            <td class="px-4 py-3">{{ __('No further action unless surveillance indicates risk. If the child is younger than 24 months, screen again after 24 months.') }}</td>
                        </tr>
                        <tr>
                            <td class="px-4 py-3 font-display font-semibold text-ink">3–7</td>
                            <td class="px-4 py-3"><flux:badge size="sm" color="amber" icon="exclamation-circle">{{ __('Medium') }}</flux:badge></td>
                            <td class="px-4 py-3">{{ __('The M-CHAT-R/F Follow-Up interview is required. If 2 or more items are still failed, the child screens positive and should be referred for evaluation.') }}</td>
                        </tr>
                        <tr>
                            <td class="px-4 py-3 font-display font-semibold text-ink">8–20</td>
                            <td class="px-4 py-3"><flux:badge size="sm" color="red" icon="exclamation-triangle">{{ __('High') }}</flux:badge></td>
                            <td class="px-4 py-3">{{ __('Refer immediately for diagnostic evaluation and early-intervention eligibility. The Follow-Up may be bypassed.') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <p class="mt-3 text-xs text-ink-muted">{{ __('Source: M-CHAT-R/F scoring algorithm (Robins, Fein & Barton, 2009).') }}</p>
        </section>

        <div class="grid gap-6 sm:grid-cols-2">
            @foreach ([
                ['clipboard-document-list', 'peach', __('The Follow-Up interview'), __('The second stage of the M-CHAT-R/F is a structured interview conducted by a trained interviewer. Cognitia does not conduct it. For a medium-risk result, Cognitia recommends arranging the Follow-Up with a qualified healthcare professional.')],
                ['user-group', 'sage', __('Observations from other people'), __('Caregivers, educators and other observers invited by the parent can record observations from different environments. These observations give context to the parent and any professional they consult. They are not part of the M-CHAT-R and are never added to its score.')],
            ] as [$icon, $tone, $title, $text])
                <section class="c-card p-6">
                    <x-notice-icon :tone="$tone" :icon="$icon" />
                    <h2 class="mt-4 font-display text-lg font-semibold text-ink">{{ $title }}</h2>
                    <p class="mt-2 text-sm leading-relaxed text-ink-soft">{{ $text }}</p>
                </section>
            @endforeach
        </div>

        <section class="c-card p-6 sm:p-8">
            <div class="flex items-center gap-3">
                <x-notice-icon tone="teal" icon="cpu-chip" />
                <h2 class="font-display text-xl font-semibold text-ink">{{ __('How the expert system works') }}</h2>
            </div>
            <p class="mt-4 leading-relaxed text-ink-soft">{{ __('Cognitia is a rule-based expert system. Its knowledge base stores the scoring algorithm as IF–THEN rules. The inference engine matches the facts (total score and child age) against these rules and shows which rules fired. It does not use artificial intelligence or machine learning.') }}</p>
            <div class="mt-5 space-y-1.5 rounded-xl bg-surface-muted p-4 font-mono text-xs leading-relaxed text-ink-soft">
                <div><span class="font-semibold text-accent-content">IF</span> {{ __('total score is 3–7') }}</div>
                <div><span class="font-semibold text-accent-content">THEN</span> {{ __('medium risk → Follow-Up interview') }}</div>
            </div>
        </section>
    </div>
</x-layouts::public>
