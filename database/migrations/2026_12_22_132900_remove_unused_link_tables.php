<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('one_time_links');
        Schema::dropIfExists('self_destruct_messages');
    }

    public function down(): void
    {
        if (! Schema::hasTable('one_time_links')) {
            Schema::create('one_time_links', function (Blueprint $table) {
                $table->id();
                $table->text('link')->nullable();
                $table->text('encrypted_link')->nullable();
                $table->string('code')->unique();
                $table->string('creator_ip');
                $table->boolean('is_used')->default(false);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('self_destruct_messages')) {
            Schema::create('self_destruct_messages', function (Blueprint $table) {
                $table->id();
                $table->string('code')->unique();
                $table->text('message');
                $table->timestamps();
            });
        }
    }
};
