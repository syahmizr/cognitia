<?php

namespace App\Console\Commands;

use App\Enums\ProviderType;
use App\Enums\ProviderVerification;
use App\Enums\SourcePermission;
use App\Enums\SupportSpecialty;
use App\Models\PostcodeArea;
use App\Models\SupportProvider;
use App\Models\SupportSource;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

/**
 * Imports the Ministry of Health's open list of public facilities. Only facility types that
 * families would contact about a child's development are listed, and each is labelled only
 * with what its type tells us: a health clinic is "general child health", never an autism
 * service. Facilities missing from a newer file are marked inactive, never deleted.
 */
class ImportMohFacilities extends Command
{
    /**
     * The published dataset.
     */
    public const DATASET_URL = 'https://raw.githubusercontent.com/MoH-Malaysia/data-resources-public/main/facilities_master.csv';

    /**
     * Facility types listed, with the provider type and the only specialty their type supports.
     *
     * @var array<string, array{0: ProviderType, 1: SupportSpecialty}>
     */
    private const LISTED_TYPES = [
        'KLINIK KESIHATAN' => [ProviderType::GovernmentFacility, SupportSpecialty::GeneralChildHealth],
        'KLINIK KESIHATAN IBU DAN ANAK' => [ProviderType::GovernmentFacility, SupportSpecialty::GeneralChildHealth],
        'KLINIK KOMUNITI' => [ProviderType::GovernmentFacility, SupportSpecialty::GeneralChildHealth],
        'HOSPITAL TANPA PAKAR' => [ProviderType::Hospital, SupportSpecialty::GeneralChildHealth],
        'HOSPITAL PAKAR MAJOR' => [ProviderType::Hospital, SupportSpecialty::HospitalSpecialistServices],
        'HOSPITAL PAKAR MINOR' => [ProviderType::Hospital, SupportSpecialty::HospitalSpecialistServices],
        'HOSPITAL NEGERI' => [ProviderType::Hospital, SupportSpecialty::HospitalSpecialistServices],
        'HOSPITAL PENGAJAR' => [ProviderType::Hospital, SupportSpecialty::HospitalSpecialistServices],
    ];

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cognitia:import-moh-facilities
                            {path? : A local copy of facilities_master.csv; the published file is downloaded when omitted}
                            {--dataset-date=2025-12-31 : The "as registered on" date stated by the dataset}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import the Ministry of Health public facility list into Find professional support';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $path = $this->argument('path') ?: $this->download();
        $rows = $this->readCsv($path);
        $datasetDate = Carbon::parse((string) $this->option('dataset-date'))->toDateString();

        $result = DB::transaction(function () use ($rows, $datasetDate): array {
            $source = SupportSource::query()->updateOrCreate(['key' => SupportSource::MOH], [
                'name' => 'Ministry of Health Malaysia: public facilities',
                'url' => 'https://github.com/MoH-Malaysia/data-resources-public',
                'description' => 'Master registry of public health facilities with address and coordinates.',
                'licence_note' => 'Source: Ministry of Health Malaysia (Kementerian Kesihatan Malaysia). Used under the repository terms and Government of Malaysia open data policies, with attribution.',
                'permission_status' => SourcePermission::OpenData,
                'dataset_date' => $datasetDate,
                'last_imported_at' => now(),
            ]);

            $seen = [];
            $listed = 0;

            foreach ($rows as $row) {
                $type = $this->clean($row['JENIS_FASILITI'] ?? '');

                if (! isset(self::LISTED_TYPES[$type]) || ($row['STATUS'] ?? '') !== 'BUKA' || ! $this->hasMalaysianCoordinates($row)) {
                    continue;
                }

                [$providerType, $specialty] = self::LISTED_TYPES[$type];
                $code = $this->clean($row['KOD_FASILITI']);
                $seen[] = $code;
                $listed++;

                $provider = SupportProvider::query()->updateOrCreate(
                    ['support_source_id' => $source->id, 'external_ref' => $code],
                    [
                        'name' => $this->facilityName($row['NAMA']),
                        'provider_type' => $providerType,
                        'facility_type_raw' => $type,
                        'address' => $this->title($row['ALAMAT'] ?? ''),
                        'postcode' => $this->postcode($row['POSKOD'] ?? ''),
                        'district' => $this->title($row['DAERAH'] ?? ''),
                        'state' => $this->title($row['NEGERI'] ?? ''),
                        'phone' => $this->clean($row['TELEFON'] ?? '') ?: null,
                        'latitude' => round((float) $row['LATITUD'], 6),
                        'longitude' => round((float) $row['LONGITUD'], 6),
                        'verification_status' => ProviderVerification::OfficialDataset,
                        'is_active' => true,
                    ],
                );

                $provider->services()->updateOrCreate(['specialty' => $specialty], [
                    'stage' => $specialty->defaultStage(),
                    'evidence' => 'MoH facility type: '.$this->title($type).'. Services offered are not stated in the dataset.',
                ]);
            }

            $retired = SupportProvider::query()
                ->where('support_source_id', $source->id)
                ->where('is_active', true)
                ->whereNotIn('external_ref', $seen)
                ->update(['is_active' => false]);

            return ['listed' => $listed, 'retired' => $retired, 'postcodes' => $this->rebuildPostcodeAreas($rows)];
        });

        $this->info(sprintf('Listed %d facilities, marked %d no longer in the dataset as inactive, and mapped %d postcodes.', $result['listed'], $result['retired'], $result['postcodes']));

        return self::SUCCESS;
    }

    /**
     * Download the published file into private storage.
     */
    private function download(): string
    {
        $this->line('Downloading the published MoH dataset...');

        $response = Http::timeout(60)->withHeaders(['User-Agent' => 'Cognitia/1.0'])->get(self::DATASET_URL);

        if (! $response->successful()) {
            throw new RuntimeException('The MoH dataset could not be downloaded (HTTP '.$response->status().').');
        }

        Storage::disk('local')->put('moh/facilities_master.csv', $response->body());

        return Storage::disk('local')->path('moh/facilities_master.csv');
    }

    /**
     * Read the CSV into rows keyed by column name. fgetcsv handles quoted line breaks.
     *
     * @return list<array<string, string>>
     */
    private function readCsv(string $path): array
    {
        $handle = @fopen($path, 'r');

        if ($handle === false) {
            throw new RuntimeException("The file {$path} could not be opened.");
        }

        $header = fgetcsv($handle, escape: '');

        if (! is_array($header)) {
            throw new RuntimeException('The file is empty.');
        }

        $header = array_map(fn (?string $name): string => $this->clean((string) $name), $header);
        $rows = [];

        while (($values = fgetcsv($handle, escape: '')) !== false) {
            if ($values === [null] || count($values) !== count($header)) {
                continue;
            }

            $rows[] = array_combine($header, array_map(fn (?string $value): string => (string) $value, $values));
        }

        fclose($handle);

        return $rows;
    }

    /**
     * Rebuild approximate postcode centres from every facility with a postcode and coordinates.
     *
     * @param  list<array<string, string>>  $rows
     */
    private function rebuildPostcodeAreas(array $rows): int
    {
        /** @var array<string, array{lat: float, lng: float, n: int, district: string, state: string}> $areas */
        $areas = [];

        foreach ($rows as $row) {
            $postcode = $this->postcode($row['POSKOD'] ?? '');

            if ($postcode === null || ! $this->hasMalaysianCoordinates($row)) {
                continue;
            }

            $areas[$postcode] ??= ['lat' => 0.0, 'lng' => 0.0, 'n' => 0, 'district' => $this->title($row['DAERAH'] ?? ''), 'state' => $this->title($row['NEGERI'] ?? '')];
            $areas[$postcode]['lat'] += (float) $row['LATITUD'];
            $areas[$postcode]['lng'] += (float) $row['LONGITUD'];
            $areas[$postcode]['n']++;
        }

        foreach ($areas as $postcode => $area) {
            PostcodeArea::query()->updateOrCreate(['postcode' => $postcode], [
                'latitude' => round($area['lat'] / $area['n'], 6),
                'longitude' => round($area['lng'] / $area['n'], 6),
                'district' => $area['district'] ?: null,
                'state' => $area['state'] ?: null,
                'facility_count' => $area['n'],
            ]);
        }

        return count($areas);
    }

    /**
     * Whether the row has coordinates inside Malaysia's bounding box.
     *
     * @param  array<string, string>  $row
     */
    private function hasMalaysianCoordinates(array $row): bool
    {
        $latitude = (float) ($row['LATITUD'] ?? 0);
        $longitude = (float) ($row['LONGITUD'] ?? 0);

        return $latitude >= 0.8 && $latitude <= 7.5 && $longitude >= 99.5 && $longitude <= 119.5;
    }

    /**
     * A five-digit postcode, or null.
     */
    private function postcode(string $value): ?string
    {
        $digits = preg_replace('/\D/', '', $value) ?? '';

        return strlen($digits) === 5 ? $digits : null;
    }

    /**
     * Collapse whitespace and line breaks.
     */
    private function clean(string $value): string
    {
        return trim((string) preg_replace('/\s+/u', ' ', $value));
    }

    /**
     * A readable facility name. The dataset abbreviates Klinik Kesihatan as "KK"; it is spelled
     * out, and the KKIA and KD abbreviations keep their capitals.
     */
    private function facilityName(string $value): string
    {
        $name = $this->title($value);
        $name = (string) preg_replace('/^Kk(?=\s)/u', 'Klinik Kesihatan', $name);

        $name = (string) preg_replace_callback('/\b(Kkia|Kd|Kpm|Hukm|Ppum|Ukm|Usm|Upm|Um|Iium|Hsnz|Hrpz)\b/u', fn (array $match): string => mb_strtoupper($match[1]), $name);

        return (string) preg_replace('/\bUitm\b/u', 'UiTM', $name);
    }

    /**
     * Readable capitalisation for the dataset's all-capital text.
     */
    private function title(string $value): string
    {
        return mb_convert_case(mb_strtolower($this->clean($value)), MB_CASE_TITLE, 'UTF-8');
    }
}
