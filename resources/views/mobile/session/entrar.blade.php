{{-- Entrar em sessão — versão MOBILE --}}
<x-app-layout native title="Sessão">
    <div class="fixed inset-0 -z-10">
        <img src="{{ asset('images/fundo_entrar_sessao.png') }}" alt="" class="w-full h-full object-cover" style="opacity:.2" decoding="async">
        <div class="absolute inset-0" style="background:linear-gradient(180deg,rgba(4,8,10,.5),#04080a 70%)"></div>
    </div>

    <div class="m-page">
        <section class="m-card" style="text-align:center;padding:26px 18px;background:linear-gradient(160deg,rgba(0,242,255,.12),rgba(0,0,0,.6))">
            <x-m-icon name="session" style="width:52px;height:52px;margin:0 auto 10px;color:#00f2ff;filter:drop-shadow(0 0 10px rgba(0,242,255,.6))" />
            <h2 class="m-h1">Entrar na sessão</h2>
            <p style="color:#a3b1b6;font-size:13px;margin-top:6px">Digite o código de 6 caracteres que o mestre compartilhou.</p>

            <form action="{{ route('session.entrar') }}" method="POST" style="margin-top:18px">
                @csrf
                <input type="text" name="codigo" id="codigo" value="{{ old('codigo') }}" maxlength="6" required autocomplete="off"
                       autocapitalize="characters" spellcheck="false" placeholder="A7B3F9" class="m-input"
                       style="font-family:ui-monospace,monospace;font-size:30px!important;font-weight:900;letter-spacing:.45em;text-align:center;text-transform:uppercase;min-height:64px">
                @if($errors->any())
                    <p style="color:#fca5a5;font-size:12px;margin-top:8px">⚠ {{ $errors->first() }}</p>
                @endif
                <button type="submit" class="m-btn" style="margin-top:14px">Conectar à mesa</button>
            </form>
        </section>

        <div class="m-card" style="margin-top:10px;font-size:13px;color:#a3b1b6;line-height:1.6">
            <b style="color:#e5eef0;font-family:Cinzel,serif;letter-spacing:.1em;text-transform:uppercase;font-size:12px">Como funciona</b>
            <ol style="margin:8px 0 0 18px;list-style:decimal">
                <li>O mestre cria a mesa e recebe um código.</li>
                <li>Você entra com o código aqui.</li>
                <li>Suas rolagens aparecem em tempo real para o mestre.</li>
            </ol>
        </div>

        <a href="{{ route('rolagens.index') }}" class="m-btn is-ghost" style="margin-top:12px"><x-m-icon name="dice" style="width:18px;height:18px" /> Ir para rolagens</a>
    </div>

    @push('scripts')
    <script>
        (function () {
            var i = document.getElementById('codigo');
            i.addEventListener('input', function () { i.value = i.value.toUpperCase().replace(/[^A-Z0-9]/g, ''); });
        })();
    </script>
    @endpush
</x-app-layout>
