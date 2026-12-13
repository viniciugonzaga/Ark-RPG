<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('roll_logs', function (Blueprint $table) {
            // Idempotente: só cria os índices que ainda não existem
            if (!Schema::hasIndex('roll_logs', 'roll_logs_user_id_index')) {
                $table->index('user_id');
            }
            if (!Schema::hasIndex('roll_logs', 'roll_logs_user_id_created_at_index')) {
                $table->index(['user_id', 'created_at']);
            }
        });
    }

    public function down(): void
    {
        Schema::table('roll_logs', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
            $table->dropIndex(['user_id', 'created_at']);
        });
    }
};