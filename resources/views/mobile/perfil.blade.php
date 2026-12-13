{{-- Perfil — versão MOBILE --}}
<x-app-layout native title="Perfil">
    <div class="m-page">
        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('patch')

            <section class="m-card" style="text-align:center;padding:22px 16px;background:linear-gradient(160deg,rgba(0,242,255,.12),rgba(0,0,0,.55))">
                <label for="foto" style="display:inline-block;position:relative;cursor:pointer">
                    <div style="width:112px;height:112px;border-radius:50%;overflow:hidden;border:2px solid #00f2ff;box-shadow:0 0 24px rgba(0,242,255,.45);margin:0 auto;background:#0b2a30;display:flex;align-items:center;justify-content:center">
                        @if($user->foto)
                            <img id="img_preview" src="{{ route('media.show', $user->foto) }}" alt="" style="width:100%;height:100%;object-fit:cover">
                        @else
                            <img id="img_preview" alt="" style="width:100%;height:100%;object-fit:cover;display:none">
                            <span id="img_ph" style="font-family:Cinzel,serif;font-size:44px;font-weight:900;color:#67e8f9">{{ mb_substr($user->name, 0, 1) }}</span>
                        @endif
                    </div>
                    <span style="position:absolute;right:2px;bottom:2px;width:34px;height:34px;border-radius:50%;background:#00f2ff;color:#001417;display:flex;align-items:center;justify-content:center;box-shadow:0 0 0 3px #04080a">
                        <x-m-icon name="edit" style="width:16px;height:16px" />
                    </span>
                </label>
                <input type="file" id="foto" name="foto" accept="image/*" hidden>

                <h2 class="m-h1" style="margin-top:14px">{{ $user->name }}</h2>
                <span class="m-badge" style="color:{{ $user->cargo === 'mestre' ? '#fbbf24' : '#67e8f9' }};margin-top:4px">{{ $user->cargo === 'mestre' ? 'Mestre' : 'Jogador' }}</span>
            </section>

            <div class="m-grid-2" style="margin-top:10px">
                <div class="m-card" style="margin:0">
                    <div class="m-label">Crystal ID</div>
                    <button type="button" id="copy-crystal" style="font-family:ui-monospace,monospace;font-size:15px;font-weight:900;color:#a2ffff;letter-spacing:.06em;background:none;border:0;padding:0">{{ $user->crystal_id }}</button>
                    <div style="font-size:10px;color:#6b7280;margin-top:2px">Toque para copiar</div>
                </div>
                <div class="m-card" style="margin:0">
                    <div class="m-label">No Ark desde</div>
                    <div style="font-family:ui-monospace,monospace;font-size:15px;font-weight:900;color:#e5eef0">{{ $user->created_at?->format('d/m/Y') }}</div>
                    <div style="font-size:10px;color:#6b7280;margin-top:2px">{{ $fichas->count() }} ficha(s)</div>
                </div>
            </div>

            <div class="m-card" style="margin-top:10px">
                <div class="m-field">
                    <label class="m-label" for="p-name">Nome</label>
                    <input id="p-name" type="text" name="name" value="{{ old('name', $user->name) }}" class="m-input" required>
                    @error('name')<p style="color:#fca5a5;font-size:12px;margin-top:4px">{{ $message }}</p>@enderror
                </div>
                <div class="m-field" style="margin-bottom:0">
                    <label class="m-label" for="p-email">E-mail</label>
                    <input id="p-email" type="email" name="email" value="{{ old('email', $user->email) }}" class="m-input" required>
                    @error('email')<p style="color:#fca5a5;font-size:12px;margin-top:4px">{{ $message }}</p>@enderror
                </div>
            </div>

            <button type="submit" class="m-btn" style="margin-top:12px">Salvar alterações</button>
        </form>

        <div class="m-section-title"><span>Conta</span></div>
        <div class="m-menu">
            <a href="{{ route('profile.edit') }}" class="m-menu-item"><x-m-icon name="key" /><div>Senha e segurança<small>Alterar senha ou excluir conta</small></div></a>
            <a href="{{ route('fichas.index') }}" class="m-menu-item"><x-m-icon name="fichas" /><div>Minhas fichas<small>{{ $fichas->count() }} registro(s)</small></div></a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="m-menu-item is-danger"><x-m-icon name="logout" /><div>Sair da conta</div></button>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        document.getElementById('foto').addEventListener('change', function (e) {
            var f = e.target.files[0]; if (!f) return;
            var img = document.getElementById('img_preview');
            img.src = URL.createObjectURL(f); img.style.display = '';
            var ph = document.getElementById('img_ph'); if (ph) ph.style.display = 'none';
        });
        document.getElementById('copy-crystal').addEventListener('click', async function () {
            try { await navigator.clipboard.writeText(this.textContent.trim()); var o = this.textContent; this.textContent = '✓ Copiado'; var b = this; setTimeout(function () { b.textContent = o; }, 1400); } catch (e) {}
        });
    </script>
    @endpush
</x-app-layout>
