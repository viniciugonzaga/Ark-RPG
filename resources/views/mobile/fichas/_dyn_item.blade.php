{{-- Item de lista dinâmica (mutação / bônus / poder / ritual) do formulário mobile --}}
<div class="m-dyn-item">
    <button type="button" class="m-dyn-x" aria-label="Remover">✕</button>
    @switch($tipo)
        @case('mutations')
            <input class="m-input" name="mutations[{{ $i }}][name]" value="{{ $item->name ?? '' }}" placeholder="Nome da mutação" style="font-weight:800;padding-right:44px">
            <input class="m-input" name="mutations[{{ $i }}][origin]" value="{{ $item->origin ?? '' }}" placeholder="Origem (ex: Inicial, Jóia...)">
            <textarea class="m-input" name="mutations[{{ $i }}][description]" rows="3" placeholder="Efeitos..." style="margin-top:8px">{{ $item->description ?? '' }}</textarea>
            @break
        @case('bonuses')
            <div style="display:grid;grid-template-columns:1fr 92px;gap:8px;padding-right:38px">
                <input class="m-input" name="bonuses[{{ $i }}][name]" value="{{ $item->name ?? '' }}" placeholder="Nome (ex: Furtividade)" style="font-weight:800">
                <input class="m-input" type="number" inputmode="numeric" name="bonuses[{{ $i }}][value]" value="{{ $item->value ?? '' }}" placeholder="+5" style="text-align:center;font-weight:900">
            </div>
            @break
        @case('powers')
            <input class="m-input" name="powers[{{ $i }}][name]" value="{{ $item->name ?? '' }}" placeholder="Nome do poder" style="font-weight:800;padding-right:44px">
            <textarea class="m-input" name="powers[{{ $i }}][description]" rows="3" placeholder="Mecânica de jogo..." style="margin-top:8px">{{ $item->description ?? '' }}</textarea>
            @break
        @case('rituals')
            <div style="display:grid;grid-template-columns:120px 1fr;gap:8px;padding-right:38px">
                <select class="m-input" name="rituals[{{ $i }}][type]">
                    @foreach(['ritual' => 'Ritual', 'pacto' => 'Pacto', 'conjuracao' => 'Conjuração'] as $v => $l)
                        <option value="{{ $v }}" @selected(strtolower($item->type ?? 'ritual') === $v || ($item->type ?? '') === $l)>{{ $l }}</option>
                    @endforeach
                </select>
                <input class="m-input" name="rituals[{{ $i }}][name]" value="{{ $item->name ?? '' }}" placeholder="Nome" style="font-weight:800">
            </div>
            <textarea class="m-input" name="rituals[{{ $i }}][description]" rows="3" placeholder="Custo e efeito..." style="margin-top:8px">{{ $item->description ?? '' }}</textarea>
            @break
    @endswitch
</div>
