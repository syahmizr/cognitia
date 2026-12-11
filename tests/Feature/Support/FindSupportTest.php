<?php

use App\Enums\ChildMemberRole;
use App\Enums\ProviderType;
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
 * A government facility from the MoH list, with the one service its type supports.
 */
function mohFacility(SupportSource $moh, string $name, float $latitude, float $longitude, SupportSpecialty $specialty = SupportSpecialty::GeneralChildHealth, array $attributes = []): SupportProvider
{
    $provider = SupportProvider::factory()->at($latitude, $longitude)->create($attributes + [
        'name' => $name,
        'support_source_id' => $moh->id,
        'provider_type' => $specialty === SupportSpecialty::HospitalSpecialistServices ? ProviderType::Hospital : ProviderType::GovernmentFacility,
    ]);
    SupportProviderService::factory()->for($provider, 'provider')->specialty($specialty)->create();

    return $provider;
}

test('only parents can open Find professional support', function () {
    [$parent, $child] = parentWithChild();

    $this->actingAs($parent)->get(route('support.index'))->assertOk()->assertSee('Find professional support');
    $this->actingAs(observerOf($child, ChildMemberRole::Caregiver))->get(route('support.index'))->assertForbidden();
    $this->actingAs(User::factory()->admin()->create())->get(route('support.index'))->assertRedirect(route('admin.dashboard'));
});

test('a postcode search lists nearby government facilities nearest first, without any outside service', function () {
    Http::fake();
    [$parent] = parentWithChild();
    mohFacility($this->moh, 'Klinik Kesihatan Jauh', 3.10, 101.90);
    mohFacility($this->moh, 'Klinik Kesihatan Dekat', 2.951, 101.781, attributes: ['phone' => '03-8925 0000']);
    mohFacility($this->moh, 'Hospital Kajang', 2.99, 101.79, SupportSpecialty::HospitalSpecialistServices);
    mohFacility($this->moh, 'Klinik Kesihatan Ipoh', 4.60, 101.08);

    Livewire::actingAs($parent)->test(FindSupport::class)
        ->set('place', '43650')
        ->call('search')
        ->assertSeeInOrder(['Klinik Kesihatan Dekat', 'Hospital Kajang', 'Klinik Kesihatan Jauh'])
        ->assertDontSee('Klinik Kesihatan Ipoh')
        ->assertSee('Official MoH dataset')
        ->assertSee('Last verified 31 Dec 2025')
        ->assertSee('tel:0389250000', false)
        ->assertSee('Phone not listed in the source')
        ->assertSee('Contact the provider to confirm which services are available');

    Http::assertNothingSent();
});

test('facilities are labelled only with what their type supports, never as autism specialists', function () {
    [$parent] = parentWithChild();
    mohFacility($this->moh, 'Klinik Kesihatan Dekat', 2.951, 101.781);
    mohFacility($this->moh, 'Hospital Kajang', 2.99, 101.79, SupportSpecialty::HospitalSpecialistServices);

    Livewire::actingAs($parent)->test(FindSupport::class)
        ->set('place', '43650')->call('search')
        ->assertSee('General child health')
        ->assertSee('Hospital with specialist services')
        ->assertSee('Specialist assessment is usually arranged here by referral')
        ->assertSee('Services offered are not stated in the MoH list.')
        ->assertDontSee('Developmental paediatrics ·')
        ->assertDontSee('Autism specialist');
});

test('step and type filters choose between first-stop clinics and specialist hospitals', function () {
    [$parent] = parentWithChild();
    mohFacility($this->moh, 'Klinik Kesihatan Dekat', 2.951, 101.781);
    mohFacility($this->moh, 'Hospital Kajang', 2.99, 101.79, SupportSpecialty::HospitalSpecialistServices);

    Livewire::actingAs($parent)->test(FindSupport::class)
        ->set('place', '43650')->call('search')
        ->assertSeeInOrder(['Step 1: Start here', '1 nearby', 'Step 2: After a referral', '1 nearby'])
        ->assertSeeInOrder(['First check at a clinic', 'Klinik Kesihatan Dekat', 'Usually no referral needed', 'Specialist assessment', 'Hospital Kajang', 'Referral letter usually needed'])
        ->set('stage', 'specialist_assessment')
        ->assertSee('1 nearby')
        ->assertSee('Hospital Kajang')
        ->assertDontSee('Klinik Kesihatan Dekat')
        ->set('stage', '')
        ->set('types', ['clinic'])
        ->assertSee('Klinik Kesihatan Dekat')
        ->assertDontSee('Hospital Kajang');
});

test('district and town names are found in Cognitia\'s own data', function () {
    Http::fake();
    [$parent] = parentWithChild();
    mohFacility($this->moh, 'Klinik Kesihatan Dekat', 2.951, 101.781, attributes: ['address' => 'Jalan 9/1, Bandar Baru Bangi']);

    Livewire::actingAs($parent)->test(FindSupport::class)->set('place', 'hulu langat')->call('search')->assertSee('Klinik Kesihatan Dekat');
    Livewire::actingAs($parent)->test(FindSupport::class)->set('place', 'Bangi')->call('search')->assertSee('Klinik Kesihatan Dekat');

    Http::assertNothingSent();
});

test('the device location is rounded, used for the search only, and never saved', function () {
    [$parent] = parentWithChild();
    mohFacility($this->moh, 'Klinik Kesihatan Dekat', 2.951, 101.781);

    Livewire::actingAs($parent)->test(FindSupport::class)
        ->call('useLocation', 2.951234, 101.781234)
        ->assertSet('nearLatitude', 2.95)
        ->assertSet('nearLongitude', 101.78)
        ->assertSee('Klinik Kesihatan Dekat')
        ->assertSee('Your approximate location');

    expect($parent->fresh()->getAttributes())->not->toHaveKey('latitude')
        ->and(json_encode(AuditLog::all()->toArray()))->not->toContain('101.78');
});

test('directions links carry only the destination, never the parent\'s location', function () {
    [$parent] = parentWithChild();
    mohFacility($this->moh, 'Klinik Kesihatan Dekat', 2.951, 101.781);

    Livewire::actingAs($parent)->test(FindSupport::class)
        ->call('useLocation', 2.95, 101.78)
        ->assertSee('destination=2.951,101.781', false)
        ->assertDontSee('origin=', false);
});

test('official registers and directories are offered as links', function () {
    $this->seed(SupportSourceSeeder::class);
    [$parent] = parentWithChild();

    $this->actingAs($parent)->get(route('support.index'))
        ->assertSee('MASH: Find a Professional')
        ->assertSee('National Specialist Register')
        ->assertSee('MSCP: Find a Clinical Psychologist')
        ->assertSee('JKM: Community Rehabilitation Programme (PDK) centres')
        ->assertSee('They are not healthcare services and do not assess or diagnose autism.');
});
