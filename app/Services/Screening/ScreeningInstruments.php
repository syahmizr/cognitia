<?php

namespace App\Services\Screening;

use App\Models\Assessment;
use App\Models\ChildProfile;
use App\Models\InstrumentVersion;
use App\Support\AqChild;

/**
 * Decides which screening instrument fits a child's age: the M-CHAT-R for toddlers, the
 * AQ-Child for school-age children, or none. Each instrument's own published age range is
 * used; a range is never borrowed from another instrument or another version.
 */
class ScreeningInstruments
{
    /**
     * The instrument code whose age range includes the child, whether or not it is active yet.
     * Null when no instrument in Cognitia covers that age.
     */
    public function codeForAge(int $ageInMonths): ?string
    {
        foreach ([InstrumentVersion::MCHAT_R, InstrumentVersion::AQ_CHILD] as $code) {
            [$from, $to] = $this->ageRange($code);

            if ($ageInMonths >= $from && $ageInMonths <= $to) {
                return $code;
            }
        }

        return null;
    }

    /**
     * The active version that a child of this age can be screened with now, in the interface
     * language where there is a choice. Null when none fits or the fitting one is not active.
     */
    public function activeForAge(int $ageInMonths): ?InstrumentVersion
    {
        $code = $this->codeForAge($ageInMonths);

        return $code === null ? null : InstrumentVersion::active($code);
    }

    /**
     * The age range in months of an instrument: from its active version, otherwise from its
     * latest version (such as an AQ-Child draft), otherwise from its documented range.
     *
     * @return array{0: int, 1: int}
     */
    public function ageRange(string $code): array
    {
        $version = InstrumentVersion::active($code)
            ?? InstrumentVersion::query()->where('code', $code)->latest('id')->first();

        if ($version !== null) {
            return [$version->min_age_months, $version->max_age_months];
        }

        return $code === InstrumentVersion::AQ_CHILD ? [AqChild::MIN_AGE_MONTHS, AqChild::MAX_AGE_MONTHS] : [16, 30];
    }

    /**
     * The child's most recent completed screening with the given instrument.
     */
    public function latestCompleted(ChildProfile $child, string $code): ?Assessment
    {
        return $child->assessments()
            ->completed()
            ->whereHas('instrumentVersion', fn ($query) => $query->where('code', $code))
            ->with(['followupResult', 'instrumentVersion'])
            ->latest('completed_at')
            ->first();
    }

    /**
     * A short explanation for a child no active instrument can screen right now.
     */
    public function unavailableMessage(ChildProfile $child, int $ageInMonths): string
    {
        [$mchatFrom, $mchatTo] = $this->ageRange(InstrumentVersion::MCHAT_R);
        [$aqFrom, $aqTo] = $this->ageRange(InstrumentVersion::AQ_CHILD);

        return match (true) {
            $ageInMonths < $mchatFrom => __('The M-CHAT-R can be used from :min months. You can still note what you see in everyday moments.', ['min' => $mchatFrom]),
            $this->codeForAge($ageInMonths) === InstrumentVersion::AQ_CHILD => __('The AQ-Child for children aged :min to :max years is not available yet. You can still note what you see in everyday moments.', ['min' => intdiv($aqFrom, 12), 'max' => intdiv($aqTo, 12)]),
            default => __('Cognitia\'s questionnaires cover :mchatFrom to :mchatTo months (M-CHAT-R) and :aqFrom to :aqTo years (AQ-Child); :name is :age. You can still note what you see in everyday moments.', [
                'mchatFrom' => $mchatFrom,
                'mchatTo' => $mchatTo,
                'aqFrom' => intdiv($aqFrom, 12),
                'aqTo' => intdiv($aqTo, 12),
                'name' => $child->display_name,
                'age' => ChildProfile::ageLabel($ageInMonths),
            ]),
        };
    }
}
