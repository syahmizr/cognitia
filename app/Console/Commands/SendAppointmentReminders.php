<?php

namespace App\Console\Commands;

use App\Models\Appointment;
use App\Notifications\AppointmentReminderNotification;
use Illuminate\Console\Command;

/**
 * Emails the parent once about each appointment in the next two days.
 * Scheduled daily in routes/console.php.
 */
class SendAppointmentReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cognitia:send-appointment-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Email parents a reminder about appointments in the next two days';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $sent = 0;

        Appointment::query()
            ->scheduled()
            ->whereNull('reminder_sent_at')
            ->whereBetween('scheduled_at', [now(), now()->addDays(2)])
            ->with('child.parentMembership.user')
            ->each(function (Appointment $appointment) use (&$sent): void {
                $parent = $appointment->child->parentMembership?->user;

                if ($parent === null || $parent->isSuspended()) {
                    return;
                }

                $parent->notify(new AppointmentReminderNotification($appointment));
                $appointment->forceFill(['reminder_sent_at' => now()])->save();
                $sent++;
            });

        $this->info("Sent {$sent} appointment reminder(s).");

        return self::SUCCESS;
    }
}
