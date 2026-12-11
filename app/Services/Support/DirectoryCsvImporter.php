<?php

namespace App\Services\Support;

use App\Enums\ProviderType;
use App\Enums\ProviderVerification;
use App\Enums\SourcePermission;
use App\Enums\SupportSpecialty;
use App\Models\AuditLog;
use App\Models\SupportImport;
use App\Models\SupportProvider;
use App\Models\SupportSource;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use InvalidArgumentException;

/**
 * Imports directory listings from an authorised CSV file (for example a list a publisher has
 * given written permission to use). Rows are checked one by one; a bad row is reported and
 * skipped, never guessed at. Listings an administrator has verified are never overwritten by an
 * import: they are reported for review instead. Nothing is deleted; with "mark missing inactive",
 * listings absent from the file are hidden.
 *
 * @phpstan-type Row array<string, string>
 */
class DirectoryCsvImporter
{
    /**
     * The columns the file must have, in any order.
     *
     * @var list<string>
     */
    public const COLUMNS = ['external_ref', 'name', 'provider_type', 'specialties', 'address', 'postcode', 'district', 'state', 'phone', 'website', 'operating_hours', 'services_summary', 'latitude', 'longitude'];

    /**
     * The largest file accepted, in rows.
     */
    public const MAX_ROWS = 5000;

    /**
     * Check a file without changing anything.
     *
     * @return array{rows: int, valid: int, errors: list<string>}
     */
    public function check(string $path): array
    {
        [$rows, $errors] = $this->read($path);
        $valid = 0;

        foreach ($rows as $line => $row) {
            $rowErrors = $this->validateRow($row);

            if ($rowErrors === []) {
                $valid++;
            } else {
                $errors[] = __('Row :row: :errors', ['row' => $line, 'errors' => implode(' ', $rowErrors)]);
            }
        }

        return ['rows' => count($rows), 'valid' => $valid, 'errors' => $errors];
    }

    /**
     * Import a file into a source that allows stored listings.
     */
    public function import(string $path, SupportSource $source, User $administrator, bool $markMissingInactive = false, ?string $fileName = null): SupportImport
    {
        if (! $source->permission_status->allowsListings()) {
            throw new InvalidArgumentException('Listings cannot be stored from a link-only source.');
        }

        [$rows, $errors] = $this->read($path);

        return DB::transaction(function () use ($rows, $errors, $source, $administrator, $markMissingInactive, $fileName): SupportImport {
            $counts = ['created' => 0, 'updated' => 0, 'skipped' => 0];
            $seen = [];

            foreach ($rows as $line => $row) {
                $rowErrors = $this->validateRow($row);

                if ($rowErrors !== []) {
                    $errors[] = __('Row :row: :errors', ['row' => $line, 'errors' => implode(' ', $rowErrors)]);
                    $counts['skipped']++;

                    continue;
                }

                $seen[] = $row['external_ref'];
                $existing = SupportProvider::query()->where('support_source_id', $source->id)->where('external_ref', $row['external_ref'])->first();

                if ($existing?->verified_at !== null) {
                    $errors[] = __('Row :row: ":name" was verified by an administrator, so the import did not change it. Review it by hand.', ['row' => $line, 'name' => $existing->name]);
                    $counts['skipped']++;

                    continue;
                }

                $provider = SupportProvider::query()->updateOrCreate(
                    ['support_source_id' => $source->id, 'external_ref' => $row['external_ref']],
                    [
                        'name' => $row['name'],
                        'provider_type' => ProviderType::from($row['provider_type']),
                        'address' => $row['address'] ?: null,
                        'postcode' => $row['postcode'] ?: null,
                        'district' => $row['district'] ?: null,
                        'state' => $row['state'] ?: null,
                        'phone' => $row['phone'] ?: null,
                        'website' => $row['website'] ?: null,
                        'operating_hours' => $row['operating_hours'] ?: null,
                        'services_summary' => $row['services_summary'] ?: null,
                        'latitude' => round((float) $row['latitude'], 6),
                        'longitude' => round((float) $row['longitude'], 6),
                        'verification_status' => $source->permission_status === SourcePermission::OpenData ? ProviderVerification::OfficialDataset : ProviderVerification::CommunityUnverified,
                        'is_active' => true,
                    ],
                );

                $counts[$provider->wasRecentlyCreated ? 'created' : 'updated']++;

                foreach ($this->specialties($row['specialties']) as $specialty) {
                    $provider->services()->updateOrCreate(['specialty' => $specialty], [
                        'stage' => $specialty->defaultStage(),
                        'evidence' => __('Listed in the file imported from :source.', ['source' => $source->name]),
                    ]);
                }
            }

            $inactivated = $markMissingInactive
                ? SupportProvider::query()
                    ->where('support_source_id', $source->id)
                    ->where('is_active', true)
                    ->whereNull('verified_at')
                    ->whereNotIn('external_ref', $seen)
                    ->update(['is_active' => false])
                : 0;

            $source->update(['last_imported_at' => now()]);

            $import = SupportImport::query()->create([
                'support_source_id' => $source->id,
                'imported_by_user_id' => $administrator->id,
                'file_name' => $fileName,
                'created_count' => $counts['created'],
                'updated_count' => $counts['updated'],
                'inactivated_count' => $inactivated,
                'skipped_count' => $counts['skipped'],
                'errors' => $errors === [] ? null : array_slice($errors, 0, 200),
            ]);

            AuditLog::record('support_provider.imported', $source, null, ['created' => $counts['created'], 'updated' => $counts['updated'], 'inactivated' => $inactivated, 'skipped' => $counts['skipped']], $administrator);

            return $import;
        });
    }

    /**
     * Read the file into rows keyed by their line number in the file.
     *
     * @return array{0: array<int, Row>, 1: list<string>}
     */
    private function read(string $path): array
    {
        $handle = fopen($path, 'r');

        if ($handle === false) {
            return [[], [__('The file could not be opened.')]];
        }

        $header = fgetcsv($handle, escape: '\\');

        if ($header === false) {
            fclose($handle);

            return [[], [__('The file is empty.')]];
        }

        // Strip a UTF-8 byte order mark from the first column name.
        $header = array_map(fn (?string $column): string => mb_strtolower(trim(preg_replace('/^\x{FEFF}/u', '', (string) $column) ?? '')), $header);
        $missing = array_diff(self::COLUMNS, $header);

        if ($missing !== []) {
            fclose($handle);

            return [[], [__('Missing columns: :columns.', ['columns' => implode(', ', $missing)])]];
        }

        $rows = [];
        $errors = [];
        $line = 1;

        while (($values = fgetcsv($handle, escape: '\\')) !== false) {
            $line++;

            if ($values === [null]) {
                continue;
            }

            if (count($rows) >= self::MAX_ROWS) {
                $errors[] = __('Only the first :max rows were read.', ['max' => self::MAX_ROWS]);

                break;
            }

            $values = array_pad(array_map(fn (?string $value): string => trim((string) $value), $values), count($header), '');
            $rows[$line] = array_combine($header, array_slice($values, 0, count($header)));
        }

        fclose($handle);

        return [$rows, $errors];
    }

    /**
     * Check one row. Every listing needs a reference, a name, a type, at least one service and
     * a location, so it can be found and labelled honestly.
     *
     * @param  Row  $row
     * @return list<string>
     */
    private function validateRow(array $row): array
    {
        $validator = Validator::make($row, [
            'external_ref' => ['required', 'string', 'max:60'],
            'name' => ['required', 'string', 'max:200'],
            'provider_type' => ['required', Rule::enum(ProviderType::class)],
            'specialties' => ['required', 'string'],
            'address' => ['nullable', 'string', 'max:500'],
            'postcode' => ['nullable', 'digits:5'],
            'district' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:60'],
            'phone' => ['nullable', 'string', 'max:60'],
            'website' => ['nullable', 'url:http,https', 'max:255'],
            'operating_hours' => ['nullable', 'string', 'max:255'],
            'services_summary' => ['nullable', 'string', 'max:500'],
            'latitude' => ['required', 'numeric', 'between:0.5,7.6'],
            'longitude' => ['required', 'numeric', 'between:99.5,119.5'],
        ], [
            'latitude.between' => __('The latitude must be inside Malaysia.'),
            'longitude.between' => __('The longitude must be inside Malaysia.'),
        ]);

        $errors = $validator->errors()->all();

        if (($row['specialties'] ?? '') !== '' && count($this->specialties($row['specialties'])) !== count(array_filter(explode('|', $row['specialties']), fn (string $value): bool => trim($value) !== ''))) {
            $errors[] = __('Unknown service in ":value". Use the service codes separated by "|".', ['value' => $row['specialties']]);
        }

        return array_values($errors);
    }

    /**
     * The services named in a row, as "code|code".
     *
     * @return list<SupportSpecialty>
     */
    private function specialties(string $value): array
    {
        return array_values(array_filter(array_map(fn (string $code): ?SupportSpecialty => SupportSpecialty::tryFrom(trim($code)), explode('|', $value))));
    }
}
