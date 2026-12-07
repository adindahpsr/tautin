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
            ->greeting('Halo ' . ($notifiable->name ?: 'selamat datang') . '!')
            ->line('Terima kasih sudah mendaftar di taut.in. Sebelum bisa membuat tautan pintar dan menerima notifikasi, mohon konfirmasi dulu alamat email kamu.')
            ->action('Verifikasi Email Saya', $url)
            ->line('Link verifikasi ini berlaku selama 60 menit ke depan.')
            ->line('Kalau kamu tidak merasa mendaftar di taut.in, abaikan saja email ini — tidak ada tindakan yang perlu kamu lakukan.');
    }
}
