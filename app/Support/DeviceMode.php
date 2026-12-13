<?php

namespace App\Support;

use Illuminate\Http\Request;

/**
 * Decide se a requisição recebe a versão WEB ou MOBILE das telas.
 *
 * Ordem de prioridade:
 *  1. ?view=mobile|web|auto           → escolha manual (salva em cookie)
 *  2. cookie ark_view_pref            → escolha manual salva
 *  3. ?source=pwa / cookie ark_pwa    → app instalado (PWA) no celular → mobile
 *  4. ?source=desktop                 → app de PC (Tauri) → web
 *  5. cookie ark_view                 → detectado pelo JS (largura da tela)
 *  6. User-Agent                      → 1º acesso, antes do JS rodar
 *
 * O JavaScript (public/js/ark-device.js) mede a tela real, grava o cookie
 * `ark_view` e recarrega a página se o servidor tiver escolhido errado.
 */
class DeviceMode
{
    public const MOBILE = 'mobile';
    public const WEB = 'web';

    public const COOKIE_AUTO = 'ark_view';
    public const COOKIE_PREF = 'ark_view_pref';
    public const COOKIE_PWA = 'ark_pwa';
    public const COOKIE_DESKTOP = 'ark_desktop';

    /** Cookies lidos/escritos pelo JS — não podem ser criptografados. */
    public const PLAIN_COOKIES = [self::COOKIE_AUTO, self::COOKIE_PREF, self::COOKIE_PWA, self::COOKIE_DESKTOP];

    public static function resolve(Request $request): string
    {
        $pref = self::preference($request);
        if ($pref === self::MOBILE || $pref === self::WEB) {
            return $pref;
        }

        if ($request->query('source') === 'desktop' || $request->cookie(self::COOKIE_DESKTOP) === '1') {
            return self::WEB;
        }

        if ($request->query('source') === 'pwa' || $request->cookie(self::COOKIE_PWA) === '1') {
            // PWA instalado no PC continua web; no celular/tablet vira mobile.
            return self::isDesktopUserAgent($request) && $request->cookie(self::COOKIE_AUTO) !== self::MOBILE
                ? self::WEB
                : self::MOBILE;
        }

        $auto = $request->cookie(self::COOKIE_AUTO);
        if ($auto === self::MOBILE || $auto === self::WEB) {
            return $auto;
        }

        return self::isMobileUserAgent($request) ? self::MOBILE : self::WEB;
    }

    /** 'mobile' | 'web' | 'auto' */
    public static function preference(Request $request): string
    {
        $q = $request->query('view');
        if (in_array($q, [self::MOBILE, self::WEB, 'auto'], true)) {
            return $q;
        }
        $c = $request->cookie(self::COOKIE_PREF);
        return in_array($c, [self::MOBILE, self::WEB], true) ? $c : 'auto';
    }

    public static function isMobileUserAgent(Request $request): bool
    {
        $ua = (string) $request->userAgent();
        return (bool) preg_match('/Mobi|Android|iPhone|iPod|Windows Phone|webOS|BlackBerry|Opera Mini/i', $ua);
    }

    public static function isDesktopUserAgent(Request $request): bool
    {
        $ua = (string) $request->userAgent();
        return !self::isMobileUserAgent($request) && !preg_match('/iPad|Tablet/i', $ua);
    }
}
