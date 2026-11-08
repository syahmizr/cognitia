<?php

use App\Enums\VersionStatus;
use App\Livewire\Admin\InstrumentIndex;
use App\Livewire\Admin\RuleSetIndex;
use App\Livewire\Admin\ShowInstrument;
use App\Livewire\Admin\ShowRuleSet;
use App\Models\InstrumentVersion;
use App\Models\RuleCondition;
use App\Models\RuleSet;
use App\Models\User;
use Livewire\Livewire;

test('non-administrators cannot open the administration area', function () {
    [$parent] = parentWithChild();

    $this->actingAs($parent)->get(route('admin.dashboard'))->assertForbidden();
    $this->actingAs($parent)->get(route('admin.rule-sets.index'))->assertForbidden();
});

test('the administrator dashboard shows only aggregate statistics', function () {
    [, $child] = parentWithChild();

    $this->actingAs(User::factory()->admin()->create())
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertDontSee($child->display_name);
});

test('an administrator can draft, edit and activate a new instrument version', function () {
    $admin = User::factory()->admin()->create();
    [$active] = activeKnowledgeBase();

    Livewire::actingAs($admin)->test(InstrumentIndex::class)
        ->call('prepareDraft', $active->id)
        ->set('versionLabel', 'Malay v2 official')
        ->call('createDraft')
        ->assertHasNoErrors();

    $draft = InstrumentVersion::where('version_label', 'Malay v2 official')->sole();
    $item = $draft->items()->where('item_number', 1)->sole();

    Livewire::actingAs($admin)->test(ShowInstrument::class, ['instrumentVersion' => $draft])
        ->call('editItem', $item->id)
        ->set('questionText', 'Verbatim item one')
        ->call('saveItem')
        ->call('activate')
        ->assertHasNoErrors();

    expect($draft->refresh()->status)->toBe(VersionStatus::Active)
        ->and($active->refresh()->status)->toBe(VersionStatus::Retired)
        ->and($item->refresh()->question_text)->toBe('Verbatim item one')
        ->and($active->items()->where('item_number', 1)->sole()->question_text)->not->toBe('Verbatim item one');
});

test('items of a published instrument version cannot be edited', function () {
    [$active] = activeKnowledgeBase();

    $active->items()->first()->update(['question_text' => 'changed']);
})->throws(LogicException::class);

test('a draft rule set with overlapping rules cannot be activated', function () {
    $admin = User::factory()->admin()->create();
    [, $active] = activeKnowledgeBase();

    Livewire::actingAs($admin)->test(RuleSetIndex::class)
        ->call('prepareDraft', $active->id)
        ->set('versionLabel', 'v1.1')
        ->call('createDraft');

    $draft = RuleSet::where('version_label', 'v1.1')->sole();
    RuleCondition::query()
        ->whereHas('rule', fn ($query) => $query->where('rule_set_id', $draft->id)->where('code', 'R4-HIGH'))
        ->update(['value_min' => 7]);

    Livewire::actingAs($admin)->test(ShowRuleSet::class, ['ruleSet' => $draft])
        ->call('activate')
        ->assertHasErrors('rule_set');

    expect($draft->refresh()->status)->toBe(VersionStatus::Draft)
        ->and($active->refresh()->status)->toBe(VersionStatus::Active);
});

test('a valid draft rule set can be activated and retires the previous one', function () {
    $admin = User::factory()->admin()->create();
    [, $active] = activeKnowledgeBase();

    Livewire::actingAs($admin)->test(RuleSetIndex::class)
        ->call('prepareDraft', $active->id)
        ->set('versionLabel', 'v1.1')
        ->call('createDraft');

    $draft = RuleSet::where('version_label', 'v1.1')->sole();

    Livewire::actingAs($admin)->test(ShowRuleSet::class, ['ruleSet' => $draft])
        ->call('activate')
        ->assertHasNoErrors();

    expect($draft->refresh()->status)->toBe(VersionStatus::Active)
        ->and($draft->approved_by_user_id)->toBe($admin->id)
        ->and($active->refresh()->status)->toBe(VersionStatus::Retired);
});
