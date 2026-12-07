<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('short_links', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->onDelete('cascade');
            $table->unsignedInteger('scans')->default(0)->after('hits');
            $table->boolean('is_one_time')->default(false)->after('expired_at');
            $table->boolean('is_expired')->default(false)->after('is_one_time');
            $table->timestamp('expired_email_sent_at')->nullable()->after('is_expired');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('short_links', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn(['user_id', 'scans', 'is_one_time', 'is_expired', 'expired_email_sent_at']);
        });
    }
};
