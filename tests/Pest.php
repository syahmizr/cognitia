<?php

use App\Actions\Screening\CompleteScreening;
use App\Actions\Screening\SaveScreeningAnswer;
use App\Actions\Screening\StartScreening;
use App\Enums\AnswerValue;
use App\Enums\ChildMemberRole;
use App\Models\Assessment;
use App\Models\ChecklistItem;
use App\Models\ChildMember;
use App\Models\ChildProfile;
use App\Models\InstrumentVersion;
use App\Models\RuleSet;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the "pest()" function to bind different classes or traits.
|
*/

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
|
| When you're writing tests, you often need to check that values meet certain conditions. The
| "expect()" function gives you access to a set of "expectations" methods that you can use
| to assert different things. Of course, you may extend the Expectation API at any time.
|
*/

expect()->extend('toBeOne', function () {
    return $this->toBe(1);
});

/*
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
|
| While Pest is very powerful out-of-the-box, you may have some testing code specific to your
| project that you don't want to repeat in every file. Here you can also expose helpers as
| global functions to help you to reduce the number of lines of code in your test files.
|
*/

function something()
{
    // ..
}

/**
 * Create a parent account linked to a new child of the given age.
 *
 * @return array{0: User, 1: ChildProfile}
 */
function parentWithChild(int $ageInMonths = 22): array
{
    $parent = User::factory()->create();

    $child = ChildProfile::factory()->agedMonths($ageInMonths)->withParent($parent)->create();

    return [$parent->refresh(), $child];
}

/**
 * Create an active observer of the given child.
 */
function observerOf(ChildProfile $child, ChildMemberRole $role = ChildMemberRole::Educator): User
{
    $observer = User::factory()->create();

    ChildMember::factory()->role($role)->create([
        'child_profile_id' => $child->id,
        'user_id' => $observer->id,
    ]);

    return $observer->refresh();
}

/**
 * Create the active M-CHAT-R instrument (20 items) and the official rule set.
 *
 * @return array{0: InstrumentVersion, 1: RuleSet}
 */
function activeKnowledgeBase(): array
{
    return [
        InstrumentVersion::factory()->active()->withItems()->create(),
        RuleSet::factory()->active()->withOfficialRules()->create(),
    ];
}

/**
 * Build a complete answer set in which exactly the given item numbers indicate risk.
 *
 * @param  array<int, int>  $atRiskItemNumbers
 * @return array<int, string>
 */
function answersWithRiskItems(InstrumentVersion $instrument, array $atRiskItemNumbers): array
{
    return $instrument->items()->get()->mapWithKeys(fn (ChecklistItem $item) => [
        $item->id => (in_array($item->item_number, $atRiskItemNumbers, true)
            ? $item->risk_answer
            : ($item->risk_answer === AnswerValue::Yes ? AnswerValue::No : AnswerValue::Yes))->value,
    ])->all();
}

/**
 * Start a draft screening and save answers in which exactly the given items indicate risk.
 *
 * @param  array<int, int>  $atRiskItemNumbers
 */
function draftScreening(User $parent, ChildProfile $child, array $atRiskItemNumbers, ?int $answerCount = null): Assessment
{
    $assessment = app(StartScreening::class)->handle($parent, $child);
    $answers = answersWithRiskItems($assessment->instrumentVersion, $atRiskItemNumbers);

    foreach (array_slice($answers, 0, $answerCount, true) as $itemId => $answer) {
        app(SaveScreeningAnswer::class)->handle($assessment, $itemId, AnswerValue::from($answer));
    }

    return $assessment->refresh();
}

/**
 * Complete a screening in which exactly the given items indicate risk.
 *
 * @param  array<int, int>  $atRiskItemNumbers
 */
function completedScreening(User $parent, ChildProfile $child, array $atRiskItemNumbers): Assessment
{
    return app(CompleteScreening::class)->handle($parent, draftScreening($parent, $child, $atRiskItemNumbers))->refresh();
}
