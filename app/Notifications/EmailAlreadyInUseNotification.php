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
 * membiarkan pemilik akun lama tidak tahu ada percobaan takeover.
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
            ->subject('Ada pendaftaran baru memakai email kamu - taut.in')
            ->greeting('Halo ' . ($notifiable->name ?: 'pelanggan taut.in') . '!')
            ->line('Seseorang baru saja mencoba membuat akun baru di taut.in menggunakan alamat email ini.')
            ->line('Kalau itu memang kamu, abaikan saja pesan ini. Kalau bukan, tidak ada yang perlu kamu lakukan - email ini tetap terikat pada akun lama kamu.')
            ->line('Hanya email yang sudah terverifikasi yang bisa membuat tautan dan memicu notifikasi, jadi akun kamu tetap aman.');
    }
}
