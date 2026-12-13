{{-- Card de arma (visualização). @param array $arma --}}
@php
    $rangeAcerto = \App\Support\DiceFormula::range($arma['acerto'] ?? '');
    $rangeDano   = \App\Support\DiceFormula::range($arma['dano'] ?? '');
@endphp
<div class="arma-card">
    <div class="arma-nome">{{ $arma['nome'] }}</div>

    <div class="arma-linhas">
        <div class="arma-linha">
            <div class="arma-linha-label">🎯 Acerto</div>
            <div class="arma-linha-formula">{{ $arma['acerto'] !== '' ? $arma['acerto'] : '—' }}</div>
            @if($rangeAcerto)
                <div class="arma-linha-range">{{ $rangeAcerto['min'] }}–{{ $rangeAcerto['max'] }}</div>
                <button type="button" class="arma-roll no-print" data-roll="{{ $arma['acerto'] }}" data-mode="attack" data-label="Acerto · {{ $arma['nome'] }}">Rolar acerto</button>
            @endif
        </div>
        <div class="arma-linha">
            <div class="arma-linha-label">⚔ Dano</div>
            <div class="arma-linha-formula">{{ $arma['dano'] !== '' ? $arma['dano'] : '—' }}</div>
            @if($rangeDano)
                <div class="arma-linha-range">{{ $rangeDano['min'] }}–{{ $rangeDano['max'] }}</div>
                <button type="button" class="arma-roll no-print" data-roll="{{ $arma['dano'] }}" data-mode="damage" data-label="Dano · {{ $arma['nome'] }}">Rolar dano</button>
                @if(!empty($arma['multiplicador']) && $arma['multiplicador'] > 1)
                    <button type="button" class="arma-roll no-print" data-roll="{{ $arma['dano'] }}" data-mode="damage" data-mult="{{ $arma['multiplicador'] }}" data-label="Crítico x{{ $arma['multiplicador'] }} · {{ $arma['nome'] }}">Crítico x{{ $arma['multiplicador'] }}</button>
                @endif
            @endif
        </div>
    </div>

    @if(!empty($arma['margem']) || !empty($arma['multiplicador']))
        <div class="arma-meta">
            @if(!empty($arma['margem']))<span class="arma-tag">Ameaça {{ $arma['margem'] }}{{ $arma['margem'] < 20 ? '–20' : '' }}</span>@endif
            @if(!empty($arma['multiplicador']))<span class="arma-tag">Crítico x{{ $arma['multiplicador'] }}</span>@endif
        </div>
    @endif

    @if(!empty($arma['notas']))
        <div class="arma-notas">{{ $arma['notas'] }}</div>
    @endif
</div>

@once
    @push('scripts')
        <script src="{{ asset('js/ark-dice.js') }}?v={{ config('ark.asset_version') }}"></script>
        <script>
        // Rolagem rápida direto da ficha (não salva histórico — use a tela Rolagens para a mesa)
        (function () {
            var toast, timer;
            function show(label, res, crit) {
                if (!toast) {
                    toast = document.createElement('div');
                    toast.className = 'ark-roll-toast';
                    toast.setAttribute('role', 'status');
                    toast.innerHTML = '<div class="t-label"></div><div class="t-total"></div><div class="t-desc"></div>';
                    toast.addEventListener('click', function () { toast.classList.remove('is-on'); });
                    document.body.appendChild(toast);
                }
                toast.querySelector('.t-label').textContent = label;
                toast.querySelector('.t-total').textContent = res.total;
                toast.querySelector('.t-desc').textContent = ArkDice.describe(res) + (res.mode === 'attack' ? '  (maior dado)' : '');
                toast.classList.toggle('is-crit', !!crit);
                toast.classList.add('is-on');
                clearTimeout(timer);
                timer = setTimeout(function () { toast.classList.remove('is-on'); }, 5000);
                if (navigator.vibrate) navigator.vibrate(crit ? [40, 60, 40] : 25);
            }
            document.addEventListener('click', function (e) {
                var b = e.target.closest('[data-roll]');
                if (!b || !window.ArkDice) return;
                try {
                    var res = ArkDice.roll(b.dataset.roll, b.dataset.mode, b.dataset.mult);
                    show(b.dataset.label, res, b.dataset.mode === 'attack' && res.natural20);
                } catch (err) { alert(err.message); }
            });
        })();
        </script>
    @endpush
@endonce
