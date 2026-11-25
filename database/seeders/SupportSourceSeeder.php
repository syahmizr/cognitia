<?php

namespace Database\Seeders;

use App\Enums\SourcePermission;
use App\Models\SupportSource;
use Illuminate\Database\Seeder;

/**
 * The registers and directories Find professional support points families to. Third-party
 * directories are "link only": no data is copied from them without written permission.
 * Safe to run again; existing rows are updated, never removed.
 */
class SupportSourceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sources = [
            [SupportSource::CURATED, 'Cognitia administrators', null, 'Listings added by an administrator after checking an official register or with the publisher\'s written permission.', SourcePermission::PermissionGranted, false],
            ['mmc-medical-register', 'Malaysian Medical Council: Medical Register', 'https://merits.mmc.gov.my/search', 'Check that a doctor is registered to practise in Malaysia.', SourcePermission::LinkOnly, true],
            ['mmc-specialist-register', 'National Specialist Register', 'https://www.nsr.org.my/list11.asp', 'Find registered specialists, including developmental paediatrics, paediatrics and child and adolescent psychiatry.', SourcePermission::LinkOnly, true],
            ['moh-allied-health-register', 'Ministry of Health: Allied Health Practitioner register', 'https://mhps.moh.gov.my/SEARCH/', 'Check the registration of allied health practitioners such as therapists.', SourcePermission::LinkOnly, true],
            ['mash-directory', 'MASH: Find a Professional', 'https://mash.org.my/directories/', 'Speech-language therapists and audiologists who are members of the Malaysian Association of Speech-Language and Hearing.', SourcePermission::LinkOnly, false],
            ['necic-directories', 'NECIC: resources and directories', 'https://necicmalaysia.org/resources-directories/', 'Links to early intervention directories. NECIC states these providers have not been vetted.', SourcePermission::LinkOnly, false],
        ];

        foreach ($sources as [$key, $name, $url, $description, $permission, $isRegister]) {
            SupportSource::query()->updateOrCreate(['key' => $key], [
                'name' => $name,
                'url' => $url,
                'description' => $description,
                'permission_status' => $permission,
                'is_register' => $isRegister,
            ]);
        }
    }
}
