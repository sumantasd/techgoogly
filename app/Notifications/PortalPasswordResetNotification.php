<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PortalPasswordResetNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $resetUrl,
        public int $expiresMinutes = 60
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Reset Your Tech Googly Account Password')
            ->greeting("Hello {$notifiable->name},")
            ->line('We received a request to reset the password for your Tech Googly account.')
            ->action('Reset Password', $this->resetUrl)
            ->line("This password reset link will expire in {$this->expiresMinutes} minutes.")
            ->line('If you did not request a password reset, no further action is required.');
    }
}
