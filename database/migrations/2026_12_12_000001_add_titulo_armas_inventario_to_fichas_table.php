<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Ark v3 — Título do personagem, Arsenal (armas) e Inventário separados.
 *
 * Antes desta versão a coluna `arsenal` guardava DUAS coisas diferentes:
 *  - o texto livre do Inventário (create/edit da ficha);
 *  - a lista de armas salva pela tela de Rolagens (sobrescrevendo o inventário).
 *
 * Esta migration NÃO apaga nada. Ela cria:
 *  - `titulo`     (string)  → Ex.: "Domador de Feras"
 *  - `inventario` (text)    → texto livre do inventário
 *  - `armas`      (json)    → lista de armas com acerto/dano
 * e copia os dados de `arsenal` para a coluna correta. A coluna `arsenal`
 * continua existindo como backup.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('fichas', function (Blueprint $table) {
            if (!Schema::hasColumn('fichas', 'titulo')) {
                $table->string('titulo', 80)->nullable()->after('name');
            }
            if (!Schema::hasColumn('fichas', 'inventario')) {
                $table->text('inventario')->nullable();
            }
            if (!Schema::hasColumn('fichas', 'armas')) {
                $table->longText('armas')->nullable();
            }
        });

        DB::table('fichas')->select(['id', 'arsenal'])->orderBy('id')->chunkById(200, function ($rows) {
            foreach ($rows as $row) {
                [$inventario, $armas] = self::splitLegacyArsenal($row->arsenal);

                DB::table('fichas')->where('id', $row->id)->update([
                    'inventario' => $inventario,
                    'armas'      => $armas ? json_encode($armas, JSON_UNESCAPED_UNICODE) : null,
                ]);
            }
        });

        // Limpa o cache de verificação de colunas (Character::hasColumnCached)
        foreach (['titulo', 'inventario', 'armas'] as $col) {
            try {
                Cache::forget("schema:fichas:{$col}");
            } catch (\Throwable $e) {
                // cache indisponível durante a migração: ignorar
            }
        }
    }

    public function down(): void
    {
        // Intencionalmente vazio para não perder dados dos jogadores.
    }

    /**
     * @return array{0: ?string, 1: array}
     */
    private static function splitLegacyArsenal($raw): array
    {
        if ($raw === null || $raw === '') {
            return [null, []];
        }

        $decoded = json_decode((string) $raw, true);

        // Texto salvo pelo cast 'array' antigo: "\"Espada\\nCorda\"" → string
        if (is_string($decoded)) {
            return [$decoded, []];
        }

        // Lista de armas salva pela tela de Rolagens
        if (is_array($decoded)) {
            $armas = [];
            foreach ($decoded as $item) {
                if (!is_array($item)) {
                    continue;
                }
                $nome = trim((string) ($item['name'] ?? $item['nome'] ?? ''));
                if ($nome === '') {
                    continue;
                }
                $armas[] = [
                    'nome'          => mb_substr($nome, 0, 120),
                    'acerto'        => (string) ($item['hit'] ?? $item['acerto'] ?? ''),
                    'dano'          => (string) ($item['damage'] ?? $item['dano'] ?? ''),
                    'margem'        => null,
                    'multiplicador' => null,
                    'notas'         => null,
                ];
            }
            return [null, $armas];
        }

        // Texto puro (nunca passou pelo cast)
        return [(string) $raw, []];
    }
};
