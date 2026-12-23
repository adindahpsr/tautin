<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Dikirim ke pemilik akun yang sah ketika ada orang mencoba mendaftar
 * memakai email yang sudah terdaftar.
 *
 * Tujuannya: pendaftaran dibalas dengan pesan yang identik baik untuk email
 * baru maupun email yang sudah ada (anti email-enumeration), tanpa
 * memberi tahu pemilik akun yang bersangkutan.
 */
class EmailAlreadyInUseNotification extends Notification
{
    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Pemberitahuan pendaftaran — taut.in')
            ->view([
                'html' => 'emails.email-already-in-use',
                'text' => 'emails.text.email-already-in-use',
            ], [
                'name' => $notifiable->name ?: 'pengguna taut.in',
            ]);
    }
}
