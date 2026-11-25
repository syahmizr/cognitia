<?php

use App\Enums\ProviderVerification;
use App\Livewire\Admin\SupportProviderIndex;
use App\Models\AuditLog;
use App\Models\PostcodeArea;
use App\Models\SupportProvider;
use App\Models\SupportSource;
use App\Models\User;
use Database\Seeders\SupportSourceSeeder;
use Livewire\Livewire;

beforeEach(function () {
    $this->seed(SupportSourceSeeder::class);
    PostcodeArea::create(['postcode' => '43650', 'latitude' => 2.95, 'longitude' => 101.78, 'district' => 'Hulu Langat', 'state' => 'Selangor', 'facility_count' => 3]);
    $this->admin = User::factory()->admin()->create();
});

test('an administrator adds a professional checked on an official register', function () {
    Livewire::actingAs($this->admin)->test(SupportProviderIndex::class)
        ->call('create')
        ->set('name', 'Dr Aminah binti Ahmad')
        ->set('postcode', '43650')
        ->set('verification_status', ProviderVerification::VerifiedOnRegister->value)
        ->set('register_name', 'National Specialist Register')
        ->set('register_number', '12345')
        ->set('verified_at', now()->toDateString())
        ->set('services.developmental_paediatrics', ['offered' => true, 'evidence' => 'NSR entry: Developmental Paediatrics'])
        ->call('save')
        ->assertHasNoErrors();

    $provider = SupportProvider::with('services')->sole();

    expect($provider->verification_status)->toBe(ProviderVerification::VerifiedOnRegister)
        ->and($provider->verified_by_user_id)->toBe($this->admin->id)
        ->and($provider->latitude)->toBe(2.95)
        ->and($provider->services->sole()->evidence)->toBe('NSR entry: Developmental Paediatrics')
        ->and(AuditLog::where('action', 'support_provider.created')->exists())->toBeTrue();
});

test('a listing marked as verified needs the register, number and date', function () {
    Livewire::actingAs($this->admin)->test(SupportProviderIndex::class)
        ->call('create')
        ->set('name', 'Dr Someone')
        ->set('postcode', '43650')
        ->set('verification_status', ProviderVerification::VerifiedOnRegister->value)
        ->set('services.paediatrics', ['offered' => true, 'evidence' => 'Register entry'])
        ->call('save')
        ->assertHasErrors(['register_name', 'register_number', 'verified_at']);

    expect(SupportProvider::count())->toBe(0);
});

test('every service needs evidence, and a listing needs a location', function () {
    Livewire::actingAs($this->admin)->test(SupportProviderIndex::class)
        ->call('create')
        ->set('name', 'Pusat Tunas')
        ->set('postcode', '43650')
        ->set('services.early_intervention_centre', ['offered' => true, 'evidence' => ''])
        ->call('save')
        ->assertHasErrors('services')
        ->set('services.early_intervention_centre', ['offered' => true, 'evidence' => 'Centre website'])
        ->set('postcode', '99999')
        ->call('save')
        ->assertHasErrors('postcode');

    expect(SupportProvider::count())->toBe(0);
});

test('MoH facilities can be hidden but not edited, and link-only sources cannot hold listings', function () {
    $moh = SupportSource::factory()->moh()->create();
    $facility = SupportProvider::factory()->create(['support_source_id' => $moh->id]);

    $component = Livewire::actingAs($this->admin)->test(SupportProviderIndex::class)
        ->call('toggleActive', $facility->id);

    expect($facility->fresh()->is_active)->toBeFalse();

    $component->call('edit', $facility->id)->assertForbidden();

    Livewire::actingAs($this->admin)->test(SupportProviderIndex::class)
        ->call('create')
        ->set('support_source_id', SupportSource::where('key', 'mash-directory')->value('id'))
        ->set('name', 'Copied therapist')
        ->set('postcode', '43650')
        ->set('services.speech_language_therapy', ['offered' => true, 'evidence' => 'MASH list'])
        ->call('save')
        ->assertHasErrors('support_source_id');
});

test('only administrators can manage the support directory', function () {
    [$parent] = parentWithChild();

    $this->actingAs($parent)->get(route('admin.support-providers'))->assertForbidden();
    $this->actingAs($this->admin)->get(route('admin.support-providers'))->assertOk()->assertSee('Support directory');
});
