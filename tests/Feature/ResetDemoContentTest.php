<?php

use App\Actions\KnowledgeBase\ActivateInstrumentVersion;
use App\Enums\AssessmentStatus;
use App\Models\Assessment;
use App\Models\ChildInvitation;
use App\Models\ChildProfile;
use App\Models\InstrumentVersion;
use App\Models\User;
use Database\Seeders\KnowledgeBaseSeeder;

/**
 * Activate the AQ-Child instrument alongside the usual M-CHAT-R/F knowledge base, since
 * the aqparent demonstration family needs both.
 */
function activeKnowledgeBaseWithAqChild(): void
{
    activeKnowledgeBase();
    test()->seed(KnowledgeBaseSeeder::class);

    app(ActivateInstrumentVersion::class)->handle(
        InstrumentVersion::query()->where('code', InstrumentVersion::AQ_CHILD)->firstOrFail(),
        User::factory()->admin()->create(['email' => 'temp-activator@cognitia.test']),
    );
}

test('it rebuilds every demonstration account from scratch', function () {
    activeKnowledgeBaseWithAqChild();

    test()->artisan('cognitia:reset-demo-content', ['--force' => true])->assertSuccessful();

    $parent = User::query()->where('email', 'parent@cognitia.test')->sole();
    $adam = ChildProfile::query()->where('display_name', 'Adam')->sole();

    expect($parent->isParentOf($adam))->toBeTrue()
        ->and($adam->assessments()->count())->toBe(1)
        ->and($adam->assessments()->sole()->status)->toBe(AssessmentStatus::Completed)
        ->and($adam->observationReports()->count())->toBe(3)
        ->and($adam->appointments()->count())->toBe(1)
        ->and(User::query()->where('email', 'educator@cognitia.test')->sole()->isMemberOf($adam))->toBeTrue()
        ->and(User::query()->where('email', 'caregiver@cognitia.test')->sole()->isMemberOf($adam))->toBeTrue()
        ->and(ChildInvitation::query()->where('email', 'observer@cognitia.test')->sole()->isAcceptable())->toBeTrue();

    $aqParent = User::query()->where('email', 'aqparent@cognitia.test')->sole();
    $aina = ChildProfile::query()->where('display_name', 'Aina')->sole();

    expect($aqParent->isParentOf($aina))->toBeTrue()
        ->and($aina->assessments()->sole()->instrumentVersion->code)->toBe(InstrumentVersion::AQ_CHILD)
        ->and($aina->assessments()->sole()->status)->toBe(AssessmentStatus::Completed);

    $twinsParent = User::query()->where('email', 'twins@cognitia.test')->sole();

    expect($twinsParent->activeMemberships()->where('role', 'parent')->count())->toBe(2)
        ->and(ChildProfile::query()->where('display_name', 'Hana')->exists())->toBeTrue()
        ->and(ChildProfile::query()->where('display_name', 'Hani')->exists())->toBeTrue();
});

test('it discards stray content left behind by testing through the account', function () {
    activeKnowledgeBaseWithAqChild();
    test()->artisan('cognitia:reset-demo-content', ['--force' => true])->assertSuccessful();

    $twinsParent = User::query()->where('email', 'twins@cognitia.test')->sole();
    ChildProfile::factory()->agedMonths(22)->withParent($twinsParent)->create(['display_name' => 'Iman']);

    $adam = ChildProfile::query()->where('display_name', 'Adam')->sole();
    $adam->assessments()->create([
        'completed_by_user_id' => User::query()->where('email', 'parent@cognitia.test')->value('id'),
        'instrument_version_id' => $adam->assessments()->sole()->instrument_version_id,
        'status' => AssessmentStatus::InProgress,
        'child_age_months' => $adam->ageInMonths(),
        'started_at' => now(),
    ]);

    expect(ChildProfile::query()->where('display_name', 'Iman')->exists())->toBeTrue()
        ->and(Assessment::query()->where('child_profile_id', $adam->id)->count())->toBe(2);

    test()->artisan('cognitia:reset-demo-content', ['--force' => true])->assertSuccessful();

    $rebuiltAdam = ChildProfile::query()->where('display_name', 'Adam')->sole();

    expect(ChildProfile::query()->where('display_name', 'Iman')->exists())->toBeFalse()
        ->and(User::query()->where('email', 'twins@cognitia.test')->sole()->activeMemberships()->where('role', 'parent')->count())->toBe(2)
        ->and(Assessment::query()->where('child_profile_id', $rebuiltAdam->id)->count())->toBe(1);
});

test('it never touches the administrator account', function () {
    activeKnowledgeBaseWithAqChild();
    $admin = User::factory()->admin()->create(['email' => 'admin@cognitia.test']);

    test()->artisan('cognitia:reset-demo-content', ['--force' => true])->assertSuccessful();

    expect(User::query()->where('email', 'admin@cognitia.test')->sole()->id)->toBe($admin->id);
});

test('running it twice leaves exactly one of each demonstration account', function () {
    activeKnowledgeBaseWithAqChild();

    test()->artisan('cognitia:reset-demo-content', ['--force' => true])->assertSuccessful();
    test()->artisan('cognitia:reset-demo-content', ['--force' => true])->assertSuccessful();

    expect(User::query()->where('email', 'parent@cognitia.test')->count())->toBe(1)
        ->and(User::query()->where('email', 'aqparent@cognitia.test')->count())->toBe(1)
        ->and(User::query()->where('email', 'twins@cognitia.test')->count())->toBe(1)
        ->and(ChildProfile::query()->where('display_name', 'Adam')->count())->toBe(1);
});
