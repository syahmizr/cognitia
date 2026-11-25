<div class="mx-auto w-full max-w-5xl space-y-8">
    {{-- Header --}}
    <section x-data="tilt(3)" aria-labelledby="report-heading" class="c-tilt relative overflow-hidden rounded-[2rem] bg-child-soft px-5 py-7 sm:px-10 sm:py-10">
        <div class="pointer-events-none absolute -end-2 -bottom-4 hidden items-end gap-2 sm:flex" aria-hidden="true">
            <x-illustration name="file-text" class="c-bob size-24 -rotate-6" />
            <x-illustration name="shield-check" class="c-bob size-16" />
        </div>
        <div class="relative max-w-2xl">
            <h1 id="report-heading" class="text-3xl text-ink sm:text-4xl">{{ __('Report for professionals') }}</h1>
            <p class="mt-3 text-ink-soft">{{ __('Download a printable PDF summary of :name\'s records to give to a doctor, therapist or other professional.', ['name' => $child->display_name]) }}</p>
        </div>
    </section>

    <div class="grid gap-8 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.1fr)] lg:items-start">
        {{-- Choices --}}
        <section aria-labelledby="choose-heading" class="space-y-6">
            <h2 id="choose-heading" class="text-xl text-ink">{{ __('What to include') }}</h2>

            <fieldset>
                <legend class="font-medium text-ink">{{ __('Observations from') }}</legend>
                <div class="mt-3 grid grid-cols-2 gap-2 max-[360px]:grid-cols-1">
                    @foreach (['90' => __('Last 3 months'), '180' => __('Last 6 months'), '365' => __('Last 12 months'), 'all' => __('All time')] as $value => $label)
                        <label wire:key="period-{{ $value }}" class="flex min-h-12 cursor-pointer items-center gap-2.5 rounded-2xl border-2 border-line bg-surface px-3 sm:px-4 text-[0.9375rem] font-medium text-ink-soft transition-colors hover:border-line-strong has-checked:border-primary has-checked:bg-child-soft has-checked:text-ink has-focus-visible:outline-3 has-focus-visible:outline-offset-2 has-focus-visible:outline-focus">
                            <input type="radio" wire:model.live="period" value="{{ $value }}" class="size-4 accent-(--color-primary)">
                            {{ $label }}
                        </label>
                    @endforeach
                </div>
            </fieldset>

            <div class="space-y-4 rounded-[1.5rem] bg-surface-muted p-5">
                <flux:switch wire:model.live="withObservations" :label="__('Include observations')" :description="__('Each one labelled with who wrote it, exactly as submitted.')" align="left" />
                <flux:switch wire:model.live="withAnswers" :label="__('Include screening answers')" :description="__('The answer to every question, as you gave it.')" align="left" />
            </div>

            <div class="space-y-3">
                <flux:button :href="$downloadUrl" variant="primary" icon="document-arrow-down" class="w-full" data-test="download-report-button">{{ __('Download PDF') }}</flux:button>
                <p class="flex gap-2 text-sm text-ink-muted"><flux:icon.lock-closed variant="micro" class="mt-1 size-4 shrink-0" aria-hidden="true" />{{ __('The report includes only information you, the parent, are allowed to see. Downloads are recorded in the audit log.') }}</p>
            </div>
        </section>

        {{-- Live preview: a small sheet of paper that follows the choices --}}
        <section aria-labelledby="preview-heading">
            <h2 id="preview-heading" class="text-xl text-ink">{{ __('The report will contain') }}</h2>
            <div class="relative mt-4" wire:loading.class="opacity-60">
                <div class="absolute inset-x-6 -bottom-3 top-6 rotate-2 rounded-xl bg-surface-sunken" aria-hidden="true"></div>
                <article class="relative rounded-xl border border-line bg-white p-5 text-zinc-800 shadow-md sm:p-7 dark:bg-zinc-100">
                    <header class="flex items-start justify-between gap-4 border-b-2 border-zinc-800 pb-3">
                        <div>
                            <p class="font-display text-lg text-zinc-900">{{ __('Developmental screening summary') }}</p>
                            <p class="text-sm text-zinc-600">{{ $child->display_name }}, {{ __('born :date (:age months)', ['date' => $child->date_of_birth->translatedFormat('j M Y'), 'age' => $ageInMonths]) }}</p>
                        </div>
                        <span class="shrink-0 rounded border border-zinc-400 px-1.5 text-xs text-zinc-600">A4</span>
                    </header>

                    <ol class="mt-4 space-y-4 text-sm">
                        @php
                            $sections = [
                                ['clipboard-document-check', trans_choice(':count screening|:count screenings', $assessments->count()), ($assessments->contains(fn ($assessment) => $assessment->isAqChild())
                                    ? __('Each labelled with its questionnaire (M-CHAT-R or AQ-Child), language and version, with score and interpretation; M-CHAT-R screenings also show the rules applied and any Follow-Up results')
                                    : __('Labelled "Official M-CHAT-R · parent report", with score, interpretation, rules applied, Follow-Up results and follow-up status')).($includeAnswers ? __(', plus the answers to every question') : '').'.'],
                                ['calendar', trans_choice(':count appointment|:count appointments', $appointments->count()), __('Labelled "Recorded by the parent", with status and outcome notes.')],
                            ];
                            if ($includeObservations) {
                                $sections[] = ['document-text', trans_choice(':count observation|:count observations', $observations->count()), __('Each labelled with the observer\'s name and role, environment and date, exactly as submitted, and marked as not part of any screening score.')];
                            }
                            $sections[] = ['shield-check', __('Disclaimer and copyright'), __('A note for the professional that this is screening support, not a diagnosis, and the copyright notice of each questionnaire used.')];
                        @endphp
                        @foreach ($sections as [$icon, $title, $text])
                            <li class="flex gap-3" wire:key="section-{{ $loop->index }}">
                                <span class="flex size-7 shrink-0 items-center justify-center rounded-md border border-zinc-300 text-zinc-700"><flux:icon :name="$icon" variant="micro" class="size-4" aria-hidden="true" /></span>
                                <div class="min-w-0">
                                    <p class="font-medium text-zinc-900">{{ $title }}</p>
                                    <p class="mt-0.5 text-zinc-600">{{ $text }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ol>

                    <footer class="mt-6 grid grid-cols-2 gap-6 border-t border-zinc-300 pt-4 text-xs text-zinc-500" aria-hidden="true">
                        <span class="border-b border-zinc-400 pb-4">{{ __('Signature') }}</span>
                        <span class="border-b border-zinc-400 pb-4">{{ __('Professional\'s notes') }}</span>
                    </footer>
                </article>
            </div>
            <p class="mt-6 flex items-start gap-2 text-sm text-ink-muted">
                <flux:icon.printer variant="micro" class="mt-0.5 size-4 shrink-0" aria-hidden="true" />
                {{ __('Formal A4 layout in black and white, with a reference number, signature lines and space for the professional\'s notes.') }}
            </p>
        </section>
    </div>
</div>
