{{--
    ARK — Layout MOBILE (PWA)
    Usado automaticamente quando App\Support\DeviceMode decide "mobile".
    Páginas com versão própria em views/mobile usam <x-app-layout native title="...">;
    as demais (rolagens, mesa, sessão, jogo...) são adaptadas pelo ark-mobile.css.
--}}
@php
    $routeName = optional(request()->route())->getName() ?? '';
    $native = $attributes->has('native');
    $isMestre = auth()->check() && auth()->user()->cargo === 'mestre';

    $titulos = [
        'home' => 'Ark RPG', 'regras' => 'Regras', 'jogo' => 'Dino Runner',
        'fichas.index' => 'Fichas', 'fichas.create' => 'Nova Ficha', 'fichas.show' => 'Ficha', 'fichas.edit' => 'Editar Ficha',
        'rolagens.index' => 'Rolagens', 'perfil' => 'Perfil', 'profile.edit' => 'Conta',
        'session.entrar.form' => 'Sessão', 'master.mesa' => 'Mesa do Mestre', 'master.sessao' => 'Mesa ao Vivo',
    ];
    $pageTitle = $attributes->get('title') ?: ($titulos[$routeName] ?? 'Ark RPG');

    // Telas "raiz" (abas) não mostram botão voltar
    $raiz = ['home', 'fichas.index', 'rolagens.index', 'session.entrar.form', 'master.mesa', 'regras'];
    $showBack = !in_array($routeName, $raiz, true);
    $voltarPara = match (true) {
        str_starts_with($routeName, 'fichas.') && $routeName !== 'fichas.index' => route('fichas.index'),
        str_starts_with($routeName, 'master.') && $routeName !== 'master.mesa' && $isMestre => route('master.mesa'),
        default => route('home'),
    };

    $tabAtiva = match (true) {
        $routeName === 'home' => 'home',
        str_starts_with($routeName, 'fichas.') => 'fichas',
        str_starts_with($routeName, 'rolagens.') => 'rolar',
        str_starts_with($routeName, 'session.') || str_starts_with($routeName, 'master.') => 'sessao',
        in_array($routeName, ['regras', 'login']) => 'regras',
        default => 'mais',
    };
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-view-mode="mobile">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>{{ $pageTitle }} · ARK RPG</title>

    @include('partials.ark-head')

    @if(file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <link rel="stylesheet" href="{{ asset('build/app.css') }}">
        <script src="{{ asset('build/app.js') }}" defer></script>
    @endif

    <link rel="stylesheet" href="{{ asset('css/ark-mobile.css') }}?v={{ config('ark.asset_version') }}">
    @stack('styles')
</head>
<body class="mobile-body {{ $native ? 'm-native' : 'm-adapted' }} {{ $attributes->get('body-class') }}">

    <x-loading-screen />

    {{-- ===================== BARRA SUPERIOR ===================== --}}
    <header class="m-appbar">
        @if($showBack)
            <button type="button" class="m-icon-btn" aria-label="Voltar"
                    onclick="if (history.length > 1 && document.referrer.indexOf(location.host) !== -1) { history.back(); } else { location.href='{{ $voltarPara }}'; }">
                <x-m-icon name="back" />
            </button>
        @else
            <span style="width:6px"></span>
        @endif

        <a href="{{ route('home') }}" class="m-appbar-title" data-no-progress>
            @unless($showBack)
                <img src="{{ asset('images/Icone_ark_v4_sum_fundo.png') }}" alt="" width="30" height="30">
            @endunless
            <div style="min-width:0">
                <h1>{{ $pageTitle }}</h1>
                @unless($showBack)<small>Sistema RPG-Ark</small>@endunless
            </div>
        </a>

        @auth
            <a href="{{ route('perfil') }}" class="m-avatar" aria-label="Meu perfil">
                @if(Auth::user()->foto)
                    <img src="{{ route('media.show', Auth::user()->foto) }}" alt="" decoding="async">
                @else
                    {{ mb_substr(Auth::user()->name, 0, 1) }}
                @endif
            </a>
        @else
            <a href="{{ route('login') }}" class="m-btn is-sm is-ghost" style="width:auto">Entrar</a>
        @endauth
        <span style="width:4px"></span>
    </header>

    <main class="m-main">
        @auth
            @if(!empty($activeSession))
                @if($activeSession->master_user_id === auth()->id())
                    <div class="m-session-banner is-master">
                        <a href="{{ route('master.sessao', $activeSession->session_code) }}">● Minha mesa: {{ $activeSession->session_code }}</a>
                        <form method="POST" action="{{ route('master.encerrar.mesa', $activeSession->session_code) }}" onsubmit="return confirm('Encerrar a mesa?')">@csrf<button type="submit">Encerrar</button></form>
                    </div>
                @else
                    <div class="m-session-banner">
                        <a href="{{ route('rolagens.index') }}">● Em sessão: {{ $activeSession->session_code }}</a>
                        <form method="POST" action="{{ route('session.sair') }}">@csrf<button type="submit">Sair</button></form>
                    </div>
                @endif
            @endif
        @endauth

        @if(session('success'))
            <div class="m-card" style="margin:10px 14px 0;border-color:rgba(16,185,129,.45);color:#a7f3d0;font-size:13px">✓ {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="m-card" style="margin:10px 14px 0;border-color:rgba(239,68,68,.45);color:#fecaca;font-size:13px">⚠ {{ session('error') }}</div>
        @endif

        @if($native)
            {{ $slot }}
        @else
            <div class="m-adapt">{{ $slot }}</div>
        @endif
    </main>

    {{-- ===================== BARRA DE ABAS ===================== --}}
    <nav class="m-tabbar" aria-label="Navegação principal">
        @auth
            <a href="{{ route('home') }}" class="m-tab {{ $tabAtiva === 'home' ? 'is-active' : '' }}" @if($tabAtiva === 'home') aria-current="page" @endif>
                <x-m-icon name="home" /><span>Início</span>
            </a>
            <a href="{{ route('fichas.index') }}" class="m-tab {{ $tabAtiva === 'fichas' ? 'is-active' : '' }}" @if($tabAtiva === 'fichas') aria-current="page" @endif>
                <x-m-icon name="fichas" /><span>Fichas</span>
            </a>
            <a href="{{ route('rolagens.index') }}" class="m-tab m-tab-main {{ $tabAtiva === 'rolar' ? 'is-active' : '' }}" @if($tabAtiva === 'rolar') aria-current="page" @endif>
                <span class="m-tab-orb"><x-m-icon name="dice" /></span><span>Rolar</span>
            </a>
            <a href="{{ $isMestre ? route('master.mesa') : route('session.entrar.form') }}" class="m-tab {{ $tabAtiva === 'sessao' ? 'is-active' : '' }}" @if($tabAtiva === 'sessao') aria-current="page" @endif>
                <x-m-icon name="{{ $isMestre ? 'table' : 'session' }}" /><span>{{ $isMestre ? 'Mesa' : 'Sessão' }}</span>
            </a>
        @else
            <a href="{{ route('home') }}" class="m-tab {{ $tabAtiva === 'home' ? 'is-active' : '' }}"><x-m-icon name="home" /><span>Início</span></a>
            <a href="{{ route('regras') }}" class="m-tab {{ $tabAtiva === 'regras' ? 'is-active' : '' }}"><x-m-icon name="book" /><span>Regras</span></a>
            <a href="{{ route('login') }}" class="m-tab m-tab-main"><span class="m-tab-orb"><x-m-icon name="login" /></span><span>Entrar</span></a>
            <a href="{{ route('jogo') }}" class="m-tab"><x-m-icon name="game" /><span>Jogo</span></a>
        @endauth
        <button type="button" class="m-tab {{ $tabAtiva === 'mais' ? 'is-active' : '' }}" data-sheet-open="m-more">
            <x-m-icon name="more" /><span>Mais</span>
        </button>
    </nav>

    {{-- ===================== GAVETA "MAIS" ===================== --}}
    <div class="m-sheet" id="m-more" role="dialog" aria-modal="true" aria-label="Mais opções">
        <div class="m-sheet-grip"></div>
        <h3>Menu</h3>
        <div class="m-menu">
            <a href="{{ route('regras') }}" class="m-menu-item {{ $routeName === 'regras' ? 'is-active' : '' }}"><x-m-icon name="book" /><div>Livro de Regras<small>Manual, eventos e downloads</small></div></a>
            @auth
                <a href="{{ route('perfil') }}" class="m-menu-item {{ $routeName === 'perfil' ? 'is-active' : '' }}"><x-m-icon name="user" /><div>Meu Perfil<small>Crystal ID e foto</small></div></a>
                @if($isMestre)
                    <a href="{{ route('session.entrar.form') }}" class="m-menu-item"><x-m-icon name="session" /><div>Entrar em Sessão<small>Participar como jogador</small></div></a>
                @else
                    <a href="{{ route('fichas.create') }}" class="m-menu-item"><x-m-icon name="plus" /><div>Criar Ficha<small>Novo sobrevivente</small></div></a>
                @endif
            @endauth
            <a href="{{ route('jogo') }}" class="m-menu-item {{ $routeName === 'jogo' ? 'is-active' : '' }}"><x-m-icon name="game" /><div>Dino Runner<small>Minijogo do Ark</small></div></a>

            <button type="button" class="m-menu-item" id="m-install-btn" hidden><x-m-icon name="download" /><div>Instalar Ark Mobile<small>Ícone na tela inicial</small></div></button>

            <div class="m-menu-sep"></div>

            <a href="{{ request()->fullUrlWithQuery(['view' => 'web']) }}" class="m-menu-item" data-no-prefetch><x-m-icon name="desktop" /><div>Usar versão Web<small>Telas originais do site</small></div></a>
            @if(($arkViewPref ?? 'auto') !== 'auto')
                <a href="{{ request()->fullUrlWithQuery(['view' => 'auto']) }}" class="m-menu-item" data-no-prefetch><x-m-icon name="refresh" /><div>Detecção automática<small>Escolher pela tela do aparelho</small></div></a>
            @endif

            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="m-menu-item is-danger"><x-m-icon name="logout" /><div>Sair da conta</div></button>
                </form>
            @else
                <a href="{{ route('register') }}" class="m-menu-item"><x-m-icon name="user" /><div>Criar conta</div></a>
            @endauth
        </div>
        <p style="text-align:center;font-size:10px;letter-spacing:.25em;color:#55666c;margin-top:16px;text-transform:uppercase">Ark RPG v{{ config('ark.version') }} · Mobile</p>
    </div>
    <div class="m-sheet-backdrop" data-sheet-close></div>

    <div id="animacaoDado" class="ark-panel" style="display:none;position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);z-index:9999;padding:2rem 3rem;text-align:center;background:#000000cc;border-radius:20px">
        <div class="text-4xl mb-2 text-blue-300" id="dadoResultado"></div>
        <div class="tracking-[0.2em] uppercase text-blue-200">Sincronizando Dados...</div>
    </div>
    <audio id="somDado" src="/sons/dado.mp3" preload="none"></audio>

    @include('partials.ark-scripts')
    @include('partials.pwa-globals')

    <script>
    (function () {
        // Gavetas (bottom-sheets)
        function openSheet(id) {
            var s = document.getElementById(id); if (!s) return;
            s.classList.add('is-open');
            var b = s.nextElementSibling; if (b && b.classList.contains('m-sheet-backdrop')) b.classList.add('is-open');
            document.body.style.overflow = 'hidden';
        }
        function closeSheets() {
            document.querySelectorAll('.m-sheet.is-open').forEach(function (s) { s.classList.remove('is-open'); });
            document.querySelectorAll('.m-sheet-backdrop.is-open').forEach(function (b) { b.classList.remove('is-open'); });
            document.body.style.overflow = '';
        }
        window.ArkSheet = { open: openSheet, close: closeSheets };
        document.addEventListener('click', function (e) {
            var o = e.target.closest('[data-sheet-open]');
            if (o) { e.preventDefault(); openSheet(o.dataset.sheetOpen); return; }
            if (e.target.closest('[data-sheet-close]')) closeSheets();
        });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeSheets(); });

        // Arrastar a gaveta para baixo fecha
        document.querySelectorAll('.m-sheet').forEach(function (s) {
            var y0 = null;
            s.addEventListener('touchstart', function (e) { if (s.scrollTop <= 0) y0 = e.touches[0].clientY; }, { passive: true });
            s.addEventListener('touchmove', function (e) {
                if (y0 === null) return;
                var dy = e.touches[0].clientY - y0;
                if (dy > 0) s.style.transform = 'translateY(' + dy + 'px)';
            }, { passive: true });
            s.addEventListener('touchend', function (e) {
                if (y0 === null) return;
                var dy = (e.changedTouches[0].clientY - y0); y0 = null; s.style.transform = '';
                if (dy > 90) closeSheets();
            });
        });

        // Instalar PWA (quando o navegador permitir)
        var ib = document.getElementById('m-install-btn');
        function showInstall() { if (ib && !window.__pwaIsStandalone()) ib.hidden = false; }
        if (window.__pwaDeferredPrompt) showInstall();
        window.addEventListener('pwa-prompt-available', showInstall);
        if (ib) ib.addEventListener('click', async function () {
            var r = await window.__pwaTriggerInstall();
            if (r.outcome === 'accepted') ib.hidden = true;
        });

        @auth
        setInterval(function () { if (!document.hidden) fetch('/ping', { credentials: 'same-origin' }).catch(function () {}); }, 300000);
        @endauth
    })();
    </script>

    @stack('scripts')
</body>
</html>
