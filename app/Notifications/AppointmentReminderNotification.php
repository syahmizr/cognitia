<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AppointmentReminderNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public Appointment $appointment) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $appointment = $this->appointment;

        $message = (new MailMessage)
            ->subject(__('Reminder: :type on :date', ['type' => $appointment->type->label(), 'date' => $appointment->scheduled_at->format('j M Y')]))
            ->greeting(__('Hello,'))
            ->line(__('This is a reminder of the appointment for :child:', ['child' => $appointment->child->display_name]))
            ->line(__(':type, :date', ['type' => $appointment->type->label(), 'date' => $appointment->scheduled_at->format('l, j M Y, g:i a')]));

        if ($appointment->provider || $appointment->location) {
            $message->line(collect([$appointment->provider, $appointment->location])->filter()->implode(' · '));
        }

        $message->line(__('To prepare:'));

        foreach (array_slice($appointment->type->preparation(), 0, 3) as $tip) {
            $message->line('• '.$tip);
        }

        return $message
            ->action(__('View appointment'), route('appointments.index'))
            ->line(__('Cognitia provides preliminary screening support only and does not diagnose.'));
    }
}
