<?php

namespace App\Models;

use App\Support\DiceFormula;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class Character extends Model
{
    use HasFactory;

    protected $table = 'fichas';

    /**
     * IMPORTANTE: `arsenal` NÃO tem mais cast 'array'.
     * Ela é a coluna legada (backup). O inventário agora fica em `inventario`
     * e as armas em `armas` (JSON normalizado por DiceFormula).
     */
    protected $casts = [
        'is_resgatada' => 'boolean',
        'is_pinned'    => 'boolean',
    ];

    protected $fillable = [
        'user_id',
        'share_code',
        'is_resgatada',
        'is_pinned',
        'original_user_id',
        'original_character_id',
        'name',
        'titulo',
        'image',
        'background_image',
        'level',
        'age',
        'class_main',
        'class_sub',
        'lore',
        'inventario',
        'armas',
        'agi',
        'for',
        'int',
        'set',
        'vig',
        'vida',
        'armadura',
        'determinacao',
        'folego',
        'resistencia',
    ];

    /**
     * A tabela `fichas` tem colunas JSON antigas chamadas `mutations`,
     * `bonuses` e `rituals` (migration 2026_04_14_042426). O Eloquent dá
     * prioridade à COLUNA quando o nome coincide com a relação, então
     * `$ficha->mutations` devolvia null em vez das mutações cadastradas.
     * Aqui forçamos esses nomes a sempre usarem a relação.
     */
    private const RELATION_OVER_COLUMN = ['mutations', 'bonuses', 'rituals'];

    public function getAttribute($key)
    {
        if (in_array($key, self::RELATION_OVER_COLUMN, true)) {
            return $this->getRelationValue($key);
        }
        return parent::getAttribute($key);
    }

    // =========================================================
    // Relações
    // =========================================================

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function originalUser()
    {
        return $this->belongsTo(User::class, 'original_user_id');
    }

    public function originalCharacter()
    {
        return $this->belongsTo(self::class, 'original_character_id');
    }

    public function mutations()
    {
        return $this->hasMany(Mutation::class, 'character_id');
    }

    public function bonuses()
    {
        return $this->hasMany(Bonus::class, 'character_id');
    }

    public function survivorPowers()
    {
        return $this->hasMany(SurvivorPower::class, 'character_id');
    }

    public function rituals()
    {
        return $this->hasMany(Ritual::class, 'character_id');
    }

    // =========================================================
    // Armas (Arsenal) — sempre normalizadas
    // =========================================================

    public function getArmasAttribute($value): array
    {
        return DiceFormula::normalizeArmas($value);
    }

    public function setArmasAttribute($value): void
    {
        $armas = DiceFormula::normalizeArmas($value);
        $this->attributes['armas'] = $armas ? json_encode($armas, JSON_UNESCAPED_UNICODE) : null;
    }

    /**
     * Inventário em texto. Se a migration ainda não rodou, cai no legado
     * `arsenal` (decodificando o JSON-string antigo).
     */
    public function getInventarioTextoAttribute(): string
    {
        if (array_key_exists('inventario', $this->attributes)) {
            return trim((string) ($this->attributes['inventario'] ?? ''), "\r\n");
        }

        $legacy = $this->attributes['arsenal'] ?? '';
        $decoded = json_decode((string) $legacy, true);
        if (is_string($decoded)) {
            return trim($decoded, "\r\n");
        }
        return is_array($decoded) ? '' : trim((string) $legacy, "\r\n");
    }

    // =========================================================
    // Compartilhamento
    // =========================================================

    public static function generateShareCode()
    {
        do {
            $code = strtoupper(Str::random(8));
        } while (self::where('share_code', $code)->exists());
        return $code;
    }

    public function share()
    {
        if (!$this->share_code) {
            $this->share_code = self::generateShareCode();
            $this->save();
        }
        return $this->share_code;
    }

    public function isResgatada()
    {
        return $this->is_resgatada;
    }

    /**
     * Verificação de coluna com cache.
     * Schema::hasColumn faz uma consulta ao information_schema do MySQL a
     * cada chamada — em hospedagem compartilhada isso é lento. Guardamos o
     * resultado por 1 dia (rode `php artisan cache:clear` após migrar).
     */
    public static function hasColumnCached(string $column): bool
    {
        static $memo = [];
        if (array_key_exists($column, $memo)) {
            return $memo[$column];
        }

        try {
            return $memo[$column] = (bool) Cache::remember(
                "schema:fichas:{$column}",
                now()->addDay(),
                fn () => Schema::hasColumn('fichas', $column) ? 1 : 0
            );
        } catch (\Throwable $e) {
            return $memo[$column] = Schema::hasColumn('fichas', $column);
        }
    }
}
