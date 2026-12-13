<x-app-layout>
    @php
        $peculiaridade = $ficha->class_sub;
        $origem = $ficha->class_main;

        // Tema centralizado (cores, efeitos e arquivos) — app/Support/ArkTheme.php
        $tema = \App\Support\ArkTheme::for($peculiaridade, $origem);
        $peculiaridade = $tema['key'];

        $primaryColor   = $tema['primary'];
        $secondaryColor = $tema['secondary'];
        $watermarkFile    = $tema['watermark'];
        $watermarkFilePdf = $tema['watermark'];
        $fichaBackgroundUrl = $ficha->background_image ? route('media.show', $ficha->background_image) : asset('images/'.$tema['fundo_show']);
        $atributosFile = $tema['icone_atributos'];

        $armas = $ficha->armas;
        $inventarioTexto = $ficha->inventario_texto;
        $tituloPersonagem = trim((string) ($ficha->titulo ?? ''));

        $posicoes = [
            'Padrão' => [
                'for' => ['top' => '12%', 'left' => '39%'],
                'agi' => ['top' => '27%', 'left' => '16%'],
                'int' => ['top' => '27%', 'right' => '16%'],
                'set' => ['bottom' => '20%', 'left' => '19%'],
                'vig' => ['bottom' => '20%', 'right' => '19%'],
            ],
            'Caribidis' => [
                'for' => ['top' => '10%', 'left' => '39%'],
                'agi' => ['top' => '27%', 'left' => '12%'],
                'int' => ['top' => '27%', 'right' => '12%'],
                'set' => ['bottom' => '15%', 'left' => '14%'],
                'vig' => ['bottom' => '14%', 'right' => '13%'],
            ],
            'Pandora' => [
                'for' => ['top' => '7%', 'left' => '38%'],
                'agi' => ['top' => '30%', 'left' => '5%'],
                'int' => ['top' => '29%', 'right' => '5%'],
                'set' => ['bottom' => '13%', 'left' => '19%'],
                'vig' => ['bottom' => '12%', 'right' => '19%'],
            ],
            'Pandemônio' => [
                'for' => ['top' => '13%', 'left' => '39%'],
                'agi' => ['top' => '23%', 'left' => '13%'],
                'int' => ['top' => '25%', 'right' => '11%'],
                'set' => ['bottom' => '21%', 'left' => '15%'],
                'vig' => ['bottom' => '21%', 'right' => '15%'],
            ],
            'Argana' => [
                'for' => ['top' => '10%', 'left' => '36%'],
                'agi' => ['top' => '26%', 'left' => '5%'],
                'int' => ['top' => '26%', 'right' => '5%'],
                'set' => ['bottom' => '14%', 'left' => '17%'],
                'vig' => ['bottom' => '14%', 'right' => '17%'],
            ],
            'Cabibis' => [
                'for' => ['top' => '11%', 'left' => '38%'],
                'agi' => ['top' => '27%', 'left' => '15%'],
                'int' => ['top' => '27%', 'right' => '15%'],
                'set' => ['bottom' => '16%', 'left' => '18%'],
                'vig' => ['bottom' => '16%', 'right' => '18%'],
            ],
            'Hades' => [
                'for' => ['top' => '8%', 'left' => '38%'],
                'agi' => ['top' => '30%', 'left' => '8%'],
                'int' => ['top' => '30%', 'right' => '8%'],
                'set' => ['bottom' => '9%', 'left' => '14%'],
                'vig' => ['bottom' => '9%', 'right' => '15%'],
            ],
            'Abismo' => [
                'for' => ['top' => '8%', 'left' => '38%'],
                'agi' => ['top' => '30%', 'left' => '5%'],
                'int' => ['top' => '30%', 'right' => '5%'],
                'set' => ['bottom' => '10%', 'left' => '15%'],
                'vig' => ['bottom' => '10%', 'right' => '15%'],
            ],
            'Hipnos' => [
                'for' => ['top' => '5%', 'left' => '38%'],
                'agi' => ['top' => '28%', 'left' => '3%'],
                'int' => ['top' => '28%', 'right' => '3%'],
                'set' => ['bottom' => '7%', 'left' => '16%'],
                'vig' => ['bottom' => '7%', 'right' => '16%'],
            ],
        ];
        $posAtual = $posicoes[$peculiaridade] ?? $posicoes['Padrão'];
    @endphp

    <div class="fixed inset-0 -z-10">
        <img src="{{ $fichaBackgroundUrl }}" alt="" class="w-full h-full object-cover opacity-40" decoding="async" fetchpriority="high">
        <div class="absolute inset-0 bg-black/60"></div>
    </div>

    <x-ficha-fx :tema="$tema" />

    <style>
        
        .font-medieval { font-family: 'Cinzel', serif; }

        :root { {!! \App\Support\ArkTheme::cssVars($tema) !!} }

        .theme-text-primary { color: var(--theme-primary); }
        .theme-border-primary { border-color: var(--theme-primary); }

        .ark-panel {
            @apply bg-black/40 backdrop-blur-md shadow-xl;
            border: 1px solid var(--theme-border);
            clip-path: polygon(0 0, 98% 0, 100% 4%, 100% 100%, 2% 100%, 0 96%);
            transition: all 0.3s ease;
        }

        .btn-neon {
            @apply relative px-6 py-2.5 text-sm font-black uppercase tracking-[0.2em] rounded-md transition-all duration-300 overflow-hidden;
            background: rgba(0,0,0,0.7);
            border: 2px solid var(--theme-primary);
            padding: 10px 20px;
            border-radius: 20px;
            color: var(--theme-primary);
            box-shadow: 0 0 12px var(--theme-glow);
        }
        .btn-neon:hover {
            background: var(--theme-primary);
            color: #000;
            box-shadow: 0 0 25px var(--theme-glow);
            transform: translateY(-2px);
        }

        .atributos-container {
            position: relative;
            width: 100%;
            max-width: 380px;
            margin: 0 auto;
            min-height: 320px;
        }
        .atributos-imagem { width: 100%; height: auto; object-fit: contain; }
        .atributo-bolha {
            position: absolute;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: rgba(0,0,0,0.85);
            border: 2px solid var(--theme-primary);
            border-radius: 50%;
            width: 85px; height: 85px;
            backdrop-filter: blur(5px);
            box-shadow: 0 0 20px var(--theme-glow);
            text-align: center;
            padding: 6px;
            transition: all 0.3s ease;
        }
        .atributo-sigla { font-size:12px;font-weight:900;color:var(--theme-primary);text-transform:uppercase;letter-spacing:2px;margin-top:15px; }
        .atributo-valor { font-size:24px;font-weight:bold;color:white;font-family:monospace;margin:2px 0; }

        .collapse-container { overflow:hidden;transition:max-height 0.4s cubic-bezier(0.4,0,0.2,1);position:relative; }
        .collapse-container.collapsed { max-height:180px; }
        .collapse-container.collapsed-inventory { max-height:240px; }
        .collapse-container.expanded { max-height:9999px !important; }
        .collapse-container.collapsed::after,
        .collapse-container.collapsed-inventory::after {
            content:'';position:absolute;bottom:0;left:0;right:0;height:40px;
            background:linear-gradient(to bottom,transparent,rgba(0,0,0,0.8));pointer-events:none;
        }

        .dna-overlay { position:relative;overflow:hidden; }
        .dna-overlay::after {
            content:'';position:absolute;inset:0;
            background:repeating-linear-gradient(45deg,transparent,transparent 10px,{{ $primaryColor }}0d 10px,{{ $primaryColor }}0d 20px);
            background-size:200% 200%;animation:dnaWave 6s ease-in-out infinite alternate;
            pointer-events:none;mix-blend-mode:overlay;
        }
        @keyframes dnaWave { 0%{background-position:0% 0%}100%{background-position:100% 100%} }

        .toggle-btn { @apply text-cyan-400 hover:text-cyan-200 transition-colors p-1 rounded focus:outline-none; }
        .toggle-btn svg { width:18px;height:18px; }

        .pdf-page { display:none !important; }

        @media print {
            .no-print { display:none !important; }
            body { background:#000 !important; }
            .ark-panel { break-inside:avoid; }
            .collapse-container { max-height:none !important;overflow:visible !important; }
            .collapse-container::after { display:none !important; }
        }

@media (max-width: 1080px) {
    #capture-area { padding: 1.75rem 1.25rem !important; }
    .ark-panel { border-radius: 12px; }
    .ark-panel.\!p-8, .ark-panel.\!p-6 { padding: 1.25rem !important; }
    .ark-panel h1.text-6xl { font-size: 3rem !important; }
    .ark-panel .text-7xl { font-size: 3.5rem !important; }
    .btn-neon { padding: 9px 16px !important; font-size: 0.75rem !important; letter-spacing: 0.15em !important; }
}

@media (max-width: 760px) {
    #capture-area { padding: 1.25rem 1rem !important; }
    .ark-panel.\!p-8, .ark-panel.\!p-6, .ark-panel.\!p-1 { padding: 1rem !important; }
    .ark-panel h1.text-6xl { font-size: 2.25rem !important; letter-spacing: -1px !important; }
    .ark-panel .text-7xl { font-size: 2.75rem !important; }

    .ark-panel .flex.flex-col.md\:flex-row { gap: 1rem !important; }
    .ark-panel .flex.flex-col.md\:flex-row > div:last-child {
        text-align: left !important;
        border-left: 0 !important;
        padding-left: 0 !important;
        border-top: 1px solid var(--theme-border);
        padding-top: 0.75rem;
        min-width: 0 !important;
    }

    #capture-area > .flex.justify-between.items-center {
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 1rem !important;
    }
    #capture-area > .flex.justify-between.items-center > .flex.gap-4 {
        flex-wrap: wrap !important;
        justify-content: center !important;
        gap: 0.5rem !important;
    }
    .btn-neon { padding: 8px 14px !important; font-size: 0.7rem !important; letter-spacing: 0.1em !important; }

    .ark-panel .bg-black\/40.p-4 { padding: 0.75rem !important; }
    .ark-panel .text-lg.font-medieval { font-size: 1rem !important; }
}

@media (max-width: 480px) {
    #capture-area { padding: 0.85rem 0.65rem !important; }
    .ark-panel.\!p-8, .ark-panel.\!p-6, .ark-panel.\!p-1 { padding: 0.75rem !important; }
    .ark-panel h1.text-6xl { font-size: 1.75rem !important; letter-spacing: -0.5px !important; }
    .ark-panel .text-7xl { font-size: 2rem !important; }
    .ark-panel .text-3xl { font-size: 1.25rem !important; }

    .ark-panel .flex.justify-between.items-end span:last-child { font-size: 1.25rem !important; }
    .btn-neon { padding: 7px 12px !important; font-size: 0.62rem !important; letter-spacing: 0.05em !important; }
    .ark-panel .text-xs, .ark-panel .text-sm { font-size: 0.7rem !important; }

    .fixed.bottom-6.right-6 button { padding: 0.65rem !important; }
    .fixed.bottom-6.right-6 svg { width: 1rem !important; height: 1rem !important; }
}

@media (max-width: 300px) {
    #capture-area { padding: 0.65rem 0.5rem !important; }
    .ark-panel h1.text-6xl { font-size: 1.25rem !important; }
    .ark-panel .text-7xl { font-size: 1.5rem !important; }
    .btn-neon { font-size: 0.55rem !important; padding: 6px 10px !important; }
}
    </style>

    <div id="capture-area" class="ficha-themed relative py-12 px-6 max-w-7xl mx-auto mb-20 min-h-screen" data-pec="{{ $tema['slug'] }}">
        <div class="flex justify-between items-center mb-10 animate-fadeInUp no-print">
            <a href="{{ route('fichas.index') }}"
               class="theme-text-primary font-medieval font-black text-sm hover:text-white transition flex items-center gap-3 group">
                <span class="text-xl group-hover:-translate-x-2 transition-transform">◀</span>
                <span class="tracking-widest">VOLTAR À VISUALIZAÇÃO DA FICHA</span>
            </a>
            <div class="flex gap-4">
                @if($ficha->user_id === Auth::id())
                    <a href="{{ route('fichas.edit', $ficha->id) }}" class="btn-neon">EDITAR DADOS</a>
                    @if(!$ficha->is_resgatada)
                        <button onclick="compartilharFicha({{ $ficha->id }})" class="btn-neon" style="border-color: #fbbf24; color: #fbbf24; box-shadow: 0 0 12px rgba(251,191,36,0.5);">
                            COMPARTILHAR
                        </button>
                    @endif
                @endif
                <button onclick="gerarPDF(this)" class="btn-neon flex items-center gap-2">
                    <span id="btn-text">GERAR PDF</span>
                </button>
            </div>
        </div>

        @if($ficha->is_resgatada && $ficha->originalUser)
            <div class="mb-4 p-2 bg-white/10 border border-white/20 rounded-lg text-center text-sm text-gray-300">
                <span class="font-bold text-white">Ficha Resgatada</span> — Criador original:
                <span class="theme-text-primary font-bold">{{ $ficha->originalUser->name }}</span>
                <span class="block text-[10px] text-gray-400 mt-1 uppercase tracking-widest">Cópia independente: alterações do criador não mudam a sua ficha, e as suas não mudam a dele.</span>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Coluna 1: Imagem, Status, Atributos -->
            <div class="space-y-6 animate-fadeInUp" style="animation-delay:0.1s">
                <div class="ark-panel !p-1 relative group overflow-hidden dna-overlay">
                    <div id="watermark-image-show" class="absolute inset-0 bg-cover bg-center opacity-20 pointer-events-none"
                         style="background-image: url('{{ asset('images/'.$watermarkFile) }}'); background-repeat: no-repeat; background-position: center;"></div>
                    @if($ficha->image)
                        <img src="{{ route('media.show', $ficha->image) }}" alt="{{ $ficha->name }}" decoding="async" class="w-full grayscale group-hover:grayscale-0 transition-all duration-700 group-hover:scale-105">
                    @else
                        <div class="w-full aspect-square bg-black/60 flex items-center justify-center">
                            <span class="text-gray-500 font-black tracking-tighter uppercase">Sem Registro de Aparência</span>
                        </div>
                    @endif
                    <div class="absolute bottom-4 left-4 right-4 bg-black/70 backdrop-blur-sm p-4 rounded-lg border" style="border-color:var(--theme-border)">
                        <span class="text-[10px] block theme-text-primary uppercase tracking-widest">Visual de Corpo</span>
                        <span class="text-xl font-medieval font-black text-white uppercase tracking-tighter">Aparência</span>
                    </div>
                </div>

                <div class="ark-panel !p-6">
                    <h3 class="text-sm font-medieval font-black mb-6 theme-text-primary uppercase tracking-widest border-b pb-3" style="border-color:var(--theme-border)">Status Vitais</h3>
                    <div class="grid grid-cols-1 gap-5">
                        @php $stats=['vida'=>['color'=>'text-emerald-400','label'=>'Vida'],'armadura'=>['color'=>'text-gray-300','label'=>'Armadura'],'determinacao'=>['color'=>'text-purple-400','label'=>'Determinação'],'folego'=>['color'=>'text-cyan-300','label'=>'Fôlego'],'resistencia'=>['color'=>'text-amber-400','label'=>'Resistência']]; @endphp
                        @foreach($stats as $key => $data)
                            <div class="flex justify-between items-end border-b border-white/10 pb-2">
                                <span class="text-xs font-black uppercase tracking-wider text-gray-400">{{ $data['label'] }}</span>
                                <span class="{{ $data['color'] }} font-medieval font-black text-3xl">{{ $ficha->$key ?? 0 }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="ark-panel !p-6">
                    <h3 class="text-sm font-medieval font-black mb-6 theme-text-primary uppercase tracking-widest border-b pb-3" style="border-color:var(--theme-border)">Atributos</h3>
                    <div class="atributos-container">
                        <img src="{{ asset('images/'.$atributosFile) }}" alt="Árvore de Atributos" class="atributos-imagem" loading="lazy" decoding="async">
                        <div class="atributo-bolha" style="top: {{ $posAtual['for']['top'] ?? 'auto' }}; left: {{ $posAtual['for']['left'] ?? 'auto' }};">
                            <span class="atributo-sigla">FOR</span>
                            <span class="atributo-valor">{{ $ficha->for ?? 0 }}</span>
                        </div>
                        <div class="atributo-bolha" style="top: {{ $posAtual['agi']['top'] ?? 'auto' }}; left: {{ $posAtual['agi']['left'] ?? 'auto' }};">
                            <span class="atributo-sigla">AGI</span>
                            <span class="atributo-valor">{{ $ficha->agi ?? 0 }}</span>
                        </div>
                        <div class="atributo-bolha" style="top: {{ $posAtual['int']['top'] ?? 'auto' }}; right: {{ $posAtual['int']['right'] ?? 'auto' }}; left: {{ $posAtual['int']['left'] ?? 'auto' }};">
                            <span class="atributo-sigla">INT</span>
                            <span class="atributo-valor">{{ $ficha->int ?? 0 }}</span>
                        </div>
                        <div class="atributo-bolha" style="bottom: {{ $posAtual['set']['bottom'] ?? 'auto' }}; left: {{ $posAtual['set']['left'] ?? 'auto' }}; top: {{ $posAtual['set']['top'] ?? 'auto' }};">
                            <span class="atributo-sigla">SET</span>
                            <span class="atributo-valor">{{ $ficha->set ?? 0 }}</span>
                        </div>
                        <div class="atributo-bolha" style="bottom: {{ $posAtual['vig']['bottom'] ?? 'auto' }}; right: {{ $posAtual['vig']['right'] ?? 'auto' }}; top: {{ $posAtual['vig']['top'] ?? 'auto' }}; left: {{ $posAtual['vig']['left'] ?? 'auto' }};">
                            <span class="atributo-sigla">VIG</span>
                            <span class="atributo-valor">{{ $ficha->vig ?? 0 }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Colunas 2 e 3: Detalhes -->
            <div class="lg:col-span-2 space-y-6 animate-fadeInUp" style="animation-delay:0.2s">
                <div class="ark-panel !p-8 relative overflow-hidden">
                    <div class="absolute top-0 right-0 p-6 opacity-5 text-8xl font-medieval font-black uppercase italic pointer-events-none">{{ $ficha->class_main }}</div>
                    <div class="flex flex-col md:flex-row justify-between items-start mb-6 relative gap-6">
                        <div>
                            <h1 class="text-6xl font-medieval font-black leading-none uppercase tracking-tighter ficha-nome-grad">{{ $ficha->name }}</h1>
                            @if($tituloPersonagem !== '')
                                <div class="ficha-titulo" title="Título do personagem">
                                    <span class="ficha-titulo-gem"></span><span class="ficha-titulo-txt">{{ $tituloPersonagem }}</span>
                                </div>
                            @endif
                            <p class="theme-text-primary tracking-[0.3em] font-bold uppercase mt-3 text-sm">{{ $ficha->class_sub }} · {{ $ficha->class_main }}</p>
                            <span class="ficha-fx-badge mt-3">{{ $tema['fx_label'] }}</span>
                            <p class="text-xs text-gray-400 mt-2 uppercase tracking-wider">Origem: {{ $ficha->class_main }} | Idade: {{ $ficha->age ?? '??' }} anos</p>
                        </div>
                        <div class="text-right border-l pl-8 min-w-[120px]" style="border-color:var(--theme-border)">
                            <span class="text-xs theme-text-primary block font-bold uppercase tracking-wider">NÍVEL</span>
                            <span class="text-7xl font-medieval font-black text-white">{{ $ficha->level }}</span>
                        </div>
                    </div>
                    <div x-data="{ expanded: false }" class="mt-4">
                        <div class="flex items-center justify-between border-b border-cyan-500/20 pb-2 mb-3">
                            <span class="text-[11px] theme-text-primary font-bold uppercase tracking-widest">Registro Histórico</span>
                            <button @click="expanded = !expanded" class="toggle-btn">
                                <svg x-show="!expanded" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                <svg x-show="expanded" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/></svg>
                            </button>
                        </div>
                        <div :class="expanded ? 'expanded' : 'collapsed'" class="collapse-container collapsed relative">
                            <div class="bg-black/40 p-5 rounded-lg border-l-4 leading-relaxed text-sm italic text-gray-300 whitespace-pre-line" style="border-left-color:var(--theme-primary)">{{ trim((string) $ficha->lore) ?: 'Nenhum registro de lore encontrado.' }}</div>
                        </div>
                    </div>
                </div>

                <!-- MUTAÇÕES -->
                <div class="ark-panel !p-6" x-data="{ expanded: false }">
                    <div class="flex items-center justify-between border-b pb-3 mb-5" style="border-color:var(--theme-border)">
                        <h3 class="text-lg font-medieval font-black theme-text-primary uppercase tracking-wider">Mutações</h3>
                        <div class="flex items-center gap-2">
                            <span class="text-[10px] theme-text-primary opacity-70">Genéticas</span>
                            <button @click="expanded = !expanded" class="toggle-btn">
                                <svg x-show="!expanded" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                <svg x-show="expanded" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/></svg>
                            </button>
                        </div>
                    </div>
                    <div :class="expanded ? 'expanded' : 'collapsed'" class="collapse-container collapsed">
                        <div class="space-y-4">
                            @forelse(($ficha->mutations ?? collect()) as $m)
                                <div class="bg-black/40 p-4 rounded-lg border border-white/10 hover:border-opacity-50 transition-all" style="border-color:var(--theme-border)">
                                    <div class="text-[10px] theme-text-primary font-bold uppercase tracking-wider">{{ $m->origin }}</div>
                                    <div class="font-medieval font-bold text-white uppercase text-base mt-1">{{ $m->name }}</div>
                                    <p class="text-xs text-gray-400 mt-2 leading-relaxed">{{ $m->description }}</p>
                                </div>
                            @empty
                                <p class="text-gray-500 italic text-sm text-center py-4">Nenhuma mutação registrada.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- BÔNUS -->
                <div class="ark-panel !p-6" x-data="{ expanded: false }">
                    <div class="flex items-center justify-between border-b pb-3 mb-5" style="border-color:var(--theme-border)">
                        <h3 class="text-lg font-medieval font-black theme-text-primary uppercase tracking-wider">Bônus</h3>
                        <div class="flex items-center gap-2">
                            <span class="text-[10px] theme-text-primary opacity-70">Incrementos</span>
                            <button @click="expanded = !expanded" class="toggle-btn">
                                <svg x-show="!expanded" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                <svg x-show="expanded" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/></svg>
                            </button>
                        </div>
                    </div>
                    <div :class="expanded ? 'expanded' : 'collapsed'" class="collapse-container collapsed">
                        <div class="space-y-3">
                            @forelse(($ficha->bonuses ?? collect()) as $b)
                                <div class="flex justify-between items-center bg-black/40 p-4 rounded-lg border" style="border-color:var(--theme-border)">
                                    <span class="text-sm uppercase font-bold text-gray-200">{{ $b->name }}</span>
                                    <span class="theme-text-primary font-medieval font-black text-xl">+{{ $b->value }}</span>
                                </div>
                            @empty
                                <p class="text-gray-500 italic text-sm text-center py-4">Nenhum bônus detectado.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- PODERES DE SOBREVIVENTE -->
                <div class="ark-panel !p-6" x-data="{ expanded: false }">
                    <div class="flex items-center justify-between border-b pb-3 mb-5" style="border-color:var(--theme-border)">
                        <h3 class="text-lg font-medieval font-black theme-text-primary uppercase tracking-wider">Poderes de Sobrevivente</h3>
                        <div class="flex items-center gap-2">
                            <span class="text-[10px] theme-text-primary opacity-70">Habilidades</span>
                            <button @click="expanded = !expanded" class="toggle-btn">
                                <svg x-show="!expanded" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                <svg x-show="expanded" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/></svg>
                            </button>
                        </div>
                    </div>
                    <div :class="expanded ? 'expanded' : 'collapsed'" class="collapse-container collapsed">
                        <div class="space-y-4">
                            @forelse(($ficha->survivorPowers ?? collect()) as $p)
                                <div class="bg-black/40 p-4 rounded-lg border" style="border-color:var(--theme-border)">
                                    <div class="font-medieval font-bold text-white uppercase text-base">{{ $p->name }}</div>
                                    <p class="text-xs text-gray-400 mt-2 leading-relaxed">{{ $p->description }}</p>
                                </div>
                            @empty
                                <p class="text-gray-500 italic text-sm text-center py-4">Sem poderes registrados.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- RITUAIS -->
                <div class="ark-panel !p-6" x-data="{ expanded: false }">
                    <div class="flex items-center justify-between border-b pb-3 mb-5" style="border-color:var(--theme-border)">
                        <h3 class="text-lg font-medieval font-black theme-text-primary uppercase tracking-wider">Rituais</h3>
                        <div class="flex items-center gap-2">
                            <span class="text-[10px] theme-text-primary opacity-70">Pactos</span>
                            <button @click="expanded = !expanded" class="toggle-btn">
                                <svg x-show="!expanded" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                <svg x-show="expanded" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/></svg>
                            </button>
                        </div>
                    </div>
                    <div :class="expanded ? 'expanded' : 'collapsed'" class="collapse-container collapsed">
                        <div class="space-y-4">
                            @forelse(($ficha->rituals ?? collect()) as $r)
                                <div class="bg-black/40 p-4 rounded-lg border" style="border-color:var(--theme-border)">
                                    <div class="flex items-center gap-2 mb-2">
                                        <span class="text-[8px] bg-red-900/60 text-red-200 px-2 py-0.5 rounded uppercase font-black tracking-wider">{{ $r->type ?? 'Protocolo' }}</span>
                                        <span class="font-medieval font-bold text-white uppercase text-base">{{ $r->name }}</span>
                                    </div>
                                    <p class="text-xs text-gray-400 mt-2 leading-relaxed">{{ $r->description }}</p>
                                </div>
                            @empty
                                <p class="text-gray-500 italic text-sm text-center py-4">Sem rituais manifestados.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- ARSENAL -->
                <div class="ark-panel !p-6" x-data="{ expanded: false }">
                    <div class="flex items-center justify-between border-b pb-3 mb-5" style="border-color:var(--theme-border)">
                        <h3 class="text-lg font-medieval font-black theme-text-primary uppercase tracking-wider">Arsenal</h3>
                        <div class="flex items-center gap-2">
                            <span class="text-[10px] theme-text-primary opacity-70">{{ count($armas) }} arma(s)</span>
                            @if(count($armas) > 2)
                                <button @click="expanded = !expanded" class="toggle-btn">
                                    <svg x-show="!expanded" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                    <svg x-show="expanded" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/></svg>
                                </button>
                            @endif
                        </div>
                    </div>
                    <div :class="expanded ? 'expanded' : '{{ count($armas) > 2 ? 'collapsed-inventory' : 'expanded' }}'" class="collapse-container {{ count($armas) > 2 ? 'collapsed-inventory' : 'expanded' }}">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @forelse($armas as $i => $arma)
                                @include('fichas._arma_card', ['arma' => $arma, 'i' => $i])
                            @empty
                                <p class="text-gray-500 italic text-sm text-center py-4 md:col-span-2">Nenhuma arma no arsenal.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Inventário -->
                <div class="ark-panel !p-6" x-data="{ expanded: false }">
                    <div class="flex items-center justify-between border-b pb-3 mb-5" style="border-color:var(--theme-border)">
                        <h3 class="text-lg font-medieval font-black theme-text-primary uppercase tracking-wider">Inventário</h3>
                        <div class="flex items-center gap-2">
                            <span class="text-[10px] theme-text-primary opacity-70">Carga</span>
                            <button @click="expanded = !expanded" class="toggle-btn">
                                <svg x-show="!expanded" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                <svg x-show="expanded" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/></svg>
                            </button>
                        </div>
                    </div>
                    <div :class="expanded ? 'expanded' : 'collapsed-inventory'" class="collapse-container collapsed-inventory">
                        {{-- Sem espaços entre a tag e o conteúdo: evita o recuo/centralização do texto --}}
                        <pre class="inventario-texto text-gray-300 bg-black/40 rounded-lg border shadow-inner" style="border-color:var(--theme-border)">{{ $inventarioTexto !== '' ? $inventarioTexto : 'NENHUM EQUIPAMENTO REGISTRADO.' }}</pre>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Compartilhar / resgatar --}}
    @include('fichas._share')

    {{-- PDF (páginas ocultas + gerador; bibliotecas carregadas sob demanda) --}}
    @include('fichas._pdf')

    {{-- Botão voltar ao topo --}}
    <div class="fixed bottom-6 right-6 no-print z-50">
        <button onclick="window.scrollTo({top:0,behavior:'smooth'})"
                class="bg-black/80 p-4 rounded-full shadow-[0_0_20px_var(--theme-glow)] transition-all hover:scale-110 border"
                style="border-color:var(--theme-primary);color:var(--theme-primary)">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
            </svg>
        </button>
    </div>
</x-app-layout>
