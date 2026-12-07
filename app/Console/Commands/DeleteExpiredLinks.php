<?php

namespace App\Console\Commands;

use App\Mail\LinkExpiredMail;
use App\Models\ShortLink;
use Carbon\Carbon;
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
            ->whereNotNull('expired_at')
            ->where('expired_at', '<=', Carbon::now())
            ->where(function ($q) {
                $q->where('is_expired', false)
                  ->orWhereNull('expired_email_sent_at');
            })
            ->get();

        $count = 0;

        foreach ($expiredLinks as $link) {
            $link->update(['is_expired' => true]);

            // Kirim notifikasi email jika belum dikirim
            if ($link->user && !$link->expired_email_sent_at) {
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
