<?php

use App\Enums\CorrectionIssue;
use App\Enums\CorrectionStatus;
use App\Enums\ProviderType;
use App\Enums\SourcePermission;
use App\Enums\SupportSpecialty;
use App\Enums\SupportStage;
use App\Livewire\Admin\SupportDirectory;
use App\Livewire\Support\FindSupport;
use App\Models\PostcodeArea;
use App\Models\SupportImport;
use App\Models\SupportProvider;
use App\Models\SupportProviderCorrection;
use App\Models\SupportSource;
use App\Models\User;
use App\Services\Support\DirectoryCsvImporter;
use Illuminate\Http\UploadedFile;
use Livewire\Livewire;

beforeEach(function () {
    PostcodeArea::create(['postcode' => '43650', 'latitude' => 2.95, 'longitude' => 101.78, 'district' => 'Hulu Langat', 'state' => 'Selangor', 'facility_count' => 1]);
    $this->curated = SupportSource::factory()->create(['key' => SupportSource::CURATED, 'permission_status' => SourcePermission::PermissionGranted]);
});

/**
 * A PDK centre near postcode 43650.
 */
function pdkCentre(SupportSource $source, array $attributes = []): SupportProvider
{
    $provider = SupportProvider::factory()->create($attributes + [
        'support_source_id' => $source->id,
        'name' => 'PDK Kajang',
        'provider_type' => ProviderType::CommunityRehabilitation,
        'phone' => '03-8736 0000',
    ]);
    $provider->services()->create(['specialty' => SupportSpecialty::CommunityRehabilitation, 'stage' => SupportStage::CommunitySupport]);

    return $provider;
}

/**
 * Write CSV rows to a temporary file with the importer's columns.
 *
 * @param  list<array<string, string>>  $rows
 */
function directoryCsv(array $rows): string
{
    $path = tempnam(sys_get_temp_dir(), 'csv');
    $handle = fopen($path, 'w');
    fputcsv($handle, DirectoryCsvImporter::COLUMNS, escape: '\\');

    foreach ($rows as $row) {
        fputcsv($handle, array_map(fn (string $column): string => $row[$column] ?? '', DirectoryCsvImporter::COLUMNS), escape: '\\');
    }

    fclose($handle);

    return $path;
}

/**
 * One valid CSV row.
 *
 * @return array<string, string>
 */
function directoryRow(array $overrides = []): array
{
    return $overrides + [
        'external_ref' => 'PDK-001', 'name' => 'PDK Bangi', 'provider_type' => 'community_rehabilitation', 'specialties' => 'community_rehabilitation',
        'address' => 'Jalan 1, Bangi', 'postcode' => '43650', 'district' => 'Hulu Langat', 'state' => 'Selangor', 'phone' => '03-1234 5678',
        'website' => '', 'operating_hours' => 'Mon to Fri, 8 am to 5 pm', 'services_summary' => 'Centre-based programme', 'latitude' => '2.95', 'longitude' => '101.78',
    ];
}

test('a PDK centre is listed as community support and never as a diagnostic service', function () {
    pdkCentre($this->curated);
    [$parent] = parentWithChild();

    Livewire::actingAs($parent)->test(FindSupport::class)
        ->set('place', '43650')
        ->call('search')
        ->assertSee('PDK Kajang')
        ->assertSee('Community and family support')
        ->assertSee('Community or welfare support, not a healthcare or diagnostic service. It cannot assess or diagnose autism.');
});

test('the community filter shows only PDK centres', function () {
    pdkCentre($this->curated);
    SupportProvider::factory()->create(['support_source_id' => $this->curated->id, 'name' => 'Klinik Kesihatan Kajang'])
        ->services()->create(['specialty' => SupportSpecialty::GeneralChildHealth, 'stage' => SupportStage::InitialScreening]);
    [$parent] = parentWithChild();

    Livewire::actingAs($parent)->test(FindSupport::class)
        ->set('place', '43650')
        ->call('search')
        ->set('types', ['pdk'])
        ->assertSee('PDK Kajang')
        ->assertDontSee('Klinik Kesihatan Kajang');
});

test('a parent can save a place and remove it again', function () {
    $provider = pdkCentre($this->curated);
    [$parent] = parentWithChild();

    $page = Livewire::actingAs($parent)->test(FindSupport::class)->call('toggleSaved', $provider->id);
    expect($parent->savedSupportProviders()->pluck('support_providers.id')->all())->toBe([$provider->id]);

    $page->call('toggleSaved', $provider->id);
    expect($parent->savedSupportProviders()->count())->toBe(0);
});

test('a correction report waits for review and leaves the listing unchanged', function () {
    $provider = pdkCentre($this->curated);
    [$parent] = parentWithChild();

    Livewire::actingAs($parent)->test(FindSupport::class)
        ->call('startReport', $provider->id)
        ->set('reportIssue', CorrectionIssue::Phone->value)
        ->set('reportDetails', 'The number rings a different office.')
        ->call('submitReport')
        ->assertHasNoErrors();

    expect(SupportProviderCorrection::sole())
        ->status->toBe(CorrectionStatus::Pending)
        ->reported_by_user_id->toBe($parent->id)
        ->and($provider->refresh()->phone)->toBe('03-8736 0000');
});

test('the same person cannot open a second report on one listing while the first is waiting', function () {
    $provider = pdkCentre($this->curated);
    [$parent] = parentWithChild();
    SupportProviderCorrection::factory()->create(['support_provider_id' => $provider->id, 'reported_by_user_id' => $parent->id]);

    Livewire::actingAs($parent)->test(FindSupport::class)
        ->call('startReport', $provider->id)
        ->set('reportIssue', CorrectionIssue::Closed->value)
        ->call('submitReport')
        ->assertHasErrors('reportIssue');

    expect(SupportProviderCorrection::count())->toBe(1);
});

test('an administrator closes a correction report', function () {
    $correction = SupportProviderCorrection::factory()->create(['support_provider_id' => pdkCentre($this->curated)->id]);
    $admin = User::factory()->admin()->create();

    Livewire::actingAs($admin)->test(SupportDirectory::class)
        ->call('review', $correction->id)
        ->set('reviewNote', 'Phone number updated.')
        ->call('closeCorrection', CorrectionStatus::Resolved->value);

    expect($correction->refresh())->status->toBe(CorrectionStatus::Resolved)->reviewed_by_user_id->toBe($admin->id);
});

test('only administrators can open the directory management page', function () {
    [$parent] = parentWithChild();

    $this->actingAs($parent)->get(route('admin.support-directory'))->assertForbidden();
    $this->actingAs(User::factory()->admin()->create())->get(route('admin.support-directory'))->assertOk();
});

test('a CSV import adds valid rows and reports the rows it skipped', function () {
    $admin = User::factory()->admin()->create();
    $path = directoryCsv([directoryRow(), directoryRow(['external_ref' => 'PDK-002', 'name' => '', 'latitude' => '40.1'])]);

    $import = app(DirectoryCsvImporter::class)->import($path, $this->curated, $admin);

    expect($import)->created_count->toBe(1)->skipped_count->toBe(1)
        ->and($import->errors[0])->toContain('Row 3')
        ->and(SupportProvider::sole())
        ->name->toBe('PDK Bangi')
        ->operating_hours->toBe('Mon to Fri, 8 am to 5 pm')
        ->and(SupportProvider::sole()->services->pluck('specialty')->all())->toBe([SupportSpecialty::CommunityRehabilitation]);
});

test('an unknown service code is rejected rather than guessed', function () {
    $result = app(DirectoryCsvImporter::class)->check(directoryCsv([directoryRow(['specialties' => 'community_rehabilitation|autism_diagnosis'])]));

    expect($result)->valid->toBe(0)->and($result['errors'][0])->toContain('Unknown service');
});

test('an import never overwrites a listing an administrator verified', function () {
    $admin = User::factory()->admin()->create();
    $verified = pdkCentre($this->curated, ['external_ref' => 'PDK-001', 'name' => 'PDK Bangi (checked)', 'verified_at' => now()->toDateString()]);

    $import = app(DirectoryCsvImporter::class)->import(directoryCsv([directoryRow()]), $this->curated, $admin, markMissingInactive: true);

    expect($verified->refresh())->name->toBe('PDK Bangi (checked)')->is_active->toBeTrue()
        ->and($import->skipped_count)->toBe(1);
});

test('listings missing from a new file are hidden, not deleted, when asked', function () {
    $admin = User::factory()->admin()->create();
    $old = pdkCentre($this->curated, ['external_ref' => 'PDK-OLD']);

    $import = app(DirectoryCsvImporter::class)->import(directoryCsv([directoryRow()]), $this->curated, $admin, markMissingInactive: true);

    expect($old->refresh()->is_active)->toBeFalse()
        ->and($import->inactivated_count)->toBe(1)
        ->and(SupportProvider::count())->toBe(2);
});

test('a link-only source such as the JKM PDK pages cannot be imported into', function () {
    $jkm = SupportSource::factory()->create(['key' => 'jkm-pdk', 'permission_status' => SourcePermission::LinkOnly]);
    $admin = User::factory()->admin()->create();
    $file = UploadedFile::fake()->createWithContent('pdk.csv', (string) file_get_contents(directoryCsv([directoryRow()])));

    Livewire::actingAs($admin)->test(SupportDirectory::class)
        ->set('importSourceId', $jkm->id)
        ->set('csv', $file)
        ->call('runImport')
        ->assertHasErrors('importSourceId');

    expect(SupportProvider::count())->toBe(0)->and(SupportImport::count())->toBe(0);
});
