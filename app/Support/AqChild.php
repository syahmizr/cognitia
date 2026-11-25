<?php

namespace App\Support;

use App\Enums\ResponseFormat;
use App\Enums\ScoringDirection;
use App\Enums\VersionStatus;
use App\Models\ChecklistItem;
use App\Models\InstrumentVersion;

/**
 * The 41-item Malay AQ-Child (Autism Spectrum Quotient: Children's Version).
 *
 * Item selection follows Hashmi, Ah Gang, Sombuling, Md Nawi & Megat Ahmad (2021),
 * "Psychometric properties and factor structure of the Malay autism spectrum quotient:
 * children's version", Malays J Med Sci 28(6):108–120, doi:10.21315/mjms2021.28.6.11:
 * items 9, 13, 21, 23, 24, 29, 30, 43 and 49 of the 50-item questionnaire were removed
 * (p. 114), leaving 41 items, scored 0 to 3 each, with a reported cut-off of 63 (Table 6).
 *
 * The Malay wording is taken verbatim from the supplied 50-item Bahasa Melayu form
 * ("Soal Selidik Tingkah Laku dan Personaliti Bagi Kanak-Kanak", ©BA-SBC-SW-CA).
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

    public const SOURCE_REFERENCE = 'Item set and cut-off: Hashmi SI, Ah Gang GC, Sombuling A, Md Nawi NH, Megat Ahmad PH. Psychometric properties and factor structure of the Malay autism spectrum quotient: children\'s version. Malays J Med Sci. 2021;28(6):108–120. https://doi.org/10.21315/mjms2021.28.6.11. Malay wording: supplied 50-item form "Soal Selidik Tingkah Laku dan Personaliti Bagi Kanak-Kanak, Universiti Cambridge". Item scoring directions: original ARC scoring key "The Child Autism Spectrum Quotient (AQ), Ages 4-11: Scoring Key" (Auyeung, Baron-Cohen, Wheelwright & Allison; © MRC-BA/SBC/SJW/CLA Feb 2008), https://www.autismresearchcentre.com/tests/autism-spectrum-quotient-aq-child/. The 41-item scoring is a mapping derived by Cognitia from these two sources, not a separately published manual.';

    public const PERMISSION_REFERENCE = 'Authorised for this academic project\'s electronic use, as confirmed by the project owner on 25 Nov 2026.';

    public const SCORING_ALGORITHM_VERSION = 'Malay AQ-Child 41 items (Hashmi et al. 2021), item directions from the ARC AQ-Child scoring key (© MRC-BA/SBC/SJW/CLA Feb 2008), total 0–123';

    /**
     * The respondent instructions, verbatim from the supplied form. The form's opening line
     * ("for every child aged 4 years and above") is left out because the validated version
     * applies to children aged 6 to 12; see the discrepancy list in the mapping document.
     */
    public const INSTRUCTIONS = 'Sila jawab setiap soalan berikut mengenai anak anda atau anak yang berada di bawah jagaan anda dengan menandakan kotak yang mencerminkan jawapan anda kepada soalan yang paling sesuai. Jika terdapat sebarang soalan yang anda tidak dapat memberi komen, sila bertanyakan pada anak lelaki anda, anak perempuan, pasangan atau anak tersebut untuk menjawab.';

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

        $wording = self::items();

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

        if ($version->source_reference !== self::SOURCE_REFERENCE) {
            $version->update(['source_reference' => self::SOURCE_REFERENCE]);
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
     * Create the 41 items on the given version.
     */
    public static function seedItems(InstrumentVersion $version): void
    {
        $directions = self::scoringDirections();
        $sequence = 0;

        foreach (self::items() as $originalNumber => $question) {
            $version->items()->create([
                'item_number' => ++$sequence,
                'source_item_number' => $originalNumber,
                'question_text' => $question,
                'scoring_direction' => $directions[$originalNumber] ?? null,
            ]);
        }
    }
}
