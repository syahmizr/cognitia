<?php

use App\Actions\Screening\StartScreening;
use App\Enums\AnswerValue;
use App\Enums\VersionStatus;
use App\Livewire\Screening\ScreeningQuestionnaire;
use App\Models\InstrumentVersion;
use App\Support\Mchat;
use Database\Seeders\KnowledgeBaseSeeder;
use Livewire\Livewire;

test('the seeder publishes the official M-CHAT-R items in order with the official risk answers', function () {
    $this->seed(KnowledgeBaseSeeder::class);

    $instrument = InstrumentVersion::active(InstrumentVersion::MCHAT_R, 'ms');
    $items = $instrument->items()->get();

    expect($instrument->version_label)->toBe(Mchat::OFFICIAL_VERSION_LABEL)
        ->and($instrument->permission_reference)->toBe(Mchat::PERMISSION_REFERENCE)
        ->and($instrument->instructions)->toBe(Mchat::INSTRUCTIONS)
        ->and($items->pluck('item_number')->all())->toBe(range(1, 20))
        ->and($items->pluck('question_text')->all())->toBe(array_column(Mchat::officialItems(), 0))
        ->and($items->filter(fn ($item) => $item->risk_answer === AnswerValue::Yes)->pluck('item_number')->values()->all())->toBe([2, 5, 12]);
});

test('seeding retires an earlier active version instead of editing it, and is idempotent', function () {
    $placeholder = InstrumentVersion::factory()->active()->withItems()->create(['language' => 'ms']);
    $originalText = $placeholder->items()->first()->question_text;

    $this->seed(KnowledgeBaseSeeder::class);
    $this->seed(KnowledgeBaseSeeder::class);

    expect($placeholder->refresh()->status)->toBe(VersionStatus::Retired)
        ->and($placeholder->items()->first()->question_text)->toBe($originalText)
        ->and(InstrumentVersion::where('version_label', Mchat::OFFICIAL_VERSION_LABEL)->count())->toBe(1);
});

test('the questionnaire shows the official wording and example for the current item', function () {
    $this->seed(KnowledgeBaseSeeder::class);
    [$parent, $child] = parentWithChild(22);
    $draft = app(StartScreening::class)->handle($parent, $child, InstrumentVersion::MCHAT_R, 'ms');
    [$question, $example] = Mchat::officialItems()[1];

    Livewire::actingAs($parent)->test(ScreeningQuestionnaire::class, ['assessment' => $draft])
        ->assertSee($question)
        ->assertSee($example)
        ->assertSee(Mchat::COPYRIGHT_NOTICE);
});
