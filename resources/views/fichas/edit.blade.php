<x-app-layout>
    @php
        $tema = \App\Support\ArkTheme::for($ficha->class_sub, $ficha->class_main);
    @endphp
    <div class="fixed inset-0 -z-10">
        <img id="bg-image" src="{{ $ficha->background_image ? route('media.show', $ficha->background_image) : asset('images/'.$tema['fundo_create']) }}" alt="" class="w-full h-full object-cover opacity-40" decoding="async">
        <div class="absolute inset-0 bg-black/60"></div>
    </div>

    <x-ficha-fx :tema="$tema" />

    <style>
        .font-medieval { font-family: 'Cinzel', serif; }

        :root { {!! \App\Support\ArkTheme::cssVars($tema) !!} }

        .theme-text-primary { color: var(--theme-primary); }
        .theme-border-primary { border-color: var(--theme-primary); }
        .theme-bg-panel { background-color: var(--theme-panel-bg); }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fadeInUp { animation: fadeInUp 0.5s cubic-bezier(0.2, 0.9, 0.4, 1.1) forwards; opacity: 0; }

        .ark-panel {
            @apply bg-black/40 backdrop-blur-md shadow-xl;
            border: 1px solid var(--theme-border);
            clip-path: polygon(0 0, 98% 0, 100% 4%, 100% 100%, 2% 100%, 0 96%);
            transition: all 0.3s ease;
        }

        .ark-input {
            @apply bg-black/60 border border-cyan-500/30 text-white rounded-sm px-4 py-2.5 transition-all duration-300 font-mono text-sm;
        }
        .ark-input:focus {
            @apply border-cyan-400 shadow-[0_0_15px_rgba(0,242,255,0.3)] outline-none bg-black/80;
        }

        .btn-neon {
            @apply relative px-6 py-2.5 text-sm font-black uppercase tracking-[0.2em] rounded-md transition-all duration-300 overflow-hidden;
            background: rgba(0,0,0,0.7);
            border: 1px solid var(--theme-primary);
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

        .btn-cancel {
            @apply relative px-6 py-2.5 text-sm font-black uppercase tracking-[0.2em] rounded-md transition-all duration-300;
            background: rgba(0,0,0,0.7);
            border: 1px solid rgba(239, 68, 68, 0.5);
            padding: 10px 20px;
            border-radius: 20px;
            color: #f87171;
            box-shadow: 0 0 8px rgba(239,68,68,0.3);
        }
        .btn-cancel:hover {
            background: #dc2626;
            color: white;
            border-color: #ef4444;
            box-shadow: 0 0 20px #ef4444;
            transform: translateY(-2px);
        }

        .dynamic-scroll-container {
            max-height: 400px;
            overflow-y: auto;
            padding-right: 5px;
        }
        .dynamic-scroll-container::-webkit-scrollbar {
            width: 5px;
        }
        .dynamic-scroll-container::-webkit-scrollbar-track {
            background: #1a1a1a;
            border-radius: 10px;
        }
        .dynamic-scroll-container::-webkit-scrollbar-thumb {
            background: var(--theme-primary);
            border-radius: 10px;
        }

        .dna-overlay {
            position: relative;
            overflow: hidden;
        }
        .dna-overlay::after {
            content: '';
            position: absolute;
            inset: 0;
            background: repeating-linear-gradient(
                45deg,
                transparent,
                transparent 10px,
                rgba(0, 242, 255, 0.05) 10px,
                rgba(0, 242, 255, 0.05) 20px
            );
            background-size: 200% 200%;
            animation: dnaWave 6s ease-in-out infinite alternate;
            pointer-events: none;
            mix-blend-mode: overlay;
        }
        @keyframes dnaWave {
            0% { background-position: 0% 0%; }
            100% { background-position: 100% 100%; }
        }
        /* ================= RESPONSIVO ADICIONAL — FICHAS/EDIT ================= */

@media (max-width: 1080px) {
    .relative.py-12.px-6 { padding: 1.5rem 1.25rem !important; }
    .ark-panel { border-radius: 12px; }
    .ark-panel.\!p-8, .ark-panel.\!p-6, .ark-panel.\!p-4 { padding: 1.25rem !important; }
    h2.text-5xl { font-size: 2.5rem !important; }
}

@media (max-width: 760px) {
    .relative.py-12.px-6 { padding: 1rem !important; }
    .ark-panel.\!p-8, .ark-panel.\!p-6, .ark-panel.\!p-4 { padding: 1rem !important; }
    h2.text-5xl { font-size: 2rem !important; }
    .btn-neon, .btn-cancel { padding: 9px 16px !important; font-size: 0.75rem !important; letter-spacing: 0.15em !important; }
    .flex.flex-wrap.justify-between { gap: 12px !important; }

    .ark-panel img.h-48 { height: 200px !important; }
    .ark-panel img.h-32 { height: 120px !important; }

    input[name="name"].ark-input.\!text-2xl,
    input[name="level"].ark-input.\!text-2xl { font-size: 1.25rem !important; }

    .ark-panel .grid-cols-5 { gap: 6px !important; }
    .ark-panel .grid-cols-5 input { padding: 6px 4px !important; font-size: 0.9rem !important; }
    .ark-panel .grid-cols-5 label { font-size: 8px !important; }
}

@media (max-width: 480px) {
    .ark-panel.\!p-8, .ark-panel.\!p-6, .ark-panel.\!p-4 { padding: 0.85rem !important; }
    h2.text-5xl { font-size: 1.5rem !important; }

    .btn-neon, .btn-cancel { padding: 8px 14px !important; font-size: 0.65rem !important; letter-spacing: 0.1em !important; }

    input[name="name"].ark-input.\!text-2xl,
    input[name="level"].ark-input.\!text-2xl { font-size: 1.1rem !important; padding: 0.5rem 0.6rem !important; }

    .ark-panel img.h-48 { height: 160px !important; }
    .ark-panel img.h-32 { height: 100px !important; }

    .ark-panel .grid-cols-5 input { font-size: 0.8rem !important; padding: 4px 2px !important; }

    #mutations-container > div,
    #rituals-container > div,
    #bonuses-container > div,
    #powers-container > div { padding: 8px !important; gap: 6px !important; }

    .ark-input { font-size: 0.75rem !important; padding: 0.5rem 0.6rem !important; }
    textarea.ark-input { font-size: 0.7rem !important; }
}

@media (max-width: 300px) {
    h2.text-5xl { font-size: 1.15rem !important; }
    .btn-neon, .btn-cancel { padding: 6px 10px !important; font-size: 0.55rem !important; letter-spacing: 0.05em !important; }
    .ark-panel.\!p-8, .ark-panel.\!p-6, .ark-panel.\!p-4 { padding: 0.6rem !important; }
    .ark-input { font-size: 0.7rem !important; }
    .ark-panel .grid-cols-5 input { font-size: 0.7rem !important; }
}
    </style>

    <div class="ficha-themed relative py-12 px-6 max-w-7xl mx-auto" data-pec="{{ $tema['slug'] }}" id="ficha-edit-root">
        <form action="{{ route('fichas.update', $ficha->id) }}" method="POST" enctype="multipart/form-data" id="edit-character-form">
            @csrf @method('PUT')

            <div class="flex flex-wrap justify-between items-end gap-4 mb-10 border-b pb-6 animate-fadeInUp" style="border-color: var(--theme-border)">
                <div>
                    <h2 class="text-5xl font-medieval font-black text-white uppercase tracking-tighter italic">Editar Ficha</h2>
                    <p class="theme-text-primary font-bold uppercase tracking-widest text-xs mt-2">Sincronizando: {{ $ficha->name }}</p>
                </div>
                <div class="flex gap-4">
                    <a href="{{ route('fichas.index') }}" class="btn-cancel">CANCELAR</a>
                    <button type="submit" class="btn-neon">SALVAR ALTERAÇÕES</button>
                </div>
            </div>

            @if ($errors->any())
                <div class="bg-red-500/20 border border-red-500 p-4 rounded mb-6 animate-fadeInUp">
                    <ul class="list-disc list-inside text-red-300 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <div class="space-y-6 animate-fadeInUp" style="animation-delay: 0.1s">
                    <div class="ark-panel !p-4 relative overflow-hidden dna-overlay">
                        <div id="watermark-image-edit" class="absolute inset-0 bg-cover bg-center opacity-20 pointer-events-none" 
                             style="background-image: url('{{ asset('images/'.$tema['watermark']) }}'); background-repeat: no-repeat; background-position: center;"></div>
                        <label class="text-[10px] font-medieval font-black theme-text-primary block mb-3 uppercase tracking-widest">Pele (IMG)</label>
                       @if($ficha->image)
                        <img src="{{ route('media.show', $ficha->image) }}" class="w-full h-48 object-cover rounded-lg mb-4 border" style="border-color: var(--theme-border)">
                       @endif
                        <input type="file" name="image" class="w-full text-xs text-gray-400 ark-input">
                    </div>

                    {{-- ============ TEMA DE FUNDO ============ --}}
                    <div class="ark-panel !p-4">
                       <label class="text-[10px] font-medieval font-black theme-text-primary block mb-3 uppercase tracking-widest">Tema de Fundo</label>
                       @if($ficha->background_image)
                           <img src="{{ route('media.show', $ficha->background_image) }}" class="w-full h-32 object-cover rounded-lg mb-3 border" style="border-color: var(--theme-border)">
                       @endif
                       {{-- FORMATOS ACEITOS: JPG, JPEG, PNG, WEBP, GIF, BMP --}}
                       <input type="file" name="background_image" id="background-image-edit-input" hidden
                              accept=".png,.jpg,.jpeg,.webp,.gif,.bmp,image/png,image/jpeg,image/webp,image/gif,image/bmp">
                       <button type="button" onclick="document.getElementById('background-image-edit-input').click()" class="btn-neon !text-[10px] !px-4 !py-2 w-full">
                           Definir Tema de Fundo
                       </button>

                       {{-- AVISO: formatos e tamanhos aceitos --}}
                       <div class="mt-3 text-[10px] text-gray-400 leading-relaxed border-l-2 border-cyan-500/40 pl-3">
                           <p><span class="font-bold text-cyan-300 uppercase tracking-widest">Formatos aceitos:</span> JPG · JPEG · PNG · WEBP · GIF · BMP</p>
                           <p class="mt-1"><span class="font-bold text-cyan-300 uppercase tracking-widest">Tamanho:</span> entre <span class="text-white">10 KB</span> e <span class="text-white">8 MB</span></p>
                       </div>

                       {{-- Erro de validação client-side --}}
                       <p id="background-error" class="hidden mt-3 text-[10px] text-red-300 uppercase tracking-widest bg-red-500/10 border border-red-500/40 rounded px-3 py-2"></p>

                       <p id="background-theme-edit-status" class="text-[10px] text-gray-400 mt-3 uppercase tracking-widest">
                           {{ $ficha->background_image ? 'Tema personalizado ativo.' : 'Tema padrão automático por origem/peculiaridade.' }}
                       </p>
                       <label class="flex items-center gap-2 mt-3 text-[10px] text-red-300 uppercase tracking-widest">
                           <input type="checkbox" name="remove_background_image" id="remove-background-image" value="1" class="rounded border-red-400/50 bg-black/40">
                           Remover tema personalizado
                       </label>
                    </div>

                    <div class="ark-panel !p-6">
                        <h3 class="text-sm font-medieval font-black mb-6 theme-text-primary uppercase text-center border-b pb-3" style="border-color: var(--theme-border)">Atributos</h3>
                        <div class="grid grid-cols-5 gap-3">
                            @foreach(['agi','for','int','set','vig'] as $at)
                                <div class="text-center">
                                    <label class="text-[10px] font-medieval font-black theme-text-primary/70 uppercase">{{ strtoupper($at) }}</label>
                                    <input type="number" name="{{ $at }}" value="{{ $ficha->$at }}" class="w-full bg-black/50 border rounded text-white text-center p-2 font-bold" style="border-color: var(--theme-border)">
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="ark-panel !p-6">
                        <h3 class="text-sm font-medieval font-black mb-5 theme-text-primary uppercase text-center border-b pb-3" style="border-color: var(--theme-border)">Status Vitais</h3>
                        <div class="grid grid-cols-2 gap-4">
                            @foreach(['vida', 'armadura', 'determinacao', 'folego', 'resistencia'] as $stat)
                                <div>
                                    <label class="text-[9px] font-black text-gray-400 uppercase">{{ $stat }}</label>
                                    <input type="number" name="{{ $stat }}" value="{{ $ficha->$stat }}" class="ark-input w-full !py-2">
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-2 space-y-6 animate-fadeInUp" style="animation-delay: 0.2s">
                    <div class="ark-panel !p-6 grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div class="md:col-span-3">
                            <label class="text-[10px] font-medieval font-black theme-text-primary uppercase">Designação do Sobrevivente</label>
                            <input type="text" name="name" value="{{ old('name', $ficha->name) }}" class="ark-input w-full !text-2xl font-medieval font-black uppercase">
                        </div>
                        <div>
                            <label class="text-[10px] font-medieval font-black theme-text-primary uppercase text-center block">Nível</label>
                            <input type="number" name="level" value="{{ old('level', $ficha->level) }}" class="ark-input w-full !text-2xl text-center font-medieval font-black">
                        </div>
                        <div class="md:col-span-3">
                            <label class="text-[10px] font-medieval font-black theme-text-primary uppercase">Título do Personagem <span class="text-gray-500 normal-case tracking-normal">(opcional)</span></label>
                            <input type="text" name="titulo" id="titulo-input" maxlength="80" value="{{ old('titulo', $ficha->titulo) }}" placeholder='Ex: "Domador de Feras"' class="ark-input w-full font-medieval font-bold uppercase tracking-widest">
                            <p class="text-[9px] text-gray-500 mt-1 uppercase tracking-widest">Aparece abaixo do nome, no visor do Cristal — e no PDF.</p>
                        </div>
                        <div>
                            <label class="text-[10px] font-medieval font-black theme-text-primary uppercase text-center block">Idade</label>
                            <input type="number" name="age" value="{{ old('age', $ficha->age) }}" class="ark-input w-full text-center font-medieval font-black">
                        </div>
                        <div class="md:col-span-4">
                            <div class="ficha-titulo" id="titulo-preview" @if(!$ficha->titulo) style="display:none" @endif>
                                <span class="ficha-titulo-gem"></span><span class="ficha-titulo-txt" id="titulo-preview-txt">{{ $ficha->titulo }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="ark-panel !p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="text-[10px] font-medieval font-black theme-text-primary uppercase">ORIGEM</label>
                            <select name="class_main" id="class_main_edit" onchange="updateAll()" class="ark-input w-full !py-3">
                                <option value="Humano" {{ $ficha->class_main == 'Humano' ? 'selected' : '' }}>Humano</option>
                                <option value="Morto-Vivo" {{ $ficha->class_main == 'Morto-Vivo' ? 'selected' : '' }}>Morto-Vivo</option>
                                <option value="Meio-Humano" {{ $ficha->class_main == 'Meio-Humano' ? 'selected' : '' }}>Meio-Humano</option>
                                <option value="Místico" {{ $ficha->class_main == 'Místico' ? 'selected' : '' }}>Místico</option>
                                <option value="Gládio" {{ $ficha->class_main == 'Gládio' ? 'selected' : '' }}>Gládio</option>
                                <option value="Iberos" {{ $ficha->class_main == 'Iberos' ? 'selected' : '' }}>Iberos</option>
                                <option value="Orc" {{ $ficha->class_main == 'Orc' ? 'selected' : '' }}>Orc</option>
                                <option value="Fungo" {{ $ficha->class_main == 'Fungo' ? 'selected' : '' }}>Fungo</option>
                                <option value="Escarlate" {{ $ficha->class_main == 'Escarlate' ? 'selected' : '' }}>Escarlate</option>
                                <option value="Bandidos" {{ $ficha->class_main == 'Bandidos' ? 'selected' : '' }}>Bandidos</option>
                                <option value="Tormenta" {{ $ficha->class_main == 'Tormenta' ? 'selected' : '' }}>Tormenta</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-[10px] font-medieval font-black theme-text-primary uppercase">PECULIARIDADE</label>
                            <select name="class_sub" id="class_sub_edit" onchange="updateAll()" class="ark-input w-full !py-3">
                                <option value="Padrão" {{ $ficha->class_sub == 'Padrão' ? 'selected' : '' }}>Padrão</option>
                                <option value="Caribidis" {{ $ficha->class_sub == 'Caribidis' ? 'selected' : '' }}>Caribidis</option>
                                <option value="Pandora" {{ $ficha->class_sub == 'Pandora' ? 'selected' : '' }}>Pandora</option>
                                <option value="Pandemônio" {{ $ficha->class_sub == 'Pandemônio' ? 'selected' : '' }}>Pandemônio</option>
                                <option value="Argana" {{ $ficha->class_sub == 'Argana' ? 'selected' : '' }}>Argana</option>
                                <option value="Cabibis" {{ $ficha->class_sub == 'Cabibis' ? 'selected' : '' }}>Cabibis</option>
                                <option value="Hades" {{ $ficha->class_sub == 'Hades' ? 'selected' : '' }}>Hades</option>
                                <option value="Abismo" {{ $ficha->class_sub == 'Abismo' ? 'selected' : '' }}>Abismo</option>
                                <option value="Hipnos" {{ $ficha->class_sub == 'Hipnos' ? 'selected' : '' }}>Hipnos</option>
                            </select>
                        </div>
                    </div>

                    {{-- MUTAÇÕES --}}
                    <div class="ark-panel !p-6">
                        <div class="flex flex-wrap justify-between items-center gap-2 mb-4 border-b pb-3" style="border-color: var(--theme-border)">
                            <h3 class="text-lg font-medieval font-black theme-text-primary uppercase italic">Mutações</h3>
                            <button type="button" onclick="addField('mutations', 'mutations-container')" class="text-[10px] bg-opacity-20 px-3 py-1 rounded font-bold transition-all border theme-text-primary" style="background-color: var(--theme-panel-bg); border-color: var(--theme-border)">+ ADICIONAR</button>
                        </div>
                        <div id="mutations-container" class="dynamic-scroll-container space-y-3">
                            @forelse($ficha->mutations ?? [] as $i => $m)
                                <div class="grid grid-cols-1 md:grid-cols-4 gap-2 bg-black/40 p-3 rounded-lg relative border" style="border-color: var(--theme-border)">
                                    <input type="text" name="mutations[{{$i}}][origin]" value="{{ $m->origin }}" class="ark-input text-[10px]" placeholder="ORIGEM">
                                    <input type="text" name="mutations[{{$i}}][name]" value="{{ $m->name }}" class="ark-input md:col-span-2 font-bold theme-text-primary" placeholder="NOME DA MUTAÇÃO">
                                    <textarea name="mutations[{{$i}}][description]" class="ark-input md:col-span-4 text-xs h-12 italic text-gray-400">{{ $m->description }}</textarea>
                                    <button type="button" onclick="this.parentElement.remove()" class="absolute -right-2 -top-2 bg-red-600 text-white rounded-full w-5 h-5 text-[10px] flex items-center justify-center shadow-lg hover:scale-110 transition">✕</button>
                                </div>
                            @empty
                                <p class="text-gray-500 text-xs text-center py-2">Nenhuma mutação registrada.</p>
                            @endforelse
                        </div>
                    </div>

                    {{-- RITUAIS E PACTOS --}}
                    <div class="ark-panel !p-6">
                        <div class="flex flex-wrap justify-between items-center gap-2 mb-4 border-b pb-3" style="border-color: var(--theme-border)">
                            <h3 class="text-lg font-medieval font-black theme-text-primary uppercase italic">Rituais e Pactos</h3>
                            <button type="button" onclick="addField('rituals', 'rituals-container')" class="text-[10px] bg-opacity-20 px-3 py-1 rounded font-bold transition-all border theme-text-primary" style="background-color: var(--theme-panel-bg); border-color: var(--theme-border)">+ NOVO REGISTRO</button>
                        </div>
                        <div id="rituals-container" class="dynamic-scroll-container space-y-3">
                            @forelse($ficha->rituals ?? [] as $i => $r)
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-2 bg-black/40 p-3 rounded-lg relative border" style="border-color: var(--theme-border)">
                                    <select name="rituals[{{$i}}][type]" class="ark-input text-[10px] font-black uppercase">
                                        <option value="ritual" {{ $r->type == 'ritual' ? 'selected' : '' }}>RITUAL</option>
                                        <option value="pacto" {{ $r->type == 'pacto' ? 'selected' : '' }}>PACTO</option>
                                        <option value="conjuracao" {{ $r->type == 'conjuracao' ? 'selected' : '' }}>CONJURAÇÃO</option>
                                    </select>
                                    <input type="text" name="rituals[{{$i}}][name]" value="{{ $r->name }}" class="ark-input md:col-span-2 font-bold uppercase" placeholder="NOME">
                                    <textarea name="rituals[{{$i}}][description]" class="ark-input md:col-span-3 text-xs h-10 italic text-gray-400">{{ $r->description }}</textarea>
                                    <button type="button" onclick="this.parentElement.remove()" class="absolute -right-2 -top-2 bg-red-600 text-white rounded-full w-5 h-5 text-[10px] flex items-center justify-center shadow-lg hover:scale-110 transition">✕</button>
                                </div>
                            @empty
                                <p class="text-gray-500 text-xs text-center py-2">Nenhum ritual registrado.</p>
                            @endforelse
                        </div>
                    </div>

                    {{-- Bônus e Poderes --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="ark-panel !p-6">
                            <div class="flex justify-between items-center mb-3">
                                <h3 class="text-base font-medieval font-black theme-text-primary uppercase tracking-tighter">Bônus</h3>
                                <button type="button" onclick="addField('bonuses', 'bonuses-container')" class="text-[9px] bg-opacity-10 px-2 py-0.5 rounded border theme-text-primary" style="border-color: var(--theme-border)">+ ADD</button>
                            </div>
                            <div id="bonuses-container" class="dynamic-scroll-container space-y-2">
                                @forelse($ficha->bonuses ?? [] as $i => $b)
                                    <div class="bg-black/40 p-2 rounded relative border" style="border-color: var(--theme-border)">
                                        <input type="text" name="bonuses[{{$i}}][name]" value="{{ $b->name }}" class="ark-input w-full text-[10px] font-bold mb-1 theme-text-primary" placeholder="NOME">
                                        <input type="number" name="bonuses[{{$i}}][value]" value="{{ $b->value }}" class="ark-input w-full text-[10px]" placeholder="VALOR (ex: +5)">
                                        <button type="button" onclick="this.parentElement.remove()" class="absolute -right-1 -top-1 bg-red-600 text-white rounded-full w-4 h-4 text-[8px] flex items-center justify-center hover:scale-110 transition">✕</button>
                                    </div>
                                @empty
                                    <p class="text-gray-500 text-xs text-center py-2">Nenhum bônus registrado.</p>
                                @endforelse
                            </div>
                        </div>

                        <div class="ark-panel !p-6">
                            <div class="flex justify-between items-center mb-3">
                                <h3 class="text-base font-medieval font-black theme-text-primary uppercase tracking-tighter">Poderes de Sobrevivente</h3>
                                <button type="button" onclick="addField('powers', 'powers-container')" class="text-[9px] bg-opacity-10 px-2 py-0.5 rounded border theme-text-primary" style="border-color: var(--theme-border)">+ ADD</button>
                            </div>
                            <div id="powers-container" class="dynamic-scroll-container space-y-2">
                                @forelse($ficha->survivorPowers ?? [] as $i => $p)
                                    <div class="bg-black/40 p-2 rounded relative border" style="border-color: var(--theme-border)">
                                        <input type="text" name="powers[{{$i}}][name]" value="{{ $p->name }}" class="ark-input w-full text-xs font-bold mb-1 theme-text-primary uppercase" placeholder="NOME">
                                        <textarea name="powers[{{$i}}][description]" class="ark-input w-full text-[10px] h-10 italic text-gray-400">{{ $p->description }}</textarea>
                                        <button type="button" onclick="this.parentElement.remove()" class="absolute -right-1 -top-1 bg-red-600 text-white rounded-full w-4 h-4 text-[8px] flex items-center justify-center hover:scale-110 transition">✕</button>
                                    </div>
                                @empty
                                    <p class="text-gray-500 text-xs text-center py-2">Nenhum poder registrado.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    {{-- ARSENAL (armas) --}}
                    @include('fichas._arsenal_editor', ['armas' => $ficha->armas])

                    {{-- Lore e Inventário --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="ark-panel !p-6">
                            <label class="text-[10px] font-medieval font-black theme-text-primary uppercase block mb-2">Histórico (Lore)</label>
                            <textarea name="lore" class="ark-input w-full h-40 text-sm italic leading-relaxed">{{ old('lore', $ficha->lore) }}</textarea>
                        </div>
                        <div class="ark-panel !p-6">
                            <label class="text-[10px] font-medieval font-black theme-text-primary uppercase block mb-2">Inventário</label>
                            <textarea name="inventario" class="ark-input inventario-input w-full h-40 font-mono text-xs text-gray-300" placeholder="Itens, recursos, munição...">{{ old('inventario', $ficha->inventario_texto) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        // Mapas vindos do servidor (app/Support/ArkTheme.php) — nomes de arquivo corretos
        const ARK_TEMAS = @json(\App\Support\ArkTheme::jsMap());
        const themeColors = ARK_TEMAS.peculiaridades;
        const backgroundByOrigin = ARK_TEMAS.fundoCreateOrigem;
        const watermarkByOrigin = ARK_TEMAS.watermarkOrigem;

        function setThemeEdit(t) {
            const r = document.documentElement.style;
            r.setProperty('--theme-primary', t.primary);
            r.setProperty('--theme-secondary', t.secondary);
            r.setProperty('--theme-accent', t.accent);
            r.setProperty('--theme-deep', t.deep);
            r.setProperty('--theme-soft', t.soft);
            r.setProperty('--theme-glow', t.primary + '80');
            r.setProperty('--theme-border', t.primary + '40');
            r.setProperty('--theme-panel-bg', t.primary + '0d');
            const root = document.getElementById('ficha-edit-root');
            if (root) root.dataset.pec = t.slug;
            if (window.ArkFx && document.querySelector('.ark-fx')?.dataset.fx !== t.fx) window.ArkFx.set(t.fx, t);
        }

        function setBackgroundEdit(image) {
            const bg = document.getElementById('bg-image');
            if (bg) bg.src = `{{ asset('images/') }}/${image}`;
        }

        function setBackgroundEditFromUrl(imageUrl) {
            const bg = document.getElementById('bg-image');
            if (bg) bg.src = imageUrl;
        }

        function setWatermarkEdit(image) {
            const wm = document.getElementById('watermark-image-edit');
            if (wm) wm.style.backgroundImage = `url('{{ asset('images/') }}/${image}')`;
        }

        function updateAll() {
            const origin = document.getElementById('class_main_edit').value;
            const peculiaridade = document.getElementById('class_sub_edit').value;
            const t = themeColors[peculiaridade] || themeColors['Padrão'];

            // Cores e efeitos sempre acompanham a peculiaridade
            setThemeEdit(t);
            setWatermarkEdit(t.watermark || 'watermark_pegada.png');

            // O fundo só troca se não houver tema personalizado
            if (customBackgroundActive) return;
            setBackgroundEdit(backgroundByOrigin[origin] || t.fundo_create || 'fundo_create_padrao.png');
        }

        // Pré-visualização do título
        (function () {
            const inp = document.getElementById('titulo-input');
            const box = document.getElementById('titulo-preview');
            const txt = document.getElementById('titulo-preview-txt');
            if (!inp) return;
            inp.addEventListener('input', () => {
                const v = inp.value.trim();
                txt.textContent = v;
                box.style.display = v ? '' : 'none';
            });
        })();

        document.addEventListener('DOMContentLoaded', updateAll);

        const backgroundImageEditInput = document.getElementById('background-image-edit-input');
        const backgroundThemeEditStatus = document.getElementById('background-theme-edit-status');
        const removeBackgroundCheckbox = document.getElementById('remove-background-image');
        const backgroundErrorEl = document.getElementById('background-error');
        let customBackgroundActive = {{ $ficha->background_image ? 'true' : 'false' }};

        // ========== VALIDAÇÃO CLIENT-SIDE DO TEMA DE FUNDO ==========
        const BG_MIN_BYTES = 10 * 1024;         // 10 KB
        const BG_MAX_BYTES = 8 * 1024 * 1024;   // 8 MB
        const BG_ALLOWED_MIMES = ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/bmp'];
        const BG_ALLOWED_EXTS  = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'bmp'];

        function formatBytes(bytes) {
            if (bytes >= 1024 * 1024) return (bytes / 1024 / 1024).toFixed(2) + ' MB';
            return (bytes / 1024).toFixed(1) + ' KB';
        }

        function validateBackgroundFile(file) {
            const ext = (file.name.split('.').pop() || '').toLowerCase();
            const typeOk = BG_ALLOWED_MIMES.includes(file.type) || BG_ALLOWED_EXTS.includes(ext);
            if (!typeOk) {
                return `Formato não suportado. Aceitos: JPG, JPEG, PNG, WEBP, GIF, BMP.`;
            }
            if (file.size < BG_MIN_BYTES) {
                return `Imagem muito pequena (${formatBytes(file.size)}). Mínimo: 10 KB.`;
            }
            if (file.size > BG_MAX_BYTES) {
                return `Imagem muito grande (${formatBytes(file.size)}). Máximo: 8 MB.`;
            }
            return null;
        }

        function showBackgroundError(msg) {
            backgroundErrorEl.textContent = '⚠ ' + msg;
            backgroundErrorEl.classList.remove('hidden');
        }

        function clearBackgroundError() {
            backgroundErrorEl.textContent = '';
            backgroundErrorEl.classList.add('hidden');
        }

        backgroundImageEditInput.addEventListener('change', (e) => {
            const [file] = e.target.files;
            if (!file) return;

            const error = validateBackgroundFile(file);
            if (error) {
                showBackgroundError(error);
                backgroundImageEditInput.value = '';
                customBackgroundActive = {{ $ficha->background_image ? 'true' : 'false' }};
                return;
            }

            clearBackgroundError();
            customBackgroundActive = true;
            removeBackgroundCheckbox.checked = false;
            setBackgroundEditFromUrl(URL.createObjectURL(file));
            backgroundThemeEditStatus.textContent = `Novo tema personalizado selecionado: ${file.name} (${formatBytes(file.size)})`;
        });

        removeBackgroundCheckbox.addEventListener('change', () => {
            if (removeBackgroundCheckbox.checked) {
                customBackgroundActive = false;
                backgroundImageEditInput.value = '';
                backgroundThemeEditStatus.textContent = 'Tema personalizado será removido ao salvar.';
                clearBackgroundError();
                updateAll();
                return;
            }

            customBackgroundActive = {{ $ficha->background_image ? 'true' : 'false' }};
            backgroundThemeEditStatus.textContent = customBackgroundActive
                ? 'Tema personalizado ativo.'
                : 'Tema padrão automático por origem/peculiaridade.';
        });

        // ========== ADICIONAR CAMPOS ==========
        let counts = {
            mutations: {{ optional($ficha->mutations)->count() ?? 0 }},
            rituals: {{ optional($ficha->rituals)->count() ?? 0 }},
            bonuses: {{ optional($ficha->bonuses)->count() ?? 0 }},
            powers: {{ optional($ficha->survivorPowers)->count() ?? 0 }}
        };

        function addField(type, containerId) {
            const i = counts[type]++;
            const container = document.getElementById(containerId);
            let html = '';

            if(type === 'mutations') {
                html = `<div class="grid grid-cols-1 md:grid-cols-4 gap-2 bg-black/40 p-3 rounded-lg relative border animate-slideDown" style="border-color: var(--theme-border)">
                    <input type="text" name="mutations[${i}][origin]" class="ark-input text-[10px]" placeholder="ORIGEM">
                    <input type="text" name="mutations[${i}][name]" class="ark-input md:col-span-2 font-bold theme-text-primary" placeholder="NOVA MUTAÇÃO">
                    <textarea name="mutations[${i}][description]" class="ark-input md:col-span-4 text-xs h-12 italic" placeholder="EFEITOS..."></textarea>
                    <button type="button" onclick="this.parentElement.remove()" class="absolute -right-2 -top-2 bg-red-600 text-white rounded-full w-5 h-5 text-[10px] flex items-center justify-center shadow-lg hover:scale-110 transition">✕</button>
                </div>`;
            } else if(type === 'rituals') {
                html = `<div class="grid grid-cols-1 md:grid-cols-3 gap-2 bg-black/40 p-3 rounded-lg relative border animate-slideDown" style="border-color: var(--theme-border)">
                    <select name="rituals[${i}][type]" class="ark-input text-[10px] font-black uppercase">
                        <option value="ritual">RITUAL</option>
                        <option value="pacto">PACTO</option>
                        <option value="conjuracao">CONJURAÇÃO</option>
                    </select>
                    <input type="text" name="rituals[${i}][name]" class="ark-input md:col-span-2 font-bold uppercase" placeholder="NOME">
                    <textarea name="rituals[${i}][description]" class="ark-input md:col-span-3 text-xs h-10 italic" placeholder="DESCRIÇÃO..."></textarea>
                    <button type="button" onclick="this.parentElement.remove()" class="absolute -right-2 -top-2 bg-red-600 text-white rounded-full w-5 h-5 text-[10px] flex items-center justify-center shadow-lg hover:scale-110 transition">✕</button>
                </div>`;
            } else if(type === 'bonuses') {
                html = `<div class="bg-black/40 p-2 rounded relative border animate-slideDown" style="border-color: var(--theme-border)">
                    <input type="text" name="bonuses[${i}][name]" class="ark-input w-full text-[10px] font-bold mb-1 theme-text-primary" placeholder="NOME">
                    <input type="number" name="bonuses[${i}][value]" class="ark-input w-full text-[10px]" placeholder="VALOR (ex: +5)">
                    <button type="button" onclick="this.parentElement.remove()" class="absolute -right-1 -top-1 bg-red-600 text-white rounded-full w-4 h-4 text-[8px] flex items-center justify-center hover:scale-110 transition">✕</button>
                </div>`;
            } else if(type === 'powers') {
                html = `<div class="bg-black/40 p-2 rounded relative border animate-slideDown" style="border-color: var(--theme-border)">
                    <input type="text" name="powers[${i}][name]" class="ark-input w-full text-xs font-bold mb-1 theme-text-primary uppercase" placeholder="NOME">
                    <textarea name="powers[${i}][description]" class="ark-input w-full text-[10px] h-10 italic" placeholder="DESCRIÇÃO..."></textarea>
                    <button type="button" onclick="this.parentElement.remove()" class="absolute -right-1 -top-1 bg-red-600 text-white rounded-full w-4 h-4 text-[8px] flex items-center justify-center hover:scale-110 transition">✕</button>
                </div>`;
            }
            container.insertAdjacentHTML('beforeend', html);
        }
    </script>
</x-app-layout>