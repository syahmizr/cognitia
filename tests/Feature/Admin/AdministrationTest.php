<?php

use App\Enums\VersionStatus;
use App\Livewire\Admin\AuditLogIndex;
use App\Livewire\Admin\ObservationPromptIndex;
use App\Livewire\Admin\ShowInstrument;
use App\Livewire\Admin\UserIndex;
use App\Livewire\Screening\ScreeningOverview;
use App\Models\AuditLog;
use App\Models\ObservationPrompt;
use App\Models\User;
use Livewire\Livewire;

test('the user list can be searched and filtered by role and status', function () {
    [$parent] = parentWithChild();
    $suspended = User::factory()->create(['name' => 'Zara Suspended', 'suspended_at' => now()]);

    Livewire::actingAs(User::factory()->admin()->create())->test(UserIndex::class)
        ->set('role', 'parent')
        ->assertSee($parent->email)
        ->assertDontSee($suspended->email)
        ->set('role', '')
        ->set('status', 'suspended')
        ->assertSee($suspended->email)
        ->assertDontSee($parent->email)
        ->set('status', '')
        ->set('search', 'Zara')
        ->assertSee($suspended->email)
        ->assertDontSee($parent->email);
});

test('the user list never shows which child an account is linked to', function () {
    [, $child] = parentWithChild();

    Livewire::actingAs(User::factory()->admin()->create())->test(UserIndex::class)
        ->assertDontSee($child->display_name);
});

test('the audit log records actions and can be filtered', function () {
    [, $child] = parentWithChild();
    AuditLog::record('child.created', $child, $child->id);
    AuditLog::record('rule_set.activated');

    Livewire::actingAs(User::factory()->admin()->create())->test(AuditLogIndex::class)
        ->assertSee('child.created')
        ->assertSee('rule_set.activated')
        ->set('category', 'rule_set')
        ->assertSee('rule_set.activated')
        ->assertDontSee('child.created');
});

test('an administrator can create, edit and hide observation prompts', function () {
    $admin = User::factory()->admin()->create();

    Livewire::actingAs($admin)->test(ObservationPromptIndex::class)
        ->call('create')
        ->set('area', 'Play')
        ->set('prompt', 'How did the child play?')
        ->call('save')
        ->assertHasNoErrors();

    $prompt = ObservationPrompt::sole();

    Livewire::actingAs($admin)->test(ObservationPromptIndex::class)
        ->call('edit', $prompt->id)
        ->set('prompt', 'How did the child play today?')
        ->call('save')
        ->call('toggleActive', $prompt->id);

    expect($prompt->refresh())
        ->prompt->toBe('How did the child play today?')
        ->is_active->toBeFalse();
});

test('an observation prompt requires an area and a prompt', function () {
    Livewire::actingAs(User::factory()->admin()->create())->test(ObservationPromptIndex::class)
        ->call('create')
        ->call('save')
        ->assertHasErrors(['area', 'prompt']);
});

test('retiring the active instrument makes screening unavailable', function () {
    [$instrument] = activeKnowledgeBase();
    [$parent] = parentWithChild(22);

    Livewire::actingAs(User::factory()->admin()->create())->test(ShowInstrument::class, ['instrumentVersion' => $instrument])
        ->call('retire');

    expect($instrument->refresh()->status)->toBe(VersionStatus::Retired);

    Livewire::actingAs($parent)->test(ScreeningOverview::class)
        ->assertSee('Screening is not available')
        ->set('confirmed', true)
        ->call('start')
        ->assertHasErrors('screening');
});

test('permission can be recorded on the active version while its content stays frozen', function () {
    [$instrument] = activeKnowledgeBase();

    Livewire::actingAs(User::factory()->admin()->create())->test(ShowInstrument::class, ['instrumentVersion' => $instrument])
        ->set('permissionReference', 'Email from rights holder, 1 Nov 2026')
        ->call('savePermission')
        ->assertHasNoErrors()
        ->set('instructions', 'Changed')
        ->call('saveInstructions')
        ->assertForbidden();

    expect($instrument->refresh()->permission_reference)->toBe('Email from rights holder, 1 Nov 2026')
        ->and($instrument->instructions)->not->toBe('Changed')
        ->and(AuditLog::where('action', 'instrument.permission_recorded')->exists())->toBeTrue();
});

test('non-administrators cannot open the user list or audit log', function () {
    [$parent] = parentWithChild();

    $this->actingAs($parent)->get(route('admin.users.index'))->assertForbidden();
    $this->actingAs($parent)->get(route('admin.audit-log'))->assertForbidden();
    $this->actingAs($parent)->get(route('admin.observation-prompts'))->assertForbidden();
});

test('audit entries read as plain sentences, and unknown codes still read sensibly', function () {
    [, $child] = parentWithChild();
    AuditLog::record('child.created', $child, $child->id);
    AuditLog::record('custom.thing_happened');

    Livewire::actingAs(User::factory()->admin()->create())->test(AuditLogIndex::class)
        ->assertSee('created a child profile')
        ->assertSee('Child profile #'.$child->id)
        ->assertSee('custom thing happened');
});
