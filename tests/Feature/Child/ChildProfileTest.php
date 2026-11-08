<?php

use App\Actions\Children\CreateChildProfile;
use App\Enums\ChildMemberRole;
use App\Enums\ConsentType;
use App\Livewire\Child\CreateChild;
use App\Livewire\Child\EditChild;
use App\Models\ChildMember;
use App\Models\ChildProfile;
use App\Models\ConsentRecord;
use App\Models\ObservationReport;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;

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

test('a parent is redirected away from creating a second child profile', function () {
    [$parent] = parentWithChild();

    Livewire::actingAs($parent)->test(CreateChild::class)->assertRedirect(route('dashboard'));
});

test('a linked account cannot create a second child profile', function () {
    [$parent] = parentWithChild();

    app(CreateChildProfile::class)->handle($parent, [
        'display_name' => 'Second child',
        'date_of_birth' => now()->subMonths(20)->toDateString(),
    ]);
})->throws(ValidationException::class);

test('the database rejects a second active child link for the same account', function () {
    [, $child] = parentWithChild();
    $observer = observerOf($child);

    ChildMember::factory()->create([
        'child_profile_id' => ChildProfile::factory()->create()->id,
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
