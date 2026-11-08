<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head', ['title' => __('About the screening')])
    </head>
    <body class="min-h-screen bg-white text-zinc-800 antialiased dark:bg-zinc-900 dark:text-zinc-100">
        <header class="mx-auto flex max-w-3xl items-center justify-between px-6 py-6">
            <x-app-logo href="{{ route('home') }}" />
            @auth
                <flux:button :href="auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard')" size="sm">{{ __('Back to dashboard') }}</flux:button>
            @endauth
        </header>

        <main class="mx-auto max-w-3xl space-y-8 px-6 pb-16">
            <div>
                <flux:heading size="xl" level="1">{{ __('About the screening') }}</flux:heading>
                <flux:subheading size="lg" class="mt-2">{{ __('How Cognitia uses the M-CHAT-R and how results are produced.') }}</flux:subheading>
            </div>

            <x-screening-disclaimer />

            <section class="space-y-3">
                <flux:heading size="lg">{{ __('The instrument') }}</flux:heading>
                <flux:text>{{ __('Cognitia uses the Modified Checklist for Autism in Toddlers, Revised, with Follow-Up (M-CHAT-R/F), developed by Diana L. Robins, Deborah Fein and Marianne Barton (© 2009). It is a parent-report screening tool for children aged 16 to 30 months, with 20 Yes/No questions about the child\'s usual behaviour.') }}</flux:text>
            </section>

            <section class="space-y-3">
                <flux:heading size="lg">{{ __('How the score is interpreted') }}</flux:heading>
                <flux:text>{{ __('Each answer that indicates risk scores one point. For most questions "Tidak" (No) indicates risk; for questions 2, 5 and 12 "Ya" (Yes) indicates risk. The total score is then interpreted using the published algorithm:') }}</flux:text>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-zinc-200 text-left dark:border-zinc-700">
                                <th class="py-2 pe-4">{{ __('Score') }}</th>
                                <th class="py-2 pe-4">{{ __('Risk') }}</th>
                                <th class="py-2">{{ __('Recommended action') }}</th>
                            </tr>
                        </thead>
                        <tbody class="text-zinc-600 dark:text-zinc-300">
                            <tr class="border-b border-zinc-100 dark:border-zinc-800">
                                <td class="py-2 pe-4">0–2</td>
                                <td class="py-2 pe-4"><flux:badge size="sm" color="green">{{ __('Low') }}</flux:badge></td>
                                <td class="py-2">{{ __('No further action unless surveillance indicates risk. If the child is younger than 24 months, screen again after 24 months.') }}</td>
                            </tr>
                            <tr class="border-b border-zinc-100 dark:border-zinc-800">
                                <td class="py-2 pe-4">3–7</td>
                                <td class="py-2 pe-4"><flux:badge size="sm" color="amber">{{ __('Medium') }}</flux:badge></td>
                                <td class="py-2">{{ __('The M-CHAT-R/F Follow-Up interview is required. If 2 or more items are still failed, the child screens positive and should be referred for evaluation.') }}</td>
                            </tr>
                            <tr>
                                <td class="py-2 pe-4">8–20</td>
                                <td class="py-2 pe-4"><flux:badge size="sm" color="red">{{ __('High') }}</flux:badge></td>
                                <td class="py-2">{{ __('Refer immediately for diagnostic evaluation and early-intervention eligibility. The Follow-Up may be bypassed.') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <flux:text class="text-xs">{{ __('Source: M-CHAT-R/F scoring algorithm (Robins, Fein & Barton, 2009).') }}</flux:text>
            </section>

            <section class="space-y-3">
                <flux:heading size="lg">{{ __('The Follow-Up interview') }}</flux:heading>
                <flux:text>{{ __('The second stage of the M-CHAT-R/F is a structured interview conducted by a trained interviewer. Cognitia does not conduct it. For a medium-risk result, Cognitia recommends arranging the Follow-Up with a qualified healthcare professional.') }}</flux:text>
            </section>

            <section class="space-y-3">
                <flux:heading size="lg">{{ __('Observations from other people') }}</flux:heading>
                <flux:text>{{ __('Caregivers, educators and other observers invited by the parent can record observations from different environments. These observations give context to the parent and any professional they consult. They are not part of the M-CHAT-R and are never added to its score.') }}</flux:text>
            </section>

            <section class="space-y-3">
                <flux:heading size="lg">{{ __('How the expert system works') }}</flux:heading>
                <flux:text>{{ __('Cognitia is a rule-based expert system. Its knowledge base stores the scoring algorithm as IF–THEN rules. The inference engine matches the facts (total score and child age) against these rules and shows which rules fired. It does not use artificial intelligence or machine learning.') }}</flux:text>
            </section>
        </main>

        @fluxScripts
    </body>
</html>
