<?php

use App\Enums\ContentStatus;
use App\Livewire\Admin\LibraryManager;
use App\Models\LearningActivity;
use App\Models\LearningResource;
use App\Models\ParentActivity;
use App\Models\User;
use Database\Seeders\LearningLibrarySeeder;
use Livewire\Livewire;

test('visitors can read the library, activities and caregiver skills pages without an account', function (string $route) {
    $this->seed(LearningLibrarySeeder::class);

    $this->get(route($route))->assertOk();
})->with(['learn.library', 'learn.activities', 'learn.support-your-child']);

test('the caregiver skills page links to the official WHO materials', function () {
    $this->seed(LearningLibrarySeeder::class);

    $this->get(route('learn.support-your-child'))
        ->assertSee('https://www.who.int/publications/i/item/9789240048911', false)
        ->assertSee('not personalised therapy or treatment');
});

test('only published resources and activities are shown', function () {
    LearningResource::factory()->create(['title' => ['en' => 'Published resource', 'ms' => 'Published resource']]);
    LearningResource::factory()->draft()->create(['title' => ['en' => 'Draft resource', 'ms' => 'Draft resource']]);
    ParentActivity::factory()->create(['title' => ['en' => 'Hidden activity', 'ms' => 'Hidden activity'], 'status' => ContentStatus::Archived]);

    $this->get(route('learn.library'))->assertSee('Published resource')->assertDontSee('Draft resource');
    $this->get(route('learn.activities'))->assertDontSee('Hidden activity');
});

test('activities say they are not therapy and name their source', function () {
    ParentActivity::factory()->create();

    $this->get(route('learn.activities'))
        ->assertSee('not therapy or treatment')
        ->assertSee('CDC: What you can do for your child');
});

test('the child-development topic lists CDC resources as non-Malaysian standards', function () {
    $this->seed(LearningLibrarySeeder::class);

    $this->get(route('learn.show', 'child-development'))
        ->assertSee('More from CDC')
        ->assertSee('they are not Malaysian clinical standards');
});

test('a signed-in member\'s saved and viewed items are kept in their account', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->postJson(route('learn.progress'), ['action' => 'add', 'kind' => 'saved', 'type' => 'section', 'key' => 'autism-101', 'title' => 'Autism 101', 'url' => '/learn/autism-101'])->assertOk();
    $this->actingAs($user)->postJson(route('learn.progress'), ['action' => 'add', 'kind' => 'viewed', 'type' => 'resource', 'key' => 'resource-1', 'url' => 'https://www.cdc.gov/act-early/index.html'])->assertOk();

    expect($user->learningActivities()->pluck('item_key', 'kind')->all())->toBe(['saved' => 'autism-101', 'viewed' => 'resource-1']);

    $this->actingAs($user)->postJson(route('learn.progress'), ['action' => 'remove', 'kind' => 'saved', 'type' => 'section', 'key' => 'autism-101'])->assertOk();

    expect($user->learningActivities()->where('kind', 'saved')->exists())->toBeFalse();
});

test('only public Learning Hub items and safe links can be recorded', function (array $payload) {
    $this->actingAs(User::factory()->create())
        ->postJson(route('learn.progress'), $payload + ['action' => 'add', 'kind' => 'saved', 'type' => 'section', 'key' => 'autism-101'])
        ->assertUnprocessable();

    expect(LearningActivity::count())->toBe(0);
})->with([
    'a script link' => [['url' => 'javascript:alert(1)']],
    'a private page' => [['url' => '/child/report']],
    'an unknown item type' => [['type' => 'assessment']],
]);

test('visitors keep their progress in the browser, not on the server', function () {
    $this->postJson(route('learn.progress'), ['action' => 'add', 'kind' => 'saved', 'type' => 'section', 'key' => 'autism-101'])->assertUnauthorized();
});

test('recently viewed items are capped per member', function () {
    $user = User::factory()->create();

    foreach (range(1, LearningActivity::RECENT_LIMIT + 3) as $number) {
        $this->actingAs($user)->postJson(route('learn.progress'), ['action' => 'add', 'kind' => 'viewed', 'type' => 'activity', 'key' => "activity-{$number}"]);
    }

    expect($user->learningActivities()->where('kind', 'viewed')->count())->toBe(LearningActivity::RECENT_LIMIT);
});

test('an activity cannot be published without a recorded review', function () {
    Livewire::actingAs(User::factory()->admin()->create())->test(LibraryManager::class)
        ->call('editActivity')
        ->set('activity.title_en', 'Bubble play')
        ->set('activity.summary_en', 'Blow bubbles together.')
        ->set('activity.instructions_en', "Blow bubbles.\nWait for your child to look.")
        ->set('activity.guidance_en', 'Follow your child.')
        ->set('activity.safety_en', 'Keep the bubble liquid away from the mouth.')
        ->set('activity.source_title', 'CDC')
        ->set('activity.source_url', 'https://www.cdc.gov/act-early/milestones/2-years.html')
        ->set('activity.status', ContentStatus::Published->value)
        ->call('saveActivity')
        ->assertHasErrors(['activity.reviewed_by', 'activity.reviewed_on']);

    expect(ParentActivity::count())->toBe(0);
});

test('only administrators can manage the library', function () {
    $this->actingAs(User::factory()->create())->get(route('admin.library'))->assertForbidden();
});

test('the offline page and service worker never include account information', function () {
    $user = User::factory()->create(['name' => 'Private Person']);

    $this->actingAs($user)->get(route('offline'))->assertOk()->assertDontSee('Private Person');
    expect(file_get_contents(public_path('sw.js')))->not->toContain('/child')->and(file_get_contents(public_path('sw.js')))->toContain("credentials: 'omit'");
});
