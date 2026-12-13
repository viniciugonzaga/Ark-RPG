{{--
    ARK — Detector de tela (roda no <head>, antes de desenhar a página)
    ----------------------------------------------------------------------
    Decide entre versão MOBILE e WEB e grava no cookie `ark_view`, que o
    servidor lê (App\Support\DeviceMode). Se o servidor tiver mandado a versão
    errada (ex.: 1º acesso), recarrega uma única vez.

    Regras:
      • Preferência manual (cookie ark_view_pref) sempre vence
      • App instalado (PWA) em celular/tablet → mobile
      • Tela de toque com lado menor ≤ 820px → mobile (não troca ao girar)
      • Janela ≤ 768px (PC com janela estreita) → mobile
      • Senão → web
    Ao redimensionar a janela no PC, troca automaticamente — a não ser que o
    usuário esteja digitando em um formulário (aí mostra um aviso).
--}}
<script>
(function () {
    var d = document, w = window, html = d.documentElement;
    var server = html.getAttribute('data-view-mode') || 'web';
    var MAX_AGE = 31536000;

    function getC(n) { var m = d.cookie.match('(?:^|; )' + n + '=([^;]*)'); return m ? decodeURIComponent(m[1]) : ''; }
    function setC(n, v) { d.cookie = n + '=' + v + ';path=/;max-age=' + MAX_AGE + ';SameSite=Lax'; }

    try { if (sessionStorage.getItem('ark_loaded')) html.classList.add('ark-returning'); } catch (e) {}

    // Animações de entrada ativas desde o 1º quadro (evita "piscar").
    // Se o ark-core.js não carregar em 3s, mostra tudo sem animação.
    html.classList.add('js-anim');
    setTimeout(function () { if (!w.ArkProgress) html.classList.remove('js-anim'); }, 3000);

    var standalone = (w.matchMedia && w.matchMedia('(display-mode: standalone)').matches) || w.navigator.standalone === true;
    var coarse = w.matchMedia && w.matchMedia('(pointer: coarse)').matches;
    var shortSide = Math.min(screen.width || 9999, screen.height || 9999);
    var isDesktopApp = getC('ark_desktop') === '1' || !!w.__TAURI__ || !!w.__TAURI_INTERNALS__;

    if (standalone && coarse) setC('ark_pwa', '1');

    function desired() {
        var pref = getC('ark_view_pref');
        if (pref === 'mobile' || pref === 'web') return pref;
        if (isDesktopApp) return 'web';
        if (standalone && coarse) return 'mobile';
        if (coarse && shortSide <= 820) return 'mobile';
        return w.innerWidth <= 768 ? 'mobile' : 'web';
    }

    var want = desired();
    setC('ark_view', want);

    if (want !== server) {
        var tries = 0;
        try { tries = parseInt(sessionStorage.getItem('ark_view_reload') || '0', 10); } catch (e) {}
        if (tries < 2) {
            try { sessionStorage.setItem('ark_view_reload', String(tries + 1)); } catch (e) {}
            html.style.visibility = 'hidden';
            location.replace(location.href);
            return;
        }
    } else {
        try { sessionStorage.removeItem('ark_view_reload'); } catch (e) {}
    }

    // PC: troca ao redimensionar a janela
    var dirty = false;
    d.addEventListener('input', function (e) { if (e.target && e.target.form) dirty = true; }, true);
    d.addEventListener('submit', function () { dirty = false; }, true);

    var t;
    w.addEventListener('resize', function () {
        if (coarse) return; // celular/tablet: girar a tela não troca a versão
        clearTimeout(t);
        t = setTimeout(function () {
            var next = desired();
            if (next === server) return;
            setC('ark_view', next);
            if (!dirty && !(d.activeElement && /INPUT|TEXTAREA|SELECT/.test(d.activeElement.tagName))) {
                location.reload();
            } else {
                w.dispatchEvent(new CustomEvent('ark-view-mismatch', { detail: next }));
            }
        }, 450);
    });

    w.ArkView = {
        current: server,
        set: function (mode) { // 'mobile' | 'web' | 'auto'
            if (mode === 'auto') { d.cookie = 'ark_view_pref=;path=/;max-age=0'; }
            else { setC('ark_view_pref', mode); setC('ark_view', mode); }
            location.reload();
        }
    };
})();
</script>
