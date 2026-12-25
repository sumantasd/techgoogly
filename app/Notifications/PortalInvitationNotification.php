<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PortalInvitationNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $setupUrl,
        public string $roleLabel,
        public int $expiresHours = 48
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("You're invited to the Tech Googly {$this->roleLabel} Portal")
            ->greeting("Hello {$notifiable->name},")
            ->line("An account has been prepared for you on the Tech Googly {$this->roleLabel} Portal.")
            ->line("Please use the secure link below to set your password and activate your account. This link expires in {$this->expiresHours} hours and can only be used once.")
            ->action('Set Up Your Password', $this->setupUrl)
            ->line('If you did not expect this invitation, you may safely ignore this email.');
    }
}
