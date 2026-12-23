<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('short_links')
            ->whereNotNull('creator_ip')
            ->orderBy('id')
            ->chunkById(500, function ($links) {
                foreach ($links as $link) {
                    DB::table('short_links')
                        ->where('id', $link->id)
                        ->update([
                            'creator_ip' => substr(
                                hash_hmac('sha256', (string) $link->creator_ip, (string) config('app.key')),
                                0,
                                45
                            ),
                        ]);
                }
            });
    }

    public function down(): void
    {
        // One-way transformation: the original IP addresses cannot be recovered.
    }
};
