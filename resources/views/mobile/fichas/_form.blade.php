{{--
    Formulário MOBILE de ficha (criar e editar).
    @param \App\Models\Character|null $ficha
--}}
@php
    $editando = isset($ficha) && $ficha;
    $f = $editando ? $ficha : new \App\Models\Character(['level' => 1, 'class_main' => 'Humano', 'class_sub' => 'Padrão', 'agi' => 1, 'for' => 1, 'int' => 1, 'set' => 1, 'vig' => 1]);
    $tema = \App\Support\ArkTheme::for(old('class_sub', $f->class_sub), old('class_main', $f->class_main));
    $mutations = $editando ? $f->mutations : collect();
    $bonuses = $editando ? $f->bonuses : collect();
    $powers = $editando ? $f->survivorPowers : collect();
    $rituals = $editando ? $f->rituals : collect();
@endphp

@push('styles')
    <style>:root { {!! \App\Support\ArkTheme::cssVars($tema) !!} }</style>
@endpush

<div class="fixed inset-0 -z-10">
    <img id="bg-image" src="{{ ($editando && $f->background_image) ? route('media.show', $f->background_image) : asset('images/' . $tema['fundo_create']) }}" alt="" class="w-full h-full object-cover" style="opacity:.2" decoding="async">
    <div class="absolute inset-0" style="background:linear-gradient(180deg,rgba(4,8,10,.6),#04080a 70%)"></div>
</div>
<x-ficha-fx :tema="$tema" />

<form action="{{ $editando ? route('fichas.update', $f->id) : route('fichas.store') }}" method="POST" enctype="multipart/form-data"
      class="m-page ficha-themed" data-pec="{{ $tema['slug'] }}" id="m-ficha-form">
    @csrf
    @if($editando) @method('PUT') @endif

    <h2 class="m-h1">{{ $editando ? 'Editar ficha' : 'Nova ficha' }}</h2>
    <p class="m-sub">{{ $editando ? 'Sincronizando: ' . $f->name : 'Registro de sobrevivente' }}</p>

    @if ($errors->any())
        <div class="m-card" style="border-color:rgba(239,68,68,.5);color:#fecaca;font-size:13px;margin-bottom:10px">
            @foreach ($errors->all() as $error)<div>⚠ {{ $error }}</div>@endforeach
        </div>
    @endif

    {{-- IDENTIDADE --}}
    <details class="m-acc" open>
        <summary>Identidade</summary>
        <div class="m-acc-body">
            <div style="display:grid;grid-template-columns:96px 1fr;gap:12px;align-items:center" class="m-field">
                <label for="m-photo" style="width:96px;height:96px;border-radius:18px;overflow:hidden;border:1px dashed var(--theme-primary);display:flex;align-items:center;justify-content:center;background:rgba(0,0,0,.45);position:relative">
                    <img id="m-photo-preview" src="{{ ($editando && $f->image) ? route('media.show', $f->image) : '' }}" alt="" style="width:100%;height:100%;object-fit:cover;{{ ($editando && $f->image) ? '' : 'display:none' }}">
                    <span id="m-photo-ph" style="font-size:10px;letter-spacing:.15em;text-transform:uppercase;color:var(--theme-primary);text-align:center;{{ ($editando && $f->image) ? 'display:none' : '' }}">+ Foto</span>
                </label>
                <input type="file" id="m-photo" name="image" accept="image/png,image/jpeg,image/webp" hidden>
                <div>
                    <label class="m-label" for="m-name">Nome</label>
                    <input id="m-name" name="name" value="{{ old('name', $f->name) }}" required class="m-input" style="font-family:Cinzel,serif;font-weight:900;text-transform:uppercase" placeholder="Nome do sobrevivente">
                </div>
            </div>

            <div class="m-field">
                <label class="m-label" for="m-titulo">Título <span style="color:#6b7280;text-transform:none;letter-spacing:0">(opcional)</span></label>
                <input id="m-titulo" name="titulo" maxlength="80" value="{{ old('titulo', $f->titulo) }}" class="m-input" style="text-transform:uppercase;letter-spacing:.12em" placeholder='Ex: "Domador de Feras"'>
                <div class="ficha-titulo" id="m-titulo-prev" style="{{ old('titulo', $f->titulo) ? '' : 'display:none' }}"><span class="ficha-titulo-gem"></span><span class="ficha-titulo-txt">{{ old('titulo', $f->titulo) }}</span></div>
            </div>

            <div class="m-grid-2 m-field">
                <div><label class="m-label" for="m-level">Nível</label><input id="m-level" type="number" inputmode="numeric" min="1" name="level" value="{{ old('level', $f->level ?? 1) }}" class="m-input"></div>
                <div><label class="m-label" for="m-age">Idade</label><input id="m-age" type="number" inputmode="numeric" name="age" value="{{ old('age', $f->age) }}" class="m-input"></div>
            </div>

            <div class="m-field">
                <label class="m-label" for="m-origem">Origem</label>
                <select id="m-origem" name="class_main" class="m-input">
                    @foreach(\App\Support\ArkTheme::origens() as $o)
                        <option value="{{ $o }}" @selected(old('class_main', $f->class_main) === $o)>{{ $o }}</option>
                    @endforeach
                </select>
            </div>

            <div class="m-field">
                <span class="m-label">Peculiaridade</span>
                <div class="m-chip-select" id="m-pec">
                    @foreach(\App\Support\ArkTheme::PALETAS as $pec => $p)
                        <label style="--chip: {{ $p['primary'] }}">
                            <input type="radio" name="class_sub" value="{{ $pec }}" @checked(old('class_sub', $f->class_sub ?: 'Padrão') === $pec)>
                            <span>{{ $pec }}</span>
                        </label>
                    @endforeach
                </div>
                <p style="font-size:11px;color:#8b9aa1;margin-top:8px">Efeito da ficha: <b id="m-fx-label" style="color:var(--theme-primary)">{{ $tema['fx_label'] }}</b></p>
            </div>

            <div class="m-field">
                <span class="m-label">Tema de fundo</span>
                <input type="file" name="background_image" id="m-bg" hidden accept=".png,.jpg,.jpeg,.webp,.gif,.bmp,image/png,image/jpeg,image/webp,image/gif,image/bmp">
                <button type="button" class="m-btn is-ghost" onclick="document.getElementById('m-bg').click()">Escolher imagem de fundo</button>
                <p id="m-bg-status" style="font-size:11px;color:#8b9aa1;margin-top:6px">{{ ($editando && $f->background_image) ? 'Tema personalizado ativo.' : 'Automático pela origem/peculiaridade. JPG, PNG, WEBP, GIF ou BMP · 10 KB a 8 MB.' }}</p>
                @if($editando && $f->background_image)
                    <label style="display:flex;gap:8px;align-items:center;font-size:12px;color:#fca5a5;margin-top:6px"><input type="checkbox" name="remove_background_image" value="1"> Remover tema personalizado</label>
                @endif
            </div>
        </div>
    </details>

    {{-- ATRIBUTOS --}}
    <details class="m-acc" open>
        <summary>Atributos <small>Total: <span id="m-attr-total">0</span></small></summary>
        <div class="m-acc-body">
            @foreach(['for' => 'Força', 'agi' => 'Agilidade', 'int' => 'Inteligência', 'vig' => 'Vigor', 'set' => 'Sorte'] as $k => $label)
                <div class="m-stepper">
                    <div class="m-stepper-label"><b>{{ strtoupper($k) }}</b><small>{{ $label }}</small></div>
                    <div class="m-stepper-ctrl">
                        <button type="button" data-step="-1" data-target="m-attr-{{ $k }}" aria-label="Diminuir {{ $label }}">−</button>
                        <input type="number" inputmode="numeric" min="0" id="m-attr-{{ $k }}" name="{{ $k }}" value="{{ old($k, $f->$k ?? 1) }}" data-attr>
                        <button type="button" data-step="1" data-target="m-attr-{{ $k }}" aria-label="Aumentar {{ $label }}">+</button>
                    </div>
                </div>
            @endforeach
        </div>
    </details>

    {{-- STATUS VITAIS --}}
    <details class="m-acc">
        <summary>Status vitais</summary>
        <div class="m-acc-body m-grid-2">
            @foreach(['vida' => 'Vida', 'armadura' => 'Armadura', 'determinacao' => 'Determinação', 'folego' => 'Fôlego', 'resistencia' => 'Resistência'] as $k => $label)
                <div><label class="m-label" for="m-{{ $k }}">{{ $label }}</label><input id="m-{{ $k }}" type="number" inputmode="numeric" name="{{ $k }}" value="{{ old($k, $f->$k ?? 0) }}" class="m-input" style="text-align:center;font-weight:900"></div>
            @endforeach
        </div>
    </details>

    {{-- LISTAS DINÂMICAS --}}
    @php
        $listas = [
            'mutations' => ['Mutações', $mutations, 'Nova mutação'],
            'bonuses'   => ['Bônus', $bonuses, 'Novo bônus'],
            'powers'    => ['Poderes de sobrevivente', $powers, 'Novo poder'],
            'rituals'   => ['Rituais e pactos', $rituals, 'Novo ritual'],
        ];
    @endphp
    @foreach($listas as $tipo => [$titulo, $itens, $addLabel])
        <details class="m-acc" @if($itens->count()) open @endif>
            <summary>{{ $titulo }} <small data-count="{{ $tipo }}">{{ $itens->count() }}</small></summary>
            <div class="m-acc-body">
                <div id="m-list-{{ $tipo }}">
                    @foreach($itens as $i => $item)
                        @include('mobile.fichas._dyn_item', ['tipo' => $tipo, 'i' => $i, 'item' => $item])
                    @endforeach
                </div>
                <button type="button" class="m-btn is-ghost" style="margin-top:10px" data-add="{{ $tipo }}">+ {{ $addLabel }}</button>
            </div>
        </details>
    @endforeach

    {{-- ARSENAL --}}
    <div id="arsenal" style="margin-top:10px">
        @include('fichas._arsenal_editor', ['armas' => $editando ? $f->armas : []])
    </div>

    {{-- INVENTÁRIO + HISTÓRIA --}}
    <details class="m-acc" style="margin-top:10px" open>
        <summary>Inventário</summary>
        <div class="m-acc-body">
            <textarea name="inventario" rows="7" class="m-input inventario-input" placeholder="Itens, recursos, munição...">{{ old('inventario', $editando ? $f->inventario_texto : '') }}</textarea>
        </div>
    </details>
    <details class="m-acc">
        <summary>História (lore)</summary>
        <div class="m-acc-body">
            <textarea name="lore" rows="8" class="m-input" style="font-style:italic;line-height:1.6" placeholder="A trajetória do sobrevivente...">{{ old('lore', $f->lore) }}</textarea>
        </div>
    </details>

    <div class="m-savebar">
        <a href="{{ $editando ? route('fichas.show', $f->id) : route('fichas.index') }}" class="m-btn is-danger">Cancelar</a>
        <button type="submit" class="m-btn">{{ $editando ? 'Salvar' : 'Criar ficha' }}</button>
    </div>
</form>

<template id="m-tpl-mutations">@include('mobile.fichas._dyn_item', ['tipo' => 'mutations', 'i' => '__I__', 'item' => null])</template>
<template id="m-tpl-bonuses">@include('mobile.fichas._dyn_item', ['tipo' => 'bonuses', 'i' => '__I__', 'item' => null])</template>
<template id="m-tpl-powers">@include('mobile.fichas._dyn_item', ['tipo' => 'powers', 'i' => '__I__', 'item' => null])</template>
<template id="m-tpl-rituals">@include('mobile.fichas._dyn_item', ['tipo' => 'rituals', 'i' => '__I__', 'item' => null])</template>

@push('scripts')
<script>
(function () {
    document.body.classList.add('m-has-savebar');
    var TEMAS = @json(\App\Support\ArkTheme::jsMap());
    var form = document.getElementById('m-ficha-form');

    // Foto
    var photo = document.getElementById('m-photo');
    photo.addEventListener('change', function () {
        var f = photo.files[0]; if (!f) return;
        var img = document.getElementById('m-photo-preview');
        img.src = URL.createObjectURL(f); img.style.display = ''; document.getElementById('m-photo-ph').style.display = 'none';
    });

    // Título
    var tIn = document.getElementById('m-titulo'), tPrev = document.getElementById('m-titulo-prev');
    tIn.addEventListener('input', function () { var v = tIn.value.trim(); tPrev.querySelector('.ficha-titulo-txt').textContent = v; tPrev.style.display = v ? '' : 'none'; });

    // Tema ao vivo
    var bgCustom = {{ ($editando && $f->background_image) ? 'true' : 'false' }};
    function aplicarTema() {
        var pec = (form.querySelector('input[name="class_sub"]:checked') || {}).value || 'Padrão';
        var origem = document.getElementById('m-origem').value;
        var t = TEMAS.peculiaridades[pec] || TEMAS.peculiaridades['Padrão'];
        var r = document.documentElement.style;
        ['primary', 'secondary', 'accent', 'deep', 'soft'].forEach(function (k) { r.setProperty('--theme-' + k, t[k]); });
        r.setProperty('--theme-glow', t.primary + '80'); r.setProperty('--theme-border', t.primary + '40'); r.setProperty('--theme-panel-bg', t.primary + '0d');
        form.dataset.pec = t.slug;
        document.getElementById('m-fx-label').textContent = t.fx_label;
        if (window.ArkFx) window.ArkFx.set(t.fx, t);
        if (!bgCustom) document.getElementById('bg-image').src = '{{ asset('images') }}/' + (TEMAS.fundoCreateOrigem[origem] || t.fundo_create);
    }
    form.querySelectorAll('input[name="class_sub"]').forEach(function (r) { r.addEventListener('change', aplicarTema); });
    document.getElementById('m-origem').addEventListener('change', aplicarTema);

    // Fundo personalizado
    var bg = document.getElementById('m-bg');
    bg.addEventListener('change', function () {
        var f = bg.files[0]; if (!f) return;
        var ok = /^image\/(jpeg|png|webp|gif|bmp)$/.test(f.type) && f.size >= 10240 && f.size <= 8388608;
        var st = document.getElementById('m-bg-status');
        if (!ok) { bg.value = ''; st.textContent = '⚠ Use JPG, PNG, WEBP, GIF ou BMP entre 10 KB e 8 MB.'; st.style.color = '#fca5a5'; return; }
        bgCustom = true; st.style.color = ''; st.textContent = 'Novo fundo: ' + f.name;
        document.getElementById('bg-image').src = URL.createObjectURL(f);
    });

    // Atributos
    function total() { var s = 0; form.querySelectorAll('[data-attr]').forEach(function (i) { s += parseInt(i.value || 0, 10); }); document.getElementById('m-attr-total').textContent = s; }
    form.addEventListener('click', function (e) {
        var b = e.target.closest('[data-step]'); if (!b) return;
        var inp = document.getElementById(b.dataset.target);
        inp.value = Math.max(0, parseInt(inp.value || 0, 10) + parseInt(b.dataset.step, 10));
        total(); if (navigator.vibrate) navigator.vibrate(8);
    });
    form.addEventListener('input', function (e) { if (e.target.matches('[data-attr]')) total(); });
    total();

    // Listas dinâmicas
    var counters = { mutations: 1000, bonuses: 1000, powers: 1000, rituals: 1000 };
    function count(tipo) { var el = form.querySelector('[data-count="' + tipo + '"]'); if (el) el.textContent = document.getElementById('m-list-' + tipo).children.length; }
    form.addEventListener('click', function (e) {
        var add = e.target.closest('[data-add]');
        if (add) {
            var tipo = add.dataset.add;
            var html = document.getElementById('m-tpl-' + tipo).innerHTML.replace(/__I__/g, counters[tipo]++);
            var list = document.getElementById('m-list-' + tipo);
            list.insertAdjacentHTML('beforeend', html);
            var first = list.lastElementChild.querySelector('input, textarea');
            if (first) first.focus();
            count(tipo);
            return;
        }
        var rm = e.target.closest('.m-dyn-x');
        if (rm) {
            var item = rm.closest('.m-dyn-item'), tp = item.parentElement.id.replace('m-list-', '');
            item.remove(); count(tp);
        }
    });
})();
</script>
@endpush
