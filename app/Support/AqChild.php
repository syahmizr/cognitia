<?php

namespace App\Support;

use App\Enums\ResponseFormat;
use App\Enums\ScoringDirection;
use App\Enums\VersionStatus;
use App\Models\ChecklistItem;
use App\Models\InstrumentVersion;

/**
 * The 41-item AQ-Child (Autism Spectrum Quotient: Children's Version), in Bahasa Melayu and
 * in English. Both languages carry the same 41 items in the same order with the same scoring.
 *
 * Item selection follows Hashmi, Ah Gang, Sombuling, Md Nawi & Megat Ahmad (2021),
 * "Psychometric properties and factor structure of the Malay autism spectrum quotient:
 * children's version", Malays J Med Sci 28(6):108–120, doi:10.21315/mjms2021.28.6.11:
 * items 9, 13, 21, 23, 24, 29, 30, 43 and 49 of the 50-item questionnaire were removed
 * (p. 114), leaving 41 items, scored 0 to 3 each, with a reported cut-off of 63 (Table 6).
 *
 * The Malay wording is taken verbatim from the supplied 50-item Bahasa Melayu form
 * ("Soal Selidik Tingkah Laku dan Personaliti Bagi Kanak-Kanak", ©BA-SBC-SW-CA). The English
 * wording is taken verbatim from the supplied 50-item English form ("Cambridge University
 * Behaviour and Personality Questionnaire For Children", ©BA-SBC-SW-CA), keeping the same 41
 * items. The cut-off of 63 was reported for the Malay version; it is applied to the English
 * wording of the same items as well.
 *
 * The per-item scoring directions come from the original ARC AQ-Child scoring key, because
 * the paper's list of reverse items (1, 3, 8, 10, 11 and 14 only, p. 109) is incomplete.
 * The combination is a mapping derived for Cognitia, not a separately published 41-item
 * scoring manual (see docs/instruments/aq-child-41.md). The version is seeded as a draft;
 * an administrator activates it.
 */
final class AqChild
{
    /**
     * The number of items in the validated Malay version.
     */
    public const ITEM_COUNT = 41;

    /**
     * Items of the 50-item questionnaire removed in the validated version (paper, p. 114).
     *
     * @var list<int>
     */
    public const EXCLUDED_ITEMS = [9, 13, 21, 23, 24, 29, 30, 43, 49];

    /**
     * The total score reported as the cut-off for the 41-item version (paper, Table 6:
     * sensitivity 0.93, specificity 0.99).
     */
    public const CUT_OFF = 63;

    /**
     * The highest possible total: 41 items scored 0 to 3.
     */
    public const MAX_SCORE = 123;

    /**
     * The age range of the validation study (children aged 6 to 12 years), in months:
     * from the sixth birthday to the day before the thirteenth.
     */
    public const MIN_AGE_MONTHS = 72;

    public const MAX_AGE_MONTHS = 155;

    public const VERSION_LABEL = 'Malay 41-item (Hashmi et al. 2021)';

    public const NAME = 'Autism Spectrum Quotient: Children\'s Version (AQ-Child), Malay 41-item version';

    public const COPYRIGHT_NOTICE = '©BA-SBC-SW-CA';

    public const ENGLISH_VERSION_LABEL = 'English 41-item (Hashmi et al. 2021 item set)';

    public const ENGLISH_NAME = 'Autism Spectrum Quotient: Children\'s Version (AQ-Child), English 41-item version';

    public const SOURCE_REFERENCE = 'Item set and cut-off: Hashmi SI, Ah Gang GC, Sombuling A, Md Nawi NH, Megat Ahmad PH. Psychometric properties and factor structure of the Malay autism spectrum quotient: children\'s version. Malays J Med Sci. 2021;28(6):108–120. https://doi.org/10.21315/mjms2021.28.6.11. Malay wording: supplied 50-item form "Soal Selidik Tingkah Laku dan Personaliti Bagi Kanak-Kanak, Universiti Cambridge". Item scoring directions: original ARC scoring key "The Child Autism Spectrum Quotient (AQ), Ages 4-11: Scoring Key" (Auyeung, Baron-Cohen, Wheelwright & Allison; © MRC-BA/SBC/SJW/CLA Feb 2008), https://www.autismresearchcentre.com/tests/autism-spectrum-quotient-aq-child/. The 41-item scoring is a mapping derived by Cognitia from these two sources, not a separately published manual.';

    public const ENGLISH_SOURCE_REFERENCE = 'Item set and cut-off: Hashmi SI, Ah Gang GC, Sombuling A, Md Nawi NH, Megat Ahmad PH. Psychometric properties and factor structure of the Malay autism spectrum quotient: children\'s version. Malays J Med Sci. 2021;28(6):108–120. https://doi.org/10.21315/mjms2021.28.6.11 (the cut-off was reported for the Malay version). English wording: supplied 50-item form "Cambridge University Behaviour and Personality Questionnaire For Children" (©BA-SBC-SW-CA), same 41 items. Item scoring directions: original ARC AQ-Child scoring key "The Child Autism Spectrum Quotient (AQ), Ages 4-11: Scoring Key" (Auyeung, Baron-Cohen, Wheelwright & Allison; © MRC-BA/SBC/SJW/CLA Feb 2008), https://www.autismresearchcentre.com/tests/autism-spectrum-quotient-aq-child/. The 41-item scoring is a mapping derived by Cognitia from these sources, not a separately published manual.';

    public const PERMISSION_REFERENCE = 'Authorised for this academic project\'s electronic use, as confirmed by the project owner on 25 Nov 2026.';

    public const SCORING_ALGORITHM_VERSION = 'AQ-Child 41 items (Hashmi et al. 2021), item directions from the ARC AQ-Child scoring key (© MRC-BA/SBC/SJW/CLA Feb 2008), total 0–123';

    /**
     * The respondent instructions, verbatim from the supplied form. The form's opening line
     * ("for every child aged 4 years and above") is left out because the validated version
     * applies to children aged 6 to 12; see the discrepancy list in the mapping document.
     */
    public const INSTRUCTIONS = 'Sila jawab setiap soalan berikut mengenai anak anda atau anak yang berada di bawah jagaan anda dengan menandakan kotak yang mencerminkan jawapan anda kepada soalan yang paling sesuai. Jika terdapat sebarang soalan yang anda tidak dapat memberi komen, sila bertanyakan pada anak lelaki anda, anak perempuan, pasangan atau anak tersebut untuk menjawab.';

    /**
     * The English respondent instructions, verbatim from the supplied English form.
     */
    public const ENGLISH_INSTRUCTIONS = 'Please answer each of the following questions about your child or the person who is under your care by ticking a box that reflects your answer to the question most appropriately. If there is any question that you feel not able to comment, please ask your son, daughter, partner or the person to answer.';

    /**
     * The 41 retained items keyed by their original 50-item number, in the original order,
     * with the Malay wording verbatim from the supplied form (including its spelling).
     *
     * @return array<int, string>
     */
    public static function items(): array
    {
        return [
            1 => 'Anak anda lebih suka melakukan perkara dengan orang lain berbanding dengan diri sendiri.',
            2 => 'Anak anda lebih suka melakukan sesuatu dengan cara yang sama dan berulang kali.',
            3 => 'Jika anak anda cuba membayangkan sesuatu, dia mendapati sangat mudah untuk membina gambaran dalam mindanya.',
            4 => 'Anak anda seringkali memberi fokus yang mendalam terhadap sesuatu perkara sehingga mengabaikan perkara lain.',
            5 => 'Anak anda sering mengenalpasti bunyi-bunyi kecil yang tidak dapat dikesan oleh orang lain.',
            6 => 'Anak anda kebiasaannya akan perhatikan nombor rumah atau perkara yang hampir sama.',
            7 => 'Anak anda menghadapi kesukaran memahami peraturan untuk bertingkah laku secara sopan.',
            8 => 'Apabila anak anda membaca cerita, dia dengan mudah membayangkan bagaimana rupa bentuk watak seperti dalam cerita.',
            10 => 'Dalam kumpulan sosial, anak anda mudah mengikuti perbualan dari beberapa orang yang berbeza.',
            11 => 'Anak anda mendapati situasi sosial adalah mudah.',
            12 => 'Anak anda cenderung untuk mengenalpasti sesuatu dengan terperinci berbanding orang lain.',
            14 => 'Anak anda mudah mereka cipta cerita.',
            15 => 'Anak anda lebih tertarik kepada orang berbanding perkara lain.',
            16 => 'Anak anda cenderung untuk mempunyai minat yang sangat kuat di mana dia akan kecewa sekiranya tidak dapat diteruskan.',
            17 => 'Anak anda seronok dengan perbualan sosial.',
            18 => 'Apabila anak anda bercakap, ia selalunya tidak mudah difahami oleh orang lain.',
            19 => 'Anak anda teruja dengan nombor.',
            20 => 'Apabila anak anda membaca cerita, dia mendapati kesukaran untuk memahami niat atau perasaan watak.',
            22 => 'Anak anda mendapati sukar untuk membina persahabatan baru.',
            25 => 'Anak anda tidak berasa kecewa sekiranya rutin hariannya terganggu.',
            26 => 'Anak anda tidak tahu untuk mengekalkan sesuatu perbualan dengan rakan sebaya.',
            27 => 'Anak anda mendapati mudah untuk “membaca perkara tersirat” apabila seseorang berbual dengannya.',
            28 => 'Anak anda selalunya lebih memberi perhatian kepada keseluruhan gambaran berbanding perincian kecil.',
            31 => 'Anak anda boleh mengenalpasti apabila seseorang bosan mendengarnya.',
            32 => 'Anak anda mendapati mudah untuk melakukan secara berulang kali antara aktiviti yang berbeza.',
            33 => 'Apabila anak anda bercakap di telefon, dia tidak pasti bila gilirannya untuk bercakap.',
            34 => 'Anak anda seronok melakukan sesuatu perkara secara spontan.',
            35 => 'Anak anda sering menjadi orang terakhir untuk memahami makna sesuatu jenaka.',
            36 => 'Anak anda mudah memahami apa yang difikirkan atau dirasai oleh orang lain dengan hanya melihat pada wajah mereka.',
            37 => 'Sekiranya ada gangguan, anak anda boleh kembali kepada apa yang dilakukannya dengan cepat.',
            38 => 'Anak anda bagus dalam perbualan sosial.',
            39 => 'Orang di sekeliling kerap memberitahu anak anda bahawa dia asyik melakukan sesuatu perkara yang sama secara berterusan.',
            40 => 'Semasa anak anda berada di prasekolah, dia seronok bermain permainan olok-olok bersama kanak-kanak lain.',
            41 => 'Anak anda suka mengumpul maklumat tentang perkara yang berbentuk kategori (contoh, jenis kereta, jenis burung, jenis kereta api, jenis tumbuh-tumbuhan dan lain-lain).',
            42 => 'Anak anda mendapati sukar untuk membayangkan dirinya menjadi orang lain.',
            44 => 'Anak anda seronok pada acara sosial.',
            45 => 'Anak anda mendapati sukar untuk menjangka niat orang lain.',
            // Truncated on the supplied form ("tuasi baru…"); full wording confirmed by Dr Nurul Hudani Md Nawi, 25 Nov 2026.
            46 => 'Situasi baru membuat anak anda cemas.',
            47 => 'Anak anda seronok berjumpa dengan orang baru.',
            48 => 'Anak anda bagus untuk tidak menyakiti perasaan orang lain.',
            50 => 'Anak anda mendapati sangat mudah bermain bersama kanak-kanak lain yang melibatkan permainan olok-olok.',
        ];
    }

    /**
     * The same 41 retained items in English, keyed by original item number, verbatim from the
     * supplied English form (including its spelling).
     *
     * @return array<int, string>
     */
    public static function englishItems(): array
    {
        return [
            1 => 'S/he prefers to do things with others rather than on her/his own.',
            2 => 'S/he prefers to do things the same way over and over again.',
            3 => 'If s/he tries to imagine something, s/he finds it very easy to create a picture in her/his mind.',
            4 => 'S/he frequently gets so strongly absorbed in one thing that s/he loses sight of other things.',
            5 => 'S/he often notices small sounds when others do not.',
            6 => 'S/he usually notices house numbers or similar strings of information.',
            7 => 'S/he has difficulty understanding rules for polite behaviour.',
            8 => 'When s/he is read a story, s/he can easily imagine what the characters might look like.',
            10 => 'In a social group, s/he can easily keep track of several different people’s conversations.',
            11 => 'S/he finds social situations easy.',
            12 => 'S/he tends to notice details that others do not.',
            14 => 'S/he finds making up stories easy.',
            15 => 'S/he is drawn more strongly to people than to things.',
            16 => 'S/he tends to have very strong interests, which s/he gets upset about if s/he can’t pursue.',
            17 => 'S/he enjoys social chit-chat.',
            18 => 'When s/he talks, it isn’t always easy for others to get a word in edgeways.',
            19 => 'S/he is fascinated by numbers.',
            20 => 'When s/he is read a story, s/he finds it difficult to work out the characters’ intentions or feelings.',
            22 => 'S/he finds it hard to make new friends.',
            25 => 'It does not upset him/her if his/her daily routine is disturbed.',
            26 => 'S/he doesn’t know how to keep a conversation going with her/his peers.',
            27 => 'S/he finds it easy to “read between the lines” when someone is talking to her/him.',
            28 => 'S/he usually concentrates more on the whole picture, rather than the small details.',
            31 => 'S/he knows how to tell if someone listening to him/her is getting bored.',
            32 => 'S/he finds it easy to go back and forth between different activities.',
            33 => 'When s/he talk on the phone, s/he is not sure when it’s her/his turn to speak.',
            34 => 'S/he enjoys doing things spontaneously.',
            35 => 'S/he is often the last to understand the point of a joke.',
            36 => 'S/he finds it easy to work out what someone is thinking or feeling just by looking at their face.',
            37 => 'If there is an interruption, s/he can switch back to what s/he was doing very quickly.',
            38 => 'S/he is good at social chit-chat.',
            39 => 'People often tell her/him that s/he keeps going on and on about the same thing.',
            40 => 'When s/he was in preschool, s/he used to enjoy playing games involving pretending with other children.',
            41 => 'S/he likes to collect information about categories of things (e.g. types of car, types of bird, types of train, types of plant, etc.).',
            42 => 'S/he finds it difficult to imagine what it would be like to be someone else.',
            44 => 'S/he enjoys social occasions.',
            45 => 'S/he finds it difficult to work out people’s intentions.',
            46 => 'New situations make him/her anxious.',
            47 => 'S/he enjoys meeting new people.',
            48 => 'S/he is good at taking care not to hurt other people’s feelings.',
            50 => 'S/he finds it very to easy to play games with children that involve pretending.',
        ];
    }

    /**
     * The retained items in the given questionnaire language ("ms" or "en").
     *
     * @return array<int, string>
     */
    public static function itemsIn(string $language): array
    {
        return $language === 'en' ? self::englishItems() : self::items();
    }

    /**
     * The respondent instructions in the given questionnaire language.
     */
    public static function instructionsIn(string $language): string
    {
        return $language === 'en' ? self::ENGLISH_INSTRUCTIONS : self::INSTRUCTIONS;
    }

    /**
     * The source reference in the given questionnaire language.
     */
    public static function sourceReferenceIn(string $language): string
    {
        return $language === 'en' ? self::ENGLISH_SOURCE_REFERENCE : self::SOURCE_REFERENCE;
    }

    /**
     * Retained items where agreement scores high (Pattern A: definitely agree 3, slightly
     * agree 2, slightly disagree 1, definitely disagree 0), taken item by item from the
     * original AQ-Child scoring key of the Autism Research Centre ("The Child Autism
     * Spectrum Quotient (AQ), Ages 4-11: Scoring Key", © MRC-BA/SBC/SJW/CLA Feb 2008).
     *
     * @var list<int>
     */
    public const AGREE_SCORES_HIGH = [2, 4, 5, 6, 7, 12, 16, 18, 19, 20, 22, 26, 33, 35, 39, 41, 42, 45, 46];

    /**
     * Retained items where disagreement scores high (Pattern B: definitely agree 0, slightly
     * agree 1, slightly disagree 2, definitely disagree 3), from the same ARC scoring key.
     *
     * @var list<int>
     */
    public const DISAGREE_SCORES_HIGH = [1, 3, 8, 10, 11, 14, 15, 17, 25, 27, 28, 31, 32, 34, 36, 37, 38, 40, 44, 47, 48, 50];

    /**
     * The scoring direction of each retained item, keyed by original item number.
     *
     * This is a mapping derived for Cognitia: the item set and cut-off come from the 2021
     * Malay validation study, and each item keeps the direction it has in the original
     * 50-item ARC scoring key. It is not a separately published 41-item scoring manual.
     *
     * @return array<int, ScoringDirection>
     */
    public static function scoringDirections(): array
    {
        return array_replace(
            array_fill_keys(self::AGREE_SCORES_HIGH, ScoringDirection::Agree),
            array_fill_keys(self::DISAGREE_SCORES_HIGH, ScoringDirection::Disagree),
        );
    }

    /**
     * Bring a draft's item wording in line with the confirmed wording above (item 46 was
     * seeded from the truncated form). Published versions are frozen and left alone.
     */
    public static function applyConfirmedWording(InstrumentVersion $version): void
    {
        if (! $version->isEditable()) {
            return;
        }

        $wording = self::itemsIn($version->language);

        $version->items()->get()->each(function (ChecklistItem $item) use ($wording): void {
            $confirmed = $wording[$item->originalNumber()] ?? null;

            if ($confirmed !== null && $item->question_text !== $confirmed) {
                $item->update(['question_text' => $confirmed]);
            }
        });
    }

    /**
     * Fill in the scoring direction of any draft item that has none yet. Published
     * versions are frozen and left alone.
     */
    public static function applyScoringKey(InstrumentVersion $version): void
    {
        if (! $version->isEditable()) {
            return;
        }

        $directions = self::scoringDirections();

        $sourceReference = self::sourceReferenceIn($version->language);

        if ($version->source_reference !== $sourceReference) {
            $version->update(['source_reference' => $sourceReference]);
        }

        $version->items()->whereNull('scoring_direction')->get()->each(function (ChecklistItem $item) use ($directions): void {
            $direction = $directions[$item->originalNumber()] ?? null;

            if ($direction !== null) {
                $item->update(['scoring_direction' => $direction]);
            }
        });
    }

    /**
     * The scoring settings stored with the version.
     *
     * @return array{max_score: int, cut_off: int, item_score_max: int, source: string}
     */
    public static function scoringConfig(): array
    {
        return [
            'max_score' => self::MAX_SCORE,
            'cut_off' => self::CUT_OFF,
            'item_score_max' => 3,
            'source' => 'Hashmi et al. 2021, Malays J Med Sci 28(6), Table 6',
        ];
    }

    /**
     * Create the AQ-Child version as a draft with its 41 items, numbered 1 to 41 for
     * display and keeping their original numbers. Returns the existing version when it
     * has been created before.
     */
    public static function seedDraft(): InstrumentVersion
    {
        $existing = InstrumentVersion::query()
            ->where('code', InstrumentVersion::AQ_CHILD)
            ->where('language', 'ms')
            ->where('version_label', self::VERSION_LABEL)
            ->first();

        if ($existing !== null) {
            self::applyScoringKey($existing);
            self::applyConfirmedWording($existing);

            return $existing;
        }

        $version = InstrumentVersion::create([
            'code' => InstrumentVersion::AQ_CHILD,
            'name' => self::NAME,
            'language' => 'ms',
            'response_format' => ResponseFormat::Likert4,
            'version_label' => self::VERSION_LABEL,
            'copyright_notice' => self::COPYRIGHT_NOTICE,
            'instructions' => self::INSTRUCTIONS,
            'min_age_months' => self::MIN_AGE_MONTHS,
            'max_age_months' => self::MAX_AGE_MONTHS,
            'scoring_config' => self::scoringConfig(),
            'permission_reference' => self::PERMISSION_REFERENCE,
            'source_reference' => self::SOURCE_REFERENCE,
            'status' => VersionStatus::Draft,
        ]);

        self::seedItems($version);

        return $version;
    }

    /**
     * Create the English AQ-Child version as a draft with the same 41 items, in the same
     * order and with the same scoring directions as the Malay one. Returns the existing
     * version when it has been created before.
     */
    public static function seedEnglishDraft(): InstrumentVersion
    {
        $existing = InstrumentVersion::query()
            ->where('code', InstrumentVersion::AQ_CHILD)
            ->where('language', 'en')
            ->where('version_label', self::ENGLISH_VERSION_LABEL)
            ->first();

        if ($existing !== null) {
            self::applyScoringKey($existing);
            self::applyConfirmedWording($existing);

            return $existing;
        }

        $version = InstrumentVersion::create([
            'code' => InstrumentVersion::AQ_CHILD,
            'name' => self::ENGLISH_NAME,
            'language' => 'en',
            'response_format' => ResponseFormat::Likert4,
            'version_label' => self::ENGLISH_VERSION_LABEL,
            'copyright_notice' => self::COPYRIGHT_NOTICE,
            'instructions' => self::ENGLISH_INSTRUCTIONS,
            'min_age_months' => self::MIN_AGE_MONTHS,
            'max_age_months' => self::MAX_AGE_MONTHS,
            'scoring_config' => self::scoringConfig(),
            'permission_reference' => self::PERMISSION_REFERENCE,
            'source_reference' => self::ENGLISH_SOURCE_REFERENCE,
            'status' => VersionStatus::Draft,
        ]);

        self::seedItems($version);

        return $version;
    }

    /**
     * Create the 41 items on the given version, in the version's language.
     */
    public static function seedItems(InstrumentVersion $version): void
    {
        $directions = self::scoringDirections();
        $sequence = 0;

        foreach (self::itemsIn($version->language) as $originalNumber => $question) {
            $version->items()->create([
                'item_number' => ++$sequence,
                'source_item_number' => $originalNumber,
                'question_text' => $question,
                'scoring_direction' => $directions[$originalNumber] ?? null,
            ]);
        }
    }
}
