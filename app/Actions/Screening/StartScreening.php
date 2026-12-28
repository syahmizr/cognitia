<?php

namespace App\Actions\Screening;

use App\Enums\AssessmentStatus;
use App\Models\Assessment;
use App\Models\AuditLog;
use App\Models\ChildProfile;
use App\Models\InstrumentVersion;
use App\Models\RuleSet;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StartScreening
{
    /**
     * Start a new draft screening for the child with the chosen instrument and questionnaire
     * language, or return the unfinished one. The draft keeps that exact instrument version
     * (and so its language) until it is submitted or discarded.
     *
     * Only one draft may exist per child; the child row is locked so that two
     * simultaneous requests cannot create duplicate drafts.
     *
     * @throws ValidationException
     */
    public function handle(User $parent, ChildProfile $child, string $instrumentCode = InstrumentVersion::MCHAT_R, ?string $language = null): Assessment
    {
        return DB::transaction(function () use ($parent, $child, $instrumentCode, $language): Assessment {
            ChildProfile::query()->whereKey($child->id)->lockForUpdate()->first();

            $draft = $child->assessments()->inProgress()->latest('id')->first();

            if ($draft !== null) {
                return $draft;
            }

            $instrument = InstrumentVersion::active($instrumentCode, $language);

            if ($instrument === null || ($instrumentCode === InstrumentVersion::MCHAT_R && RuleSet::active() === null)) {
                throw ValidationException::withMessages(['screening' => __('Screening is not available at the moment because no instrument or rule set has been published.')]);
            }

            $ageInMonths = $child->ageInMonths();

            if (! $instrument->acceptsAge($ageInMonths)) {
                throw ValidationException::withMessages(['screening' => $this->ineligibleMessage($instrument, $child, $ageInMonths)]);
            }

            $assessment = Assessment::create([
                'child_profile_id' => $child->id,
                'completed_by_user_id' => $parent->id,
                'instrument_version_id' => $instrument->id,
                'status' => AssessmentStatus::InProgress,
                'child_age_months' => $ageInMonths,
                'started_at' => now(),
            ]);

            AuditLog::record('assessment.started', $assessment, $child->id, ['instrument' => $instrument->code, 'language' => $instrument->language], $parent);

            return $assessment;
        });
    }

    /**
     * Explain why the instrument cannot be used for the child.
     */
    public static function ineligibleMessage(InstrumentVersion $instrument, ChildProfile $child, int $ageInMonths): string
    {
        if ($instrument->code === InstrumentVersion::AQ_CHILD) {
            return __('The AQ-Child is used only for children aged :min to :max years. :name is :age, so it cannot be used now.', [
                'min' => intdiv($instrument->min_age_months, 12),
                'max' => intdiv($instrument->max_age_months, 12),
                'name' => $child->display_name,
                'age' => ChildProfile::ageLabel($ageInMonths),
            ]);
        }

        return __('The M-CHAT-R is valid only for children aged :min to :max months. :name is :age, so it cannot be used now.', [
            'min' => $instrument->min_age_months,
            'max' => $instrument->max_age_months,
            'name' => $child->display_name,
            'age' => ChildProfile::ageLabel($ageInMonths),
        ]);
    }
}
