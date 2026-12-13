{{-- Início — versão MOBILE --}}
<x-app-layout native>
    <div class="fixed inset-0 -z-10">
        <img src="{{ asset('images/Imagem_fundo_welcome.png') }}" alt="" class="w-full h-full object-cover" style="opacity:.22" decoding="async">
        <div class="absolute inset-0" style="background:linear-gradient(180deg,rgba(4,8,10,.4),#04080a 70%)"></div>
    </div>

    <div class="m-page">
        {{-- Hero --}}
        <section class="m-card" style="padding:22px 18px;text-align:center;background:linear-gradient(160deg,rgba(0,242,255,.12),rgba(0,0,0,.55));">
            <img src="{{ asset('images/logo_ark_pequena.png') }}" alt="ARK" style="height:40px;margin:0 auto 12px;filter:drop-shadow(0 0 12px rgba(78,233,247,.7))">
            @auth
                <p class="m-sub" style="margin-bottom:6px">Bem-vindo de volta</p>
                <h2 class="m-h1" style="font-size:24px">{{ Str::limit(auth()->user()->name, 22) }}</h2>
                <p style="font-family:ui-monospace,monospace;font-size:11px;color:#67e8f9;margin-top:6px;letter-spacing:.15em">{{ auth()->user()->crystal_id }}</p>
            @else
                <h2 class="m-h1" style="font-size:22px">Você não é apenas<br>um sobrevivente.</h2>
                <p style="color:#a3b1b6;font-size:14px;margin-top:8px">É o autor da sua própria brutalidade no Ark.</p>
            @endauth
        </section>

        @auth
            @php
                $minhas = auth()->user()->characters()
                    ->when(\App\Models\Character::hasColumnCached('is_pinned'), fn ($q) => $q->orderByDesc('is_pinned'))
                    ->latest('updated_at')->limit(4)->get();
            @endphp

            <div class="m-section-title"><span>Acesso rápido</span></div>
            <div class="m-grid-2">
                <a href="{{ route('rolagens.index') }}" class="m-tile"><x-m-icon name="dice" /><b>Rolar</b><span>Dados, atributos, armas e eventos</span></a>
                <a href="{{ route('fichas.create') }}" class="m-tile is-green"><x-m-icon name="plus" /><b>Nova ficha</b><span>Crie um sobrevivente</span></a>
                @if(auth()->user()->cargo === 'mestre')
                    <a href="{{ route('master.mesa') }}" class="m-tile is-amber"><x-m-icon name="table" /><b>Mesa</b><span>Abra uma sessão ao vivo</span></a>
                @else
                    <a href="{{ route('session.entrar.form') }}" class="m-tile is-amber"><x-m-icon name="session" /><b>Sessão</b><span>Entre com o código do mestre</span></a>
                @endif
                <a href="{{ route('regras') }}" class="m-tile"><x-m-icon name="book" /><b>Regras</b><span>Manual do sistema</span></a>
            </div>

            <div class="m-section-title">
                <span>Suas fichas</span>
                <a href="{{ route('fichas.index') }}" style="font-size:11px;color:#8b9aa1;letter-spacing:.15em">VER TODAS ›</a>
            </div>
            @forelse($minhas as $char)
                @php $t = \App\Support\ArkTheme::for($char->class_sub, $char->class_main); @endphp
                <a href="{{ route('fichas.show', $char->id) }}" class="m-ficha-item {{ $char->is_pinned ? 'is-pinned' : '' }}" data-pec="{{ $t['slug'] }}" style="{{ \App\Support\ArkTheme::cssVars($t) }}">
                    <div class="m-ficha-thumb">
                        @if($char->image)
                            <img src="{{ route('media.show', $char->image) }}" alt="" loading="lazy" decoding="async">
                        @else
                            <span>{{ mb_substr($char->name, 0, 1) }}</span>
                        @endif
                    </div>
                    <div style="min-width:0">
                        <div class="m-ficha-name">{{ $char->name }}</div>
                        @if($char->titulo)<span class="ficha-titulo ficha-titulo--sm"><span class="ficha-titulo-gem"></span><span class="ficha-titulo-txt">{{ $char->titulo }}</span></span>@endif
                        <div class="m-ficha-meta">{{ $char->class_sub }} <em>· {{ $char->class_main }}</em></div>
                    </div>
                    <div class="m-ficha-lvl"><b>{{ $char->level }}</b><small>NÍVEL</small></div>
                </a>
            @empty
                <div class="m-card m-empty">
                    Nenhuma ficha ainda.
                    <a href="{{ route('fichas.create') }}" class="m-btn" style="margin-top:14px">Criar primeira ficha</a>
                </div>
            @endforelse
        @else
            <div style="display:grid;gap:10px;margin-top:16px">
                <a href="{{ route('register') }}" class="m-btn">Faça seu cadastro</a>
                <a href="{{ route('login') }}" class="m-btn is-ghost">Já tenho conta</a>
            </div>

            <div class="m-section-title"><span>Explore</span></div>
            <div class="m-grid-2">
                <a href="{{ route('regras') }}" class="m-tile"><x-m-icon name="book" /><b>Regras</b><span>Livro do sistema RPG-Ark</span></a>
                <a href="{{ route('jogo') }}" class="m-tile is-green"><x-m-icon name="game" /><b>Dino Runner</b><span>Minijogo do Ark</span></a>
            </div>
        @endauth

        <div class="m-section-title"><span>Ark em todo lugar</span></div>
        <div class="m-card" style="display:flex;gap:12px;align-items:center">
            <x-m-icon name="desktop" style="width:34px;height:34px;color:#00f2ff;flex-shrink:0" />
            <div style="flex:1;min-width:0">
                <b style="font-family:Cinzel,serif;letter-spacing:.1em;text-transform:uppercase;font-size:13px">Ark Desktop</b>
                <p style="font-size:12px;color:#8b9aa1">Versão software para Windows, macOS e Linux.</p>
            </div>
            <a href="{{ config('ark.desktop_download_url') }}" target="_blank" rel="noopener" class="m-btn is-sm is-ghost">Baixar</a>
        </div>
    </div>

    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/ark-ficha.css') }}?v={{ config('ark.asset_version') }}">
    @endpush
</x-app-layout>
