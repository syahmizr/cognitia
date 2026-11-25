<?php

use App\Actions\Screening\CompleteScreening;
use App\Actions\Screening\SaveScreeningAnswer;
use App\Actions\Screening\StartScreening;
use App\Enums\AnswerValue;
use App\Enums\LikertAnswer;
use App\Enums\RiskLevel;
use App\Enums\VersionStatus;
use App\Livewire\Screening\ScreeningOverview;
use App\Livewire\Screening\ScreeningQuestionnaire;
use App\Models\InstrumentVersion;
use App\Support\Mchat;
use Database\Seeders\KnowledgeBaseSeeder;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;

beforeEach(function () {
    $this->seed(KnowledgeBaseSeeder::class);
});

test('the official English M-CHAT-R is published beside the Malay version with the same items, order and scoring', function () {
    $malay = InstrumentVersion::active(InstrumentVersion::MCHAT_R, 'ms');
    $english = InstrumentVersion::active(InstrumentVersion::MCHAT_R, 'en');
    $englishItems = $english->items()->get();

    expect($english->version_label)->toBe(Mchat::ENGLISH_VERSION_LABEL)
        ->and($english->instructions)->toBe(Mchat::ENGLISH_INSTRUCTIONS)
        ->and($englishItems->pluck('item_number')->all())->toBe(range(1, 20))
        ->and($englishItems->pluck('question_text')->all())->toBe(array_column(Mchat::officialEnglishItems(), 0))
        ->and($englishItems->pluck('example_text')->all())->toBe(array_column(Mchat::officialEnglishItems(), 1))
        ->and($englishItems->pluck('risk_answer')->all())->toBe($malay->items()->pluck('risk_answer')->all())
        ->and($malay->status)->toBe(VersionStatus::Active)
        ->and($malay->items()->pluck('question_text')->all())->toBe(array_column(Mchat::officialItems(), 0));
});

test('an English screening keeps its English questions and is scored exactly like the Malay version', function () {
    [$parent, $englishChild] = parentWithChild(22);
    [$otherParent, $malayChild] = parentWithChild(22);

    $englishDraft = app(StartScreening::class)->handle($parent, $englishChild, InstrumentVersion::MCHAT_R, 'en');
    $malayDraft = app(StartScreening::class)->handle($otherParent, $malayChild, InstrumentVersion::MCHAT_R, 'ms');

    foreach ([[$englishDraft, $parent], [$malayDraft, $otherParent]] as [$draft, $user]) {
        foreach (answersWithRiskItems($draft->instrumentVersion, [2, 5, 7, 9]) as $itemId => $answer) {
            app(SaveScreeningAnswer::class)->handle($draft, $itemId, AnswerValue::from($answer));
        }
        app(CompleteScreening::class)->handle($user, $draft);
    }

    $english = $englishDraft->refresh();
    $malay = $malayDraft->refresh();

    expect($english->instrumentVersion->language)->toBe('en')
        ->and($english->result_snapshot['instrument']['language'])->toBe('en')
        ->and($english->total_score)->toBe(4)->and($malay->total_score)->toBe(4)
        ->and($english->risk_level)->toBe(RiskLevel::Medium)->and($malay->risk_level)->toBe(RiskLevel::Medium)
        ->and($english->outcome)->toBe($malay->outcome)
        ->and($english->result_snapshot['failed_items'])->toBe($malay->result_snapshot['failed_items']);
});

test('the questionnaire shows the chosen language with matching answer words, even when the interface language differs', function () {
    [$parent, $child] = parentWithChild(22);
    $draft = app(StartScreening::class)->handle($parent, $child, InstrumentVersion::MCHAT_R, 'en');

    app()->setLocale('ms');

    Livewire::actingAs($parent)->test(ScreeningQuestionnaire::class, ['assessment' => $draft])
        ->assertSee(Mchat::officialEnglishItems()[1][0])
        ->assertDontSee(Mchat::officialItems()[1][0])
        ->assertSeeInOrder(['Yes', 'No'])
        ->assertDontSee('>Ya<', false);
});

test('the parent picks the questionnaire language before starting, and only an active language is accepted', function () {
    [$parent, $child] = parentWithChild(22);

    Livewire::actingAs($parent)->test(ScreeningOverview::class)
        ->assertSee('Questionnaire language')
        ->set('language', 'xx')
        ->set('confirmed', true)
        ->call('start')
        ->assertHasErrors('language');

    Livewire::actingAs($parent)->test(ScreeningOverview::class)
        ->set('language', 'en')
        ->set('confirmed', true)
        ->call('start');

    expect($child->assessments()->inProgress()->first()->instrumentVersion->language)->toBe('en');
});

test('a yes/no screening refuses an agreement-scale answer', function () {
    [$parent, $child] = parentWithChild(22);
    $draft = app(StartScreening::class)->handle($parent, $child, InstrumentVersion::MCHAT_R, 'ms');

    app(SaveScreeningAnswer::class)->handle($draft, $draft->instrumentVersion->items()->first()->id, LikertAnswer::DefinitelyAgree);
})->throws(ValidationException::class);
