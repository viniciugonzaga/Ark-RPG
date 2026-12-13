{{-- Fichas — versão MOBILE --}}
<x-app-layout native title="Fichas">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/ark-ficha.css') }}?v={{ config('ark.asset_version') }}">
    @endpush

    <div class="m-page">
        <div style="display:flex;align-items:flex-end;justify-content:space-between;gap:10px">
            <div>
                <h2 class="m-h1">Suas Fichas</h2>
                <p class="m-sub" style="margin-bottom:0">{{ $characters->count() }} sobrevivente(s)</p>
            </div>
            <button type="button" class="m-btn is-sm is-ghost" data-sheet-open="m-resgatar"><x-m-icon name="key" style="width:16px;height:16px" /> Resgatar</button>
        </div>

        <div style="margin-top:16px">
            @forelse($characters as $char)
                @php $t = \App\Support\ArkTheme::for($char->class_sub, $char->class_main); @endphp
                <div class="m-ficha-item {{ $char->is_pinned ? 'is-pinned' : '' }}" data-pec="{{ $t['slug'] }}" style="{{ \App\Support\ArkTheme::cssVars($t) }}">
                    <a href="{{ route('fichas.show', $char->id) }}" class="m-ficha-thumb" aria-label="Abrir {{ $char->name }}">
                        @if($char->image)
                            <img src="{{ route('media.show', $char->image) }}" alt="" loading="lazy" decoding="async">
                        @else
                            <span>{{ mb_substr($char->name, 0, 1) }}</span>
                        @endif
                    </a>
                    <a href="{{ route('fichas.show', $char->id) }}" style="min-width:0">
                        <div class="m-ficha-name">{{ $char->name }}</div>
                        @if($char->titulo)
                            <span class="ficha-titulo ficha-titulo--sm"><span class="ficha-titulo-gem"></span><span class="ficha-titulo-txt">{{ $char->titulo }}</span></span>
                        @endif
                        <div class="m-ficha-meta">{{ $char->class_sub }} <em>· NV {{ $char->level }}</em></div>
                        <div style="display:flex;gap:6px;margin-top:5px;flex-wrap:wrap">
                            @if($char->is_pinned)<span class="m-badge" style="color:#fbbf24">Fixada</span>@endif
                            @if($char->is_resgatada)<span class="m-badge" style="color:#e5e7eb">Resgatada{{ $char->originalUser ? ' · ' . Str::limit($char->originalUser->name, 12) : '' }}</span>@endif
                        </div>
                    </a>
                    <button type="button" class="m-icon-btn" aria-label="Ações da ficha" data-ficha-actions
                            data-id="{{ $char->id }}" data-nome="{{ $char->name }}"
                            data-edit="{{ route('fichas.edit', $char->id) }}"
                            data-destroy="{{ route('fichas.destroy', $char->id) }}"
                            data-pinned="{{ $char->is_pinned ? 1 : 0 }}"
                            data-shareable="{{ !$char->is_resgatada && $char->user_id === Auth::id() ? 1 : 0 }}">
                        <x-m-icon name="more" />
                    </button>
                </div>
            @empty
                <div class="m-card m-empty">
                    <x-m-icon name="fichas" style="width:40px;height:40px;margin:0 auto 10px;color:#00f2ff;opacity:.6" />
                    Nenhum sobrevivente registrado.<br>Use o livro de regras como base na criação.
                    <a href="{{ route('fichas.create') }}" class="m-btn" style="margin-top:16px">Criar ficha</a>
                </div>
            @endforelse
        </div>
    </div>

    <a href="{{ route('fichas.create') }}" class="m-fab" aria-label="Criar ficha"><x-m-icon name="plus" /></a>

    {{-- Ações da ficha --}}
    <div class="m-sheet" id="m-ficha-actions" role="dialog" aria-modal="true">
        <div class="m-sheet-grip"></div>
        <h3 id="m-fa-title">Ficha</h3>
        <div class="m-menu">
            <a href="#" id="m-fa-edit" class="m-menu-item"><x-m-icon name="edit" /><div>Editar ficha</div></a>
            <button type="button" id="m-fa-pin" class="m-menu-item"><x-m-icon name="pin" /><div id="m-fa-pin-txt">Fixar no topo</div></button>
            <button type="button" id="m-fa-share" class="m-menu-item"><x-m-icon name="share" /><div>Compartilhar<small>Gera código de resgate (cópia independente)</small></div></button>
            <form method="POST" id="m-fa-destroy" onsubmit="return confirm('Deseja deletar permanentemente este registro de DNA?')">
                @csrf @method('DELETE')
                <button type="submit" class="m-menu-item is-danger"><x-m-icon name="trash" /><div>Excluir ficha</div></button>
            </form>
        </div>
    </div>
    <div class="m-sheet-backdrop" data-sheet-close></div>

    {{-- Resgatar --}}
    <div class="m-sheet" id="m-resgatar" role="dialog" aria-modal="true">
        <div class="m-sheet-grip"></div>
        <h3>Resgatar ficha</h3>
        <form action="{{ route('fichas.resgatar') }}" method="POST">
            @csrf
            <label class="m-label" for="m-code">Código de compartilhamento</label>
            <input id="m-code" type="text" name="code" placeholder="A1B2C3D4" maxlength="8" autocomplete="off" autocapitalize="characters"
                   class="m-input" style="font-family:ui-monospace,monospace;letter-spacing:.3em;text-transform:uppercase;text-align:center;font-size:20px!important">
            @error('code')<p style="color:#fca5a5;font-size:12px;margin-top:6px">{{ $message }}</p>@enderror
            <p style="font-size:12px;color:#8b9aa1;margin:10px 2px 14px">Você recebe uma cópia independente: mudanças do criador não alteram a sua ficha.</p>
            <button type="submit" class="m-btn">Resgatar</button>
        </form>
    </div>
    <div class="m-sheet-backdrop" data-sheet-close></div>

    {{-- Código gerado --}}
    <div class="m-sheet" id="m-share" role="dialog" aria-modal="true">
        <div class="m-sheet-grip"></div>
        <h3>Código de resgate</h3>
        <div id="m-share-code" style="font-family:ui-monospace,monospace;font-size:32px;font-weight:900;letter-spacing:.3em;text-align:center;color:#a2ffff;padding:14px;border-radius:16px;border:1px dashed rgba(0,242,255,.4);background:rgba(0,0,0,.4)">--------</div>
        <p style="font-size:12px;color:#8b9aa1;margin:12px 2px">Envie este código ao jogador. Ele recebe uma cópia; o que um alterar não muda a ficha do outro.</p>
        <button type="button" class="m-btn" id="m-share-send"><x-m-icon name="share" style="width:18px;height:18px" /> Enviar código</button>
    </div>
    <div class="m-sheet-backdrop" data-sheet-close></div>

    @push('scripts')
    <script>
    (function () {
        var csrf = document.querySelector('meta[name="csrf-token"]').content;
        var current = null;

        document.addEventListener('click', function (e) {
            var b = e.target.closest('[data-ficha-actions]');
            if (!b) return;
            current = b.dataset;
            document.getElementById('m-fa-title').textContent = current.nome;
            document.getElementById('m-fa-edit').href = current.edit;
            document.getElementById('m-fa-destroy').action = current.destroy;
            document.getElementById('m-fa-pin-txt').textContent = current.pinned === '1' ? 'Desafixar' : 'Fixar no topo';
            document.getElementById('m-fa-share').hidden = current.shareable !== '1';
            ArkSheet.open('m-ficha-actions');
        });

        document.getElementById('m-fa-pin').addEventListener('click', function () {
            fetch('/fichas/' + current.id + '/pin', { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' } })
                .then(function (r) { return r.json().then(function (d) { if (!r.ok) throw new Error(d.message || 'Erro'); return d; }); })
                .then(function () { location.reload(); })
                .catch(function (err) { alert(err.message); });
        });

        document.getElementById('m-fa-share').addEventListener('click', function () {
            fetch('/fichas/' + current.id + '/share', { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' } })
                .then(function (r) { return r.json().then(function (d) { if (!r.ok) throw new Error(d.message || 'Erro'); return d; }); })
                .then(function (d) {
                    ArkSheet.close();
                    document.getElementById('m-share-code').textContent = d.code;
                    setTimeout(function () { ArkSheet.open('m-share'); }, 200);
                })
                .catch(function (err) { alert(err.message); });
        });

        document.getElementById('m-share-send').addEventListener('click', async function () {
            var code = document.getElementById('m-share-code').textContent.trim();
            try {
                if (navigator.share) { await navigator.share({ title: 'Ficha ARK RPG', text: 'Código de resgate da minha ficha no ARK RPG: ' + code }); return; }
                await navigator.clipboard.writeText(code);
                this.textContent = '✓ Copiado';
            } catch (e) {}
        });

        @if($errors->has('code'))
            ArkSheet.open('m-resgatar');
        @endif
    })();
    </script>
    @endpush
</x-app-layout>
