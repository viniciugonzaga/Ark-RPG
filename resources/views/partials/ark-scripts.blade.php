{{-- Scripts comuns (web + mobile) — fim do <body> --}}
<script src="{{ asset('js/ark-core.js') }}?v={{ config('ark.asset_version') }}" defer></script>

{{-- Aviso de nova versão (substitui o confirm() antigo) --}}
<div id="ark-update-toast" hidden style="position:fixed;left:50%;transform:translateX(-50%);bottom:calc(20px + env(safe-area-inset-bottom) + var(--ark-tabbar-h, 0px));z-index:10003;background:rgba(0,0,0,.94);border:1px solid #00f2ff;border-radius:999px;padding:8px 8px 8px 18px;display:flex;align-items:center;gap:12px;box-shadow:0 0 24px rgba(0,242,255,.4);font-size:11px;letter-spacing:.15em;text-transform:uppercase;color:#a2ffff;white-space:nowrap">
    Nova versão do Ark
    <button type="button" id="ark-update-btn" style="background:#00f2ff;color:#000;border-radius:999px;padding:6px 14px;font-weight:900;letter-spacing:.15em">Atualizar</button>
</div>
<div id="ark-view-toast" hidden style="position:fixed;left:50%;transform:translateX(-50%);top:14px;z-index:10003;background:rgba(0,0,0,.94);border:1px solid #00f2ff;border-radius:999px;padding:8px 8px 8px 18px;display:flex;align-items:center;gap:12px;font-size:11px;letter-spacing:.12em;text-transform:uppercase;color:#a2ffff;white-space:nowrap">
    <span id="ark-view-toast-txt">Tela alterada</span>
    <button type="button" id="ark-view-btn" style="background:#00f2ff;color:#000;border-radius:999px;padding:6px 14px;font-weight:900">Trocar</button>
</div>
<script>
(function () {
    var up = document.getElementById('ark-update-toast');
    window.addEventListener('ark-update-available', function (e) {
        up.hidden = false;
        document.getElementById('ark-update-btn').onclick = function () {
            e.detail && e.detail.postMessage('SKIP_WAITING');
            setTimeout(function () { location.reload(); }, 300);
        };
    });
    var vt = document.getElementById('ark-view-toast');
    window.addEventListener('ark-view-mismatch', function (e) {
        document.getElementById('ark-view-toast-txt').textContent = e.detail === 'mobile' ? 'Tela pequena: usar versão mobile?' : 'Tela grande: usar versão web?';
        vt.hidden = false;
        document.getElementById('ark-view-btn').onclick = function () { location.reload(); };
    });
})();
</script>
