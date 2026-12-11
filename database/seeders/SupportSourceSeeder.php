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
            // JKM publishes these lists as web pages only (no download, all rights reserved), so they are linked, not copied.
            ['jkm-pdk', 'JKM: Community Rehabilitation Programme (PDK) centres', 'https://www.jkm.gov.my/main/location/pdk', 'The Social Welfare Department\'s list of PDK centres, searchable by state and district. PDK centres are community programmes, not diagnostic services.', SourcePermission::LinkOnly, false],
            ['jkm-pkmd', 'JKM: District Social Welfare Offices (PKMD)', 'https://www.jkm.gov.my/main/location/pejabat-kebajikan-masyarakat-daerah', 'Contact details for each district welfare office, for OKU registration and welfare assistance.', SourcePermission::LinkOnly, false],
            ['jkm-oku-services', 'JKM: Services for persons with disabilities (OKU)', 'https://www.jkm.gov.my/main/submenu/orangkurangupaya?menu=Orang%20Kurang%20Upaya', 'OKU registration, PDK, the one-stop service centres (PKS), Taman Sinar Harapan and the autism learning fee subsidy.', SourcePermission::LinkOnly, false],
            ['nasom', 'NASOM: National Autism Society of Malaysia', 'https://www.nasom.org.my/', 'A non-profit society running early intervention and other programmes for autistic people since 1986.', SourcePermission::LinkOnly, false],
            ['mscp-directory', 'MSCP: Find a Clinical Psychologist', 'https://mscp.my/', 'The Malaysian Society of Clinical Psychology\'s directory of clinical psychologists.', SourcePermission::LinkOnly, false],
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
