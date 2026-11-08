<?php

namespace Database\Seeders;

use App\Actions\Children\CreateChildProfile;
use App\Actions\Invitations\AcceptInvitation;
use App\Actions\Invitations\InviteObserver;
use App\Actions\Observations\SubmitObservation;
use App\Actions\Screening\CompleteScreening;
use App\Enums\AnswerValue;
use App\Enums\ChildMemberRole;
use App\Enums\ObservationEnvironment;
use App\Models\InstrumentVersion;
use App\Models\RuleSet;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Local demonstration data. Every account uses the password "password".
 */
class DemoSeeder extends Seeder
{
    /**
     * Seed demonstration accounts, a child, observers, observations and one screening.
     */
    public function run(): void
    {
        if (User::query()->where('email', 'parent@cognitia.test')->exists()) {
            return;
        }

        DB::transaction(fn () => $this->seedDemo());
    }

    /**
     * Create the demonstration records.
     */
    private function seedDemo(): void
    {
        User::factory()->admin()->create(['name' => 'System Administrator', 'email' => 'admin@cognitia.test']);

        $parent = User::factory()->create(['name' => 'Aisyah Rahman', 'email' => 'parent@cognitia.test']);
        $educator = User::factory()->create(['name' => 'Cikgu Farah', 'email' => 'educator@cognitia.test']);
        $caregiver = User::factory()->create(['name' => 'Puan Rosnah', 'email' => 'caregiver@cognitia.test']);
        User::factory()->create(['name' => 'Encik Hakim', 'email' => 'observer@cognitia.test']);
        User::factory()->create(['name' => 'New Parent', 'email' => 'newparent@cognitia.test']);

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

        $submit = app(SubmitObservation::class);

        $submit->handle($parent->refresh(), [
            'observed_on' => now()->subDays(6)->toDateString(),
            'environment' => ObservationEnvironment::Home->value,
            'environment_detail' => 'Evening play time',
            'content' => 'Adam rarely turned when his name was called while playing with his toy cars. He looked up after the third or fourth call.',
        ]);

        $submit->handle($educator->refresh(), [
            'observed_on' => now()->subDays(4)->toDateString(),
            'environment' => ObservationEnvironment::ChildcareSchool->value,
            'environment_detail' => 'Group circle time',
            'content' => 'During circle time Adam stayed at the edge of the group and did not join the clapping song. He lined up the blocks on his own for most of the session.',
        ]);

        $submit->handle($caregiver->refresh(), [
            'observed_on' => now()->subDays(2)->toDateString(),
            'environment' => ObservationEnvironment::Home->value,
            'environment_detail' => 'Lunch and nap routine',
            'content' => 'Adam pulled my hand towards the fridge when he wanted milk instead of pointing. He covered his ears and cried when the blender was switched on.',
        ]);

        $instrument = InstrumentVersion::active();
        $ruleSet = RuleSet::active();

        if ($instrument === null || $ruleSet === null) {
            return;
        }

        $atRiskItemNumbers = [2, 6, 7, 9];

        $answers = $instrument->items->mapWithKeys(fn ($item) => [
            $item->id => (in_array($item->item_number, $atRiskItemNumbers, true)
                ? $item->risk_answer
                : ($item->risk_answer === AnswerValue::Yes ? AnswerValue::No : AnswerValue::Yes))->value,
        ])->all();

        app(CompleteScreening::class)->handle($parent, $child, $instrument, $ruleSet, $answers);
    }
}
