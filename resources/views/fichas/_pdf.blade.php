{{--
    Páginas e gerador de PDF da ficha (web e mobile).
    Usa $ficha. As demais variáveis são calculadas aqui se não vierem da view.
--}}
@php
    $temaPdf = $tema ?? \App\Support\ArkTheme::for($ficha->class_sub, $ficha->class_main);
    $peculiaridade    = $temaPdf['key'];
    $primaryColor     = $temaPdf['primary'];
    $secondaryColor   = $temaPdf['secondary'];
    $watermarkFilePdf = $temaPdf['watermark'];
    $armas            = $armas ?? $ficha->armas;
    $inventarioTexto  = $inventarioTexto ?? $ficha->inventario_texto;
    $tituloPersonagem = $tituloPersonagem ?? trim((string) ($ficha->titulo ?? ''));
@endphp

    {{-- PÁGINAS PDF --}}
    <style>
        .pdf-page { display:none !important; }
        .pdfi-root {
            font-family: 'Cinzel', serif;
            box-sizing: border-box;
            background: #0a0a0a;
            color: #ddd;
            width: 1240px;
            padding: 56px 64px 80px;
            position: relative;
        }
        .pdfi-root * { box-sizing: border-box; word-wrap: break-word; overflow-wrap: break-word; }
        .pdfi-root.pdfi-fixed-page {
            height: 1754px;
            min-height: 1754px;
            overflow: hidden;
        }
        .pdfi-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid var(--P);
            padding-bottom: 18px;
            margin-bottom: 32px;
        }
        .pdfi-header-left { display: flex; align-items: center; gap: 18px; }
        .pdfi-header-logo { width: 48px; height: 48px; object-fit: contain; filter: drop-shadow(0 0 8px var(--P)); }
        .pdfi-header-title { font-size: 20px; font-weight: 900; color: var(--P); text-transform: uppercase; letter-spacing: 5px; margin: 0; }
        .pdfi-header-sub { font-size: 9px; color: #555; text-transform: uppercase; letter-spacing: 4px; }
        .pdfi-header-right { text-align: right; }
        .pdfi-header-name { font-size: 13px; font-weight: 900; color: #fff; text-transform: uppercase; letter-spacing: 2px; }
        .pdfi-header-class { font-size: 10px; color: var(--P); letter-spacing: 3px; text-transform: uppercase; }
        .pdfi-header-titulo { font-size: 10px; color: #ddd; letter-spacing: 3px; text-transform: uppercase; font-weight: 700; margin: 2px 0; }
        .pdfi-titulo { display:inline-flex; align-items:center; gap:8px; margin:8px 0 2px; padding:4px 12px; border:1px solid var(--P); border-radius:3px; font-size:11px; font-weight:900; letter-spacing:3px; color:#eee; text-transform:uppercase; background:rgba(0,0,0,0.5); }
        .pdfi-titulo-gem { width:7px; height:7px; background:var(--P); transform:rotate(45deg); display:inline-block; }
        .pdfi-footer {
            margin-top: 40px;
            border-top: 1px solid rgba(255,255,255,0.07);
            padding-top: 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .pdfi-footer span { font-size: 9px; color: #333; text-transform: uppercase; letter-spacing: 3px; }
        .pdfi-divider {
            display: flex;
            align-items: center;
            gap: 16px;
            margin: 28px 0 20px;
        }
        .pdfi-divider-line { height: 1px; flex: 1; background: linear-gradient(to right, var(--P), transparent); }
        .pdfi-divider-line.rev { background: linear-gradient(to left, var(--P), transparent); }
        .pdfi-divider-label { font-size: 15px; font-weight: 900; color: var(--P); text-transform: uppercase; letter-spacing: 5px; white-space: nowrap; }
        .pdfi-card {
            background: rgba(0,0,0,0.55);
            border: 1px solid var(--B);
            border-radius: 10px;
            padding: 20px 24px;
            position: relative;
            overflow: hidden;
            break-inside: avoid;
        }
        .pdfi-card-accent { position: absolute; top: 0; left: 0; right: 0; height: 3px; background: linear-gradient(to right, var(--P), transparent); }
        .pdfi-card-origin { font-size: 9px; color: var(--P); font-weight: 700; text-transform: uppercase; letter-spacing: 3px; margin-bottom: 4px; }
        .pdfi-card-name { font-size: 15px; font-weight: 900; color: #fff; text-transform: uppercase; letter-spacing: 1px; }
        .pdfi-card-desc { font-size: 11px; color: #999; line-height: 1.75; border-top: 1px solid rgba(255,255,255,0.07); padding-top: 10px; margin-top: 8px; }
        .pdfi-panel {
            background: rgba(0,0,0,0.5);
            border: 1px solid var(--B);
            border-radius: 10px;
            padding: 18px 22px;
        }
        .pdfi-panel-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--B);
            padding-bottom: 12px;
            margin-bottom: 14px;
        }
        .pdfi-panel-title { font-size: 13px; font-weight: 900; color: var(--P); text-transform: uppercase; letter-spacing: 2px; }
        .pdfi-panel-sub { font-size: 9px; color: var(--P); opacity: 0.6; text-transform: uppercase; letter-spacing: 1px; }
        .pdfi-stat-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(255,255,255,0.07);
            padding: 9px 0;
        }
        .pdfi-stat-label { font-size: 10px; font-weight: 900; color: #555; text-transform: uppercase; letter-spacing: 2px; }
        .pdfi-stat-value { font-size: 26px; font-weight: 900; font-family: monospace; }
        .pdfi-attrs { display: grid; grid-template-columns: repeat(2,76px); gap: 12px; justify-content: center; margin-top: 10px; }
        .pdfi-attr-circle {
            background: rgba(0,0,0,0.7);
            border: 2px solid var(--P);
            border-radius: 50%;
            width: 72px; height: 72px;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            margin: 0 auto;
            box-shadow: 0 0 10px rgba(0,0,0,0);
        }
        .pdfi-attr-sigla { font-size: 9px; font-weight: 900; color: var(--P); letter-spacing: 2px; }
        .pdfi-attr-val { font-size: 20px; font-weight: 900; color: #fff; font-family: monospace; }
        .pdfi-attr-center { grid-column: 1 / -1; justify-self: center; }
        .pdfi-clamp { display: -webkit-box; -webkit-box-orient: vertical; overflow: hidden; }
        .pdfi-lore-preview { -webkit-line-clamp: 12; max-height: 204px; }
        .pdfi-text-preview { -webkit-line-clamp: 3; max-height: 54px; }
        .pdfi-inventory-preview { -webkit-line-clamp: 7; max-height: 112px; }
        .pdfi-more-note { font-size: 8px; color: var(--P); opacity: 0.62; text-transform: uppercase; letter-spacing: 2px; margin-top: 8px; }
        .pdfi-flow-page { min-height: 1754px; padding: 56px 64px 80px; overflow: hidden; }
        .pdfi-flow-content { position: relative; z-index: 1; }
        .pdfi-flow-body { padding-top: 4px; }
        .pdfi-bonus-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(0,0,0,0.55);
            border: 1px solid var(--B);
            border-radius: 8px;
            padding: 12px 18px;
            position: relative;
            overflow: hidden;
        }
        .pdfi-bonus-bar { position:absolute;left:0;top:0;bottom:0;width:3px;background:var(--P);opacity:0.6; }
        .pdfi-bonus-num { font-size: 10px; color: var(--P); font-weight: 900; opacity: 0.5; min-width: 22px; }
        .pdfi-bonus-name { font-size: 12px; font-weight: 700; color: #ddd; text-transform: uppercase; letter-spacing: 1px; padding-left: 10px; }
        .pdfi-bonus-val { font-size: 22px; font-weight: 900; color: var(--P); letter-spacing: -1px; }
        .pdfi-big-card {
            background: rgba(0,0,0,0.55);
            border: 1px solid var(--B);
            border-radius: 10px;
            padding: 22px 26px;
            position: relative;
            overflow: hidden;
            break-inside: avoid;
        }
        .pdfi-big-card-top { position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(to right, var(--P), transparent); }
        .pdfi-big-card-icon {
            width: 46px; height: 46px; flex-shrink: 0;
            border: 2px solid var(--P); border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            background: rgba(0,0,0,0.6);
        }
        .pdfi-big-card-icon span { font-size: 9px; font-weight: 900; color: var(--P); }
        .pdfi-big-card-name { font-size: 16px; font-weight: 900; color: #fff; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 10px; }
        .pdfi-big-card-desc {
            font-size: 11px; color: #999; line-height: 1.8;
            border-left: 3px solid var(--B); padding-left: 14px;
        }
        .pdfi-watermark {
            position: absolute; inset: 0;
            display: flex; align-items: center; justify-content: center;
            pointer-events: none; z-index: 0;
        }
        .pdfi-watermark img { width: 480px; height: 480px; object-fit: contain; opacity: 0.18; }
    </style>

    <div id="pdf-page-1" class="pdf-page">
        <div class="pdfi-root" style="--P:{{ $primaryColor }};--B:{{ $primaryColor }}40;">
            <div class="pdfi-watermark"><img src="{{ asset('images/'.$watermarkFilePdf) }}"></div>
            <div style="position:relative;z-index:1;">
                <div class="pdfi-header">
                    <div class="pdfi-header-left">
                        <img class="pdfi-header-logo" src="{{ asset('images/Icone_ark_v4_sum_fundo.png') }}">
                        <div>
                            <div class="pdfi-header-title">FICHA DO SOBREVIVENTE</div>
                            <div class="pdfi-header-sub">PECULIARIDADE: {{ strtoupper($peculiaridade) }}</div>
                        </div>
                    </div>
                    <div class="pdfi-header-right">
                        <div class="pdfi-header-name">{{ $ficha->name }}</div>
                        @if($tituloPersonagem !== '')<div class="pdfi-header-titulo">« {{ $tituloPersonagem }} »</div>@endif
                        <div class="pdfi-header-class">{{ $ficha->class_sub }} — NV {{ $ficha->level }}</div>
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:260px 220px 1fr;gap:24px;align-items:start;">
                    <div style="display:flex;flex-direction:column;gap:16px;">
                        <div style="border:1px solid var(--B);border-radius:8px;overflow:hidden;position:relative;">
                            @if($ficha->image)
                                <img src="{{ route('media.show', $ficha->image) }}" style="width:100%;display:block;filter:grayscale(20%);">
                            @else
                                <div style="width:100%;height:220px;background:#111;display:flex;align-items:center;justify-content:center;">
                                    <span style="color:#444;font-size:11px;text-transform:uppercase;font-weight:900;">Sem Registro</span>
                                </div>
                            @endif
                            <div style="position:absolute;bottom:0;left:0;right:0;background:rgba(0,0,0,0.75);padding:10px 14px;">
                                <span style="font-size:8px;color:var(--P);text-transform:uppercase;letter-spacing:3px;display:block;">Visual de Corpo</span>
                                <span style="font-size:14px;font-weight:900;color:#fff;text-transform:uppercase;letter-spacing:1px;">Aparência</span>
                            </div>
                        </div>
                        <div class="pdfi-panel">
                            <div class="pdfi-panel-head">
                                <span class="pdfi-panel-title">STATUS VITAIS</span>
                            </div>
                            @php $sv=[['k'=>'vida','c'=>'#34d399','l'=>'Vida'],['k'=>'armadura','c'=>'#d1d5db','l'=>'Armadura'],['k'=>'determinacao','c'=>'#a78bfa','l'=>'Determinação'],['k'=>'folego','c'=>'#67e8f9','l'=>'Fôlego'],['k'=>'resistencia','c'=>'#fbbf24','l'=>'Resistência']]; @endphp
                            @foreach($sv as $s)
                                <div class="pdfi-stat-row">
                                    <span class="pdfi-stat-label">{{ $s['l'] }}</span>
                                    <span class="pdfi-stat-value" style="color:{{ $s['c'] }};">{{ $ficha->{$s['k']} ?? 0 }}</span>
                                </div>
                            @endforeach
                        </div>
                        <div class="pdfi-panel">
                            <div class="pdfi-panel-head">
                                <span class="pdfi-panel-title">ARSENAL</span>
                                <span class="pdfi-panel-sub">{{ count($armas) }} arma(s)</span>
                            </div>
                            @forelse(array_slice($armas, 0, 3) as $arma)
                                <div style="background:rgba(0,0,0,0.4);padding:9px 10px;border-radius:6px;border:1px solid var(--B);margin-bottom:7px;">
                                    <div style="font-size:11px;font-weight:900;color:#fff;text-transform:uppercase;">{{ $arma['nome'] }}</div>
                                    <div style="font-size:10px;font-family:monospace;color:#aaa;margin-top:3px;">ACE <span style="color:var(--P);font-weight:900;">{{ $arma['acerto'] ?: '—' }}</span></div>
                                    <div style="font-size:10px;font-family:monospace;color:#aaa;">DAN <span style="color:var(--P);font-weight:900;">{{ $arma['dano'] ?: '—' }}</span></div>
                                </div>
                            @empty
                                <p style="font-size:11px;color:#444;font-style:italic;text-align:center;padding:10px 0;">Sem armas.</p>
                            @endforelse
                            @if(count($armas) > 3)
                                <p style="font-size:9px;color:var(--P);opacity:0.6;text-align:center;margin-top:4px;">+{{ count($armas) - 3 }} na página de arsenal</p>
                            @endif
                        </div>
                    </div>
                    <div style="display:flex;flex-direction:column;gap:16px;">
                        <div class="pdfi-panel">
                            <div class="pdfi-panel-head">
                                <span class="pdfi-panel-title">ATRIBUTOS</span>
                            </div>
                            <div class="pdfi-attrs">
                                <div class="pdfi-attr-circle"><span class="pdfi-attr-sigla">FOR</span><span class="pdfi-attr-val">{{ $ficha->for ?? 0 }}</span></div>
                                <div class="pdfi-attr-circle"><span class="pdfi-attr-sigla">AGI</span><span class="pdfi-attr-val">{{ $ficha->agi ?? 0 }}</span></div>
                                <div class="pdfi-attr-circle"><span class="pdfi-attr-sigla">SET</span><span class="pdfi-attr-val">{{ $ficha->set ?? 0 }}</span></div>
                                <div class="pdfi-attr-circle"><span class="pdfi-attr-sigla">VIG</span><span class="pdfi-attr-val">{{ $ficha->vig ?? 0 }}</span></div>
                                <div class="pdfi-attr-circle pdfi-attr-center"><span class="pdfi-attr-sigla">INT</span><span class="pdfi-attr-val">{{ $ficha->int ?? 0 }}</span></div>
                            </div>
                        </div>
                        <div class="pdfi-panel">
                            <div class="pdfi-panel-head">
                                <span class="pdfi-panel-title">MUTAÇÕES</span>
                                <span class="pdfi-panel-sub">Genéticas</span>
                            </div>
                            @forelse(($ficha->mutations ?? collect())->take(2) as $m)
                                <div style="background:rgba(0,0,0,0.4);padding:10px;border-radius:6px;border:1px solid var(--B);margin-bottom:8px;">
                                    <div style="font-size:8px;color:var(--P);font-weight:700;text-transform:uppercase;letter-spacing:2px;">{{ $m->origin }}</div>
                                    <div style="font-size:12px;font-weight:900;color:#fff;text-transform:uppercase;margin:2px 0;">{{ $m->name }}</div>
                                    <div style="font-size:10px;color:#888;line-height:1.5;">{{ \Illuminate\Support\Str::limit($m->description,90) }}</div>
                                </div>
                            @empty
                                <p style="font-size:11px;color:#444;font-style:italic;text-align:center;padding:12px 0;">Nenhuma mutação.</p>
                            @endforelse
                            @if(($ficha->mutations ?? collect())->count()>2)
                                <p style="font-size:9px;color:var(--P);opacity:0.6;text-align:center;margin-top:4px;">+{{ ($ficha->mutations->count()-2) }} na página de mutações</p>
                            @endif
                        </div>
                        <div class="pdfi-panel">
                            <div class="pdfi-panel-head">
                                <span class="pdfi-panel-title">BÔNUS</span>
                                <span class="pdfi-panel-sub">Incrementos</span>
                            </div>
                            @forelse(collect($ficha->bonuses ?? collect())->sortByDesc('value')->take(4) as $b)
                                <div style="display:flex;justify-content:space-between;align-items:center;background:rgba(0,0,0,0.4);padding:8px 10px;border-radius:6px;border:1px solid var(--B);margin-bottom:6px;">
                                    <span style="font-size:10px;font-weight:700;color:#ccc;text-transform:uppercase;">{{ $b->name }}</span>
                                    <span style="font-size:18px;font-weight:900;color:var(--P);">+{{ $b->value }}</span>
                                </div>
                            @empty
                                <p style="font-size:11px;color:#444;font-style:italic;text-align:center;padding:12px 0;">Nenhum bônus.</p>
                            @endforelse
                        </div>
                    </div>
                    <div style="display:flex;flex-direction:column;gap:16px;">
                        <div style="background:rgba(0,0,0,0.5);border:1px solid var(--B);border-radius:10px;padding:24px;position:relative;overflow:hidden;">
                            <div style="position:absolute;top:0;right:0;padding:16px;font-size:70px;font-weight:900;color:#fff;opacity:0.03;text-transform:uppercase;font-style:italic;line-height:1;">{{ $ficha->class_main }}</div>
                            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:16px;">
                                <div>
                                    <h1 style="font-size:40px;font-weight:900;color:#fff;text-transform:uppercase;letter-spacing:-2px;line-height:1;margin:0;">{{ $ficha->name }}</h1>
                                    @if($tituloPersonagem !== '')
                                        <div class="pdfi-titulo"><span class="pdfi-titulo-gem"></span>{{ $tituloPersonagem }}</div>
                                    @endif
                                    <p style="color:var(--P);letter-spacing:4px;font-weight:700;text-transform:uppercase;margin:6px 0 2px;font-size:10px;">{{ $ficha->class_sub }} · {{ $ficha->class_main }}</p>
                                    <p style="font-size:9px;color:#666;text-transform:uppercase;letter-spacing:2px;margin:0;">Origem: {{ $ficha->class_main }} | Idade: {{ $ficha->age ?? '??' }} anos</p>
                                </div>
                                <div style="text-align:right;border-left:1px solid var(--B);padding-left:18px;min-width:80px;flex-shrink:0;">
                                    <span style="font-size:9px;color:var(--P);font-weight:700;text-transform:uppercase;letter-spacing:2px;display:block;">NÍVEL</span>
                                    <span style="font-size:60px;font-weight:900;color:#fff;line-height:1;">{{ $ficha->level }}</span>
                                </div>
                            </div>
                            <div style="margin-top:16px;border-top:1px solid rgba(255,255,255,0.08);padding-top:14px;">
                                <span style="font-size:8px;color:var(--P);font-weight:700;text-transform:uppercase;letter-spacing:3px;display:block;margin-bottom:8px;">Registro Histórico</span>
                                <div style="background:rgba(0,0,0,0.4);padding:12px 16px;border-radius:6px;border-left:3px solid var(--P);">
                                    <p class="pdfi-clamp pdfi-lore-preview" style="font-size:10px;color:#aaa;font-style:italic;line-height:1.7;margin:0;">{{ $ficha->lore ?: 'Nenhum registro encontrado.' }}</p>
                                </div>
                                <div class="pdfi-more-note">História completa na próxima página</div>
                            </div>
                        </div>
                        <div class="pdfi-panel">
                            <div class="pdfi-panel-head">
                                <span class="pdfi-panel-title">PODERES</span>
                                <span class="pdfi-panel-sub">Habilidades</span>
                            </div>
                            @forelse(($ficha->survivorPowers ?? collect())->take(2) as $p)
                                <div style="background:rgba(0,0,0,0.4);padding:10px;border-radius:6px;border:1px solid var(--B);margin-bottom:8px;">
                                    <div style="font-size:12px;font-weight:900;color:#fff;text-transform:uppercase;">{{ $p->name }}</div>
                                    <div class="pdfi-clamp pdfi-text-preview" style="font-size:10px;color:#888;line-height:1.5;margin-top:3px;">{{ $p->description }}</div>
                                </div>
                            @empty
                                <p style="font-size:11px;color:#444;font-style:italic;text-align:center;padding:12px 0;">Sem poderes.</p>
                            @endforelse
                            @if(($ficha->survivorPowers ?? collect())->count()>2)
                                <p style="font-size:9px;color:var(--P);opacity:0.6;text-align:center;margin-top:4px;">+{{ ($ficha->survivorPowers->count()-2) }} na página de poderes</p>
                            @endif
                        </div>
                        <div class="pdfi-panel">
                            <div class="pdfi-panel-head">
                                <span class="pdfi-panel-title">RITUAIS</span>
                                <span class="pdfi-panel-sub">Pactos</span>
                            </div>
                            @forelse(($ficha->rituals ?? collect())->take(2) as $r)
                                <div style="background:rgba(0,0,0,0.4);padding:10px;border-radius:6px;border:1px solid var(--B);margin-bottom:8px;">
                                    <div style="display:flex;align-items:center;gap:6px;margin-bottom:4px;">
                                        <span style="font-size:7px;background:rgba(153,27,27,0.6);color:#fca5a5;padding:2px 6px;border-radius:3px;font-weight:900;text-transform:uppercase;">{{ $r->type??'Protocolo' }}</span>
                                        <span style="font-size:12px;font-weight:900;color:#fff;text-transform:uppercase;">{{ $r->name }}</span>
                                    </div>
                                    <div class="pdfi-clamp pdfi-text-preview" style="font-size:10px;color:#888;line-height:1.5;">{{ $r->description }}</div>
                                </div>
                            @empty
                                <p style="font-size:11px;color:#444;font-style:italic;text-align:center;padding:12px 0;">Sem rituais.</p>
                            @endforelse
                            @if(($ficha->rituals ?? collect())->count()>2)
                                <p style="font-size:9px;color:var(--P);opacity:0.6;text-align:center;margin-top:4px;">+{{ ($ficha->rituals->count()-2) }} na página de rituais</p>
                            @endif
                        </div>
                        <div class="pdfi-panel">
                            <div class="pdfi-panel-head">
                                <span class="pdfi-panel-title">INVENTÁRIO</span>
                                <span class="pdfi-panel-sub">Carga</span>
                            </div>
                            <div class="pdfi-clamp pdfi-inventory-preview" style="font-family:monospace;font-size:10px;color:#aaa;background:rgba(0,0,0,0.4);padding:14px;border-radius:6px;border:1px solid var(--B);white-space:pre-wrap;line-height:1.6;text-align:left;">{{ $inventarioTexto !== '' ? $inventarioTexto : 'NENHUM EQUIPAMENTO REGISTRADO.' }}</div>
                        </div>
                    </div>
                </div>
                <div class="pdfi-footer">
                    <span>ARK — Sistema de RPG</span>
                    <span>{{ $ficha->name }} · Principal</span>
                    <span>Gerado em {{ now()->format('d/m/Y') }}</span>
                </div>
            </div>
        </div>
    </div>

    <div id="pdf-page-history" class="pdf-page">
        <div class="pdfi-root" style="--P:{{ $primaryColor }};--B:{{ $primaryColor }}40;">
            <div class="pdfi-watermark"><img src="{{ asset('images/'.$watermarkFilePdf) }}"></div>
            <div style="position:relative;z-index:1;">
                <div class="pdfi-header">
                    <div class="pdfi-header-left">
                        <img class="pdfi-header-logo" src="{{ asset('images/Icone_ark_v4_sum_fundo.png') }}">
                        <div>
                            <div class="pdfi-header-title">HISTÓRIA COMPLETA</div>
                            <div class="pdfi-header-sub">{{ $ficha->name }} · Lore</div>
                        </div>
                    </div>
                    <div class="pdfi-header-right">
                        <div class="pdfi-header-name">{{ $ficha->name }}</div>
                        @if($tituloPersonagem !== '')<div class="pdfi-header-titulo">« {{ $tituloPersonagem }} »</div>@endif
                        <div class="pdfi-header-class">{{ $ficha->class_sub }} — NV {{ $ficha->level }}</div>
                    </div>
                </div>
                <div class="pdfi-big-card">
                    <div class="pdfi-big-card-top"></div>
                    <div style="display:flex;gap:16px;align-items:center;margin-bottom:12px;">
                        <div class="pdfi-big-card-icon"><span>📜</span></div>
                        <div class="pdfi-big-card-name">Registro Histórico</div>
                    </div>
                    <div class="pdfi-big-card-desc" style="white-space:pre-wrap;font-size:12px;line-height:1.9;color:#bbb;">{{ trim((string) $ficha->lore) ?: 'Nenhum registro de lore encontrado.' }}</div>
                </div>
                <div class="pdfi-footer">
                    <span>ARK — Sistema de RPG</span>
                    <span>{{ $ficha->name }} · História</span>
                    <span>Gerado em {{ now()->format('d/m/Y') }}</span>
                </div>
            </div>
        </div>
    </div>

    <div id="pdf-page-2" class="pdf-page">
        <div class="pdfi-root" style="--P:{{ $primaryColor }};--B:{{ $primaryColor }}40;">
            <div class="pdfi-watermark"><img src="{{ asset('images/'.$watermarkFilePdf) }}"></div>
            <div style="position:relative;z-index:1;">
                <div class="pdfi-header">
                    <div class="pdfi-header-left">
                        <img class="pdfi-header-logo" src="{{ asset('images/Icone_ark_v4_sum_fundo.png') }}">
                        <div>
                            <div class="pdfi-header-title">MUTAÇÕES E BÔNUS</div>
                            <div class="pdfi-header-sub">{{ $ficha->name }} · Complementos</div>
                        </div>
                    </div>
                    <div class="pdfi-header-right">
                        <div class="pdfi-header-name">{{ $ficha->name }}</div>
                        @if($tituloPersonagem !== '')<div class="pdfi-header-titulo">« {{ $tituloPersonagem }} »</div>@endif
                        <div class="pdfi-header-class">{{ $ficha->class_sub }} — NV {{ $ficha->level }}</div>
                    </div>
                </div>
                <div class="pdfi-flow-grid" style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
                    <div>
                        <div class="pdfi-panel">
                            <div class="pdfi-panel-head">
                                <span class="pdfi-panel-title">MUTAÇÕES</span>
                                <span class="pdfi-panel-sub">Genéticas</span>
                            </div>
                            @forelse(($ficha->mutations ?? collect()) as $m)
                                <div style="background:rgba(0,0,0,0.4);padding:12px;border-radius:6px;border:1px solid var(--B);margin-bottom:10px;">
                                    <div style="font-size:8px;color:var(--P);font-weight:700;text-transform:uppercase;letter-spacing:2px;">{{ $m->origin }}</div>
                                    <div style="font-size:13px;font-weight:900;color:#fff;text-transform:uppercase;margin:2px 0;">{{ $m->name }}</div>
                                    <div style="font-size:11px;color:#888;line-height:1.6;">{{ $m->description }}</div>
                                </div>
                            @empty
                                <p style="font-size:11px;color:#444;font-style:italic;text-align:center;padding:12px 0;">Nenhuma mutação registrada.</p>
                            @endforelse
                        </div>
                    </div>
                    <div>
                        <div class="pdfi-panel">
                            <div class="pdfi-panel-head">
                                <span class="pdfi-panel-title">BÔNUS</span>
                                <span class="pdfi-panel-sub">Incrementos</span>
                            </div>
                            @forelse(($ficha->bonuses ?? collect()) as $b)
                                <div class="pdfi-bonus-row">
                                    <div class="pdfi-bonus-bar"></div>
                                    <span class="pdfi-bonus-name">{{ $b->name }}</span>
                                    <span class="pdfi-bonus-val">+{{ $b->value }}</span>
                                </div>
                            @empty
                                <p style="font-size:11px;color:#444;font-style:italic;text-align:center;padding:12px 0;">Nenhum bônus detectado.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
                <div class="pdfi-footer">
                    <span>ARK — Sistema de RPG</span>
                    <span>{{ $ficha->name }} · Mutações/Bônus</span>
                    <span>Gerado em {{ now()->format('d/m/Y') }}</span>
                </div>
            </div>
        </div>
    </div>

    <div id="pdf-page-3" class="pdf-page">
        <div class="pdfi-root" style="--P:{{ $primaryColor }};--B:{{ $primaryColor }}40;">
            <div class="pdfi-watermark"><img src="{{ asset('images/'.$watermarkFilePdf) }}"></div>
            <div style="position:relative;z-index:1;">
                <div class="pdfi-header">
                    <div class="pdfi-header-left">
                        <img class="pdfi-header-logo" src="{{ asset('images/Icone_ark_v4_sum_fundo.png') }}">
                        <div>
                            <div class="pdfi-header-title">PODERES E RITUAIS</div>
                            <div class="pdfi-header-sub">{{ $ficha->name }} · Habilidades</div>
                        </div>
                    </div>
                    <div class="pdfi-header-right">
                        <div class="pdfi-header-name">{{ $ficha->name }}</div>
                        @if($tituloPersonagem !== '')<div class="pdfi-header-titulo">« {{ $tituloPersonagem }} »</div>@endif
                        <div class="pdfi-header-class">{{ $ficha->class_sub }} — NV {{ $ficha->level }}</div>
                    </div>
                </div>
                <div class="pdfi-flow-grid" style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
                    <div>
                        <div class="pdfi-panel">
                            <div class="pdfi-panel-head">
                                <span class="pdfi-panel-title">PODERES</span>
                                <span class="pdfi-panel-sub">Habilidades</span>
                            </div>
                            @forelse(($ficha->survivorPowers ?? collect()) as $p)
                                <div style="background:rgba(0,0,0,0.4);padding:12px;border-radius:6px;border:1px solid var(--B);margin-bottom:10px;">
                                    <div style="font-size:13px;font-weight:900;color:#fff;text-transform:uppercase;">{{ $p->name }}</div>
                                    <div style="font-size:11px;color:#888;line-height:1.6;">{{ $p->description }}</div>
                                </div>
                            @empty
                                <p style="font-size:11px;color:#444;font-style:italic;text-align:center;padding:12px 0;">Sem poderes registrados.</p>
                            @endforelse
                        </div>
                    </div>
                    <div>
                        <div class="pdfi-panel">
                            <div class="pdfi-panel-head">
                                <span class="pdfi-panel-title">RITUAIS</span>
                                <span class="pdfi-panel-sub">Pactos</span>
                            </div>
                            @forelse(($ficha->rituals ?? collect()) as $r)
                                <div style="background:rgba(0,0,0,0.4);padding:12px;border-radius:6px;border:1px solid var(--B);margin-bottom:10px;">
                                    <div style="display:flex;align-items:center;gap:6px;margin-bottom:4px;">
                                        <span style="font-size:7px;background:rgba(153,27,27,0.6);color:#fca5a5;padding:2px 6px;border-radius:3px;font-weight:900;text-transform:uppercase;">{{ $r->type??'Protocolo' }}</span>
                                        <span style="font-size:13px;font-weight:900;color:#fff;text-transform:uppercase;">{{ $r->name }}</span>
                                    </div>
                                    <div style="font-size:11px;color:#888;line-height:1.6;">{{ $r->description }}</div>
                                </div>
                            @empty
                                <p style="font-size:11px;color:#444;font-style:italic;text-align:center;padding:12px 0;">Sem rituais manifestados.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
                <div class="pdfi-footer">
                    <span>ARK — Sistema de RPG</span>
                    <span>{{ $ficha->name }} · Poderes/Rituais</span>
                    <span>Gerado em {{ now()->format('d/m/Y') }}</span>
                </div>
            </div>
        </div>
    </div>

    <div id="pdf-page-arsenal" class="pdf-page">
        <div class="pdfi-root" style="--P:{{ $primaryColor }};--B:{{ $primaryColor }}40;">
            <div class="pdfi-watermark"><img src="{{ asset('images/'.$watermarkFilePdf) }}"></div>
            <div style="position:relative;z-index:1;">
                <div class="pdfi-header">
                    <div class="pdfi-header-left">
                        <img class="pdfi-header-logo" src="{{ asset('images/Icone_ark_v4_sum_fundo.png') }}">
                        <div>
                            <div class="pdfi-header-title">ARSENAL</div>
                            <div class="pdfi-header-sub">{{ $ficha->name }} · Armas</div>
                        </div>
                    </div>
                    <div class="pdfi-header-right">
                        <div class="pdfi-header-name">{{ $ficha->name }}</div>
                        @if($tituloPersonagem !== '')<div class="pdfi-header-titulo">« {{ $tituloPersonagem }} »</div>@endif
                        <div class="pdfi-header-class">{{ $ficha->class_sub }} — NV {{ $ficha->level }}</div>
                    </div>
                </div>
                <div class="pdfi-flow-grid" style="display:grid;grid-template-columns:1fr 1fr;gap:18px;">
                    @forelse($armas as $i => $arma)
                        @php
                            $ra = \App\Support\DiceFormula::range($arma['acerto']);
                            $rd = \App\Support\DiceFormula::range($arma['dano']);
                        @endphp
                        <div class="pdfi-card">
                            <div class="pdfi-card-accent"></div>
                            <div class="pdfi-card-origin">ARMA {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</div>
                            <div class="pdfi-card-name">{{ $arma['nome'] }}</div>
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:12px;">
                                <div style="background:rgba(0,0,0,0.45);border:1px solid var(--B);border-radius:8px;padding:10px 12px;">
                                    <div style="font-size:9px;font-weight:900;color:var(--P);letter-spacing:3px;">ACERTO</div>
                                    <div style="font-size:18px;font-weight:900;color:#fff;font-family:monospace;margin-top:2px;">{{ $arma['acerto'] ?: '—' }}</div>
                                    @if($ra)<div style="font-size:9px;color:#777;font-family:monospace;">{{ $ra['min'] }} – {{ $ra['max'] }}</div>@endif
                                </div>
                                <div style="background:rgba(0,0,0,0.45);border:1px solid var(--B);border-radius:8px;padding:10px 12px;">
                                    <div style="font-size:9px;font-weight:900;color:var(--P);letter-spacing:3px;">DANO</div>
                                    <div style="font-size:18px;font-weight:900;color:#fff;font-family:monospace;margin-top:2px;">{{ $arma['dano'] ?: '—' }}</div>
                                    @if($rd)<div style="font-size:9px;color:#777;font-family:monospace;">{{ $rd['min'] }} – {{ $rd['max'] }}</div>@endif
                                </div>
                            </div>
                            @if(!empty($arma['margem']) || !empty($arma['multiplicador']))
                                <div style="margin-top:10px;font-size:10px;color:var(--P);font-weight:900;letter-spacing:2px;text-transform:uppercase;">
                                    @if(!empty($arma['margem']))Ameaça {{ $arma['margem'] }}{{ $arma['margem'] < 20 ? '–20' : '' }}@endif
                                    @if(!empty($arma['margem']) && !empty($arma['multiplicador'])) · @endif
                                    @if(!empty($arma['multiplicador']))Crítico x{{ $arma['multiplicador'] }}@endif
                                </div>
                            @endif
                            @if(!empty($arma['notas']))
                                <div class="pdfi-card-desc">{{ $arma['notas'] }}</div>
                            @endif
                        </div>
                    @empty
                        <p style="font-size:12px;color:#444;font-style:italic;text-align:center;padding:24px 0;grid-column:1/-1;">Nenhuma arma registrada no arsenal.</p>
                    @endforelse
                </div>
                <div class="pdfi-footer">
                    <span>ARK — Sistema de RPG</span>
                    <span>{{ $ficha->name }} · Arsenal</span>
                    <span>Gerado em {{ now()->format('d/m/Y') }}</span>
                </div>
            </div>
        </div>
    </div>

    <div id="pdf-page-4" class="pdf-page">
        <div class="pdfi-root" style="--P:{{ $primaryColor }};--B:{{ $primaryColor }}40;">
            <div class="pdfi-watermark"><img src="{{ asset('images/'.$watermarkFilePdf) }}"></div>
            <div style="position:relative;z-index:1;">
                <div class="pdfi-header">
                    <div class="pdfi-header-left">
                        <img class="pdfi-header-logo" src="{{ asset('images/Icone_ark_v4_sum_fundo.png') }}">
                        <div>
                            <div class="pdfi-header-title">INVENTÁRIO</div>
                            <div class="pdfi-header-sub">{{ $ficha->name }} · Carga</div>
                        </div>
                    </div>
                    <div class="pdfi-header-right">
                        <div class="pdfi-header-name">{{ $ficha->name }}</div>
                        @if($tituloPersonagem !== '')<div class="pdfi-header-titulo">« {{ $tituloPersonagem }} »</div>@endif
                        <div class="pdfi-header-class">{{ $ficha->class_sub }} — NV {{ $ficha->level }}</div>
                    </div>
                </div>
                <div class="pdfi-big-card" style="margin-top:12px;">
                    <div class="pdfi-big-card-top"></div>
                    <div style="display:flex;gap:16px;align-items:center;margin-bottom:12px;">
                        <div class="pdfi-big-card-icon"><span></span></div>
                        <div class="pdfi-big-card-name">Inventário</div>
                    </div>
                    <div style="font-family:monospace;font-size:12px;color:#aaa;background:rgba(0,0,0,0.4);padding:16px;border-radius:6px;border:1px solid var(--B);white-space:pre-wrap;line-height:1.8;text-align:left;">{{ $inventarioTexto !== '' ? $inventarioTexto : 'NENHUM EQUIPAMENTO REGISTRADO.' }}</div>
                </div>
                <div class="pdfi-footer">
                    <span>ARK — Sistema de RPG</span>
                    <span>{{ $ficha->name }} · Inventário</span>
                    <span>Gerado em {{ now()->format('d/m/Y') }}</span>
                </div>
            </div>
        </div>
    </div>

@push('scripts')
    <script>
        const primaryColor = '{{ $primaryColor }}';
        const secondaryColor = '{{ $secondaryColor }}';
        const watermarkFilePdf = '{{ $watermarkFilePdf }}';

        // ===== PDF =====
        function hexToRgba(color, alpha) {
            if (color.startsWith('rgba') || color.startsWith('rgb')) {
                return color.replace(/rgba?\(([^)]+)\)/, (_, inner) => {
                    const parts = inner.split(',').map(s => s.trim());
                    return `rgba(${parts[0]},${parts[1]},${parts[2]},${alpha})`;
                });
            }
            let hex = color.replace('#','');
            if (hex.length === 3) hex = hex.split('').map(c=>c+c).join('');
            const r = parseInt(hex.slice(0,2),16);
            const g = parseInt(hex.slice(2,4),16);
            const b = parseInt(hex.slice(4,6),16);
            return `rgba(${r},${g},${b},${alpha})`;
        }

        function applyPdfTheme(clone) {
            const p = primaryColor;
            const pB = hexToRgba(p, 0.3);
            const pGlow = hexToRgba(p, 0.25);
            clone.style.setProperty('--P', p);
            clone.style.setProperty('--B', primaryColor + '40');
            clone.style.width = '1240px';
            clone.style.display = 'block';
            clone.style.visibility = 'visible';
            clone.style.opacity = '1';
            clone.querySelectorAll('[style]').forEach(el => {
                let s = el.getAttribute('style') || '';
                s = s.replace(/var\(--P\)/g, p)
                     .replace(/var\(--B\)/g, pB)
                     .replace(/var\(--pdf-primary\)/g, p)
                     .replace(/var\(--pdf-border\)/g, pB);
                el.setAttribute('style', s);
            });
            clone.querySelectorAll('.pdfi-attr-circle').forEach(el => {
                el.style.boxShadow = `0 0 10px ${pGlow}`;
                el.style.borderColor = p;
            });
            clone.querySelectorAll('.pdfi-card-accent, .pdfi-big-card-top').forEach(el => {
                el.style.background = `linear-gradient(to right, ${p}, transparent)`;
            });
            clone.querySelectorAll('.pdfi-divider-line:not(.rev)').forEach(el => {
                el.style.background = `linear-gradient(to right, ${p}, transparent)`;
            });
            clone.querySelectorAll('.pdfi-divider-line.rev').forEach(el => {
                el.style.background = `linear-gradient(to left, ${p}, transparent)`;
            });
            clone.querySelectorAll('.pdfi-divider-label, .pdfi-panel-title, .pdfi-header-title, .pdfi-header-class, .pdfi-panel-sub, .pdfi-card-origin, .pdfi-attr-sigla, .pdfi-bonus-num, .pdfi-bonus-val').forEach(el => {
                el.style.color = p;
            });
            clone.querySelectorAll('.pdfi-panel, .pdfi-card, .pdfi-big-card, .pdfi-bonus-row').forEach(el => {
                el.style.borderColor = pB;
            });
            clone.querySelectorAll('.pdfi-panel-head').forEach(el => {
                el.style.borderBottomColor = pB;
            });
            clone.querySelectorAll('.pdfi-header').forEach(el => {
                el.style.borderBottomColor = p;
            });
            clone.querySelectorAll('.pdfi-big-card-icon').forEach(el => {
                el.style.borderColor = p;
            });
            clone.querySelectorAll('.pdfi-big-card-desc').forEach(el => {
                el.style.borderLeftColor = pB;
            });
            clone.querySelectorAll('.pdfi-bonus-bar').forEach(el => {
                el.style.background = p;
            });
            clone.querySelectorAll('.pdfi-titulo').forEach(el => { el.style.borderColor = p; });
            clone.querySelectorAll('.pdfi-titulo-gem').forEach(el => { el.style.background = p; });
        }

        function createMeasureWrap(PDF_W) {
            const wrap = document.createElement('div');
            wrap.style.cssText = [
                'position:fixed','left:-9999px','top:0',
                `width:${PDF_W}px`,'height:auto','background:#0a0a0a',
                'z-index:-9999','pointer-events:none','overflow:visible','visibility:visible'
            ].join(';');
            document.body.appendChild(wrap);
            return wrap;
        }

        function getPdfInner(root) {
            return Array.from(root.children).find(el => (el.getAttribute('style') || '').includes('z-index:1')) || root.querySelector('.pdfi-header')?.parentElement;
        }

        function makeBlankFlowPage(templateRoot, continuation = false) {
            const page = templateRoot.cloneNode(true);
            page.classList.add('pdfi-fixed-page');
            page.style.height = '1754px';
            page.style.minHeight = '1754px';
            page.style.overflow = 'hidden';
            const inner = getPdfInner(page);
            const header = inner.querySelector('.pdfi-header');
            const footer = inner.querySelector('.pdfi-footer');
            Array.from(inner.children).forEach(child => {
                if (child !== header && child !== footer) child.remove();
            });
            if (continuation) {
                const sub = header?.querySelector('.pdfi-header-sub');
                if (sub && !sub.textContent.includes('CONTINUACAO')) sub.textContent = `${sub.textContent} / CONTINUACAO`;
            }
            const body = document.createElement('div');
            body.className = 'pdfi-flow-body';
            if (footer) inner.insertBefore(body, footer);
            else inner.appendChild(body);
            return { page, body };
        }

        function measurePageHeight(page, measureWrap) {
            measureWrap.innerHTML = '';
            measureWrap.appendChild(page);
            return page.scrollHeight;
        }

        function pageOverflows(page, measureWrap, PDF_H) {
            return measurePageHeight(page, measureWrap) > PDF_H + 2;
        }

        function cloneContentNodes(root) {
            const inner = getPdfInner(root);
            const header = inner.querySelector('.pdfi-header');
            const footer = inner.querySelector('.pdfi-footer');
            return Array.from(inner.children)
                .filter(child => child !== header && child !== footer)
                .map(child => child.cloneNode(true));
        }

        function paginateTextPage(root, measureWrap, PDF_H) {
            const dividerTemplate = root.querySelector('.pdfi-divider')?.cloneNode(true);
            const cardTemplate = root.querySelector('.pdfi-big-card')?.cloneNode(true);
            const descTemplate = cardTemplate?.querySelector('.pdfi-big-card-desc');
            if (!cardTemplate || !descTemplate) return [root];
            const text = descTemplate.textContent.trim() || 'Nenhum registro de lore encontrado.';
            const words = text.split(/\s+/);
            const pages = [];
            let index = 0;
            while (index < words.length) {
                const { page, body } = makeBlankFlowPage(root, pages.length > 0);
                if (dividerTemplate) body.appendChild(dividerTemplate.cloneNode(true));
                const card = cardTemplate.cloneNode(true);
                const desc = card.querySelector('.pdfi-big-card-desc');
                const title = card.querySelector('.pdfi-big-card-name');
                if (pages.length > 0 && title) title.textContent = `${title.textContent} - CONTINUACAO`;
                desc.textContent = '';
                body.appendChild(card);
                const chunk = [];
                while (index < words.length) {
                    chunk.push(words[index]);
                    desc.textContent = chunk.join(' ');
                    if (pageOverflows(page, measureWrap, PDF_H)) {
                        chunk.pop();
                        desc.textContent = chunk.join(' ');
                        break;
                    }
                    index++;
                }
                if (chunk.length === 0 && index < words.length) {
                    desc.textContent = words[index];
                    index++;
                }
                pages.push(page);
            }
            return pages;
        }

        function paginateBlockPage(root, measureWrap, PDF_H) {
            root.classList.add('pdfi-fixed-page');
            root.style.height = '1754px';
            root.style.minHeight = '1754px';
            root.style.overflow = 'hidden';
            if (!pageOverflows(root, measureWrap, PDF_H)) return [root];
            const contentNodes = cloneContentNodes(root);
            const pages = [];
            let current = makeBlankFlowPage(root, false);
            const pushCurrent = () => {
                pages.push(current.page);
                current = makeBlankFlowPage(root, true);
            };
            const appendNormalNode = node => {
                current.body.appendChild(node);
                if (pageOverflows(current.page, measureWrap, PDF_H) && current.body.children.length > 1) {
                    node.remove();
                    pushCurrent();
                    current.body.appendChild(node);
                }
            };
            contentNodes.forEach(node => {
                if (node.classList?.contains('pdfi-flow-grid') || node.classList?.contains('pdfi-flow-list')) {
                    let container = node.cloneNode(false);
                    current.body.appendChild(container);
                    Array.from(node.children).forEach(item => {
                        const itemClone = item.cloneNode(true);
                        container.appendChild(itemClone);
                        if (pageOverflows(current.page, measureWrap, PDF_H) && container.children.length > 1) {
                            itemClone.remove();
                            if (container.children.length === 0) container.remove();
                            pushCurrent();
                            container = node.cloneNode(false);
                            current.body.appendChild(container);
                            container.appendChild(itemClone);
                        }
                    });
                } else {
                    appendNormalNode(node);
                }
            });
            if (current.body.children.length > 0) pages.push(current.page);
            return pages;
        }

        function buildPdfPages(sourceRoot, sourceId, measureWrap, PDF_H) {
            applyPdfTheme(sourceRoot);
            if (sourceId === 'pdf-page-history') {
                return paginateTextPage(sourceRoot, measureWrap, PDF_H);
            }
            return paginateBlockPage(sourceRoot, measureWrap, PDF_H);
        }

        // Bibliotecas do PDF (≈ 400 KB) só são baixadas quando o usuário clica em "Gerar PDF"
        function carregarScript(src) {
            return new Promise((resolve, reject) => {
                if (document.querySelector(`script[src="${src}"]`)) return resolve();
                const s = document.createElement('script');
                s.src = src; s.async = true; s.onload = resolve; s.onerror = () => reject(new Error('Falha ao baixar ' + src));
                document.head.appendChild(s);
            });
        }
        async function carregarLibsPdf() {
            if (!window.html2canvas) await carregarScript('https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js');
            if (!window.jspdf) await carregarScript('https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js');
        }

        async function gerarPDF(button) {
            const originalLabel = button.innerHTML;
            button.disabled = true;
            button.innerHTML = '<span>CARREGANDO...</span>';
            try { await carregarLibsPdf(); }
            catch (e) { alert(e.message + ' — verifique sua conexão.'); button.innerHTML = originalLabel; button.disabled = false; return; }
            const { jsPDF } = window.jspdf;
            const originalHTML = originalLabel;
            const labels = ['PREPARANDO...','PAG. 1...','HISTORIA...','MUTACOES...','ARSENAL...','INVENTARIO...','PODERES...','EXPORTANDO...'];
            button.disabled = true;
            button.innerHTML = `<span>${labels[0]}</span>`;
            const PDF_W = 1240;
            const PDF_H = 1754;
            let measureWrap = null;
            try {
                const pageIds = ['pdf-page-1','pdf-page-history','pdf-page-2','pdf-page-arsenal','pdf-page-4','pdf-page-3'];
                const pdf = new jsPDF({ orientation:'p', unit:'px', format:[PDF_W, PDF_H], compress:true });
                let firstPage = true;
                measureWrap = createMeasureWrap(PDF_W);
                for (let i = 0; i < pageIds.length; i++) {
                    button.innerHTML = `<span>${labels[i+1]}</span>`;
                    const sourceEl = document.getElementById(pageIds[i]);
                    const root = sourceEl?.querySelector('.pdfi-root');
                    if (!root) continue;
                    const sourceRoot = root.cloneNode(true);
                    const pages = buildPdfPages(sourceRoot, pageIds[i], measureWrap, PDF_H);
                    for (const pageRoot of pages) {
                        applyPdfTheme(pageRoot);
                        pageRoot.classList.add('pdfi-fixed-page');
                        pageRoot.style.height = `${PDF_H}px`;
                        pageRoot.style.minHeight = `${PDF_H}px`;
                        pageRoot.style.overflow = 'hidden';
                        const captureWrap = createMeasureWrap(PDF_W);
                        captureWrap.appendChild(pageRoot);
                        await new Promise(r => requestAnimationFrame(r));
                        await new Promise(r => setTimeout(r, 180));
                        const canvas = await html2canvas(captureWrap, {
                            scale: 2,
                            useCORS: true,
                            allowTaint: false,
                            backgroundColor: '#0a0a0a',
                            logging: false,
                            width: PDF_W,
                            height: PDF_H,
                            windowWidth: PDF_W,
                            windowHeight: PDF_H,
                        });
                        captureWrap.remove();
                        if (canvas.width === 0 || canvas.height === 0) continue;
                        if (!firstPage) pdf.addPage([PDF_W, PDF_H], 'p');
                        firstPage = false;
                        pdf.addImage(canvas.toDataURL('image/jpeg', 0.92), 'JPEG', 0, 0, PDF_W, PDF_H);
                    }
                }
                button.innerHTML = `<span>${labels[labels.length - 1]}</span>`;
                await new Promise(r => setTimeout(r, 100));
                const nome = @json('FICHA_ARK_' . \Illuminate\Support\Str::upper(\Illuminate\Support\Str::slug($ficha->name, '_')) . '.pdf');
                pdf.save(nome);
                button.innerHTML = `<span>EXPORTADO</span>`;
            } catch (err) {
                console.error('Erro PDF:', err);
                button.innerHTML = `<span>FALHA</span>`;
                alert('Erro ao gerar PDF: ' + err.message);
            } finally {
                if (measureWrap) measureWrap.remove();
                document.querySelectorAll('div[style*="-9999px"]').forEach(el => el.remove());
                setTimeout(() => { button.innerHTML = originalHTML; button.disabled = false; }, 3000);
            }
        }
    </script>
@endpush
