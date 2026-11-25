<?php

use App\Enums\ChildMemberRole;
use App\Enums\ProviderType;
use App\Enums\ProviderVerification;
use App\Enums\SupportSpecialty;
use App\Livewire\Support\FindSupport;
use App\Models\AuditLog;
use App\Models\PostcodeArea;
use App\Models\SupportProvider;
use App\Models\SupportProviderService;
use App\Models\SupportSource;
use App\Models\User;
use Database\Seeders\SupportSourceSeeder;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;

beforeEach(function () {
    $this->moh = SupportSource::factory()->moh()->create();
    PostcodeArea::create(['postcode' => '43650', 'latitude' => 2.95, 'longitude' => 101.78, 'district' => 'Hulu Langat', 'state' => 'Selangor', 'facility_count' => 3]);
});

/**
 * A practitioner checked on an official register, offering one service, at the given point.
 */
function verifiedService(string $name, float $latitude, float $longitude, SupportSpecialty $specialty): SupportProvider
{
    $provider = SupportProvider::factory()->verifiedPractitioner()->at($latitude, $longitude)->create(['name' => $name]);
    SupportProviderService::factory()->for($provider, 'provider')->specialty($specialty)->create(['evidence' => 'Register entry']);

    return $provider;
}

/**
 * A government clinic from the MoH dataset at the given point.
 */
function mohClinic(SupportSource $moh, string $name, float $latitude, float $longitude): SupportProvider
{
    $provider = SupportProvider::factory()->at($latitude, $longitude)->create(['name' => $name, 'support_source_id' => $moh->id, 'provider_type' => ProviderType::GovernmentFacility]);
    SupportProviderService::factory()->for($provider, 'provider')->specialty(SupportSpecialty::GeneralChildHealth)->create();

    return $provider;
}

test('only parents can open Find professional support', function () {
    [$parent, $child] = parentWithChild();

    $this->actingAs($parent)->get(route('support.index'))->assertOk()->assertSee('Find professional support');
    $this->actingAs(observerOf($child, ChildMemberRole::Caregiver))->get(route('support.index'))->assertForbidden();
    $this->actingAs(User::factory()->admin()->create())->get(route('support.index'))->assertRedirect(route('admin.dashboard'));
});

test('only autism-related services checked on an official register are listed, nearest first', function () {
    [$parent] = parentWithChild();
    mohClinic($this->moh, 'Klinik Kesihatan Dekat', 2.951, 101.781);
    verifiedService('Dr Jauh Developmental Clinic', 3.10, 101.90, SupportSpecialty::DevelopmentalPaediatrics);
    verifiedService('Dr Dekat Child Psychiatry', 2.952, 101.782, SupportSpecialty::ChildPsychiatry);
    verifiedService('Dr General Paediatrician', 2.953, 101.783, SupportSpecialty::Paediatrics);

    $unverified = SupportProvider::factory()->unverified()->at(2.954, 101.784)->create(['name' => 'Pusat Belum Disemak']);
    SupportProviderService::factory()->for($unverified, 'provider')->specialty(SupportSpecialty::EarlyInterventionCentre)->create();

    Livewire::actingAs($parent)->test(FindSupport::class)
        ->set('place', '43650')
        ->call('search')
        ->assertSeeInOrder(['Dr Dekat Child Psychiatry', 'Dr Jauh Developmental Clinic'])
        ->assertDontSee('Klinik Kesihatan Dekat')
        ->assertDontSee('Dr General Paediatrician')
        ->assertDontSee('Pusat Belum Disemak')
        ->assertSee('Checked on an official register')
        ->assertSee('Evidence: Register entry')
        ->assertSee('Contact the provider to confirm which services are available');
});

test('with nothing verified yet, parents are told so and shown what to do instead', function () {
    [$parent] = parentWithChild();
    mohClinic($this->moh, 'Klinik Kesihatan Dekat', 2.951, 101.781);

    Livewire::actingAs($parent)->test(FindSupport::class)
        ->set('place', '43650')
        ->call('search')
        ->assertSee('Verified autism services are still being added')
        ->assertSee('How the autism pathway usually works')
        ->assertDontSee('Klinik Kesihatan Dekat');
});

test('a district name is understood without any outside service', function () {
    Http::fake();
    [$parent] = parentWithChild();
    verifiedService('Dr Dekat Child Psychiatry', 2.952, 101.782, SupportSpecialty::ChildPsychiatry);

    Livewire::actingAs($parent)->test(FindSupport::class)
        ->set('place', 'hulu langat')
        ->call('search')
        ->assertSee('Dr Dekat Child Psychiatry');

    Http::assertNothingSent();
});

test('a typed town falls back to OpenStreetMap with only the typed text, and is cached', function () {
    Http::fake(['nominatim.openstreetmap.org/*' => Http::response([['lat' => '2.951', 'lon' => '101.781', 'display_name' => 'Bangi, Selangor']])]);
    [$parent] = parentWithChild();
    verifiedService('Dr Dekat Child Psychiatry', 2.952, 101.782, SupportSpecialty::ChildPsychiatry);

    Livewire::actingAs($parent)->test(FindSupport::class)->set('place', 'Bangi')->call('search')->assertSee('Dr Dekat Child Psychiatry');
    Livewire::actingAs($parent)->test(FindSupport::class)->set('place', 'Bangi')->call('search')->assertSee('Dr Dekat Child Psychiatry');

    Http::assertSentCount(1);
    Http::assertSent(fn ($request) => $request['q'] === 'Bangi' && $request['countrycodes'] === 'my' && ! str_contains($request->url(), (string) $parent->email));
});

test('type and step filters narrow the verified services', function () {
    [$parent] = parentWithChild();
    verifiedService('Dr Aminah Developmental Clinic', 2.952, 101.782, SupportSpecialty::DevelopmentalPaediatrics);
    verifiedService('Tunas Speech Therapy', 2.953, 101.783, SupportSpecialty::SpeechLanguageTherapy);

    Livewire::actingAs($parent)->test(FindSupport::class)
        ->set('place', '43650')->call('search')
        ->set('types', ['developmental_paediatrics'])
        ->assertSee('Dr Aminah Developmental Clinic')
        ->assertDontSee('Tunas Speech Therapy')
        ->set('types', [])
        ->set('stage', 'allied_health')
        ->assertSee('Tunas Speech Therapy')
        ->assertDontSee('Dr Aminah Developmental Clinic');
});

test('the device location is rounded, used for the search only, and never saved', function () {
    [$parent] = parentWithChild();
    verifiedService('Dr Dekat Child Psychiatry', 2.952, 101.782, SupportSpecialty::ChildPsychiatry);

    Livewire::actingAs($parent)->test(FindSupport::class)
        ->call('useLocation', 2.951234, 101.781234)
        ->assertSet('nearLatitude', 2.95)
        ->assertSet('nearLongitude', 101.78)
        ->assertSee('Dr Dekat Child Psychiatry')
        ->assertSee('Your approximate location');

    expect($parent->fresh()->getAttributes())->not->toHaveKey('latitude')
        ->and(json_encode(AuditLog::all()->toArray()))->not->toContain('101.78');
});

test('directions links carry only the destination, never the parent\'s location', function () {
    [$parent] = parentWithChild();
    verifiedService('Dr Dekat Child Psychiatry', 2.952, 101.782, SupportSpecialty::ChildPsychiatry);

    Livewire::actingAs($parent)->test(FindSupport::class)
        ->call('useLocation', 2.95, 101.78)
        ->assertSee('destination=2.952,101.782', false)
        ->assertDontSee('origin=', false);
});

test('link-only directories are offered as links and nothing is copied from them', function () {
    $this->seed(SupportSourceSeeder::class);
    [$parent] = parentWithChild();

    $this->actingAs($parent)->get(route('support.index'))
        ->assertSee('MASH: Find a Professional')
        ->assertSee('https://mash.org.my/directories/', false)
        ->assertSee('National Specialist Register')
        ->assertDontSee('MSCP');

    expect(SupportProvider::whereHas('source', fn ($query) => $query->where('permission_status', 'link_only'))->exists())->toBeFalse()
        ->and(ProviderVerification::VerifiedOnRegister->label())->toBe('Checked on an official register');
});
