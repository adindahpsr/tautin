<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;

/**
 * Notifikasi verifikasi email dengan copywriting Bahasa Indonesia.
 *
 * Mengextend class bawaan Laravel agar URL verifikasi tetap memakai
 * route bernama 'verification.verify' (signed + temporary) seperti standarnya.
 */
class VerifyEmailNotification extends VerifyEmail
{
    /**
     * Build the mail representation of the notification.
     */
    public function toMail($notifiable): MailMessage
    {
        $url = $this->verificationUrl($notifiable);

        return (new MailMessage)
            ->subject('Verifikasi alamat email kamu — taut.in')
            ->view([
                'html' => 'emails.verify-email',
                'text' => 'emails.text.verify-email',
            ], [
                'name' => $notifiable->name ?: 'di taut.in',
                'url' => $url,
            ]);
    }
}
