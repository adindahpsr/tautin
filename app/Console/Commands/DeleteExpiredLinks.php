<?php

namespace App\Console\Commands;

use App\Mail\LinkExpiredMail;
use App\Models\ShortLink;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class DeleteExpiredLinks extends Command
{
    protected $signature = 'links:check-expired';
    protected $description = 'Periksa tautan yang sudah melewati batas waktu aktif, tandai hangus, dan kirim notifikasi email ke pemilik';

    public function handle()
    {
        $this->info('Memulai pengecekan tautan kedaluwarsa...');

        // Cari tautan yang sudah melewati batas waktu tapi belum ditandai expired
        $expiredLinks = ShortLink::with('user')
            ->where(function ($q) {
                $q->where('is_expired', true)
                    ->orWhere(function ($expired) {
                        $expired->whereNotNull('expired_at')
                            ->where('expired_at', '<=', now());
                    });
            })
            ->whereNull('expired_email_sent_at')
            ->get();

        $count = 0;

        foreach ($expiredLinks as $link) {
            $link->update(['is_expired' => true]);

            if ($link->user) {
                try {
                    Mail::to($link->user->email)->send(
                        new LinkExpiredMail($link, 'Masa aktif tautan telah berakhir sesuai durasi yang ditentukan.')
                    );
                    $link->update(['expired_email_sent_at' => now()]);
                    $count++;
                } catch (\Throwable $e) {
                    Log::error("Gagal mengirim email untuk link {$link->code}: " . $e->getMessage());
                }
            }
        }

        $this->info("Pengecekan selesai! Berhasil memproses dan mengirim notifikasi untuk $count tautan.");
    }
}
