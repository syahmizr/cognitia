<?php

namespace App\Console\Commands;

use App\Actions\Appointments\SaveAppointment;
use App\Actions\Invitations\InviteObserver;
use App\Actions\KnowledgeBase\CreateRuleSetDraft;
use App\Enums\AppointmentType;
use App\Enums\ChildMemberRole;
use App\Enums\FactKey;
use App\Models\ChildInvitation;
use App\Models\ChildProfile;
use App\Models\RuleSet;
use App\Models\User;
use App\Services\Inference\RuleSetValidator;
use Illuminate\Console\Command;
use Illuminate\Validation\ValidationException;

/**
 * Prepares the three time-sensitive records that a live demonstration needs, so a
 * database restored from an older dump still demonstrates cleanly.
 *
 * Invitations expire and appointments fall into the past, so a dump taken weeks
 * earlier no longer shows a pending invitation or an upcoming reminder. The draft
 * rule set carries a deliberate coverage gap so the rule-set validator can be shown
 * refusing an activation.
 *
 * The command is idempotent and never changes the active rule set or any completed
 * screening. It is intended for demonstration environments only.
 */
class PrepareDemoData extends Command
{
    /**
     * The version label of the draft rule set created for the demonstration.
     */
    private const DRAFT_LABEL = 'v1.2 (draft for demonstration)';

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cognitia:prepare-demo
        {--parent=parent@cognitia.test : Email address of the demonstration parent}
        {--observer=observer@cognitia.test : Email address to send the pending invitation to}
        {--child= : Display name of the child to use; defaults to the parent\'s first child}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Refresh the pending invitation, upcoming appointment and draft rule set used in a live demonstration';

    /**
     * Execute the console command.
     */
    public function handle(RuleSetValidator $validator): int
    {
        if (app()->isProduction() && ! $this->option('no-interaction')
            && ! $this->confirm('This writes demonstration records. Continue?', true)) {
            return self::FAILURE;
        }

        $parent = User::query()->where('email', $this->option('parent'))->first();

        if ($parent === null) {
            $this->error("No account found for {$this->option('parent')}. Seed the demonstration data first.");

            return self::FAILURE;
        }

        $child = $this->resolveChild($parent);

        if ($child === null) {
            $this->error('No child profile found for that parent.');

            return self::FAILURE;
        }

        $this->line("Parent: {$parent->name}    Child: {$child->display_name} ({$child->ageInMonths()} months)");
        $this->newLine();

        $this->refreshInvitation($parent, $child);
        $this->refreshAppointment($parent, $child);
        $this->refreshDraftRuleSet($validator);

        $this->newLine();
        $this->info('Demonstration data is ready.');

        return self::SUCCESS;
    }

    /**
     * The child named by the option, otherwise the parent's first child.
     */
    private function resolveChild(User $parent): ?ChildProfile
    {
        $name = $this->option('child');

        return ChildProfile::query()
            ->whereHas('activeMembers', fn ($query) => $query
                ->where('user_id', $parent->getKey())
                ->where('role', ChildMemberRole::Parent))
            ->when($name !== null, fn ($query) => $query->where('display_name', $name))
            ->orderBy('id')
            ->first();
    }

    /**
     * Ensure a pending invitation exists that can still be accepted.
     */
    private function refreshInvitation(User $parent, ChildProfile $child): void
    {
        $existing = $child->invitations()
            ->where('email', $this->option('observer'))
            ->get()
            ->first(fn (ChildInvitation $invitation): bool => $invitation->isAcceptable());

        if ($existing !== null) {
            $this->line("  Invitation  already valid until {$existing->expires_at->toDayDateTimeString()}");

            return;
        }

        try {
            app(InviteObserver::class)->handle(
                $parent, $child, (string) $this->option('observer'),
                ChildMemberRole::OtherObserver, 'Uncle',
            );
            $this->line('  Invitation  sent; open the link from the mail log or inbox');
        } catch (ValidationException $exception) {
            $this->warn('  Invitation  skipped: '.$exception->getMessage());
        }
    }

    /**
     * Ensure an appointment falls inside the two-day reminder window.
     */
    private function refreshAppointment(User $parent, ChildProfile $child): void
    {
        $upcoming = $child->appointments()
            ->whereBetween('scheduled_at', [now(), now()->addDays(2)])
            ->whereNull('reminder_sent_at')
            ->first();

        if ($upcoming !== null) {
            $this->line("  Appointment already due {$upcoming->scheduled_at->toDayDateTimeString()}");

            return;
        }

        $appointment = app(SaveAppointment::class)->handle($parent, $child, [
            'type' => AppointmentType::FollowupInterview->value,
            'provider' => 'Dr. Aminah (medical officer)',
            'location' => 'Klinik Kesihatan Bentong',
            'scheduled_at' => now()->addDay()->setTime(10, 0)->toDateTimeString(),
            'notes' => 'Bring the Cognitia report and the health record book.',
            'assessment_id' => $child->assessments()->completed()->latest('completed_at')->value('id'),
        ]);

        $this->line("  Appointment added for {$appointment->scheduled_at->toDayDateTimeString()}");
    }

    /**
     * Ensure a draft rule set exists whose coverage gap the validator will report.
     */
    private function refreshDraftRuleSet(RuleSetValidator $validator): void
    {
        $draft = RuleSet::query()->where('version_label', self::DRAFT_LABEL)->first();

        if ($draft === null) {
            $active = RuleSet::active();

            if ($active === null) {
                $this->warn('  Rule set    skipped: no active rule set to copy');

                return;
            }

            $admin = User::query()->where('is_admin', true)->orderBy('id')->first();

            if ($admin === null) {
                $this->warn('  Rule set    skipped: no administrator account');

                return;
            }

            $draft = app(CreateRuleSetDraft::class)->handle($active, self::DRAFT_LABEL, $admin);

            // Narrow the medium band from 3-7 to 3-6 so that a total score of 7 is
            // covered by no rule, which is the gap the validator must report.
            $condition = $draft->rules()->where('code', 'R3-MEDIUM')->first()
                ?->conditions()->where('fact_key', FactKey::TotalScore)->first();

            $condition?->update(['value_max' => 6]);

            $this->line('  Rule set    draft created with a deliberate coverage gap');
        } else {
            $this->line('  Rule set    draft already present');
        }

        foreach ($validator->validate($draft->refresh()) as $problem) {
            $this->line("              validator: {$problem}");
        }
    }
}
