<?php

namespace Database\Seeders;

use App\Enums\ActivityArea;
use App\Enums\ContentStatus;
use App\Enums\ResourceCategory;
use App\Models\LearningResource;
use App\Models\ParentActivity;
use Illuminate\Database\Seeder;

/**
 * The first resources and activities for the parent library. Every link was opened and checked
 * on {@see self::CHECKED_ON}. Resources are described in Cognitia's own words and linked, never
 * copied (WHO materials are CC BY-NC-SA 3.0 IGO). Activities are adapted, with attribution, from
 * the CDC "What You Can Do" lists, which CDC allows to be reused with credit. Existing rows are
 * left as they are, so an administrator's edits are never overwritten.
 */
class LearningLibrarySeeder extends Seeder
{
    /**
     * The day every link and source below was checked.
     */
    public const CHECKED_ON = '2026-11-26';

    /**
     * Who checked the activities against their source.
     */
    private const REVIEWER = 'Cognitia team (checked against the CDC source)';

    /**
     * Links that are no longer offered: an outside app and a video library.
     *
     * @var list<string>
     */
    private const WITHDRAWN = [
        'https://www.cdc.gov/act-early/milestones-app/index.html',
        'https://www.cdc.gov/act-early/milestones-in-action/index.html',
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Links to an outside app and video library were withdrawn; earlier copies are archived, not deleted.
        LearningResource::query()->whereIn('url', self::WITHDRAWN)->update(['status' => ContentStatus::Archived]);

        foreach ($this->resources() as $order => $resource) {
            LearningResource::query()->firstOrCreate(['url' => $resource['url']], [
                ...$resource,
                'verified_on' => self::CHECKED_ON,
                'status' => ContentStatus::Published,
                'sort_order' => ($order + 1) * 10,
            ]);
        }

        foreach ($this->activities() as $activity) {
            ParentActivity::query()->firstOrCreate(['slug' => $activity['slug']], [
                ...$activity,
                'reviewed_by' => self::REVIEWER,
                'reviewed_on' => self::CHECKED_ON,
                'status' => ContentStatus::Published,
            ]);
        }
    }

    /**
     * Links to trusted publishers.
     *
     * @return list<array<string, mixed>>
     */
    private function resources(): array
    {
        $who = 'CC BY-NC-SA 3.0 IGO. Linked, not copied.';
        $cdc = 'Source: CDC. Linked. Use of this link does not imply endorsement by CDC or HHS.';

        return [
            [
                'collection' => LearningResource::CAREGIVER_SKILLS, 'category' => ResourceCategory::CaregiverEducation, 'publisher' => 'World Health Organization',
                'url' => 'https://www.who.int/teams/mental-health-and-substance-use/treatment-care/who-caregivers-skills-training-for-families-of-children-with-developmental-delays-and-disorders',
                'language' => 'en', 'published_on' => null, 'licence_note' => $who,
                'title' => ['en' => 'WHO Caregiver Skills Training (CST)', 'ms' => 'Latihan Kemahiran Penjaga (CST) WHO'],
                'description' => ['en' => 'WHO\'s programme that teaches families everyday ways to support a child\'s engagement, communication, behaviour and daily living skills at home. It is run in groups by trained facilitators; WHO also lists an online version for caregivers.', 'ms' => 'Program WHO yang mengajar keluarga cara harian untuk menyokong penglibatan, komunikasi, tingkah laku dan kemahiran hidup harian anak di rumah. Ia dijalankan secara berkumpulan oleh fasilitator terlatih; WHO juga menyenaraikan versi dalam talian untuk penjaga.'],
                'audience' => ['en' => 'Caregivers of children aged 2 to 9 with developmental delays or disabilities', 'ms' => 'Penjaga kanak-kanak berumur 2 hingga 9 tahun yang mengalami kelewatan perkembangan atau kurang upaya'],
            ],
            [
                'collection' => LearningResource::CAREGIVER_SKILLS, 'category' => ResourceCategory::CaregiverEducation, 'publisher' => 'World Health Organization',
                'url' => 'https://www.who.int/publications/i/item/9789240048836', 'language' => 'en', 'published_on' => '2022-04-27', 'licence_note' => $who,
                'title' => ['en' => 'Caregiver skills training: introduction', 'ms' => 'Latihan kemahiran penjaga: pengenalan'],
                'description' => ['en' => 'How the five-part CST package is organised and delivered: the sessions, home visits and who runs them. Useful for understanding what the programme involves.', 'ms' => 'Cara pakej CST lima bahagian disusun dan disampaikan: sesi, lawatan ke rumah dan siapa yang menjalankannya. Berguna untuk memahami kandungan program ini.'],
                'audience' => ['en' => 'Parents, caregivers and professionals', 'ms' => 'Ibu bapa, penjaga dan profesional'],
            ],
            [
                'collection' => LearningResource::CAREGIVER_SKILLS, 'category' => ResourceCategory::Communication, 'publisher' => 'World Health Organization',
                'url' => 'https://www.who.int/publications/i/item/9789240048911', 'language' => 'en', 'published_on' => '2022-04-27', 'licence_note' => $who,
                'title' => ['en' => 'Caregiver skills training: participants\' guide (sessions 1 to 9)', 'ms' => 'Latihan kemahiran penjaga: panduan peserta (sesi 1 hingga 9)'],
                'description' => ['en' => 'The illustrated guide for families taking part in the group sessions. It covers getting and keeping a child engaged, communication, play, daily routines and setting goals together.', 'ms' => 'Panduan bergambar untuk keluarga yang menyertai sesi berkumpulan. Ia merangkumi cara menarik dan mengekalkan penglibatan anak, komunikasi, bermain, rutin harian dan menetapkan matlamat bersama.'],
                'audience' => ['en' => 'Families taking part in a CST programme', 'ms' => 'Keluarga yang menyertai program CST'],
            ],
            [
                'collection' => LearningResource::CAREGIVER_SKILLS, 'category' => ResourceCategory::FamilySupport, 'publisher' => 'World Health Organization',
                'url' => 'https://www.who.int/publications/i/item/9789240120983', 'language' => 'en', 'published_on' => '2026-05-07', 'licence_note' => $who,
                'title' => ['en' => 'Caregiver skills training: caregiver well-being', 'ms' => 'Latihan kemahiran penjaga: kesejahteraan penjaga'],
                'description' => ['en' => 'Three group sessions about looking after yourself as a caregiver. They can be used alongside the CST programme or on their own.', 'ms' => 'Tiga sesi berkumpulan tentang menjaga diri anda sebagai penjaga. Ia boleh digunakan bersama program CST atau secara berasingan.'],
                'audience' => ['en' => 'Parents and caregivers', 'ms' => 'Ibu bapa dan penjaga'],
            ],
            [
                'collection' => LearningResource::CHILD_DEVELOPMENT, 'category' => ResourceCategory::ChildDevelopment, 'publisher' => 'CDC (United States)',
                'url' => 'https://www.cdc.gov/act-early/milestones/index.html', 'language' => 'en', 'published_on' => null, 'licence_note' => $cdc,
                'title' => ['en' => 'CDC developmental milestones, 2 months to 5 years', 'ms' => 'Pencapaian perkembangan CDC, 2 bulan hingga 5 tahun'],
                'description' => ['en' => 'Age-by-age checklists of what most children can do in social, language, thinking and movement skills, with tips and activities for each age.', 'ms' => 'Senarai semak mengikut umur tentang apa yang kebanyakan kanak-kanak boleh lakukan dalam kemahiran sosial, bahasa, pemikiran dan pergerakan, dengan tip dan aktiviti untuk setiap umur.'],
                'audience' => ['en' => 'Parents of young children', 'ms' => 'Ibu bapa kanak-kanak kecil'],
            ],
            [
                'collection' => LearningResource::CHILD_DEVELOPMENT, 'category' => ResourceCategory::ChildDevelopment, 'publisher' => 'CDC (United States)',
                'url' => 'https://www.cdc.gov/act-early/families/concerned.html', 'language' => 'en', 'published_on' => null, 'licence_note' => $cdc,
                'title' => ['en' => 'Concerned about your child\'s development?', 'ms' => 'Bimbang tentang perkembangan anak anda?'],
                'description' => ['en' => 'What to do when you have a concern: talk with your child\'s doctor, ask about screening, and do not wait. The services it names are American; in Malaysia, start with your Klinik Kesihatan or family doctor.', 'ms' => 'Apa yang perlu dilakukan apabila anda bimbang: berbincang dengan doktor anak anda, bertanya tentang saringan, dan jangan tunggu. Perkhidmatan yang disebut adalah di Amerika; di Malaysia, mulakan di Klinik Kesihatan atau doktor keluarga anda.'],
                'audience' => ['en' => 'Parents with a concern', 'ms' => 'Ibu bapa yang bimbang'],
            ],
            [
                'collection' => null, 'category' => ResourceCategory::EarlyIntervention, 'publisher' => 'CDC (United States)',
                'url' => 'https://www.cdc.gov/act-early/early-intervention/index.html', 'language' => 'en', 'published_on' => null, 'licence_note' => $cdc,
                'title' => ['en' => 'What early intervention is', 'ms' => 'Apakah intervensi awal'],
                'description' => ['en' => 'Why support for babies and young children with developmental delays matters and what it can include. It describes the American system; Malaysian services are arranged differently.', 'ms' => 'Mengapa sokongan untuk bayi dan kanak-kanak kecil yang mengalami kelewatan perkembangan penting dan apa yang boleh dirangkumi. Ia menerangkan sistem Amerika; perkhidmatan di Malaysia diatur secara berbeza.'],
                'audience' => ['en' => 'Parents and caregivers', 'ms' => 'Ibu bapa dan penjaga'],
            ],
            [
                'collection' => null, 'category' => ResourceCategory::AutismAwareness, 'publisher' => 'National Autism Society of Malaysia (NASOM)',
                'url' => 'https://www.nasom.org.my/', 'language' => 'en', 'published_on' => null, 'licence_note' => null,
                'title' => ['en' => 'NASOM: National Autism Society of Malaysia', 'ms' => 'NASOM: Persatuan Autisme Kebangsaan Malaysia'],
                'description' => ['en' => 'A non-profit society serving autistic people and their families since 1986, with early intervention, vocational and other programmes around Malaysia.', 'ms' => 'Persatuan bukan untung yang berkhidmat kepada individu autistik dan keluarga mereka sejak 1986, dengan program intervensi awal, vokasional dan lain-lain di seluruh Malaysia.'],
                'audience' => ['en' => 'Families of autistic children', 'ms' => 'Keluarga kanak-kanak autistik'],
            ],
            [
                'collection' => null, 'category' => ResourceCategory::EarlyIntervention, 'publisher' => 'National Early Childhood Intervention Council (NECIC)',
                'url' => 'https://necicmalaysia.org/', 'language' => 'en', 'published_on' => null, 'licence_note' => null,
                'title' => ['en' => 'NECIC Malaysia', 'ms' => 'NECIC Malaysia'],
                'description' => ['en' => 'A national council for early childhood intervention, with training, conferences and links to early intervention directories.', 'ms' => 'Majlis kebangsaan untuk intervensi awal kanak-kanak, dengan latihan, persidangan dan pautan ke direktori intervensi awal.'],
                'audience' => ['en' => 'Families and professionals', 'ms' => 'Keluarga dan profesional'],
            ],
            [
                'collection' => null, 'category' => ResourceCategory::ProfessionalServices, 'publisher' => 'Malaysian Association of Speech-Language & Hearing (MASH)',
                'url' => 'https://mash.org.my/', 'language' => 'en', 'published_on' => null, 'licence_note' => null,
                'title' => ['en' => 'MASH: speech-language therapy and audiology', 'ms' => 'MASH: terapi pertuturan-bahasa dan audiologi'],
                'description' => ['en' => 'The professional association for speech-language therapists and audiologists in Malaysia, with a "Find a Professional" directory.', 'ms' => 'Persatuan profesional untuk ahli terapi pertuturan-bahasa dan ahli audiologi di Malaysia, dengan direktori "Find a Professional".'],
                'audience' => ['en' => 'Parents looking for a therapist', 'ms' => 'Ibu bapa yang mencari ahli terapi'],
            ],
            [
                'collection' => null, 'category' => ResourceCategory::ProfessionalServices, 'publisher' => 'Malaysian Society of Clinical Psychology (MSCP)',
                'url' => 'https://mscp.my/', 'language' => 'en', 'published_on' => null, 'licence_note' => null,
                'title' => ['en' => 'MSCP: find a clinical psychologist', 'ms' => 'MSCP: cari ahli psikologi klinikal'],
                'description' => ['en' => 'The society\'s site, with a directory of clinical psychologists in Malaysia.', 'ms' => 'Laman persatuan, dengan direktori ahli psikologi klinikal di Malaysia.'],
                'audience' => ['en' => 'Parents looking for a psychologist', 'ms' => 'Ibu bapa yang mencari ahli psikologi'],
            ],
            [
                'collection' => null, 'category' => ResourceCategory::FamilySupport, 'publisher' => 'Jabatan Kebajikan Masyarakat (JKM)',
                'url' => 'https://www.jkm.gov.my/main/submenu/orangkurangupaya?menu=Orang%20Kurang%20Upaya', 'language' => 'ms', 'published_on' => null, 'licence_note' => null,
                'title' => ['en' => 'JKM services for persons with disabilities (OKU)', 'ms' => 'Perkhidmatan JKM untuk Orang Kurang Upaya (OKU)'],
                'description' => ['en' => 'The Social Welfare Department\'s disability services: OKU registration, community rehabilitation (PDK), one-stop service centres (PKS), Taman Sinar Harapan and the autism learning fee subsidy.', 'ms' => 'Perkhidmatan OKU Jabatan Kebajikan Masyarakat: pendaftaran OKU, Program Pemulihan Dalam Komuniti (PDK), Pusat Khidmat Setempat (PKS), Taman Sinar Harapan dan subsidi yuran pembelajaran kanak-kanak autisme.'],
                'audience' => ['en' => 'Families in Malaysia', 'ms' => 'Keluarga di Malaysia'],
            ],
            [
                'collection' => null, 'category' => ResourceCategory::FamilySupport, 'publisher' => 'Jabatan Kebajikan Masyarakat (JKM)',
                'url' => 'https://www.jkm.gov.my/main/location/pdk', 'language' => 'ms', 'published_on' => null, 'licence_note' => null,
                'title' => ['en' => 'Find a PDK centre near you', 'ms' => 'Cari pusat PDK berhampiran anda'],
                'description' => ['en' => 'JKM\'s list of Community Rehabilitation Programme centres, searchable by state and district. PDK is community support, not a diagnostic service.', 'ms' => 'Senarai pusat Program Pemulihan Dalam Komuniti JKM, boleh dicari mengikut negeri dan daerah. PDK ialah sokongan komuniti, bukan perkhidmatan diagnosis.'],
                'audience' => ['en' => 'Families in Malaysia', 'ms' => 'Keluarga di Malaysia'],
            ],
        ];
    }

    /**
     * Everyday activities adapted from the CDC "What You Can Do" lists for each age.
     *
     * @return list<array<string, mixed>>
     */
    private function activities(): array
    {
        $cdc = fn (string $page, string $age): array => ['source_title' => "CDC: What You Can Do for Your {$age}", 'source_url' => "https://www.cdc.gov/act-early/milestones/{$page}.html"];
        $noSmallParts = ['en' => 'Use only toys and objects too big to swallow, and stay with your child.', 'ms' => 'Gunakan hanya mainan dan objek yang terlalu besar untuk ditelan, dan sentiasa bersama anak anda.'];
        $stop = ['en' => 'Stop if your child is tired or upset, and try again another day.', 'ms' => 'Berhenti jika anak anda letih atau tidak selesa, dan cuba lagi pada hari lain.'];

        return [
            [
                'slug' => 'talk-about-what-you-do', 'area' => ActivityArea::Communication, 'setting' => 'anywhere', 'min_age_months' => 9, 'max_age_months' => 24, 'duration_minutes' => 5,
                ...$cdc('1-year', '1-year-old'),
                'title' => ['en' => 'Talk about what you are doing', 'ms' => 'Ceritakan apa yang anda lakukan'],
                'summary' => ['en' => 'Name things out loud during everyday moments, and build on the sounds and words your child tries.', 'ms' => 'Sebut nama benda dengan kuat semasa aktiviti harian, dan kembangkan bunyi serta perkataan yang dicuba oleh anak anda.'],
                'materials' => ['en' => [], 'ms' => []],
                'instructions' => [
                    'en' => ['While dressing, bathing or cooking, say what you are doing in short words: "Shirt on. Arms up."', 'Pause and look at your child, giving them time to make a sound or a word.', 'If your child tries a word, say it back clearly and add one more word: "Ball. Big ball."'],
                    'ms' => ['Semasa memakai baju, mandi atau memasak, sebut apa yang anda lakukan dengan perkataan pendek: "Pakai baju. Angkat tangan."', 'Berhenti seketika dan pandang anak anda, beri masa untuk dia membuat bunyi atau sebut perkataan.', 'Jika anak anda mencuba sesuatu perkataan, sebut semula dengan jelas dan tambah satu perkataan: "Bola. Bola besar."'],
                ],
                'guidance' => ['en' => 'Any language your family speaks at home is fine. Keep it relaxed; this is conversation, not a lesson.', 'ms' => 'Apa-apa bahasa yang digunakan oleh keluarga anda di rumah adalah baik. Lakukan secara santai; ini perbualan, bukan pelajaran.'],
                'safety' => $stop,
            ],
            [
                'slug' => 'point-and-look-together', 'area' => ActivityArea::JointAttention, 'setting' => 'anywhere', 'min_age_months' => 9, 'max_age_months' => 24, 'duration_minutes' => 5,
                ...$cdc('1-year', '1-year-old'),
                'title' => ['en' => 'Point and look together', 'ms' => 'Tunjuk dan lihat bersama'],
                'summary' => ['en' => 'Point to interesting things and name them, so you and your child look at the same thing together.', 'ms' => 'Tunjuk kepada benda yang menarik dan sebut namanya, supaya anda dan anak melihat benda yang sama bersama-sama.'],
                'materials' => ['en' => [], 'ms' => []],
                'instructions' => [
                    'en' => ['Get down to your child\'s eye level.', 'Point to something nearby, such as a cat or a bus, and say its name with interest.', 'Wait to see if your child looks. If they point to something, look at it too and name it.'],
                    'ms' => ['Turunkan badan setinggi paras mata anak anda.', 'Tunjuk kepada sesuatu berdekatan, seperti kucing atau bas, dan sebut namanya dengan penuh minat.', 'Tunggu untuk melihat sama ada anak anda memandang. Jika dia menunjuk sesuatu, lihat juga dan sebut namanya.'],
                ],
                'guidance' => ['en' => 'Follow what interests your child. Short, frequent moments work better than one long session.', 'ms' => 'Ikut apa yang menarik minat anak anda. Detik yang pendek dan kerap lebih baik daripada satu sesi yang panjang.'],
                'safety' => $stop,
            ],
            [
                'slug' => 'pretend-feeding', 'area' => ActivityArea::Play, 'setting' => 'home', 'min_age_months' => 15, 'max_age_months' => 30, 'duration_minutes' => 10,
                ...$cdc('18-months', '18-month-old'),
                'title' => ['en' => 'Pretend to feed a toy', 'ms' => 'Berpura-pura menyuap mainan'],
                'summary' => ['en' => 'Encourage simple pretend play by feeding a stuffed animal together and taking turns.', 'ms' => 'Galakkan permainan pura-pura yang mudah dengan menyuap anak patung bersama-sama dan bergilir-gilir.'],
                'materials' => ['en' => ['A spoon', 'A stuffed animal or doll', 'A bowl or cup'], 'ms' => ['Sudu', 'Anak patung atau patung', 'Mangkuk atau cawan']],
                'instructions' => [
                    'en' => ['Give your child a spoon and sit the toy in front of you both.', 'Pretend to feed the toy and say "Yum!"', 'Hand the spoon to your child: "Your turn." Take turns feeding the toy.'],
                    'ms' => ['Beri anak anda sudu dan letakkan mainan di hadapan anda berdua.', 'Berpura-pura menyuap mainan itu dan sebut "Sedapnya!"', 'Serahkan sudu kepada anak anda: "Giliran kamu." Bergilir-gilir menyuap mainan itu.'],
                ],
                'guidance' => ['en' => 'If your child does something different with the spoon, join in with their idea.', 'ms' => 'Jika anak anda melakukan sesuatu yang berbeza dengan sudu itu, sertai idea mereka.'],
                'safety' => $noSmallParts,
            ],
            [
                'slug' => 'roll-the-ball', 'area' => ActivityArea::TurnTaking, 'setting' => 'anywhere', 'min_age_months' => 12, 'max_age_months' => 36, 'duration_minutes' => 10,
                ...$cdc('18-months', '18-month-old'),
                'title' => ['en' => 'Roll the ball back and forth', 'ms' => 'Bergolek bola ke sana ke mari'],
                'summary' => ['en' => 'Sit facing each other and roll a ball between you, taking turns.', 'ms' => 'Duduk berhadapan dan golekkan bola antara anda, secara bergilir-gilir.'],
                'materials' => ['en' => ['A soft ball'], 'ms' => ['Bola lembut']],
                'instructions' => [
                    'en' => ['Sit on the floor facing your child, with your legs apart.', 'Roll the ball gently and say "Your turn!"', 'Wait for your child to roll it back, then say "My turn!"'],
                    'ms' => ['Duduk di lantai berhadapan anak anda, dengan kaki dibuka.', 'Golekkan bola perlahan-lahan dan sebut "Giliran kamu!"', 'Tunggu anak anda menggolekkannya kembali, kemudian sebut "Giliran saya!"'],
                ],
                'guidance' => ['en' => 'Cheer each roll. If your child keeps the ball, that is fine; show them again later.', 'ms' => 'Bersorak untuk setiap golekan. Jika anak anda memegang bola itu, tidak mengapa; tunjukkan lagi kemudian.'],
                'safety' => ['en' => 'Play in a clear space away from stairs and hard furniture.', 'ms' => 'Bermain di ruang lapang yang jauh dari tangga dan perabot keras.'],
            ],
            [
                'slug' => 'share-a-picture-book', 'area' => ActivityArea::Reading, 'setting' => 'home', 'min_age_months' => 12, 'max_age_months' => 48, 'duration_minutes' => 10,
                ...$cdc('18-months', '18-month-old'),
                'title' => ['en' => 'Share a picture book', 'ms' => 'Baca buku bergambar bersama'],
                'summary' => ['en' => 'Look at a picture book together, name what you see and let your child turn the pages.', 'ms' => 'Lihat buku bergambar bersama, sebut apa yang anda lihat dan biarkan anak anda menyelak halaman.'],
                'materials' => ['en' => ['A picture book with large pictures'], 'ms' => ['Buku bergambar dengan gambar besar']],
                'instructions' => [
                    'en' => ['Sit close together so you can both see the pictures.', 'Point to pictures and name them, or make the animal sounds.', 'Let your child choose the page and turn it. Follow their interest rather than reading every word.'],
                    'ms' => ['Duduk rapat supaya anda berdua dapat melihat gambar.', 'Tunjuk gambar dan sebut namanya, atau buat bunyi haiwan.', 'Biarkan anak anda memilih dan menyelak halaman. Ikut minatnya, tidak perlu membaca setiap perkataan.'],
                ],
                'guidance' => ['en' => 'Books in any language are good. A few minutes each day matters more than finishing the book.', 'ms' => 'Buku dalam apa-apa bahasa adalah baik. Beberapa minit setiap hari lebih penting daripada menghabiskan buku itu.'],
                'safety' => $stop,
            ],
            [
                'slug' => 'offer-two-choices', 'area' => ActivityArea::Communication, 'setting' => 'home', 'min_age_months' => 18, 'max_age_months' => 48, 'duration_minutes' => 5,
                ...$cdc('18-months', '18-month-old'),
                'title' => ['en' => 'Offer two choices', 'ms' => 'Beri dua pilihan'],
                'summary' => ['en' => 'Give simple choices during the day so your child can point, look or say which one they want.', 'ms' => 'Beri pilihan mudah sepanjang hari supaya anak anda boleh menunjuk, memandang atau menyebut yang mana dia mahu.'],
                'materials' => ['en' => ['Two everyday items, such as two snacks or two shirts'], 'ms' => ['Dua barang harian, seperti dua jenis snek atau dua helai baju']],
                'instructions' => [
                    'en' => ['Hold up two things and name each one: "Banana or apple?"', 'Wait for your child to point, reach, look or say a word.', 'Name their choice as you give it: "Banana. You chose banana."'],
                    'ms' => ['Tunjukkan dua benda dan sebut nama setiap satu: "Pisang atau epal?"', 'Tunggu anak anda menunjuk, mencapai, memandang atau menyebut sesuatu.', 'Sebut pilihannya semasa anda memberikannya: "Pisang. Kamu pilih pisang."'],
                ],
                'guidance' => ['en' => 'Pointing or looking is a real answer. Offer only choices you are happy with.', 'ms' => 'Menunjuk atau memandang ialah jawapan sebenar. Tawarkan hanya pilihan yang anda setuju.'],
                'safety' => ['en' => 'For food choices, offer foods that are safe for your child\'s age.', 'ms' => 'Untuk pilihan makanan, tawarkan makanan yang selamat untuk umur anak anda.'],
            ],
            [
                'slug' => 'ready-set-go', 'area' => ActivityArea::TurnTaking, 'setting' => 'anywhere', 'min_age_months' => 24, 'max_age_months' => 42, 'duration_minutes' => 5,
                ...$cdc('2-years', '2-year-old'),
                'title' => ['en' => 'Ready, set... go!', 'ms' => 'Sedia, mula... jalan!'],
                'summary' => ['en' => 'Say "ready, set" and pause before "go", so your child can join in and start the action.', 'ms' => 'Sebut "sedia, mula" dan berhenti seketika sebelum "jalan", supaya anak anda boleh turut serta dan memulakan aksi.'],
                'materials' => ['en' => ['A toy car or a ball'], 'ms' => ['Kereta mainan atau bola']],
                'instructions' => [
                    'en' => ['Hold the car ready to push and say "Ready, set..."', 'Pause and look at your child expectantly.', 'When your child looks, moves or says "go", push the car. Repeat while it is fun.'],
                    'ms' => ['Pegang kereta itu bersedia untuk ditolak dan sebut "Sedia, mula..."', 'Berhenti seketika dan pandang anak anda dengan penuh harapan.', 'Apabila anak anda memandang, bergerak atau menyebut "jalan", tolak kereta itu. Ulang selagi seronok.'],
                ],
                'guidance' => ['en' => 'Any sign that your child is waiting for "go" counts. You can also take turns being the one who says it.', 'ms' => 'Apa-apa tanda bahawa anak anda menunggu "jalan" dikira. Anda juga boleh bergilir menjadi orang yang menyebutnya.'],
                'safety' => $noSmallParts,
            ],
            [
                'slug' => 'help-at-mealtimes', 'area' => ActivityArea::Routines, 'setting' => 'home', 'min_age_months' => 24, 'max_age_months' => 48, 'duration_minutes' => 10,
                ...$cdc('2-years', '2-year-old'),
                'title' => ['en' => 'Help at mealtimes', 'ms' => 'Membantu semasa waktu makan'],
                'summary' => ['en' => 'Give your child a small job when getting a meal ready, and praise their help.', 'ms' => 'Beri anak anda tugas kecil semasa menyediakan makanan, dan puji bantuannya.'],
                'materials' => ['en' => ['Unbreakable cups or plates', 'Napkins'], 'ms' => ['Cawan atau pinggan yang tidak mudah pecah', 'Napkin']],
                'instructions' => [
                    'en' => ['Choose one simple job, such as putting a cup at each place.', 'Show your child once, then let them try.', 'Thank them by naming what they did: "You put the cups out. Thank you!"'],
                    'ms' => ['Pilih satu tugas mudah, seperti meletakkan cawan di setiap tempat.', 'Tunjukkan kepada anak anda sekali, kemudian biarkan dia mencuba.', 'Ucapkan terima kasih dengan menyebut apa yang dia lakukan: "Kamu letak cawan. Terima kasih!"'],
                ],
                'guidance' => ['en' => 'Doing it "well" does not matter. Taking part in family routines is the point.', 'ms' => 'Melakukannya dengan "betul" tidak penting. Yang penting ialah turut serta dalam rutin keluarga.'],
                'safety' => ['en' => 'Keep hot food, knives and glass out of reach.', 'ms' => 'Jauhkan makanan panas, pisau dan kaca daripada capaian.'],
            ],
            [
                'slug' => 'songs-with-actions', 'area' => ActivityArea::Bonding, 'setting' => 'anywhere', 'min_age_months' => 12, 'max_age_months' => 48, 'duration_minutes' => 5,
                ...$cdc('2-years', '2-year-old'),
                'title' => ['en' => 'Sing songs with actions', 'ms' => 'Nyanyi lagu dengan gerakan'],
                'summary' => ['en' => 'Sing a favourite song with hand movements and pause so your child can fill in a word or an action.', 'ms' => 'Nyanyikan lagu kegemaran dengan gerakan tangan dan berhenti seketika supaya anak anda boleh menyambung perkataan atau gerakan.'],
                'materials' => ['en' => [], 'ms' => []],
                'instructions' => [
                    'en' => ['Pick a short song with actions that your family knows.', 'Sing it slowly, doing the actions face to face.', 'After a few times, pause before a familiar word or action and wait for your child to do it.'],
                    'ms' => ['Pilih lagu pendek dengan gerakan yang diketahui oleh keluarga anda.', 'Nyanyikan perlahan-lahan sambil melakukan gerakan secara bersemuka.', 'Selepas beberapa kali, berhenti sebelum perkataan atau gerakan yang biasa dan tunggu anak anda melakukannya.'],
                ],
                'guidance' => ['en' => 'Repeating the same song many times is good; children enjoy knowing what comes next.', 'ms' => 'Mengulang lagu yang sama berkali-kali adalah baik; kanak-kanak suka mengetahui apa yang akan datang.'],
                'safety' => $stop,
            ],
            [
                'slug' => 'make-a-calm-down-spot', 'area' => ActivityArea::Sensory, 'setting' => 'home', 'min_age_months' => 18, 'max_age_months' => 60, 'duration_minutes' => 15,
                ...$cdc('18-months', '18-month-old'),
                'title' => ['en' => 'Make a calm-down spot', 'ms' => 'Sediakan sudut tenang'],
                'summary' => ['en' => 'Set up a quiet, cosy corner your child can go to with you when they feel upset or overwhelmed.', 'ms' => 'Sediakan sudut yang tenang dan selesa yang boleh dituju oleh anak anda bersama anda apabila dia berasa sedih atau terlalu terbeban.'],
                'materials' => ['en' => ['A cushion or blanket', 'A soft toy', 'A favourite book'], 'ms' => ['Kusyen atau selimut', 'Anak patung lembut', 'Buku kegemaran']],
                'instructions' => [
                    'en' => ['Choose a quiet corner with less noise and bright light.', 'Add a few soft, comforting things your child likes.', 'When your child is upset, go there together and stay close, speaking softly.'],
                    'ms' => ['Pilih sudut yang tenang dengan kurang bunyi dan cahaya terang.', 'Tambah beberapa benda lembut dan menenangkan yang disukai anak anda.', 'Apabila anak anda sedih, pergi ke sana bersama dan duduk rapat sambil bercakap dengan lembut.'],
                ],
                'guidance' => ['en' => 'This is a comfort place, not a punishment. Visit it at calm times too so it feels familiar.', 'ms' => 'Ini tempat untuk ditenangkan, bukan hukuman. Kunjungi juga semasa tenang supaya ia terasa biasa.'],
                'safety' => ['en' => 'Keep cords, small objects and heavy items away from the spot.', 'ms' => 'Jauhkan wayar, objek kecil dan barang berat daripada sudut itu.'],
            ],
            [
                'slug' => 'follow-the-leader', 'area' => ActivityArea::Social, 'setting' => 'outdoors', 'min_age_months' => 30, 'max_age_months' => 60, 'duration_minutes' => 10,
                ...$cdc('30-months', '30-month-old'),
                'title' => ['en' => 'Play follow the leader', 'ms' => 'Main ikut ketua'],
                'summary' => ['en' => 'Take turns copying each other\'s movements, such as hopping, clapping or stomping.', 'ms' => 'Bergilir-gilir meniru pergerakan masing-masing, seperti melompat, bertepuk atau menghentak kaki.'],
                'materials' => ['en' => [], 'ms' => []],
                'instructions' => [
                    'en' => ['Say "Copy me!" and do a simple movement, such as clapping.', 'Cheer when your child copies you.', 'Swap: let your child be the leader and copy what they do.'],
                    'ms' => ['Sebut "Tiru saya!" dan lakukan pergerakan mudah, seperti bertepuk.', 'Bersorak apabila anak anda meniru anda.', 'Bertukar: biarkan anak anda menjadi ketua dan tiru apa yang dia lakukan.'],
                ],
                'guidance' => ['en' => 'Children often enjoy being the leader most. Brothers, sisters and grandparents can join in.', 'ms' => 'Kanak-kanak selalunya paling suka menjadi ketua. Adik-beradik dan datuk nenek boleh turut serta.'],
                'safety' => ['en' => 'Play on a safe, flat surface and watch for traffic outdoors.', 'ms' => 'Bermain di permukaan yang rata dan selamat, dan berhati-hati dengan lalu lintas di luar.'],
            ],
            [
                'slug' => 'playdough-together', 'area' => ActivityArea::Sensory, 'setting' => 'home', 'min_age_months' => 36, 'max_age_months' => 60, 'duration_minutes' => 15,
                ...$cdc('3-years', '3-year-old'),
                'title' => ['en' => 'Playdough together', 'ms' => 'Bermain doh bersama'],
                'summary' => ['en' => 'Squeeze, roll and shape playdough side by side, talking about what you each make.', 'ms' => 'Picit, gulung dan bentukkan doh bersebelahan, sambil berbual tentang apa yang masing-masing buat.'],
                'materials' => ['en' => ['Playdough', 'A plastic cup or cookie cutter'], 'ms' => ['Doh mainan', 'Cawan plastik atau pemotong biskut']],
                'instructions' => [
                    'en' => ['Give each of you some playdough.', 'Copy what your child does, such as rolling a "snake", and name it.', 'Make something together and take turns adding to it.'],
                    'ms' => ['Beri setiap orang sedikit doh.', 'Tiru apa yang anak anda lakukan, seperti menggulung "ular", dan sebut namanya.', 'Buat sesuatu bersama dan bergilir-gilir menambahnya.'],
                ],
                'guidance' => ['en' => 'Some children dislike sticky textures. Let your child decide how much to touch, and try a spoon or cutter instead.', 'ms' => 'Sesetengah kanak-kanak tidak suka tekstur melekit. Biarkan anak anda menentukan berapa banyak untuk disentuh, dan cuba gunakan sudu atau pemotong.'],
                'safety' => ['en' => 'Playdough is not food. Stay with your child and keep it away from very young siblings.', 'ms' => 'Doh mainan bukan makanan. Sentiasa bersama anak anda dan jauhkan daripada adik yang masih kecil.'],
            ],
            [
                'slug' => 'name-the-feeling', 'area' => ActivityArea::Social, 'setting' => 'anywhere', 'min_age_months' => 36, 'max_age_months' => 72, 'duration_minutes' => 5,
                ...$cdc('3-years', '3-year-old'),
                'title' => ['en' => 'Name the feeling', 'ms' => 'Namakan perasaan'],
                'summary' => ['en' => 'Put simple words to feelings, your child\'s and other people\'s, during the day or in a story.', 'ms' => 'Gunakan perkataan mudah untuk perasaan, perasaan anak anda dan orang lain, sepanjang hari atau dalam cerita.'],
                'materials' => ['en' => ['A picture book (optional)'], 'ms' => ['Buku bergambar (pilihan)']],
                'instructions' => [
                    'en' => ['When you notice a feeling, name it: "You are happy. You are smiling."', 'In a story, point to a face and ask "How does he feel?"', 'Share your own feelings simply: "I feel tired. I will sit down."'],
                    'ms' => ['Apabila anda perasan sesuatu perasaan, namakannya: "Kamu gembira. Kamu tersenyum."', 'Dalam cerita, tunjuk satu wajah dan tanya "Apa perasaan dia?"', 'Kongsi perasaan anda dengan mudah: "Saya letih. Saya akan duduk."'],
                ],
                'guidance' => ['en' => 'Name feelings calmly, without judging them. All feelings are allowed; what we do with them can be guided.', 'ms' => 'Namakan perasaan dengan tenang, tanpa menilainya. Semua perasaan dibenarkan; apa yang kita lakukan dengannya boleh dibimbing.'],
                'safety' => $stop,
            ],
            [
                'slug' => 'red-light-green-light', 'area' => ActivityArea::TurnTaking, 'setting' => 'outdoors', 'min_age_months' => 48, 'max_age_months' => 84, 'duration_minutes' => 10,
                ...$cdc('4-years', '4-year-old'),
                'title' => ['en' => 'Red light, green light', 'ms' => 'Lampu merah, lampu hijau'],
                'summary' => ['en' => 'A simple stop-and-go game for practising listening, waiting and taking turns.', 'ms' => 'Permainan berhenti dan jalan yang mudah untuk berlatih mendengar, menunggu dan bergilir.'],
                'materials' => ['en' => [], 'ms' => []],
                'instructions' => [
                    'en' => ['Stand a few steps away from your child.', 'Say "green light" for walking and "red light" for stopping.', 'Swap roles so your child gives the instructions.'],
                    'ms' => ['Berdiri beberapa langkah dari anak anda.', 'Sebut "lampu hijau" untuk berjalan dan "lampu merah" untuk berhenti.', 'Bertukar peranan supaya anak anda pula memberi arahan.'],
                ],
                'guidance' => ['en' => 'Keep it playful. If stopping is hard, make the red light short and celebrate every stop.', 'ms' => 'Kekalkan suasana bermain. Jika sukar berhenti, pendekkan lampu merah dan raikan setiap kali berhenti.'],
                'safety' => ['en' => 'Play away from roads, water and stairs.', 'ms' => 'Bermain jauh dari jalan raya, air dan tangga.'],
            ],
        ];
    }
}
