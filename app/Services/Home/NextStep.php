<?php

namespace App\Services\Home;

use App\Enums\AppointmentStatus;
use App\Enums\AppointmentType;
use App\Enums\ScreeningOutcome;
use App\Models\Assessment;
use App\Models\ChildProfile;
use App\Models\InstrumentVersion;
use App\Services\Screening\FollowupTracker;
use App\Services\Screening\ScreeningInstruments;

/**
 * Chooses the one next step a parent sees on the home page, from current records only.
 *
 * An unfinished screening always comes first and is described by its own record; a previous
 * completed result is never shown as if it belonged to it. Follow-up steps reuse the existing
 * follow-up pathway (FollowupTracker); nothing here changes a screening result or adds criteria.
 *
 * @phpstan-type Step array{label: string, detail: string, state: string}
 * @phpstan-type NextStepData array{kind: string, title: string, text: string, action: string, url: string, illustration: string, tone: string, progress: array{done: int, total: int}|null, steps: array<int, Step>, replaces: array<int, string>}
 */
class NextStep
{
    public function __construct(
        private readonly FollowupTracker $followups,
        private readonly ScreeningInstruments $instruments,
    ) {}

    /**
     * Pick the parent's next step from the child's age, the instrument that fits it, and the
     * child's unfinished and completed screenings. M-CHAT-R/F Follow-Up and referral steps
     * come only from M-CHAT-R results; an AQ-Child result never leads to them.
     *
     * @return NextStepData
     */
    public function for(ChildProfile $child, int $ageInMonths, ?Assessment $draft): array
    {
        $name = $child->display_name;

        if ($draft !== null) {
            $draftInstrument = $draft->instrumentVersion;
            $itemCount = $draftInstrument->items()->count();
            $answered = (int) ($draft->responses_count ?? $draft->responses()->count());
            $steps = [
                ['label' => __('Answer the questions'), 'detail' => __(':done of :total answered', ['done' => $answered, 'total' => $itemCount]), 'state' => 'current'],
                ['label' => __('See the result'), 'detail' => __('Straight after you submit'), 'state' => 'upcoming'],
            ];

            if (! $draftInstrument->usesLikert()) {
                $steps[] = ['label' => __('Follow-up'), 'detail' => __('Only if the result needs one'), 'state' => 'upcoming'];
            }

            return $this->step(
                kind: 'continue',
                title: __('Continue :name\'s :instrument screening', ['name' => $name, 'instrument' => $draftInstrument->shortName()]),
                text: __('Your answers are saved. Pick up where you left off.'),
                action: __('Continue screening'),
                url: route('screening.show', $draft),
                illustration: 'clipboard-check',
                tone: 'screening',
                progress: ['done' => $answered, 'total' => $itemCount],
                steps: $steps,
                replaces: ['draft'],
            );
        }

        $latest = $this->instruments->latestCompleted($child, InstrumentVersion::MCHAT_R);

        if ($latest !== null && $latest->awaitsFollowup()) {
            return $this->followupInterview($latest);
        }

        if ($latest !== null && $latest->finalOutcome()?->isReferral()) {
            $evaluation = $this->evaluation($latest);

            if ($evaluation !== null) {
                return $evaluation;
            }
        }

        $instrument = $this->instruments->activeForAge($ageInMonths);

        if ($instrument?->code === InstrumentVersion::AQ_CHILD) {
            return $this->aqChildStep($child, $instrument);
        }

        $eligible = $instrument !== null;

        if ($latest?->outcome === ScreeningOutcome::RescreenAfter24Months && $eligible && $ageInMonths >= 24) {
            return $this->step(
                kind: 'rescreen',
                title: __('Screen :name again', ['name' => $name]),
                text: __(':name is now 24 months or older. The M-CHAT-R algorithm recommends screening again.', ['name' => $name]),
                action: __('Start screening'),
                url: route('screening.create'),
                illustration: 'clipboard-check',
                tone: 'screening',
                replaces: ['rescreen'],
            );
        }

        if ($latest === null && $eligible) {
            return $this->step(
                kind: 'start',
                title: __('Start :name\'s first screening', ['name' => $name]),
                text: __('20 yes-or-no questions about everyday behaviour. It takes about 5 minutes, and your answers are saved as you go.'),
                action: __('Start screening'),
                url: route('screening.create'),
                illustration: 'clipboard-check',
                tone: 'screening',
                replaces: ['first-screening'],
            );
        }

        return $this->observe($child, $instrument === null ? $this->instruments->unavailableMessage($child, $ageInMonths) : null);
    }

    /**
     * The next step for a school-age child once the AQ-Child is active: a first screening, or,
     * after a result that reached the cut-off, sharing it with a doctor (as the result page
     * advises). There is no Follow-Up interview and no rescreening rule for the AQ-Child.
     *
     * @return NextStepData
     */
    private function aqChildStep(ChildProfile $child, InstrumentVersion $instrument): array
    {
        $name = $child->display_name;
        $latest = $this->instruments->latestCompleted($child, InstrumentVersion::AQ_CHILD);

        if ($latest === null) {
            return $this->step(
                kind: 'start',
                title: __('Start :name\'s AQ-Child screening', ['name' => $name]),
                text: __(':count statements about everyday behaviour, each with four answer choices, in Bahasa Melayu. Your answers are saved as you go.', ['count' => $instrument->items()->count()]),
                action: __('Start screening'),
                url: route('screening.create'),
                illustration: 'clipboard-check',
                tone: 'screening',
                replaces: ['first-screening'],
            );
        }

        if ($latest->reachedAqCutOff() && ! $child->appointments()->where('created_at', '>=', $latest->completed_at)->exists()) {
            return $this->step(
                kind: 'aq-share',
                title: __('Share the AQ-Child result with a doctor'),
                text: __('The screening on :date reached the AQ-Child cut-off. This is not a diagnosis. Take the Cognitia report to your klinik or doctor, and add the appointment once it is booked.', ['date' => $latest->completed_at?->format('j M Y')]),
                action: __('Open the report'),
                url: route('child.report'),
                illustration: 'file-text',
                tone: 'child',
                steps: [
                    ['label' => __('Screening'), 'detail' => __('Completed :date', ['date' => $latest->completed_at?->format('j M Y')]), 'state' => 'done'],
                    ['label' => __('Result'), 'detail' => __('At or above the cut-off'), 'state' => 'done'],
                    ['label' => __('Talk to a doctor'), 'detail' => __('No appointment recorded yet'), 'state' => 'attention'],
                ],
                replaces: ['aq-share'],
            );
        }

        return $this->observe($child, null);
    }

    /**
     * Suggest an observation, with an optional explanation of why no screening is offered.
     *
     * @return NextStepData
     */
    private function observe(ChildProfile $child, ?string $reason): array
    {
        return $this->step(
            kind: 'observe',
            title: __('Add a note about :name', ['name' => $child->display_name]),
            text: $reason ?? __('Notes from everyday moments build :name\'s Journey. They are never scored.', ['name' => $child->display_name]),
            action: __('New observation'),
            url: route('observations.create'),
            illustration: 'file-text',
            tone: 'observation',
            replaces: ['not-eligible'],
        );
    }

    /**
     * The M-CHAT-R/F Follow-Up interview the last screening needs: book it, wait for it, or record it.
     *
     * @return NextStepData
     */
    private function followupInterview(Assessment $latest): array
    {
        $appointment = $this->followups->statusFor($latest)['appointment'];
        $date = $latest->completed_at?->format('j M Y');
        $done = [
            ['label' => __('Screening'), 'detail' => __('Completed :date', ['date' => $date]), 'state' => 'done'],
            ['label' => __('Result'), 'detail' => $latest->risk_level?->label() ?? (string) $latest->finalOutcome()?->label(), 'state' => 'done'],
        ];

        if ($appointment === null) {
            return $this->step(
                kind: 'book-followup',
                title: __('Book the Follow-Up interview'),
                text: __('The screening on :date needs a short Follow-Up interview with a trained professional. Arrange it with your klinik or doctor, then add it here.', ['date' => $date]),
                action: __('Add appointment'),
                url: route('appointments.index', ['type' => AppointmentType::FollowupInterview->value, 'assessment' => $latest->id]),
                illustration: 'calendar',
                tone: 'child',
                steps: [...$done, ['label' => __('Follow-Up interview'), 'detail' => __('Not booked yet'), 'state' => 'attention']],
                replaces: ['followup'],
            );
        }

        if ($appointment->status === AppointmentStatus::Scheduled && ! $appointment->scheduled_at->isPast()) {
            return $this->step(
                kind: 'followup-booked',
                title: __('Follow-Up interview on :date', ['date' => $appointment->scheduled_at->format('j M Y')]),
                text: collect([$appointment->scheduled_at->format('l, g:i a'), $appointment->provider, $appointment->location])->filter()->implode(', '),
                action: __('View appointment'),
                url: route('appointments.index'),
                illustration: 'calendar-clock',
                tone: 'child',
                steps: [...$done, ['label' => __('Follow-Up interview'), 'detail' => __('Booked'), 'state' => 'current']],
                replaces: ['followup'],
            );
        }

        return $this->step(
            kind: 'record-followup',
            title: __('Record the Follow-Up results'),
            text: __('Once the interview is done, add the PASS or FAIL result for each item to complete the screening.'),
            action: __('Record results'),
            url: route('assessments.followup', $latest),
            illustration: 'clipboard-check',
            tone: 'screening',
            steps: [...$done, ['label' => __('Follow-Up interview'), 'detail' => __('Results to record'), 'state' => 'current']],
            replaces: ['followup'],
        );
    }

    /**
     * The professional evaluation the last result recommends, until it has been attended.
     *
     * @return NextStepData|null
     */
    private function evaluation(Assessment $latest): ?array
    {
        $status = $this->followups->statusFor($latest);
        $appointment = $status['appointment'];
        $date = $latest->completed_at?->format('j M Y');

        if ($appointment?->status === AppointmentStatus::Attended) {
            return null;
        }

        $done = [
            ['label' => __('Screening'), 'detail' => __('Completed :date', ['date' => $date]), 'state' => 'done'],
            ['label' => __('Result'), 'detail' => (string) $latest->finalOutcome()?->label(), 'state' => 'done'],
        ];

        if ($appointment === null) {
            return $this->step(
                kind: 'book-evaluation',
                title: __('Arrange a professional evaluation'),
                text: __('The screening on :date recommends an evaluation with a qualified professional. This is not a diagnosis. Add the appointment once it is booked.', ['date' => $date]),
                action: __('Add appointment'),
                url: route('appointments.index', ['type' => AppointmentType::DiagnosticEvaluation->value, 'assessment' => $latest->id]),
                illustration: 'calendar',
                tone: 'child',
                steps: [...$done, ['label' => __('Evaluation'), 'detail' => __('Not booked yet'), 'state' => 'attention']],
                replaces: ['evaluation-missing'],
            );
        }

        if (! $appointment->scheduled_at->isPast()) {
            return $this->step(
                kind: 'evaluation-booked',
                title: __('Evaluation on :date', ['date' => $appointment->scheduled_at->format('j M Y')]),
                text: collect([$appointment->scheduled_at->format('l, g:i a'), $appointment->provider, $appointment->location])->filter()->implode(', '),
                action: __('View appointment'),
                url: route('appointments.index'),
                illustration: 'calendar-clock',
                tone: 'child',
                steps: [...$done, ['label' => __('Evaluation'), 'detail' => __('Booked'), 'state' => 'current']],
            );
        }

        return $this->step(
            kind: 'update-evaluation',
            title: __('Did the evaluation happen?'),
            text: __('The appointment date has passed. Mark it as attended, missed or cancelled.'),
            action: __('Update appointment'),
            url: route('appointments.index'),
            illustration: 'calendar-clock',
            tone: 'child',
            steps: [...$done, ['label' => __('Evaluation'), 'detail' => __('Date has passed'), 'state' => 'attention']],
        );
    }

    /**
     * @param  array{done: int, total: int}|null  $progress
     * @param  array<int, array{label: string, detail: string, state: string}>  $steps
     * @param  array<int, string>  $replaces
     * @return NextStepData
     */
    private function step(string $kind, string $title, string $text, string $action, string $url, string $illustration, string $tone, ?array $progress = null, array $steps = [], array $replaces = []): array
    {
        return compact('kind', 'title', 'text', 'action', 'url', 'illustration', 'tone', 'progress', 'steps', 'replaces');
    }
}
