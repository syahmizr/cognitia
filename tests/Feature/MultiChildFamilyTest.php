<?php

use App\Actions\Children\CreateChildProfile;
use App\Actions\Children\SwitchChild;
use App\Actions\KnowledgeBase\ActivateInstrumentVersion;
use App\Actions\Members\RevokeMembership;
use App\Enums\ChildMemberRole;
use App\Enums\ObservationEnvironment;
use App\Livewire\Child\EditChild;
use App\Livewire\Dashboard;
use App\Livewire\Family\FamilyOverview;
use App\Livewire\Invitations\ReviewInvitation;
use App\Livewire\Observations\CreateObservation;
use App\Models\Appointment;
use App\Models\AuditLog;
use App\Models\ChildInvitation;
use App\Models\ChildMember;
use App\Models\ChildProfile;
use App\Models\InstrumentVersion;
use App\Models\ObservationReport;
use App\Models\User;
use App\Services\Reports\ChildReportBuilder;
use App\Services\Screening\ScreeningInstruments;
use Database\Seeders\KnowledgeBaseSeeder;
use Livewire\Livewire;

/**
 * Create a parent with two children of the given ages (in months).
 *
 * @return array{0: User, 1: ChildProfile, 2: ChildProfile}
 */
function parentWithTwoChildren(int $firstAge = 22, int $secondAge = 22): array
{
    [$parent, $first] = parentWithChild($firstAge);
    $second = ChildProfile::factory()->agedMonths($secondAge)->withParent($parent)->create();

    return [$parent->refresh(), $first, $second];
}

test('a parent with one child goes straight to that child\'s dashboard', function () {
    [$parent, $child] = parentWithChild();

    $this->actingAs($parent)->get(route('dashboard'))
        ->assertOk()
        ->assertSee($child->display_name);
});

test('a parent with only one child can still reach "add a child" from the dashboard', function () {
    [$parent] = parentWithChild();

    $this->actingAs($parent)->get(route('dashboard'))
        ->assertOk()
        ->assertSee(route('child.create'))
        ->assertSee(route('family.index'));
});

test('an observer can also reach "add a child" to start their own child\'s record', function () {
    [, $child] = parentWithChild();
    $observer = observerOf($child);

    $this->actingAs($observer)->get(route('dashboard'))
        ->assertOk()
        ->assertSee(route('child.create'));
});

test('an administrator never sees "add a child"', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->get(route('admin.dashboard'))
        ->assertOk()
        ->assertDontSee(route('child.create'));
});

test('a parent with two children starts at the family overview, which lists both', function () {
    [$parent, $first, $second] = parentWithTwoChildren();

    Livewire::actingAs($parent)->test(Dashboard::class)->assertRedirect(route('family.index'));

    $this->actingAs($parent)->get(route('family.index'))
        ->assertOk()
        ->assertSee($first->display_name)
        ->assertSee($second->display_name)
        ->assertSee(route('family.switch', $first))
        ->assertSee(route('family.switch', $second));
});

test('twins with the same date of birth get separate records', function () {
    $parent = User::factory()->create();
    $dateOfBirth = now()->subMonths(22)->toDateString();
    $create = app(CreateChildProfile::class);

    $first = $create->handle($parent, ['display_name' => 'Aisyah', 'date_of_birth' => $dateOfBirth]);
    $second = $create->handle($parent, ['display_name' => 'Aishah', 'date_of_birth' => $dateOfBirth]);

    expect($first->id)->not->toBe($second->id)
        ->and($parent->isParentOf($first))->toBeTrue()
        ->and($parent->isParentOf($second))->toBeTrue();

    $this->actingAs($parent)->post(route('family.switch', $second))->assertRedirect(route('dashboard'));
    Livewire::test(EditChild::class)->assertSet('display_name', 'Aishah');

    $this->post(route('family.switch', $first));
    Livewire::test(EditChild::class)->assertSet('display_name', 'Aisyah');
});

test('each child has independent M-CHAT-R screenings', function () {
    activeKnowledgeBase();
    [$parent, $first, $second] = parentWithTwoChildren();

    $firstResult = completedScreening($parent, $first, [2, 5, 12]);
    $secondDraft = draftScreening($parent, $second, [], 3);

    expect($first->assessments()->pluck('id')->all())->toBe([$firstResult->id])
        ->and($second->assessments()->pluck('id')->all())->toBe([$secondDraft->id])
        ->and($secondDraft->responses()->count())->toBe(3)
        ->and($firstResult->responses()->count())->toBe(20);

    $this->actingAs($parent)->post(route('family.switch', $second));
    $this->get(route('assessments.index'))->assertDontSee(route('assessments.show', $firstResult));
});

test('the screening instrument is chosen from each child\'s own age', function () {
    $this->seed(KnowledgeBaseSeeder::class);
    app(ActivateInstrumentVersion::class)->handle(
        InstrumentVersion::query()->where('code', InstrumentVersion::AQ_CHILD)->firstOrFail(),
        User::factory()->admin()->create(),
    );
    [, $toddler, $schoolChild] = parentWithTwoChildren(22, 98);
    $instruments = app(ScreeningInstruments::class);

    expect($instruments->codeForAge($toddler->ageInMonths()))->toBe(InstrumentVersion::MCHAT_R)
        ->and($instruments->codeForAge($schoolChild->ageInMonths()))->toBe(InstrumentVersion::AQ_CHILD);
});

test('observations stay with the child they were recorded for', function () {
    [$parent, $first, $second] = parentWithTwoChildren();
    $report = ObservationReport::factory()->create(['child_profile_id' => $first->id, 'content' => 'Lines up toy cars by colour.']);

    $this->actingAs($parent)->post(route('family.switch', $second));
    $this->get(route('observations.index'))->assertOk()->assertDontSee('Lines up toy cars by colour.');

    $this->post(route('family.switch', $first));
    $this->get(route('observations.index'))->assertSee('Lines up toy cars by colour.');
    expect($report->refresh()->child_profile_id)->toBe($first->id);
});

test('appointments stay with the child they were booked for', function () {
    [$parent, $first, $second] = parentWithTwoChildren();
    Appointment::factory()->create(['child_profile_id' => $first->id, 'provider' => 'Dr. Alpha']);
    Appointment::factory()->create(['child_profile_id' => $second->id, 'provider' => 'Dr. Beta']);

    $this->actingAs($parent)->post(route('family.switch', $second));
    $this->get(route('appointments.index'))->assertSee('Dr. Beta')->assertDontSee('Dr. Alpha');
});

test('each child\'s report holds only that child\'s records', function () {
    activeKnowledgeBase();
    [$parent, $first, $second] = parentWithTwoChildren();
    completedScreening($parent, $first, [2, 5]);

    $report = app(ChildReportBuilder::class)->build($second, $parent);

    expect($report['child']->id)->toBe($second->id)
        ->and($report['assessments'])->toBeEmpty();

    $this->actingAs($parent)->get(route('child.report.download', ['child' => $second->id]))->assertOk();

    expect(AuditLog::query()->where('action', 'report.downloaded')->sole()->child_profile_id)->toBe($second->id);
});

test('a parent switches between children and back', function () {
    [$parent, $first, $second] = parentWithTwoChildren();

    $this->actingAs($parent)->post(route('family.switch', $second))->assertRedirect(route('dashboard'));
    $this->get(route('dashboard'))->assertOk()->assertSee($second->display_name);
    expect(session(User::CURRENT_CHILD_SESSION_KEY))->toBe($second->id);

    $this->post(route('family.switch', $first));
    expect(session(User::CURRENT_CHILD_SESSION_KEY))->toBe($first->id);
});

test('an observer can open only the child they were invited to', function () {
    [, $invitedChild, $sibling] = parentWithTwoChildren();
    $observer = observerOf($invitedChild);
    $siblingReport = ObservationReport::factory()->create(['child_profile_id' => $sibling->id]);

    $this->actingAs($observer)->post(route('family.switch', $sibling))->assertForbidden();
    $this->get(route('observations.show', $siblingReport))->assertForbidden();
    // Assert on the sibling's own route, not their display name: two factory-generated
    // children can coincidentally share a first name, which would make this flaky.
    $this->get(route('family.index'))->assertDontSee(route('family.switch', $sibling));

    expect($observer->isMemberOf($sibling))->toBeFalse();
});

test('a caregiver invited separately to two children has two independent memberships', function () {
    [$parent, $first, $second] = parentWithTwoChildren();
    $caregiver = User::factory()->create(['email' => 'nenek@example.com']);
    ChildInvitation::factory()->withToken('first-token')->create(['child_profile_id' => $first->id, 'email' => 'nenek@example.com', 'role' => ChildMemberRole::Caregiver]);
    ChildInvitation::factory()->withToken('second-token')->create(['child_profile_id' => $second->id, 'email' => 'nenek@example.com', 'role' => ChildMemberRole::Caregiver]);

    foreach (['first-token', 'second-token'] as $token) {
        Livewire::actingAs($caregiver)->test(ReviewInvitation::class, ['token' => $token])
            ->set('acknowledged', true)
            ->call('accept')
            ->assertHasNoErrors();
    }

    expect($caregiver->refresh()->activeMemberships()->count())->toBe(2)
        ->and($caregiver->membershipFor($first)->id)->not->toBe($caregiver->membershipFor($second)->id);

    app(RevokeMembership::class)->handle($caregiver->membershipFor($first), $parent);

    expect($caregiver->refresh()->isMemberOf($first))->toBeFalse()
        ->and($caregiver->isMemberOf($second))->toBeTrue();
});

test('an account already linked to a child cannot accept a second invitation to it', function () {
    [, $child] = parentWithChild();
    $observer = observerOf($child);
    ChildInvitation::factory()->withToken('again-token')->create(['child_profile_id' => $child->id, 'email' => $observer->email]);

    Livewire::actingAs($observer)->test(ReviewInvitation::class, ['token' => 'again-token'])
        ->set('acknowledged', true)
        ->call('accept')
        ->assertHasErrors('invitation');

    expect($observer->activeMemberships()->count())->toBe(1);
});

test('revoked access to one child blocks that child but not the other', function () {
    [$parent, $first, $second] = parentWithTwoChildren();
    $caregiver = observerOf($first, ChildMemberRole::Caregiver);
    ChildMember::factory()->role(ChildMemberRole::Caregiver)->create(['child_profile_id' => $second->id, 'user_id' => $caregiver->id]);

    $this->actingAs($caregiver)->post(route('family.switch', $first));
    app(RevokeMembership::class)->handle($caregiver->refresh()->membershipFor($first), $parent);

    $this->post(route('family.switch', $first))->assertForbidden();
    $this->get(route('observations.index'))->assertOk();
    expect($caregiver->refresh()->activeMembership->child_profile_id)->toBe($second->id);
});

test('records of another family cannot be opened by changing the URL', function () {
    activeKnowledgeBase();
    [$parent] = parentWithTwoChildren();
    [$otherParent, $otherChild] = parentWithChild();
    $otherResult = completedScreening($otherParent, $otherChild, [2]);
    $otherReport = ObservationReport::factory()->create(['child_profile_id' => $otherChild->id]);

    $this->actingAs($parent)->post(route('family.switch', $otherChild))->assertForbidden();
    $this->get(route('assessments.show', $otherResult))->assertForbidden();
    $this->get(route('observations.show', $otherReport))->assertForbidden();
    $this->get(route('child.report.download', ['child' => $otherChild->id]))->assertForbidden();
});

test('opening a sibling\'s record by link makes that sibling the current child', function () {
    activeKnowledgeBase();
    [$parent, $first, $second] = parentWithTwoChildren();
    $firstResult = completedScreening($parent, $first, [2]);

    $this->actingAs($parent)->post(route('family.switch', $second));
    $this->get(route('assessments.show', $firstResult))->assertOk();

    expect(session(User::CURRENT_CHILD_SESSION_KEY))->toBe($first->id);
});

test('a page opened for one child keeps saving to that child after a switch in another tab', function () {
    [$parent, $first, $second] = parentWithTwoChildren();
    app(SwitchChild::class)->handle($parent, $first);

    $page = Livewire::actingAs($parent)->test(CreateObservation::class);

    app(SwitchChild::class)->handle($parent, $second);

    $page->set('observed_on', now()->subDay()->toDateString())
        ->set('environment', ObservationEnvironment::Home->value)
        ->set('content', 'Waved goodbye today.')
        ->call('save')
        ->assertHasNoErrors();

    expect(ObservationReport::sole()->child_profile_id)->toBe($first->id);
});

test('an observer\'s family card never shows screening results', function () {
    activeKnowledgeBase();
    [$parent, $child] = parentWithChild();
    completedScreening($parent, $child, [2, 5, 12]);
    $observer = observerOf($child);

    Livewire::actingAs($observer)->test(FamilyOverview::class)
        ->assertSee($child->display_name)
        ->assertDontSee(__('Latest result'));
});

test('adding a second child leaves the first child\'s completed screening unchanged', function () {
    activeKnowledgeBase();
    [$parent, $first] = parentWithChild();
    $result = completedScreening($parent, $first, [2, 5, 12]);
    $before = $result->only(['total_score', 'risk_level', 'outcome', 'result_snapshot', 'completed_at', 'updated_at']);

    app(CreateChildProfile::class)->handle($parent, ['display_name' => 'Second', 'date_of_birth' => now()->subMonths(30)->toDateString()]);

    expect($result->refresh()->only(array_keys($before)))->toEqual($before)
        ->and($result->child_profile_id)->toBe($first->id);
});
