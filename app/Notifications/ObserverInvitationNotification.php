<?php

namespace App\Notifications;

use App\Models\ChildInvitation;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ObserverInvitationNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public ChildInvitation $invitation,
        public string $token,
        public string $parentName,
        public string $childName,
    ) {}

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
        return (new MailMessage)
            ->subject(__(':parent invited you to observe :child on Cognitia', ['parent' => $this->parentName, 'child' => $this->childName]))
            ->greeting(__('Hello,'))
            ->line(__(':parent has invited you to contribute observations about :child as :role.', [
                'parent' => $this->parentName,
                'child' => $this->childName,
                'role' => $this->invitation->role->label(),
            ]))
            ->line(__('Cognitia is a preliminary autism screening support system. It does not provide a medical diagnosis.'))
            ->action(__('Review invitation'), route('invitations.show', $this->token))
            ->line(__('This invitation expires on :date. Log in or register with this email address to accept it.', [
                'date' => $this->invitation->expires_at->format('j M Y'),
            ]))
            ->line(__('If you were not expecting this invitation, you can ignore this email.'));
    }
}
