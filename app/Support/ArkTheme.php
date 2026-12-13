<?php

namespace App\Support;

/**
 * Fonte ÚNICA dos temas de ficha (peculiaridade + origem).
 *
 * Antes cada view (create / edit / show) tinha sua própria cópia dos mapas de
 * cores, marcas d'água e fundos — e alguns nomes de arquivo estavam com
 * maiúsculas/minúsculas erradas (ex.: watermark_pegada_Argana.png), o que gera
 * 404 em servidores Linux como a Hostinger. Tudo agora vem daqui.
 */
class ArkTheme
{
    public const PADRAO = 'Padrão';

    /**
     * Paleta estendida por peculiaridade.
     *  primary / secondary → cores originais (mantidas)
     *  accent              → tom claro de destaque (brilhos, textos em hover)
     *  deep                → tom escuro (fundos de painel, sombras internas)
     *  soft                → tom pastel (textos secundários)
     *  fx                  → efeito visual exclusivo da ficha
     */
    public const PALETAS = [
        'Padrão'     => ['primary' => '#00f2ff', 'secondary' => '#4deaff', 'accent' => '#a2ffff', 'deep' => '#00262b', 'soft' => '#b6fff3', 'fx' => 'scan',    'fx_label' => 'Varredura do Cristal'],
        'Caribidis'  => ['primary' => '#facc15', 'secondary' => '#fde047', 'accent' => '#fff7ae', 'deep' => '#2e2000', 'soft' => '#fef3c7', 'fx' => 'faiscas', 'fx_label' => 'Faíscas Douradas'],
        'Pandora'    => ['primary' => '#eab308', 'secondary' => '#22c55e', 'accent' => '#86efac', 'deep' => '#0f2a0c', 'soft' => '#d9f99d', 'fx' => 'esporos', 'fx_label' => 'Esporos da Caixa'],
        'Pandemônio' => ['primary' => '#991b1b', 'secondary' => '#f43f5e', 'accent' => '#ff8a8a', 'deep' => '#1f0303', 'soft' => '#fecdd3', 'fx' => 'sangue',  'fx_label' => 'Pulso Carmesim'],
        'Argana'     => ['primary' => '#3b82f6', 'secondary' => '#1e3a8a', 'accent' => '#93c5fd', 'deep' => '#06122e', 'soft' => '#dbeafe', 'fx' => 'runas',   'fx_label' => 'Runas Arcanas'],
        'Cabibis'    => ['primary' => '#f8fafc', 'secondary' => '#93c5fd', 'accent' => '#e0f2fe', 'deep' => '#0f172a', 'soft' => '#cbd5e1', 'fx' => 'geada',   'fx_label' => 'Geada Celeste'],
        'Hades'      => ['primary' => '#f97316', 'secondary' => '#fbbf24', 'accent' => '#fde68a', 'deep' => '#2b0c02', 'soft' => '#fed7aa', 'fx' => 'brasas',  'fx_label' => 'Brasas do Submundo'],
        'Abismo'     => ['primary' => '#7e22ce', 'secondary' => '#1e3a8a', 'accent' => '#c084fc', 'deep' => '#0d0018', 'soft' => '#e9d5ff', 'fx' => 'vazio',   'fx_label' => 'Vórtice do Vazio'],
        'Hipnos'     => ['primary' => '#dc2626', 'secondary' => '#93c5fd', 'accent' => '#fca5a5', 'deep' => '#16081a', 'soft' => '#fee2e2', 'fx' => 'hipnose', 'fx_label' => 'Espiral Hipnótica'],
    ];

    public const WATERMARK_PECULIARIDADE = [
        'Padrão'     => 'watermark_pegada.png',
        'Caribidis'  => 'watermark_pegada_caribidis.png',
        'Pandora'    => 'watermark_pegada_pandora.png',
        'Pandemônio' => 'watermark_pegada_pandemonio.png',
        'Argana'     => 'watermark_pegada_argana.png',
        'Cabibis'    => 'watermark_pegada_cabibis.png',
        'Hades'      => 'watermark_pegada_hades.png',
        'Abismo'     => 'watermark_pegada_abismo.png',
        'Hipnos'     => 'watermark_pegada_hipnos.png',
    ];

    public const WATERMARK_ORIGEM = [
        'Gládio'    => 'watermark_gladios.png',
        'Iberos'    => 'watermark_iberus.png',
        'Orc'       => 'watermark_orcs.PNG',
        'Fungo'     => 'watermark_fungos.png',
        'Escarlate' => 'watermark_escarlate.png',
        'Bandidos'  => 'watermark_bandidos.png',
        'Tormenta'  => 'watermark_tormenta.png',
    ];

    public const FUNDO_SHOW_ORIGEM = [
        'Gládio'    => 'Fundo_show_gladios.png',
        'Iberos'    => 'Fundo_show_padrao.png', // Fundo_show_iberus.png não existe no projeto
        'Orc'       => 'Fundo_show_orcs.png',
        'Fungo'     => 'Fundo_show_fungos.png',
        'Escarlate' => 'Fundo_show_escarlate.png',
        'Bandidos'  => 'Fundo_show_bandidos.png',
        'Tormenta'  => 'Fundo_show_tormenta.png',
    ];

    public const FUNDO_SHOW_PECULIARIDADE = [
        'Padrão'     => 'Fundo_show_padrao.png',
        'Caribidis'  => 'Fundo_show_caribidis.png',
        'Pandora'    => 'Fundo_show_pandora.png',
        'Pandemônio' => 'Fundo_show_pandemonio.png',
        'Argana'     => 'Fundo_show_argana.png',
        'Cabibis'    => 'Fundo_show_cabibis.png',
        'Hades'      => 'Fundo_show_hades.png',
        'Abismo'     => 'Fundo_show_abismo.png',
        'Hipnos'     => 'Fundo_show_hipnos.png',
    ];

    public const FUNDO_CREATE_ORIGEM = [
        'Gládio'    => 'Fundo_create_gladios.png',
        'Iberos'    => 'Fundo_create_iberus.png',
        'Orc'       => 'Fundo_create_orcs.png',
        'Fungo'     => 'Fundo_create_fungos.png',
        'Escarlate' => 'Fundo_create_escarlate.png',
        'Bandidos'  => 'Fundo_create_bandidos.png',
        'Tormenta'  => 'Fundo_create_tormenta.png',
    ];

    public const FUNDO_CREATE_PECULIARIDADE = [
        'Padrão'     => 'fundo_create_padrao.png',
        'Caribidis'  => 'Fundo_create_caribidis.png',
        'Pandora'    => 'Fundo_create_pandora.png',
        'Pandemônio' => 'Fundo_create_pandemonio.png',
        'Argana'     => 'Fundo_create_argana.png',
        'Cabibis'    => 'Fundo_create_cabibis.png',
        'Hades'      => 'Fundo_create_hades.png',
        'Abismo'     => 'Fundo_create_abismo.png',
        'Hipnos'     => 'Fundo_create_hipnos.png',
    ];

    public const ICONE_ATRIBUTOS = [
        'Padrão'     => 'icon_atributos_Ark.png',
        'Caribidis'  => 'icon_atributos_caribidis.png',
        'Pandora'    => 'icon_atributos_pandora.png',
        'Pandemônio' => 'icon_atributos_pandemonio.png',
        'Argana'     => 'icon_atributos_argano.png',
        'Cabibis'    => 'icon_atributos_cabibis.png',
        'Hades'      => 'icon_atributos_hades.png',
        'Abismo'     => 'icon_atributos_abismo.png',
        'Hipnos'     => 'icon_atributos_hipnos.png',
    ];

    public static function peculiaridades(): array
    {
        return array_keys(self::PALETAS);
    }

    public static function origens(): array
    {
        return ['Humano', 'Morto-Vivo', 'Meio-Humano', 'Místico', 'Gládio', 'Iberos', 'Orc', 'Fungo', 'Escarlate', 'Bandidos', 'Tormenta'];
    }

    /** Slug ASCII seguro para CSS: "Pandemônio" → "pandemonio". */
    public static function slug(?string $peculiaridade): string
    {
        $p = self::key($peculiaridade);
        $map = ['ô' => 'o', 'ã' => 'a', 'á' => 'a', 'é' => 'e', 'í' => 'i', 'ç' => 'c', 'Ô' => 'o', 'Á' => 'a'];
        return strtolower(strtr($p, $map));
    }

    public static function key(?string $peculiaridade): string
    {
        return array_key_exists((string) $peculiaridade, self::PALETAS) ? (string) $peculiaridade : self::PADRAO;
    }

    /**
     * Tema completo pronto para a view.
     */
    public static function for(?string $peculiaridade, ?string $origem = null): array
    {
        $key = self::key($peculiaridade);
        $paleta = self::PALETAS[$key];

        return array_merge($paleta, [
            'key'             => $key,
            'slug'            => self::slug($key),
            'glow'            => $paleta['primary'] . '80',
            'border'          => $paleta['primary'] . '40',
            'panel'           => $paleta['primary'] . '0d',
            'watermark'       => self::WATERMARK_PECULIARIDADE[$key],
            'watermark_origem'=> self::WATERMARK_ORIGEM[$origem ?? ''] ?? self::WATERMARK_PECULIARIDADE[$key],
            'fundo_show'      => self::FUNDO_SHOW_ORIGEM[$origem ?? ''] ?? self::FUNDO_SHOW_PECULIARIDADE[$key],
            'fundo_create'    => self::FUNDO_CREATE_ORIGEM[$origem ?? ''] ?? self::FUNDO_CREATE_PECULIARIDADE[$key],
            'icone_atributos' => self::ICONE_ATRIBUTOS[$key],
        ]);
    }

    /** Variáveis CSS para aplicar inline em um container. */
    public static function cssVars(array $tema): string
    {
        return sprintf(
            '--theme-primary:%1$s;--theme-secondary:%2$s;--theme-accent:%3$s;--theme-deep:%4$s;--theme-soft:%5$s;--theme-glow:%1$s80;--theme-border:%1$s40;--theme-panel-bg:%1$s0d;',
            $tema['primary'], $tema['secondary'], $tema['accent'], $tema['deep'], $tema['soft']
        );
    }

    /** Mapa completo para o JavaScript de create/edit (troca de tema ao vivo). */
    public static function jsMap(): array
    {
        $out = [];
        foreach (self::PALETAS as $key => $p) {
            $out[$key] = array_merge($p, [
                'slug'            => self::slug($key),
                'watermark'       => self::WATERMARK_PECULIARIDADE[$key],
                'fundo_create'    => self::FUNDO_CREATE_PECULIARIDADE[$key],
                'icone_atributos' => self::ICONE_ATRIBUTOS[$key],
            ]);
        }
        return [
            'peculiaridades'    => $out,
            'fundoCreateOrigem' => self::FUNDO_CREATE_ORIGEM,
            'watermarkOrigem'   => self::WATERMARK_ORIGEM,
        ];
    }
}
