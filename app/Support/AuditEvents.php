<?php

namespace App\Support;

use App\Models\AuditLog;
use Illuminate\Support\Str;

/**
 * Turns stored audit codes (for example "rule_set.condition_updated") into sentences an
 * administrator can read, with an icon and a tone for the kind of event. New codes that
 * are not listed here still read sensibly through a generated fallback.
 */
class AuditEvents
{
    /**
     * Readable descriptions of each known audit action.
     *
     * @return array<string, array{label: string, icon: string, tone: string}>
     */
    public static function catalogue(): array
    {
        return [
            'account.deleted' => ['label' => __('Deleted their account'), 'icon' => 'trash', 'tone' => 'alert'],
            'user.admin_created' => ['label' => __('Created an administrator account'), 'icon' => 'user-plus', 'tone' => 'home'],
            'user.promoted_to_admin' => ['label' => __('Made a user an administrator'), 'icon' => 'shield-check', 'tone' => 'home'],
            'user.suspended' => ['label' => __('Suspended a user account'), 'icon' => 'no-symbol', 'tone' => 'alert'],
            'user.reactivated' => ['label' => __('Reactivated a user account'), 'icon' => 'arrow-path', 'tone' => 'done'],

            'child.created' => ['label' => __('Created a child profile'), 'icon' => 'user-plus', 'tone' => 'child'],
            'child.updated' => ['label' => __('Updated a child profile'), 'icon' => 'pencil-square', 'tone' => 'child'],
            'child.deleted' => ['label' => __('Deleted a child profile'), 'icon' => 'trash', 'tone' => 'alert'],

            'invitation.created' => ['label' => __('Invited an observer'), 'icon' => 'envelope', 'tone' => 'child'],
            'invitation.accepted' => ['label' => __('Accepted an invitation'), 'icon' => 'check', 'tone' => 'done'],
            'invitation.rejected' => ['label' => __('Declined an invitation'), 'icon' => 'x-mark', 'tone' => 'paper'],
            'invitation.revoked' => ['label' => __('Cancelled an invitation'), 'icon' => 'x-mark', 'tone' => 'paper'],
            'membership.revoked' => ['label' => __('Removed an observer\'s access'), 'icon' => 'user-minus', 'tone' => 'watch'],
            'membership.left' => ['label' => __('Left a child\'s record'), 'icon' => 'arrow-left-start-on-rectangle', 'tone' => 'paper'],

            'observation.submitted' => ['label' => __('Submitted an observation'), 'icon' => 'document-text', 'tone' => 'obs'],
            'observation.amended' => ['label' => __('Amended an observation'), 'icon' => 'arrow-path', 'tone' => 'obs'],

            'assessment.started' => ['label' => __('Started a screening'), 'icon' => 'play', 'tone' => 'screening'],
            'assessment.completed' => ['label' => __('Completed a screening'), 'icon' => 'clipboard-document-check', 'tone' => 'screening'],
            'assessment.discarded' => ['label' => __('Discarded an unfinished screening'), 'icon' => 'trash', 'tone' => 'paper'],
            'followup.recorded' => ['label' => __('Recorded Follow-Up interview results'), 'icon' => 'clipboard-document-list', 'tone' => 'screening'],

            'appointment.created' => ['label' => __('Added an appointment'), 'icon' => 'calendar', 'tone' => 'child'],
            'appointment.updated' => ['label' => __('Edited an appointment'), 'icon' => 'calendar', 'tone' => 'child'],
            'appointment.status_changed' => ['label' => __('Updated an appointment\'s status'), 'icon' => 'calendar', 'tone' => 'child'],
            'appointment.deleted' => ['label' => __('Removed an appointment'), 'icon' => 'calendar', 'tone' => 'paper'],
            'report.downloaded' => ['label' => __('Downloaded a PDF report'), 'icon' => 'document-arrow-down', 'tone' => 'child'],

            'instrument.draft_created' => ['label' => __('Created a draft instrument version'), 'icon' => 'document-duplicate', 'tone' => 'home'],
            'instrument.draft_deleted' => ['label' => __('Deleted a draft instrument version'), 'icon' => 'trash', 'tone' => 'paper'],
            'instrument.item_updated' => ['label' => __('Edited a question in a draft instrument'), 'icon' => 'pencil-square', 'tone' => 'home'],
            'instrument.instructions_updated' => ['label' => __('Edited the instructions of a draft instrument'), 'icon' => 'pencil-square', 'tone' => 'home'],
            'instrument.permission_recorded' => ['label' => __('Recorded permission to use an instrument'), 'icon' => 'shield-check', 'tone' => 'home'],
            'instrument.activated' => ['label' => __('Published an instrument version'), 'icon' => 'check-circle', 'tone' => 'done'],
            'instrument.retired' => ['label' => __('Retired an instrument version'), 'icon' => 'archive-box', 'tone' => 'paper'],

            'rule_set.draft_created' => ['label' => __('Created a draft rule set'), 'icon' => 'document-duplicate', 'tone' => 'home'],
            'rule_set.draft_deleted' => ['label' => __('Deleted a draft rule set'), 'icon' => 'trash', 'tone' => 'paper'],
            'rule_set.condition_updated' => ['label' => __('Edited a rule condition in a draft rule set'), 'icon' => 'pencil-square', 'tone' => 'home'],
            'rule_set.recommendation_updated' => ['label' => __('Edited a recommendation in a draft rule set'), 'icon' => 'pencil-square', 'tone' => 'home'],
            'rule_set.activated' => ['label' => __('Published a rule set'), 'icon' => 'check-circle', 'tone' => 'done'],

            'observation_prompt.created' => ['label' => __('Added an observation prompt'), 'icon' => 'plus', 'tone' => 'obs'],
            'observation_prompt.updated' => ['label' => __('Edited an observation prompt'), 'icon' => 'pencil-square', 'tone' => 'obs'],
            'observation_prompt.activated' => ['label' => __('Switched on an observation prompt'), 'icon' => 'eye', 'tone' => 'obs'],
            'observation_prompt.deactivated' => ['label' => __('Switched off an observation prompt'), 'icon' => 'eye-slash', 'tone' => 'paper'],

            'support_provider.created' => ['label' => __('Added a listing to the support directory'), 'icon' => 'map-pin', 'tone' => 'screening'],
            'support_provider.updated' => ['label' => __('Edited a support directory listing'), 'icon' => 'pencil-square', 'tone' => 'screening'],
            'support_provider.shown' => ['label' => __('Showed a support directory listing'), 'icon' => 'eye', 'tone' => 'screening'],
            'support_provider.hidden' => ['label' => __('Hid a support directory listing'), 'icon' => 'eye-slash', 'tone' => 'paper'],
            'support_provider.verified' => ['label' => __('Verified a support directory listing'), 'icon' => 'shield-check', 'tone' => 'done'],
            'support_provider.imported' => ['label' => __('Imported support directory listings from a CSV file'), 'icon' => 'arrow-up-tray', 'tone' => 'screening'],
            'support_source.saved' => ['label' => __('Saved a support directory source'), 'icon' => 'book-open', 'tone' => 'screening'],
            'support_correction.reported' => ['label' => __('Reported a problem with a directory listing'), 'icon' => 'flag', 'tone' => 'watch'],
            'support_correction.reviewed' => ['label' => __('Reviewed a directory correction report'), 'icon' => 'check', 'tone' => 'done'],

            'learning_resource.saved' => ['label' => __('Saved a library resource'), 'icon' => 'book-open', 'tone' => 'home'],
            'parent_activity.saved' => ['label' => __('Saved a parent activity'), 'icon' => 'puzzle-piece', 'tone' => 'home'],
            'appointment.calendar_exported' => ['label' => __('Added an appointment to a calendar'), 'icon' => 'calendar', 'tone' => 'child'],
            'preparation_pack.downloaded' => ['label' => __('Downloaded an appointment preparation pack'), 'icon' => 'document-arrow-down', 'tone' => 'child'],
        ];
    }

    /**
     * Describe one audit entry.
     *
     * @return array{label: string, icon: string, tone: string}
     */
    public static function describe(AuditLog $log): array
    {
        return self::catalogue()[$log->action] ?? [
            'label' => Str::of($log->action)->replace(['.', '_'], ' ')->ucfirst()->toString(),
            'icon' => 'information-circle',
            'tone' => 'paper',
        ];
    }

    /**
     * Name the record an entry is about, for example "Screening #3".
     */
    public static function subject(AuditLog $log): ?string
    {
        if ($log->subject_type === null) {
            return null;
        }

        $name = match (class_basename($log->subject_type)) {
            'Assessment' => __('Screening'),
            'ChildProfile' => __('Child profile'),
            'ChildInvitation' => __('Invitation'),
            'ChildMember' => __('Observer access'),
            'ObservationReport' => __('Observation'),
            'FollowupResult' => __('Follow-Up result'),
            'InstrumentVersion' => __('Instrument version'),
            'RuleSet' => __('Rule set'),
            'ObservationPrompt' => __('Observation prompt'),
            'Appointment' => __('Appointment'),
            'SupportProvider' => __('Support listing'),
            'User' => __('User'),
            default => Str::headline(class_basename($log->subject_type)),
        };

        return $name.' #'.$log->subject_id;
    }

    /**
     * Metadata as readable "Label: value" pairs.
     *
     * @return array<int, string>
     */
    public static function details(AuditLog $log): array
    {
        return collect($log->metadata ?? [])
            ->map(fn (mixed $value, string|int $key): string => Str::headline((string) $key).': '.(is_array($value) ? implode(', ', array_map(fn (mixed $item): string => is_scalar($item) ? (string) $item : json_encode($item, JSON_THROW_ON_ERROR), $value)) : (is_bool($value) ? ($value ? __('yes') : __('no')) : self::readableValue((string) $value))))
            ->values()
            ->all();
    }

    /**
     * Stored codes such as "followup_interview" read as "Followup interview"; other text is kept.
     */
    private static function readableValue(string $value): string
    {
        return preg_match('/^[a-z]+(_[a-z]+)*$/', $value) === 1
            ? Str::of($value)->replace('_', ' ')->ucfirst()->toString()
            : $value;
    }
}
