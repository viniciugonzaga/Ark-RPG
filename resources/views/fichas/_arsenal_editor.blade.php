{{--
    Editor do Arsenal — usado no create e no edit (web e mobile).
    @param array $armas  lista inicial (já normalizada)
--}}
@php
    $armasIniciais = old('armas_json')
        ? (json_decode(old('armas_json'), true) ?: [])
        : ($armas ?? []);
@endphp

<div class="ark-panel !p-6 arsenal-panel" data-ark-arsenal data-input="#armas_json"
     data-initial='@json($armasIniciais)'>
    <div class="flex flex-wrap justify-between items-center gap-3 mb-4 border-b pb-3" style="border-color: var(--theme-border)">
        <div>
            <h3 class="text-lg font-medieval font-black theme-text-primary uppercase italic leading-none">Arsenal</h3>
            <p class="text-[10px] text-gray-400 uppercase tracking-widest mt-1">
                Armas da ficha · <span data-arsenal-count>0</span> registrada(s)
            </p>
        </div>
        <button type="button" data-arsenal-add class="arsenal-add-btn">+ Nova Arma</button>
    </div>

    <p class="arsenal-help">
        Monte o <b>acerto</b> e o <b>dano</b> com quantos dados quiser — inclusive tamanhos diferentes:
        <code>4d20+5</code>, <code>3d12+3d6+2d8+1d10+5</code>. Digite a fórmula ou use os botões <b>+d6</b>, <b>+d12</b>...
    </p>

    <div data-arsenal-list class="space-y-4"></div>

    <div data-arsenal-empty class="arsenal-empty">
        <span class="text-3xl opacity-60">⚔</span>
        <p>Nenhuma arma no arsenal.</p>
        <button type="button" data-arsenal-add class="arsenal-add-btn mt-3">+ Adicionar primeira arma</button>
    </div>

    <input type="hidden" name="armas_json" id="armas_json" value="">
</div>

@once
    @push('scripts')
        <script src="{{ asset('js/ark-dice.js') }}?v={{ config('ark.asset_version') }}"></script>
        <script src="{{ asset('js/ark-arsenal.js') }}?v={{ config('ark.asset_version') }}"></script>
    @endpush
@endonce
