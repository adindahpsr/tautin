<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('short_link_visits')
            ->whereNull('ip_hash')
            ->whereNotNull('ip_address')
            ->orderBy('id')
            ->chunkById(500, function ($visits) {
                foreach ($visits as $visit) {
                    DB::table('short_link_visits')
                        ->where('id', $visit->id)
                        ->update([
                            'ip_hash' => hash_hmac('sha256', (string) $visit->ip_address, (string) config('app.key')),
                        ]);
                }
            });

        Schema::table('short_link_visits', function (Blueprint $table) {
            $table->dropColumn('ip_address');
        });
    }

    public function down(): void
    {
        Schema::table('short_link_visits', function (Blueprint $table) {
            $table->string('ip_address', 45)->nullable()->after('visit_type');
        });
    }
};
