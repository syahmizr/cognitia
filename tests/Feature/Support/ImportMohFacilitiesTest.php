<?php

use App\Enums\ProviderType;
use App\Enums\ProviderVerification;
use App\Enums\SupportSpecialty;
use App\Enums\SupportStage;
use App\Models\PostcodeArea;
use App\Models\SupportProvider;
use App\Models\SupportSource;

/**
 * Write a small facilities CSV in the dataset's own format and return its path.
 *
 * @param  list<array{0: string, 1: string, 2: string, 3: string, 4: string, 5: string, 6: string}>  $rows  code, type, name, postcode, phone, latitude, longitude
 */
function mohCsv(array $rows): string
{
    $lines = ['Index,KOD_FASILITI,STATUS,SEKTOR,SUBSEKTOR,PROGRAM_GROUP,NEGERI,DAERAH,KATEGORI_FASILITI,JENIS_FASILITI,NAMA,ALAMAT,BANDAR,POSKOD,DAERAH_PENTADBIRAN,TELEFON,EMEL,URBAN_RURAL,LATITUD,LONGITUD'];

    foreach ($rows as $index => [$code, $type, $name, $postcode, $phone, $latitude, $longitude]) {
        $lines[] = implode(',', [$index + 1, $code, 'BUKA', 'AWAM', 'KKM', '', 'SELANGOR', 'HULU LANGAT', 'KLINIK', $type, '"'.$name.'"', '"JALAN 9/1, BANGI"', '', $postcode, '', $phone, '', '', $latitude, $longitude]);
    }

    $path = tempnam(sys_get_temp_dir(), 'moh').'.csv';
    file_put_contents($path, implode("\n", $lines)."\n");

    return $path;
}

test('the importer lists child-health facilities only, labelled by what their type supports', function () {
    $path = mohCsv([
        ['10-001', 'KLINIK KESIHATAN', "KLINIK KESIHATAN\n BANGI", '43650', '03-89250000', '2.95', '101.78'],
        ['10-002', 'HOSPITAL PAKAR MAJOR', 'HOSPITAL KAJANG', '43000', '', '2.99', '101.79'],
        ['10-003', 'KLINIK PERGIGIAN SEKOLAH RENDAH', 'KLINIK PERGIGIAN SK BANGI', '43650', '', '2.96', '101.77'],
        ['10-005', 'KLINIK KESIHATAN', 'KK DESA PUTRA', '43000', '', '2.97', '101.79'],
        ['10-004', 'KLINIK KESIHATAN', 'KLINIK KESIHATAN LAUT', '43650', '', '0', '0'],
    ]);

    $this->artisan('cognitia:import-moh-facilities', ['path' => $path])->assertSuccessful();

    expect(SupportProvider::count())->toBe(3)
        ->and(SupportProvider::where('external_ref', '10-005')->value('name'))->toBe('Klinik Kesihatan Desa Putra');

    $clinic = SupportProvider::with('services')->where('external_ref', '10-001')->sole();
    expect($clinic->name)->toBe('Klinik Kesihatan Bangi')
        ->and($clinic->provider_type)->toBe(ProviderType::GovernmentFacility)
        ->and($clinic->verification_status)->toBe(ProviderVerification::OfficialDataset)
        ->and($clinic->phone)->toBe('03-89250000')
        ->and($clinic->services->sole()->specialty)->toBe(SupportSpecialty::GeneralChildHealth)
        ->and($clinic->services->sole()->stage)->toBe(SupportStage::InitialScreening);

    $hospital = SupportProvider::with('services')->where('external_ref', '10-002')->sole();
    expect($hospital->services->pluck('specialty')->all())->toBe([SupportSpecialty::HospitalSpecialistServices])
        ->and($hospital->phone)->toBeNull();

    // Nothing from the dataset is ever labelled as a paediatric or developmental specialist.
    expect(SupportProvider::whereHas('services', fn ($query) => $query->whereIn('specialty', [SupportSpecialty::Paediatrics, SupportSpecialty::DevelopmentalPaediatrics]))->exists())->toBeFalse();

    expect(SupportSource::where('key', SupportSource::MOH)->sole()->dataset_date->toDateString())->toBe('2025-12-31')
        ->and(PostcodeArea::find('43650'))->not->toBeNull();
});

test('re-importing updates listings and hides facilities that left the dataset, without deleting them', function () {
    $this->artisan('cognitia:import-moh-facilities', ['path' => mohCsv([
        ['10-001', 'KLINIK KESIHATAN', 'KLINIK KESIHATAN BANGI', '43650', '', '2.95', '101.78'],
        ['10-002', 'KLINIK KESIHATAN', 'KLINIK KESIHATAN KAJANG', '43000', '', '2.99', '101.79'],
    ])])->assertSuccessful();

    $this->artisan('cognitia:import-moh-facilities', ['path' => mohCsv([
        ['10-001', 'KLINIK KESIHATAN', 'KLINIK KESIHATAN BANGI BARU', '43650', '', '2.95', '101.78'],
    ])])->assertSuccessful();

    expect(SupportProvider::count())->toBe(2)
        ->and(SupportProvider::where('external_ref', '10-001')->value('name'))->toBe('Klinik Kesihatan Bangi Baru')
        ->and(SupportProvider::where('external_ref', '10-002')->value('is_active'))->toBeFalse();
});
