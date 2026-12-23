<?php

namespace App\Console\Commands;

use App\Models\ShortLinkVisit;
use Illuminate\Console\Command;

class PruneLinkVisits extends Command
{
    protected $signature = 'visits:prune {--days=90 : Jumlah hari data kunjungan disimpan}';

    protected $description = 'Hapus data kunjungan tautan yang sudah melewati masa retensi';

    public function handle(): int
    {
        $days = max(1, (int) $this->option('days'));
        $deleted = ShortLinkVisit::where('created_at', '<', now()->subDays($days))->delete();

        $this->info("Berhasil menghapus {$deleted} data kunjungan lebih lama dari {$days} hari.");

        return self::SUCCESS;
    }
}
