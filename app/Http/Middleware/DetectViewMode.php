<?php

namespace App\Http\Middleware;

use App\Support\DeviceMode;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\Response;

/**
 * Troca automaticamente as telas para a versão mobile.
 *
 * Como funciona: quando o modo é "mobile", a pasta resources/views/mobile é
 * colocada NA FRENTE da busca de views do Laravel. Assim:
 *   view('fichas.index')  → usa resources/views/mobile/fichas/index.blade.php (se existir)
 *                           senão cai em resources/views/fichas/index.blade.php
 *   <x-app-layout>        → usa resources/views/mobile/layouts/app.blade.php
 *
 * Nenhum controller precisa saber qual versão está sendo exibida.
 */
class DetectViewMode
{
    private const ONE_YEAR = 525600; // minutos

    public function handle(Request $request, Closure $next): Response
    {
        // Rotas de arquivo/stream não precisam disso
        if ($request->is('media/*', 'sessao/stream', 'up')) {
            return $next($request);
        }

        $mode = DeviceMode::resolve($request);

        app()->instance('ark.view_mode', $mode);

        // Sempre recalcula os caminhos (seguro também para workers persistentes/Octane e testes)
        $finder = View::getFinder();
        $mobilePath = resource_path('views/mobile');
        $paths = array_values(array_filter($finder->getPaths(), fn ($p) => rtrim($p, '/') !== rtrim($mobilePath, '/')));
        if ($mode === DeviceMode::MOBILE) {
            array_unshift($paths, $mobilePath);
        }
        $finder->setPaths($paths);
        $finder->flush();

        View::share('arkViewMode', $mode);
        View::share('isMobileView', $mode === DeviceMode::MOBILE);
        View::share('arkViewPref', DeviceMode::preference($request));

        // ?view=... → grava a preferência e limpa a URL
        $viewParam = $request->query('view');
        if (in_array($viewParam, [DeviceMode::MOBILE, DeviceMode::WEB, 'auto'], true) && $request->isMethod('GET')) {
            $clean = $request->fullUrlWithoutQuery(['view']);
            $response = redirect()->to($clean);
            $response->headers->setCookie($this->plainCookie(DeviceMode::COOKIE_PREF, $viewParam === 'auto' ? '' : $viewParam, $viewParam === 'auto'));
            if ($viewParam !== 'auto') {
                $response->headers->setCookie($this->plainCookie(DeviceMode::COOKIE_AUTO, $viewParam));
            }
            return $response;
        }

        $response = $next($request);

        if ($request->query('source') === 'pwa') {
            $response->headers->setCookie($this->plainCookie(DeviceMode::COOKIE_PWA, '1'));
        }
        if ($request->query('source') === 'desktop') {
            $response->headers->setCookie($this->plainCookie(DeviceMode::COOKIE_DESKTOP, '1'));
        }

        // Caches intermediários (LiteSpeed/CDN) não podem misturar as versões
        $response->headers->set('Vary', trim(($response->headers->get('Vary') ? $response->headers->get('Vary') . ', ' : '') . 'Cookie', ', '), true);
        $response->headers->set('X-Ark-View', $mode);

        return $response;
    }

    private function plainCookie(string $name, string $value, bool $forget = false): Cookie
    {
        return Cookie::create(
            $name,
            $value,
            $forget ? 1 : time() + self::ONE_YEAR * 60,
            '/',
            null,
            null,
            false,   // httpOnly = false → o JS precisa ler
            false,
            Cookie::SAMESITE_LAX
        );
    }
}
