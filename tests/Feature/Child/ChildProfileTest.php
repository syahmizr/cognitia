<?php

use App\Actions\Children\CreateChildProfile;
use App\Enums\ChildMemberRole;
use App\Enums\ConsentType;
use App\Livewire\Child\CreateChild;
use App\Livewire\Child\EditChild;
use App\Models\AuditLog;
use App\Models\ChildMember;
use App\Models\ChildProfile;
use App\Models\ConsentRecord;
use App\Models\ObservationReport;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;

test('the parent sees the child profile overview with observers and grouped recent activity', function () {
    [$parent, $child] = parentWithChild(22);
    $educator = observerOf($child);
    ObservationReport::factory()->create(['child_profile_id' => $child->id, 'observer_user_id' => $educator->id]);
    AuditLog::record('report.downloaded', $child, $child->id, [], $parent);
    AuditLog::record('report.downloaded', $child, $child->id, [], $parent);

    $this->actingAs($parent)->get(route('child.show'))
        ->assertOk()
        ->assertSee($child->display_name)
        ->assertSee($educator->name)
        ->assertSeeText('1 observation')
        ->assertSeeText('PDF report downloaded × 2');
});

test('observers cannot open the child profile overview', function () {
    [, $child] = parentWithChild(22);

    $this->actingAs(observerOf($child))->get(route('child.show'))->assertForbidden();
});

test('a user without a child can create a child profile and becomes its parent', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)->test(CreateChild::class)
        ->set('display_name', 'Adam')
        ->set('date_of_birth', now()->subMonths(20)->toDateString())
        ->set('consent', true)
        ->call('save')
        ->assertHasNoErrors()
        ->assertRedirect(route('dashboard'));

    $child = ChildProfile::sole();

    expect($user->refresh()->isParentOf($child))->toBeTrue()
        ->and(ConsentRecord::where('user_id', $user->id)->sole()->consent_type)->toBe(ConsentType::ParentDataProcessing);
});

test('a child profile cannot be created without parental consent', function () {
    Livewire::actingAs(User::factory()->create())->test(CreateChild::class)
        ->set('display_name', 'Adam')
        ->set('date_of_birth', now()->subMonths(20)->toDateString())
        ->call('save')
        ->assertHasErrors(['consent' => 'accepted']);

    expect(ChildProfile::count())->toBe(0);
});

test('a parent can open the form to add another child', function () {
    [$parent] = parentWithChild();

    Livewire::actingAs($parent)->test(CreateChild::class)->assertNoRedirect();
});

test('a parent can create a second child profile on the same account', function () {
    [$parent, $first] = parentWithChild();

    $second = app(CreateChildProfile::class)->handle($parent, [
        'display_name' => 'Second child',
        'date_of_birth' => now()->subMonths(20)->toDateString(),
    ]);

    expect($parent->isParentOf($first))->toBeTrue()
        ->and($parent->isParentOf($second))->toBeTrue()
        ->and($parent->activeMemberships()->count())->toBe(2);
});

test('an administrator cannot create a child profile', function () {
    app(CreateChildProfile::class)->handle(User::factory()->admin()->create(), [
        'display_name' => 'Child',
        'date_of_birth' => now()->subMonths(20)->toDateString(),
    ]);
})->throws(ValidationException::class);

test('the database rejects a second active link between the same account and child', function () {
    [, $child] = parentWithChild();
    $observer = observerOf($child);

    ChildMember::factory()->create([
        'child_profile_id' => $child->id,
        'user_id' => $observer->id,
    ]);
})->throws(UniqueConstraintViolationException::class);

test('the database rejects a second parent for the same child', function () {
    [, $child] = parentWithChild();

    ChildMember::factory()->role(ChildMemberRole::Parent)->create(['child_profile_id' => $child->id]);
})->throws(UniqueConstraintViolationException::class);

test('a revoked link does not block the account from joining another child', function () {
    [, $child] = parentWithChild();
    $observer = observerOf($child);
    $observer->activeMembership->update(['status' => 'revoked']);

    ChildMember::factory()->create([
        'child_profile_id' => ChildProfile::factory()->create()->id,
        'user_id' => $observer->id,
    ]);

    expect($observer->memberships()->count())->toBe(2);
});

test('the parent can update the child profile', function () {
    [$parent, $child] = parentWithChild();

    Livewire::actingAs($parent)->test(EditChild::class)
        ->set('display_name', 'Adam Rahman')
        ->call('save')
        ->assertHasNoErrors();

    expect($child->refresh()->display_name)->toBe('Adam Rahman');
});

test('an observer cannot open the child profile editor', function () {
    [, $child] = parentWithChild();

    $this->actingAs(observerOf($child))->get(route('child.edit'))->assertForbidden();
});

test('deleting the child profile removes every related record', function () {
    [$parent, $child] = parentWithChild();
    $observer = observerOf($child);
    ObservationReport::factory()->create(['child_profile_id' => $child->id, 'observer_user_id' => $observer->id]);

    Livewire::actingAs($parent)->test(EditChild::class)
        ->set('confirmName', $child->display_name)
        ->call('deleteChild')
        ->assertRedirect(route('dashboard'));

    expect(ChildProfile::count())->toBe(0)
        ->and(ChildMember::count())->toBe(0)
        ->and(ObservationReport::count())->toBe(0)
        ->and($observer->refresh()->canJoinChild())->toBeTrue();
});

test('deleting the child profile requires typing the child name', function () {
    [$parent] = parentWithChild();

    Livewire::actingAs($parent)->test(EditChild::class)
        ->set('confirmName', 'wrong')
        ->call('deleteChild')
        ->assertHasErrors('confirmName');

    expect(ChildProfile::count())->toBe(1);
});

test('administrators are redirected away from the child area', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->get(route('dashboard'))
        ->assertRedirect(route('admin.dashboard'));
});

test('a child\'s age reads in months while under two, then in whole years', function () {
    expect(ChildProfile::ageLabel(0))->toBe('0 months old')
        ->and(ChildProfile::ageLabel(1))->toBe('1 month old')
        ->and(ChildProfile::ageLabel(22))->toBe('22 months old')
        ->and(ChildProfile::ageLabel(23))->toBe('23 months old')
        ->and(ChildProfile::ageLabel(24))->toBe('2 years old')
        ->and(ChildProfile::ageLabel(29))->toBe('2 years old')
        ->and(ChildProfile::ageLabel(96))->toBe('8 years old')
        ->and(ChildProfile::ageLabel(12))->toBe('12 months old');
});

test('a school-aged child\'s age shows in years on their dashboard, not raw months', function () {
    [$parent, $child] = parentWithChild(96);

    $this->actingAs($parent)->get(route('dashboard'))
        ->assertOk()
        ->assertSeeText('8 years old')
        ->assertDontSeeText('96 months old');
});
