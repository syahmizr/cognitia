<?php

use App\Actions\KnowledgeBase\ActivateInstrumentVersion;
use App\Actions\Screening\CompleteScreening;
use App\Actions\Screening\SaveScreeningAnswer;
use App\Actions\Screening\StartScreening;
use App\Enums\AnswerValue;
use App\Enums\LikertAnswer;
use App\Enums\ScoringDirection;
use App\Enums\VersionStatus;
use App\Livewire\Screening\ScreeningOverview;
use App\Livewire\Screening\ScreeningQuestionnaire;
use App\Models\Assessment;
use App\Models\ChecklistItem;
use App\Models\InstrumentVersion;
use App\Models\User;
use App\Services\Screening\InstrumentVersionValidator;
use App\Support\AqChild;
use Database\Seeders\KnowledgeBaseSeeder;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;

beforeEach(function () {
    $this->seed(KnowledgeBaseSeeder::class);
    $this->aqChild = InstrumentVersion::query()->where('code', InstrumentVersion::AQ_CHILD)->where('language', 'ms')->firstOrFail();
    $this->aqChildEnglish = InstrumentVersion::query()->where('code', InstrumentVersion::AQ_CHILD)->where('language', 'en')->firstOrFail();
});

/**
 * Activate the seeded AQ-Child draft, which carries the ARC item scoring directions.
 */
function activateAqChild(InstrumentVersion $aqChild): InstrumentVersion
{
    app(ActivateInstrumentVersion::class)->handle($aqChild, User::factory()->admin()->create());

    return $aqChild->refresh();
}

/**
 * Answer every item of a draft AQ-Child screening so that, under each item's own scoring
 * direction, the given number of items score 3 and one optional item scores 2; all others score 0.
 */
function answerAqChild(Assessment $draft, int $itemsScoringThree, bool $addTwo = false): void
{
    $draft->instrumentVersion->items()->get()->values()->each(function (ChecklistItem $item, int $index) use ($draft, $itemsScoringThree, $addTwo): void {
        $agreeHigh = $item->scoring_direction === ScoringDirection::Agree;
        $answer = match (true) {
            $index < $itemsScoringThree => $agreeHigh ? LikertAnswer::DefinitelyAgree : LikertAnswer::DefinitelyDisagree,
            $addTwo && $index === $itemsScoringThree => $agreeHigh ? LikertAnswer::SlightlyAgree : LikertAnswer::SlightlyDisagree,
            default => $agreeHigh ? LikertAnswer::DefinitelyDisagree : LikertAnswer::DefinitelyAgree,
        };

        app(SaveScreeningAnswer::class)->handle($draft, $item->id, $answer);
    });
}

test('the AQ-Child keeps exactly the 41 items retained in the validation study, in order, with their original numbers and Malay wording', function () {
    $items = $this->aqChild->items()->get();
    $retained = array_values(array_diff(range(1, 50), AqChild::EXCLUDED_ITEMS));

    expect($items)->toHaveCount(41)
        ->and($items->pluck('item_number')->all())->toBe(range(1, 41))
        ->and($items->pluck('source_item_number')->all())->toBe($retained)
        ->and($items->pluck('source_item_number')->intersect(AqChild::EXCLUDED_ITEMS))->toBeEmpty()
        ->and($items->pluck('question_text')->all())->toBe(array_values(AqChild::items()))
        ->and($items->firstWhere('source_item_number', 25)->question_text)->toBe('Anak anda tidak berasa kecewa sekiranya rutin hariannya terganggu.')
        ->and($items->firstWhere('source_item_number', 46)->question_text)->toBe('Situasi baru membuat anak anda cemas.')
        ->and($this->aqChild->scoring_config)->toMatchArray(['cut_off' => 63, 'max_score' => 123])
        ->and([$this->aqChild->min_age_months, $this->aqChild->max_age_months])->toBe([72, 155])
        ->and($this->aqChild->status)->toBe(VersionStatus::Draft);
});

test('re-seeding corrects the truncated item 46 in a draft but never touches a published version', function () {
    $item46 = fn () => $this->aqChild->items()->where('source_item_number', 46)->first();
    $item46()->update(['question_text' => 'tuasi baru membuat anak anda cemas.']);

    $this->seed(KnowledgeBaseSeeder::class);
    expect($item46()->question_text)->toBe('Situasi baru membuat anak anda cemas.');

    activateAqChild($this->aqChild);
    $published = $this->aqChild->items()->where('source_item_number', 46)->first()->question_text;
    $this->seed(KnowledgeBaseSeeder::class);

    expect($item46()->question_text)->toBe($published);
});

test('the seeded draft carries the ARC scoring direction of each original item and passes validation', function () {
    $items = $this->aqChild->items()->get();

    expect($items->mapWithKeys(fn (ChecklistItem $item) => [$item->source_item_number => $item->scoring_direction])->all())->toEqual(AqChild::scoringDirections())
        ->and(app(InstrumentVersionValidator::class)->problems($this->aqChild))->toBe([]);
});

test('the AQ-Child cannot be activated while any item has no scoring direction', function () {
    $this->aqChild->items()->where('item_number', 41)->update(['scoring_direction' => null]);

    expect(fn () => app(ActivateInstrumentVersion::class)->handle($this->aqChild, User::factory()->admin()->create()))
        ->toThrow(ValidationException::class, 'Scoring direction is missing for 1 items (41)');

    expect($this->aqChild->refresh()->status)->toBe(VersionStatus::Draft);
});

test('while the AQ-Child is not active, a school-age child is told it is not available and cannot start it', function () {
    [$parent, $child] = parentWithChild(96);

    Livewire::actingAs($parent)->test(ScreeningOverview::class)
        ->assertSee('The AQ-Child is not available yet')
        ->assertDontSee('Start screening');

    app(StartScreening::class)->handle($parent, $child, InstrumentVersion::AQ_CHILD);
})->throws(ValidationException::class);

test('only children aged 6 to 12 years can start the AQ-Child', function (int $ageInMonths, bool $accepted) {
    activateAqChild($this->aqChild);
    [$parent, $child] = parentWithChild($ageInMonths);

    $start = fn () => app(StartScreening::class)->handle($parent, $child, InstrumentVersion::AQ_CHILD);

    $accepted ? expect($start()->instrumentVersion->code)->toBe(InstrumentVersion::AQ_CHILD) : expect($start)->toThrow(ValidationException::class);
})->with([
    'five years eleven months' => [71, false],
    'six years' => [72, true],
    'twelve years eleven months' => [155, true],
    'thirteen years' => [156, false],
]);

test('a parent of a school-age child starts the AQ-Child from the screening page, whatever the interface language', function (string $locale) {
    activateAqChild($this->aqChild);
    [$parent, $child] = parentWithChild(96);
    app()->setLocale($locale);

    Livewire::actingAs($parent)->test(ScreeningOverview::class)
        ->assertSee('AQ-Child')
        ->set('confirmed', true)
        ->call('start')
        ->assertHasNoErrors();

    expect($child->assessments()->inProgress()->first()->instrumentVersion->code)->toBe(InstrumentVersion::AQ_CHILD);
})->with(['en', 'ms']);

test('AQ-Child answers are saved as the parent goes and the questionnaire resumes at the first unanswered item', function () {
    activateAqChild($this->aqChild);
    [$parent, $child] = parentWithChild(96);
    $draft = app(StartScreening::class)->handle($parent, $child, InstrumentVersion::AQ_CHILD);

    Livewire::actingAs($parent)->test(ScreeningQuestionnaire::class, ['assessment' => $draft])
        ->assertSee(AqChild::items()[1])
        ->assertSeeInOrder(['Sangat Setuju', 'Setuju', 'Tidak Setuju', 'Sangat Tidak Setuju'])
        ->call('answer', LikertAnswer::SlightlyAgree->value)
        ->call('answer', LikertAnswer::DefinitelyDisagree->value)
        ->assertSet('position', 2);

    Livewire::actingAs($parent)->test(ScreeningQuestionnaire::class, ['assessment' => $draft->refresh()])
        ->assertSet('position', 2)
        ->call('answer', AnswerValue::Yes->value)
        ->assertHasErrors('value');

    expect($draft->responses()->pluck('likert_answer')->all())->toBe([LikertAnswer::SlightlyAgree, LikertAnswer::DefinitelyDisagree]);
});

test('the AQ-Child total is the sum of item scores and is compared with the configured cut-off of 63', function (int $itemsScoringThree, bool $addTwo, int $expectedTotal, bool $reached) {
    activateAqChild($this->aqChild);
    [$parent, $child] = parentWithChild(96);
    $draft = app(StartScreening::class)->handle($parent, $child, InstrumentVersion::AQ_CHILD);

    answerAqChild($draft, $itemsScoringThree, $addTwo);
    $result = app(CompleteScreening::class)->handle($parent, $draft)->refresh();

    expect($result->total_score)->toBe($expectedTotal)
        ->and($result->reachedAqCutOff())->toBe($reached)
        ->and($result->result_snapshot['aq'])->toMatchArray(['cut_off' => 63, 'max_score' => 123])
        ->and($result->risk_level)->toBeNull()
        ->and($result->outcome)->toBeNull()
        ->and($result->rule_set_id)->toBeNull()
        ->and($result->responses()->sum('item_score'))->toBe($expectedTotal);
})->with([
    'one below the cut-off' => [20, true, 62, false],
    'exactly the cut-off' => [21, false, 63, true],
]);

test('answering every item the same way scores only the items keyed in that direction', function (LikertAnswer $answer, int $expectedTotal, bool $reached) {
    activateAqChild($this->aqChild);
    [$parent, $child] = parentWithChild(96);
    $draft = app(StartScreening::class)->handle($parent, $child, InstrumentVersion::AQ_CHILD);

    $draft->instrumentVersion->items()->get()->each(fn (ChecklistItem $item) => app(SaveScreeningAnswer::class)->handle($draft, $item->id, $answer));
    $result = app(CompleteScreening::class)->handle($parent, $draft)->refresh();

    expect($result->total_score)->toBe($expectedTotal)->and($result->reachedAqCutOff())->toBe($reached);
})->with([
    'all Sangat Setuju: 19 agree-keyed items × 3' => [LikertAnswer::DefinitelyAgree, 57, false],
    'all Setuju: 19 × 2 + 22 × 1' => [LikertAnswer::SlightlyAgree, 60, false],
    'all Tidak Setuju: 19 × 1 + 22 × 2' => [LikertAnswer::SlightlyDisagree, 63, true],
    'all Sangat Tidak Setuju: 22 disagree-keyed items × 3' => [LikertAnswer::DefinitelyDisagree, 66, true],
]);

test('an AQ-Child screening cannot be submitted with an unanswered item', function () {
    activateAqChild($this->aqChild);
    [$parent, $child] = parentWithChild(96);
    $draft = app(StartScreening::class)->handle($parent, $child, InstrumentVersion::AQ_CHILD);

    app(SaveScreeningAnswer::class)->handle($draft, $draft->instrumentVersion->items()->first()->id, LikertAnswer::SlightlyAgree);

    app(CompleteScreening::class)->handle($parent, $draft);
})->throws(ValidationException::class, 'Please answer every question before submitting.');

test('an AQ-Child result page shows the score, the cut-off and the screening disclaimer, without an M-CHAT-R risk level', function () {
    activateAqChild($this->aqChild);
    [$parent, $child] = parentWithChild(96);
    $draft = app(StartScreening::class)->handle($parent, $child, InstrumentVersion::AQ_CHILD);
    answerAqChild($draft, 21);
    $result = app(CompleteScreening::class)->handle($parent, $draft);

    $this->actingAs($parent)->get(route('assessments.show', $result))
        ->assertOk()
        ->assertSeeText('63/123')
        ->assertSee('At or above the cut-off')
        ->assertSee('This is not a diagnosis')
        ->assertDontSee('Medium risk');
});

test('the English AQ-Child has the same 41 items, numbers and scoring directions as the Malay one, in the English wording of the form', function () {
    $malay = $this->aqChild->items()->get();
    $english = $this->aqChildEnglish->items()->get();

    expect($english->pluck('source_item_number')->all())->toBe($malay->pluck('source_item_number')->all())
        ->and($english->pluck('scoring_direction')->all())->toBe($malay->pluck('scoring_direction')->all())
        ->and($english->pluck('question_text')->all())->toBe(array_values(AqChild::englishItems()))
        ->and($english->firstWhere('source_item_number', 1)->question_text)->toBe('S/he prefers to do things with others rather than on her/his own.')
        ->and($english->firstWhere('source_item_number', 46)->question_text)->toBe('New situations make him/her anxious.')
        ->and($this->aqChildEnglish->scoring_config)->toBe($this->aqChild->scoring_config)
        ->and($this->aqChildEnglish->status)->toBe(VersionStatus::Draft)
        ->and(app(InstrumentVersionValidator::class)->problems($this->aqChildEnglish))->toBe([]);
});

test('both AQ-Child languages can be active together, and the parent starts the one they choose', function (string $language, string $firstStatement, string $firstLabel) {
    activateAqChild($this->aqChild);
    activateAqChild($this->aqChildEnglish);
    [$parent, $child] = parentWithChild(96);

    Livewire::actingAs($parent)->test(ScreeningOverview::class)
        ->set('language', $language)
        ->set('confirmed', true)
        ->call('start')
        ->assertHasNoErrors();

    $draft = $child->assessments()->inProgress()->firstOrFail();

    expect($draft->instrumentVersion->language)->toBe($language);

    Livewire::actingAs($parent)->test(ScreeningQuestionnaire::class, ['assessment' => $draft])
        ->assertSee($firstStatement)
        ->assertSee($firstLabel);
})->with([
    'English' => ['en', 'S/he prefers to do things with others rather than on her/his own.', 'Definitely Disagree'],
    'Bahasa Melayu' => ['ms', 'Anak anda lebih suka melakukan perkara dengan orang lain', 'Sangat Tidak Setuju'],
]);

test('the AQ-Child language offered follows the active versions and an inactive language is refused', function () {
    activateAqChild($this->aqChild);
    [$parent] = parentWithChild(96);
    app()->setLocale('en');

    Livewire::actingAs($parent)->test(ScreeningOverview::class)
        ->assertSet('language', 'ms')
        ->set('language', 'en')
        ->set('confirmed', true)
        ->call('start')
        ->assertHasErrors('language');
});

test('an English AQ-Child result is scored like the Malay one and its result page names the language', function () {
    activateAqChild($this->aqChildEnglish);
    [$parent, $child] = parentWithChild(96);
    $draft = app(StartScreening::class)->handle($parent, $child, InstrumentVersion::AQ_CHILD, 'en');
    answerAqChild($draft, 21);
    $result = app(CompleteScreening::class)->handle($parent, $draft)->refresh();

    expect($result->total_score)->toBe(63)
        ->and($result->reachedAqCutOff())->toBeTrue()
        ->and($result->result_snapshot['instrument']['language'])->toBe('en');

    $this->actingAs($parent)->get(route('assessments.show', $result))
        ->assertOk()
        ->assertSee('English')
        ->assertSeeText('63/123');
});
