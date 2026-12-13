/* =============================================================================
   ARK v3 — Núcleo JS compartilhado (web + mobile)
   - Esconde a tela de carregamento assim que o HTML fica pronto (antes
     esperava TODAS as imagens: window.onload)
   - Barra de progresso + overlay leve na troca de página
   - Pré-carregamento de links ao passar o mouse/tocar (navegação instantânea)
   - Partículas de fundo com limite por tamanho de tela e pausa em aba oculta
   - Animação de entrada dos cards (IntersectionObserver)
   ========================================================================== */
(function () {
    'use strict';

    var d = document, w = window, html = d.documentElement;
    var reduceMotion = w.matchMedia && w.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var saveData = navigator.connection && (navigator.connection.saveData || /2g/.test(navigator.connection.effectiveType || ''));

    /* ---------------------------------------------------------------- Loader */
    function hideLoader() {
        var l = d.getElementById('global-loader');
        if (!l || l.classList.contains('is-hidden')) return;
        l.classList.add('is-hidden');
        setTimeout(function () { if (l.parentNode) l.style.display = 'none'; }, 500);
        try { sessionStorage.setItem('ark_loaded', '1'); } catch (e) {}
    }
    if (d.readyState === 'loading') d.addEventListener('DOMContentLoaded', hideLoader); else hideLoader();
    setTimeout(hideLoader, 2500); // trava de segurança

    /* ------------------------------------------------- Progresso de navegação */
    var bar, overlay, timer, overlayTimer, progress = 0;
    function ensureUi() {
        if (!bar) { bar = d.createElement('div'); bar.id = 'ark-progress'; d.body.appendChild(bar); }
        if (!overlay) {
            overlay = d.createElement('div'); overlay.id = 'ark-nav-overlay';
            overlay.innerHTML = '<div class="ark-mini-spinner"></div>';
            d.body.appendChild(overlay);
        }
    }
    function startProgress() {
        ensureUi();
        progress = 8; bar.style.width = progress + '%'; bar.classList.add('is-on');
        clearInterval(timer);
        timer = setInterval(function () {
            progress += (90 - progress) * 0.08;
            bar.style.width = progress.toFixed(1) + '%';
        }, 120);
        clearTimeout(overlayTimer);
        overlayTimer = setTimeout(function () { overlay.classList.add('is-on'); }, 650);
    }
    function stopProgress() {
        clearInterval(timer); clearTimeout(overlayTimer);
        if (!bar) return;
        bar.style.width = '100%';
        setTimeout(function () { bar.classList.remove('is-on'); bar.style.width = '0'; }, 250);
        if (overlay) overlay.classList.remove('is-on');
    }
    w.ArkProgress = { start: startProgress, stop: stopProgress };

    function isInternalNav(a, e) {
        if (!a || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return false;
        if (a.target && a.target !== '_self') return false;
        if (a.hasAttribute('download') || a.dataset.noProgress !== undefined) return false;
        var href = a.getAttribute('href');
        if (!href || href.charAt(0) === '#' || /^(javascript|mailto|tel):/i.test(href)) return false;
        if (a.origin !== location.origin) return false;
        if (a.pathname === location.pathname && a.search === location.search && a.hash) return false;
        if (/\.(pdf|zip|png|jpe?g|webp|gif|mp3)$/i.test(a.pathname)) return false;
        return true;
    }
    d.addEventListener('click', function (e) {
        var a = e.target.closest && e.target.closest('a');
        if (isInternalNav(a, e)) startProgress();
    });
    d.addEventListener('submit', function (e) {
        if (e.defaultPrevented) return;
        var f = e.target;
        if (f.target && f.target !== '_self') return;
        if (f.dataset.noProgress !== undefined) return;
        startProgress();
    });
    // Volta pelo histórico (bfcache) → limpa o estado
    w.addEventListener('pageshow', function () { stopProgress(); hideLoader(); });

    /* --------------------------------------------- Pré-carregamento de links */
    var prefetched = {};
    var canPrefetch = !saveData && (function () { var l = d.createElement('link'); return l.relList && l.relList.supports && l.relList.supports('prefetch'); })();
    var NO_PREFETCH = /\/(logout|sair|encerrar|limpar-cache|criar-link-storage|regras\/download)|\/sessao\/stream/;
    function prefetch(a) {
        if (!canPrefetch || !a || a.origin !== location.origin) return;
        var url = a.href.split('#')[0];
        if (prefetched[url] || url === location.href.split('#')[0] || NO_PREFETCH.test(a.pathname) || a.dataset.noPrefetch !== undefined) return;
        prefetched[url] = true;
        var l = d.createElement('link'); l.rel = 'prefetch'; l.href = url; l.as = 'document';
        d.head.appendChild(l);
    }
    var hoverTimer;
    d.addEventListener('mouseover', function (e) {
        var a = e.target.closest && e.target.closest('a[href]');
        if (!a) return;
        clearTimeout(hoverTimer);
        hoverTimer = setTimeout(function () { prefetch(a); }, 80);
    }, { passive: true });
    d.addEventListener('touchstart', function (e) {
        var a = e.target.closest && e.target.closest('a[href]');
        if (a) prefetch(a);
    }, { passive: true });

    /* ---------------------------------------------- Animação de entrada */
    html.classList.add('js-anim');
    function initReveal() {
        var els = d.querySelectorAll('.ark-card, .ark-panel, .ark-title');
        if (!('IntersectionObserver' in w) || reduceMotion) {
            els.forEach(function (el) { el.classList.add('animate-visible'); });
            return;
        }
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) {
                if (en.isIntersecting) { en.target.classList.add('animate-visible'); io.unobserve(en.target); }
            });
        }, { threshold: 0.05, rootMargin: '0px 0px 60px 0px' });
        els.forEach(function (el) { io.observe(el); });
    }

    /* ---------------------------------------------- Imagens com fade-in */
    function initImages() {
        d.querySelectorAll('img.ark-fade').forEach(function (img) {
            if (img.complete) img.classList.add('is-loaded');
            else img.addEventListener('load', function () { img.classList.add('is-loaded'); }, { once: true });
        });
    }

    /* ---------------------------------------------- Partículas de fundo */
    function initParticles() {
        var canvas = d.getElementById('particles-canvas');
        if (!canvas || reduceMotion || saveData) { if (canvas) canvas.remove(); return; }
        if (d.body.classList.contains('mobile-body') || w.innerWidth < 768) { canvas.remove(); return; }

        var ctx = canvas.getContext('2d');
        var W, H, parts = [], running = true;
        var dpr = Math.min(w.devicePixelRatio || 1, 1.5);

        function resize() {
            W = w.innerWidth; H = w.innerHeight;
            canvas.width = W * dpr; canvas.height = H * dpr;
            canvas.style.width = W + 'px'; canvas.style.height = H + 'px';
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
            // antes: 180 fixas + um segundo canvas do app.js. Agora proporcional à tela (máx. 90)
            var n = Math.min(90, Math.round((W * H) / 22000));
            parts = [];
            for (var i = 0; i < n; i++) parts.push({ x: Math.random() * W, y: Math.random() * H, r: Math.random() * 1.8 + .6, v: Math.random() * 1 + .3, a: Math.random() * .5 + .2 });
        }
        function draw() {
            if (!running) return;
            ctx.clearRect(0, 0, W, H);
            for (var i = 0; i < parts.length; i++) {
                var p = parts[i];
                p.y -= p.v; if (p.y < 0) { p.y = H; p.x = Math.random() * W; }
                var k = 1 - p.y / H;
                ctx.fillStyle = 'rgba(255,' + (255 - k * 80 | 0) + ',' + (255 - k * 40 | 0) + ',' + p.a + ')';
                ctx.beginPath(); ctx.arc(p.x, p.y, p.r, 0, 6.2832); ctx.fill();
            }
            requestAnimationFrame(draw);
        }
        var rt; w.addEventListener('resize', function () { clearTimeout(rt); rt = setTimeout(resize, 200); });
        d.addEventListener('visibilitychange', function () {
            var vis = !d.hidden;
            if (vis && !running) { running = true; requestAnimationFrame(draw); } else if (!vis) running = false;
        });
        resize(); requestAnimationFrame(draw);
    }

    function boot() { initReveal(); initImages(); initParticles(); }
    if (d.readyState === 'loading') d.addEventListener('DOMContentLoaded', boot); else boot();

    /* ---------------------------------------------- Service Worker */
    if ('serviceWorker' in navigator && location.protocol === 'https:' || location.hostname === 'localhost') {
        w.addEventListener('load', function () {
            if (!('serviceWorker' in navigator)) return;
            navigator.serviceWorker.register('/sw.js', { scope: '/' }).then(function (reg) {
                reg.addEventListener('updatefound', function () {
                    var nw = reg.installing;
                    nw && nw.addEventListener('statechange', function () {
                        if (nw.state === 'installed' && navigator.serviceWorker.controller) {
                            w.dispatchEvent(new CustomEvent('ark-update-available', { detail: nw }));
                        }
                    });
                });
            }).catch(function (err) { console.warn('[PWA] Falha ao registrar SW:', err); });
        });

        // Ao sair da conta, limpa as páginas guardadas offline (privacidade em aparelho compartilhado)
        d.addEventListener('submit', function (e) {
            var f = e.target;
            if (f && f.action && /\/logout$/.test(f.action) && navigator.serviceWorker.controller) {
                navigator.serviceWorker.controller.postMessage('CLEAR_PAGES');
            }
        });
    }
})();
