<?php

namespace App\Support\Demo;

use App\Actions\Appointments\SaveAppointment;
use App\Actions\Children\CreateChildProfile;
use App\Actions\Invitations\AcceptInvitation;
use App\Actions\Invitations\InviteObserver;
use App\Actions\Observations\SubmitObservation;
use App\Actions\Screening\CompleteScreening;
use App\Actions\Screening\SaveScreeningAnswer;
use App\Actions\Screening\StartScreening;
use App\Enums\AnswerValue;
use App\Enums\AppointmentType;
use App\Enums\ChildMemberRole;
use App\Enums\LikertAnswer;
use App\Enums\ObservationEnvironment;
use App\Enums\ScoringDirection;
use App\Models\ChecklistItem;
use App\Models\ChildProfile;
use App\Models\InstrumentVersion;
use App\Models\ObservationPrompt;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

/**
 * Builds the fictional demonstration families used by both the initial install seeder
 * (DemoSeeder) and the cognitia:reset-demo-content command, so the two stay identical
 * instead of drifting apart. Every name and observation here is fictional.
 *
 * Users are created directly rather than through User::factory(), which calls fake()
 * from fakerphp/faker: a dev-only dependency not installed in a production image built
 * with `composer install --no-dev`.
 */
class DemoContentBuilder
{
    /**
     * Create a demonstration account with the standard password, "password".
     */
    public function createUser(string $name, string $email, bool $admin = false): User
    {
        $user = new User;
        $user->forceFill([
            'name' => $name,
            'email' => $email,
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'is_admin' => $admin,
        ])->save();

        return $user;
    }

    /**
     * Create Adam's family: his parent, an accepted educator and caregiver, a pending
     * observer invitation, three observations, one completed M-CHAT-R/F screening and
     * one appointment tied to that result.
     */
    public function buildAdamFamily(): void
    {
        $parent = $this->createUser('Aisyah Rahman', 'parent@cognitia.test');
        $educator = $this->createUser('Cikgu Farah', 'educator@cognitia.test');
        $caregiver = $this->createUser('Puan Rosnah', 'caregiver@cognitia.test');
        $this->createUser('Encik Hakim', 'observer@cognitia.test');
        $this->createUser('New Parent', 'newparent@cognitia.test');

        $child = app(CreateChildProfile::class)->handle($parent, [
            'display_name' => 'Adam',
            'date_of_birth' => now()->subMonths(22)->subDays(10)->toDateString(),
            'sex' => 'male',
            'care_setting' => 'Taska',
            'developmental_notes' => 'Demonstration profile.',
        ]);

        $invite = app(InviteObserver::class);
        $accept = app(AcceptInvitation::class);

        $accept->handle($educator, $invite->handle($parent, $child, $educator->email, ChildMemberRole::Educator, 'Taska teacher'));
        $accept->handle($caregiver, $invite->handle($parent, $child, $caregiver->email, ChildMemberRole::Caregiver, 'Grandmother'));
        $invite->handle($parent, $child, 'observer@cognitia.test', ChildMemberRole::OtherObserver, 'Uncle');

        $prompts = ObservationPrompt::query()->activeInOrder()->pluck('id', 'area');
        $byArea = fn (array $answers): array => collect($answers)
            ->filter(fn (string $text, string $area): bool => $prompts->has($area))
            ->mapWithKeys(fn (string $text, string $area): array => [(int) $prompts[$area] => $text])
            ->all();
        $submit = app(SubmitObservation::class);

        $submit->handle($parent->refresh(), [
            'observed_on' => now()->subDays(6)->toDateString(),
            'environment' => ObservationEnvironment::Home->value,
            'environment_detail' => 'Evening play time',
            'content' => 'Demonstration observation.',
        ], $byArea([
            'Communication' => 'Adam rarely turned when his name was called while playing with his toy cars. He looked up after the third or fourth call.',
        ]));

        $submit->handle($educator->refresh(), [
            'observed_on' => now()->subDays(4)->toDateString(),
            'environment' => ObservationEnvironment::ChildcareSchool->value,
            'environment_detail' => 'Group circle time',
        ], $byArea([
            'Social interaction' => 'During circle time Adam stayed at the edge of the group and did not join the clapping song.',
            'Play' => 'He lined up the blocks on his own for most of the session.',
        ]));

        $submit->handle($caregiver->refresh(), [
            'observed_on' => now()->subDays(2)->toDateString(),
            'environment' => ObservationEnvironment::Home->value,
            'environment_detail' => 'Lunch and nap routine',
        ], $byArea([
            'Communication' => 'Adam pulled my hand towards the fridge when he wanted milk instead of pointing.',
            'Sensory responses' => 'He covered his ears and cried when the blender was switched on.',
        ]));

        $assessment = app(StartScreening::class)->handle($parent, $child);
        $atRiskItemNumbers = [2, 6, 7, 9];

        foreach ($assessment->instrumentVersion->items as $item) {
            $answer = in_array($item->item_number, $atRiskItemNumbers, true)
                ? $item->risk_answer
                : ($item->risk_answer === AnswerValue::Yes ? AnswerValue::No : AnswerValue::Yes);

            app(SaveScreeningAnswer::class)->handle($assessment, $item->id, $answer);
        }

        $assessment = app(CompleteScreening::class)->handle($parent, $assessment);

        app(SaveAppointment::class)->handle($parent, $child, [
            'type' => AppointmentType::FollowupInterview->value,
            'provider' => 'Dr. Aminah (medical officer)',
            'location' => 'Klinik Kesihatan Bentong',
            'scheduled_at' => now()->addDays(5)->setTime(9, 30)->toDateTimeString(),
            'notes' => 'Bring the Cognitia report and the health record book.',
            'assessment_id' => $assessment->id,
        ]);
    }

    /**
     * Create Aina's family: a single parent with one school-aged child and one
     * completed AQ-Child screening, demonstrating a second screening instrument.
     */
    public function buildAqParentFamily(): void
    {
        $parent = $this->createUser('Nurul Aziz', 'aqparent@cognitia.test');

        $child = app(CreateChildProfile::class)->handle($parent, [
            'display_name' => 'Aina',
            'date_of_birth' => now()->subMonths(96)->subDays(5)->toDateString(),
            'sex' => 'female',
            'care_setting' => 'Sekolah Rendah',
            'developmental_notes' => 'Demonstration profile.',
        ]);

        $this->completeScreening($parent, $child, InstrumentVersion::AQ_CHILD);
    }

    /**
     * Create the twins' family: a single parent with two same-age children and no
     * screenings yet, demonstrating switching between several children cleanly.
     */
    public function buildTwinsFamily(): void
    {
        $parent = $this->createUser('Nurul Huda', 'twins@cognitia.test');
        $dateOfBirth = now()->subMonths(20)->subDays(3)->toDateString();

        app(CreateChildProfile::class)->handle($parent, [
            'display_name' => 'Hana',
            'date_of_birth' => $dateOfBirth,
            'sex' => 'female',
            'care_setting' => 'Taska',
        ]);

        app(CreateChildProfile::class)->handle($parent, [
            'display_name' => 'Hani',
            'date_of_birth' => $dateOfBirth,
            'sex' => 'female',
            'care_setting' => 'Taska',
        ]);
    }

    /**
     * Start, answer and complete a screening for the given instrument, marking roughly
     * one item in five as at-risk so the result is a plausible, non-trivial outcome.
     * The AQ-Child uses a Likert response scored by each item's own direction; other
     * instruments use a plain at-risk/not-at-risk answer.
     */
    private function completeScreening(User $parent, ChildProfile $child, string $instrumentCode): void
    {
        $assessment = app(StartScreening::class)->handle($parent, $child, $instrumentCode);
        $instrument = $assessment->instrumentVersion;
        $save = app(SaveScreeningAnswer::class);

        if ($instrument->usesLikert()) {
            $instrument->items()->get()->values()->each(function (ChecklistItem $item, int $index) use ($assessment, $save): void {
                $agreeHigh = $item->scoring_direction === ScoringDirection::Agree;
                $answer = $index % 5 === 2
                    ? ($agreeHigh ? LikertAnswer::DefinitelyAgree : LikertAnswer::DefinitelyDisagree)
                    : ($agreeHigh ? LikertAnswer::DefinitelyDisagree : LikertAnswer::DefinitelyAgree);

                $save->handle($assessment, $item->id, $answer);
            });
        } else {
            foreach ($instrument->items as $item) {
                $markAtRisk = $item->item_number % 5 === 2;
                $answer = $markAtRisk
                    ? $item->risk_answer
                    : ($item->risk_answer === AnswerValue::Yes ? AnswerValue::No : AnswerValue::Yes);

                $save->handle($assessment, $item->id, $answer);
            }
        }

        app(CompleteScreening::class)->handle($parent, $assessment);
    }
}
