{{-- Ficha — versão MOBILE (abas, tema da peculiaridade, arsenal com rolagem rápida, PDF) --}}
@php
    $tema = \App\Support\ArkTheme::for($ficha->class_sub, $ficha->class_main);
    $armas = $ficha->armas;
    $inventarioTexto = $ficha->inventario_texto;
    $tituloPersonagem = trim((string) ($ficha->titulo ?? ''));
    $fundo = $ficha->background_image ? route('media.show', $ficha->background_image) : asset('images/' . $tema['fundo_show']);
    $stats = [
        'vida' => ['Vida', '#34d399'], 'armadura' => ['Armadura', '#d1d5db'], 'determinacao' => ['Determinação', '#a78bfa'],
        'folego' => ['Fôlego', '#67e8f9'], 'resistencia' => ['Resistência', '#fbbf24'],
    ];
    $habilidades = ($ficha->mutations?->count() ?? 0) + ($ficha->survivorPowers?->count() ?? 0) + ($ficha->rituals?->count() ?? 0);
@endphp
<x-app-layout native :title="$ficha->name">
    @push('styles')
        <style>:root { {!! \App\Support\ArkTheme::cssVars($tema) !!} } .font-medieval{font-family:'Cinzel',serif}</style>
    @endpush

    <div class="fixed inset-0 -z-10">
        <img src="{{ $fundo }}" alt="" class="w-full h-full object-cover" style="opacity:.25" decoding="async">
        <div class="absolute inset-0" style="background:linear-gradient(180deg,rgba(4,8,10,.55),#04080a 75%)"></div>
    </div>
    <x-ficha-fx :tema="$tema" />

    <div class="m-page m-ficha ficha-themed" data-pec="{{ $tema['slug'] }}">
        {{-- HERO --}}
        <section class="m-ficha-hero">
            @if($ficha->image)
                <img src="{{ route('media.show', $ficha->image) }}" alt="{{ $ficha->name }}" decoding="async" fetchpriority="high">
            @else
                <div style="height:240px;display:flex;align-items:center;justify-content:center;background:radial-gradient(circle,color-mix(in srgb,var(--theme-primary) 25%,black),#04080a)">
                    <span style="font-family:Cinzel,serif;font-size:90px;font-weight:900;color:var(--theme-primary);opacity:.5">{{ mb_substr($ficha->name, 0, 1) }}</span>
                </div>
            @endif
            <div class="m-ficha-hero-lvl"><small>NÍVEL</small><b>{{ $ficha->level }}</b></div>
            <div class="m-ficha-hero-info">
                <h2 class="ficha-nome-grad">{{ $ficha->name }}</h2>
                @if($tituloPersonagem !== '')
                    <div class="ficha-titulo"><span class="ficha-titulo-gem"></span><span class="ficha-titulo-txt">{{ $tituloPersonagem }}</span></div>
                @endif
                <p style="margin-top:8px;font-size:12px;font-weight:800;letter-spacing:.22em;text-transform:uppercase;color:var(--theme-primary)">
                    {{ $ficha->class_sub }} · {{ $ficha->class_main }} <span style="color:#8b9aa1">· {{ $ficha->age ?? '??' }} anos</span>
                </p>
                <span class="ficha-fx-badge" style="margin-top:8px">{{ $tema['fx_label'] }}</span>
            </div>
        </section>

        @if($ficha->is_resgatada && $ficha->originalUser)
            <div class="m-card" style="margin-top:10px;font-size:12px;color:#cbd5e1">
                <b style="color:#fff">Ficha resgatada</b> — criador: <span style="color:var(--theme-primary)">{{ $ficha->originalUser->name }}</span><br>
                <span style="color:#8b9aa1">Cópia independente: mudanças do criador não alteram a sua.</span>
            </div>
        @endif

        {{-- AÇÕES --}}
        <div class="m-actions-row">
            @if($ficha->user_id === Auth::id())
                <a href="{{ route('fichas.edit', $ficha->id) }}" class="m-btn is-ghost"><x-m-icon name="edit" style="width:16px;height:16px" /> Editar</a>
            @endif
            @if(!$ficha->is_resgatada)
                <button type="button" class="m-btn is-ghost" onclick="compartilharFicha({{ $ficha->id }})"><x-m-icon name="share" style="width:16px;height:16px" /> Enviar</button>
            @endif
            <button type="button" class="m-btn is-ghost" onclick="gerarPDF(this)"><x-m-icon name="pdf" style="width:16px;height:16px" /> <span>PDF</span></button>
        </div>

        {{-- ABAS --}}
        <div class="m-tabs" role="tablist">
            <button type="button" class="is-active" data-tab="status">Status</button>
            <button type="button" data-tab="habilidades">Habilidades <small style="opacity:.7">{{ $habilidades }}</small></button>
            <button type="button" data-tab="arsenal">Arsenal <small style="opacity:.7">{{ count($armas) }}</small></button>
            <button type="button" data-tab="inventario">Inventário</button>
            <button type="button" data-tab="historia">História</button>
        </div>

        {{-- STATUS + ATRIBUTOS + BÔNUS --}}
        <section class="m-tabpanel is-active" data-panel="status">
            <div class="m-card">
                <div class="m-label">Atributos</div>
                <div class="m-attr-grid">
                    @foreach(['for' => 'FOR', 'agi' => 'AGI', 'int' => 'INT', 'vig' => 'VIG', 'set' => 'SET'] as $k => $l)
                        <div class="m-attr"><small>{{ $l }}</small><b>{{ $ficha->$k ?? 0 }}</b></div>
                    @endforeach
                </div>
            </div>
            <div class="m-card">
                <div class="m-label">Status vitais</div>
                @foreach($stats as $k => [$label, $cor])
                    <div class="m-stat-row"><span>{{ $label }}</span><b style="color:{{ $cor }}">{{ $ficha->$k ?? 0 }}</b></div>
                @endforeach
            </div>
            <div class="m-card">
                <div class="m-label">Bônus</div>
                @forelse(($ficha->bonuses ?? collect())->sortByDesc('value') as $b)
                    <div class="m-stat-row"><span style="letter-spacing:.06em">{{ $b->name }}</span><b style="color:var(--theme-primary);font-size:22px">+{{ $b->value }}</b></div>
                @empty
                    <p class="m-empty">Nenhum bônus.</p>
                @endforelse
            </div>
        </section>

        {{-- HABILIDADES --}}
        <section class="m-tabpanel" data-panel="habilidades">
            <div class="m-section-title" style="margin-top:4px"><span>Mutações</span></div>
            @forelse(($ficha->mutations ?? collect()) as $m)
                <div class="m-item"><div class="m-item-k">{{ $m->origin }}</div><div class="m-item-t">{{ $m->name }}</div>@if($m->description)<div class="m-item-d">{{ $m->description }}</div>@endif</div>
            @empty
                <p class="m-empty">Nenhuma mutação.</p>
            @endforelse

            <div class="m-section-title"><span>Poderes de sobrevivente</span></div>
            @forelse(($ficha->survivorPowers ?? collect()) as $p)
                <div class="m-item"><div class="m-item-t">{{ $p->name }}</div>@if($p->description)<div class="m-item-d">{{ $p->description }}</div>@endif</div>
            @empty
                <p class="m-empty">Sem poderes.</p>
            @endforelse

            <div class="m-section-title"><span>Rituais</span></div>
            @forelse(($ficha->rituals ?? collect()) as $r)
                <div class="m-item"><div class="m-item-k" style="color:#fca5a5">{{ $r->type ?? 'Ritual' }}</div><div class="m-item-t">{{ $r->name }}</div>@if($r->description)<div class="m-item-d">{{ $r->description }}</div>@endif</div>
            @empty
                <p class="m-empty">Sem rituais.</p>
            @endforelse
        </section>

        {{-- ARSENAL --}}
        <section class="m-tabpanel" data-panel="arsenal">
            <div style="display:grid;gap:10px">
                @forelse($armas as $i => $arma)
                    @include('fichas._arma_card', ['arma' => $arma, 'i' => $i])
                @empty
                    <div class="m-card m-empty">
                        Nenhuma arma no arsenal.
                        @if($ficha->user_id === Auth::id())<a href="{{ route('fichas.edit', $ficha->id) }}#arsenal" class="m-btn is-ghost" style="margin-top:12px">Adicionar armas</a>@endif
                    </div>
                @endforelse
            </div>
        </section>

        {{-- INVENTÁRIO --}}
        <section class="m-tabpanel" data-panel="inventario">
            <div class="m-card" style="padding:0">
                <pre class="inventario-texto" style="color:#d1d5db;background:transparent">{{ $inventarioTexto !== '' ? $inventarioTexto : 'NENHUM EQUIPAMENTO REGISTRADO.' }}</pre>
            </div>
        </section>

        {{-- HISTÓRIA --}}
        <section class="m-tabpanel" data-panel="historia">
            <div class="m-card" style="border-left:3px solid var(--theme-primary)">
                <div style="font-size:14px;line-height:1.7;color:#cbd5e1;font-style:italic;white-space:pre-line">{{ trim((string) $ficha->lore) ?: 'Nenhum registro de lore encontrado.' }}</div>
            </div>
        </section>
    </div>

    @include('fichas._share')
    @include('fichas._pdf')

    @push('scripts')
    <script>
    (function () {
        var tabs = document.querySelectorAll('.m-tabs [data-tab]');
        function activate(name) {
            tabs.forEach(function (t) { t.classList.toggle('is-active', t.dataset.tab === name); });
            document.querySelectorAll('.m-tabpanel').forEach(function (p) { p.classList.toggle('is-active', p.dataset.panel === name); });
            try { sessionStorage.setItem('ark_ficha_tab_{{ $ficha->id }}', name); } catch (e) {}
        }
        tabs.forEach(function (t) { t.addEventListener('click', function () { activate(t.dataset.tab); t.scrollIntoView({ inline: 'center', block: 'nearest', behavior: 'smooth' }); }); });
        try { var last = sessionStorage.getItem('ark_ficha_tab_{{ $ficha->id }}'); if (last) activate(last); } catch (e) {}

        // Deslizar para os lados troca de aba
        var x0 = null, y0 = null, order = Array.prototype.map.call(tabs, function (t) { return t.dataset.tab; });
        var area = document.querySelector('.m-ficha');
        area.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; y0 = e.touches[0].clientY; }, { passive: true });
        area.addEventListener('touchend', function (e) {
            if (x0 === null) return;
            var dx = e.changedTouches[0].clientX - x0, dy = e.changedTouches[0].clientY - y0; x0 = null;
            if (Math.abs(dx) < 70 || Math.abs(dy) > 50 || e.target.closest('.m-tabs, input, textarea')) return;
            var cur = order.indexOf(document.querySelector('.m-tabs .is-active').dataset.tab);
            var next = order[Math.max(0, Math.min(order.length - 1, cur + (dx < 0 ? 1 : -1)))];
            activate(next);
            document.querySelector('.m-tabs [data-tab="' + next + '"]').scrollIntoView({ inline: 'center', block: 'nearest', behavior: 'smooth' });
        }, { passive: true });
    })();
    </script>
    @endpush
</x-app-layout>
