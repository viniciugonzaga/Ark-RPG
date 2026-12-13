<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Reparo do banco de produção (Hostinger).
 *
 * No banco importado/recriado manualmente, algumas tabelas ficaram SEM chave
 * primária e sem auto-incremento:
 *   - migrations  → `php artisan migrate` falhava logo no 1º registro
 *                   ("Field 'id' doesn't have a default value"), por isso
 *                   colunas novas eram criadas à mão;
 *   - cache, cache_locks → o cache podia guardar a mesma chave várias vezes;
 *   - password_reset_tokens → vários tokens para o mesmo e-mail.
 *
 * Esta migration roda ANTES das pendentes (data 2026_06_01) e conserta tudo.
 * Ela só altera o que estiver faltando; em bancos já corretos não faz nada.
 * Nenhum dado de jogador é tocado (cache e tokens de senha são temporários).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql' && DB::getDriverName() !== 'mariadb') {
            return;
        }

        // 1) migrations.id → PRIMARY KEY + AUTO_INCREMENT
        if (!$this->hasPrimaryKey('migrations')) {
            DB::statement('ALTER TABLE `migrations` ADD PRIMARY KEY (`id`)');
        }
        if (!$this->isAutoIncrement('migrations', 'id')) {
            DB::statement('ALTER TABLE `migrations` MODIFY `id` INT UNSIGNED NOT NULL AUTO_INCREMENT');
        }

        // 2) cache / cache_locks → PRIMARY KEY(key) (conteúdo é descartável)
        foreach (['cache', 'cache_locks'] as $table) {
            if (Schema::hasTable($table) && !$this->hasPrimaryKey($table)) {
                DB::table($table)->delete();
                DB::statement("ALTER TABLE `{$table}` ADD PRIMARY KEY (`key`)");
            }
        }

        // 3) password_reset_tokens → PRIMARY KEY(email) (tokens são temporários)
        if (Schema::hasTable('password_reset_tokens') && !$this->hasPrimaryKey('password_reset_tokens')) {
            DB::table('password_reset_tokens')->delete();
            DB::statement('ALTER TABLE `password_reset_tokens` ADD PRIMARY KEY (`email`)');
        }
    }

    public function down(): void
    {
        // Intencionalmente vazio: as chaves corrigidas devem permanecer.
    }

    private function hasPrimaryKey(string $table): bool
    {
        return DB::selectOne(
            "SELECT COUNT(*) AS n FROM information_schema.table_constraints
             WHERE table_schema = DATABASE() AND table_name = ? AND constraint_type = 'PRIMARY KEY'",
            [$table]
        )->n > 0;
    }

    private function isAutoIncrement(string $table, string $column): bool
    {
        $row = DB::selectOne(
            "SELECT extra FROM information_schema.columns
             WHERE table_schema = DATABASE() AND table_name = ? AND column_name = ?",
            [$table, $column]
        );
        return $row && str_contains(strtolower((string) $row->extra), 'auto_increment');
    }
};
