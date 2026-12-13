<?php

namespace App\Support;

/**
 * Fórmulas de dados do Ark.
 *
 * Aceita qualquer combinação de grupos de dados + modificadores fixos:
 *   "4d20+5"                      → 4 dados de 20 lados, +5
 *   "3d12+3d6+2d8+1d10+5"         → vários tamanhos de dado
 *   "2d6 + 2d6 + 3"               → grupos repetidos são somados (4d6+3)
 *   "d20"                         → 1d20
 *   "10"                          → apenas valor fixo
 *
 * A saída é normalizada: dados do mesmo tamanho são somados (mantendo a ordem
 * em que apareceram) e os fixos viram um único modificador no final.
 * Ex.: "3d12+3d6+2d8+1d10+5".
 */
class DiceFormula
{
    public const FACES_PERMITIDAS = [2, 3, 4, 6, 8, 10, 12, 20, 100];
    public const MAX_QTD_POR_GRUPO = 100;
    public const MAX_MODIFICADOR = 9999;

    /**
     * @return array{dados: array<int, array{qtd:int, faces:int}>, bonus:int}|null
     */
    public static function parse(?string $formula): ?array
    {
        $formula = strtolower(trim((string) $formula));
        if ($formula === '') {
            return null;
        }

        $formula = str_replace([' ', '−', '–'], ['', '-', '-'], $formula);

        if (!preg_match('/^[+-]?(\d*d\d+|\d+)([+-](\d*d\d+|\d+))*$/', $formula)) {
            return null;
        }

        preg_match_all('/([+-]?)(\d*d\d+|\d+)/', $formula, $parts, PREG_SET_ORDER);

        $porFaces = [];
        $bonus = 0;

        foreach ($parts as $part) {
            $sinal = $part[1] === '-' ? -1 : 1;
            $token = $part[2];

            if (str_contains($token, 'd')) {
                [$qtd, $faces] = explode('d', $token);
                $qtd = $qtd === '' ? 1 : (int) $qtd;
                $faces = (int) $faces;

                if ($sinal < 0 || $qtd < 1 || !in_array($faces, self::FACES_PERMITIDAS, true)) {
                    return null;
                }

                $porFaces[$faces] = min(self::MAX_QTD_POR_GRUPO, ($porFaces[$faces] ?? 0) + $qtd);
            } else {
                $bonus += $sinal * (int) $token;
            }
        }

        $bonus = max(-self::MAX_MODIFICADOR, min(self::MAX_MODIFICADOR, $bonus));

        if (empty($porFaces) && $bonus === 0) {
            return null;
        }

        $dados = [];
        foreach ($porFaces as $faces => $qtd) {
            $dados[] = ['qtd' => $qtd, 'faces' => $faces];
        }

        return ['dados' => $dados, 'bonus' => $bonus];
    }

    public static function format(?array $parsed): string
    {
        if (!$parsed) {
            return '';
        }

        $partes = array_map(fn ($d) => $d['qtd'] . 'd' . $d['faces'], $parsed['dados'] ?? []);
        $texto = implode('+', $partes);
        $bonus = (int) ($parsed['bonus'] ?? 0);

        if ($bonus !== 0) {
            $texto .= ($bonus > 0 ? ($texto === '' ? '' : '+') : '-') . abs($bonus);
        }

        return $texto;
    }

    /** Normaliza uma fórmula digitada. Retorna '' se inválida/vazia. */
    public static function normalize(?string $formula): string
    {
        return self::format(self::parse($formula));
    }

    public static function isValid(?string $formula): bool
    {
        return self::parse($formula) !== null;
    }

    /** Valores mínimo e máximo possíveis — útil para exibir no PDF/ficha. */
    public static function range(?string $formula): ?array
    {
        $p = self::parse($formula);
        if (!$p) {
            return null;
        }
        $min = $p['bonus'];
        $max = $p['bonus'];
        foreach ($p['dados'] as $d) {
            $min += $d['qtd'];
            $max += $d['qtd'] * $d['faces'];
        }
        return ['min' => $min, 'max' => $max];
    }

    /**
     * Normaliza a lista de armas vinda do formulário / banco.
     *
     * @param  mixed $armas array|string(json)|null
     * @return array<int, array{nome:string, acerto:string, dano:string, margem:?int, multiplicador:?int, notas:?string}>
     */
    public static function normalizeArmas($armas): array
    {
        if (is_string($armas)) {
            $armas = json_decode($armas, true);
        }
        if (!is_array($armas)) {
            return [];
        }

        $saida = [];
        foreach ($armas as $arma) {
            if (!is_array($arma)) {
                continue;
            }

            $nome = trim((string) ($arma['nome'] ?? $arma['name'] ?? ''));
            if ($nome === '') {
                continue;
            }

            $margem = $arma['margem'] ?? null;
            $margem = ($margem === null || $margem === '') ? null : max(2, min(20, (int) $margem));

            $mult = $arma['multiplicador'] ?? null;
            $mult = ($mult === null || $mult === '') ? null : max(1, min(10, (int) $mult));

            $notas = trim((string) ($arma['notas'] ?? ''));

            $saida[] = [
                'nome'          => mb_substr($nome, 0, 120),
                'acerto'        => self::normalize($arma['acerto'] ?? $arma['hit'] ?? ''),
                'dano'          => self::normalize($arma['dano'] ?? $arma['damage'] ?? ''),
                'margem'        => $margem,
                'multiplicador' => $mult,
                'notas'         => $notas === '' ? null : mb_substr($notas, 0, 500),
            ];

            if (count($saida) >= 50) {
                break;
            }
        }

        return $saida;
    }
}
