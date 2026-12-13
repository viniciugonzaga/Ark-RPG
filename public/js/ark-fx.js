/* =============================================================================
   ARK — Partículas temáticas por peculiaridade
   <div class="ark-fx ark-fx--brasas" data-fx="brasas"><canvas class="ark-fx-canvas"></canvas>...</div>
   - Pausa quando a aba fica oculta (economiza bateria/CPU)
   - Reduz partículas no celular e respeita "reduzir movimento"
   - DPR limitado a 1.5
   ========================================================================== */
(function () {
    'use strict';

    var stopCurrent = null;

    function start() {
    if (stopCurrent) { stopCurrent(); stopCurrent = null; }
    var root = document.querySelector('.ark-fx[data-fx]');
    if (!root) return;
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    var canvas = root.querySelector('.ark-fx-canvas');
    if (!canvas || !canvas.getContext) return;
    var ctx = canvas.getContext('2d');

    var css = getComputedStyle(root);
    function v(name, fb) { return (css.getPropertyValue(name) || '').trim() || fb; }
    var C = {
        p: v('--theme-primary', '#00f2ff'),
        s: v('--theme-secondary', '#4deaff'),
        a: v('--theme-accent', '#a2ffff')
    };

    // tipo: rise (sobe) | fall (cai) | float (deriva) | twinkle (pisca) | orbit (gira)
    var PRESETS = {
        scan:    { n: 38, kind: 'float',   colors: [C.p, C.a],      r: [0.6, 1.6], speed: 0.15, glow: 6 },
        faiscas: { n: 46, kind: 'twinkle', colors: [C.a, C.s, C.p], r: [0.8, 2.2], speed: 0.05, glow: 10, star: true },
        esporos: { n: 34, kind: 'rise',    colors: [C.s, C.a, C.p], r: [1.2, 3.4], speed: 0.25, glow: 12, soft: true },
        sangue:  { n: 30, kind: 'fall',    colors: [C.p, C.s],      r: [0.8, 2.4], speed: 0.45, glow: 8 },
        runas:   { n: 50, kind: 'orbit',   colors: [C.a, C.p],      r: [0.6, 1.8], speed: 0.0025, glow: 8 },
        geada:   { n: 64, kind: 'fall',    colors: ['#ffffff', C.a, C.s], r: [0.6, 2.6], speed: 0.35, glow: 4, sway: true },
        brasas:  { n: 56, kind: 'rise',    colors: [C.p, C.s, C.a], r: [0.8, 2.6], speed: 0.7, glow: 10, flicker: true },
        vazio:   { n: 80, kind: 'twinkle', colors: [C.a, '#ffffff', C.p], r: [0.4, 1.6], speed: 0.03, glow: 6, spiral: true },
        hipnose: { n: 44, kind: 'orbit',   colors: [C.p, C.s],      r: [0.8, 2.0], speed: 0.004, glow: 10 }
    };

    var cfg = PRESETS[root.dataset.fx] || PRESETS.scan;
    var isMobile = document.body.classList.contains('mobile-body') || window.innerWidth < 768;
    var count = Math.round(cfg.n * (isMobile ? 0.5 : 1));
    var dpr = Math.min(window.devicePixelRatio || 1, 1.5);
    var W = 0, H = 0, parts = [], running = true, last = 0;

    function rnd(a, b) { return a + Math.random() * (b - a); }
    function pick(arr) { return arr[(Math.random() * arr.length) | 0]; }

    function make(initial) {
        var p = {
            x: rnd(0, W), y: initial ? rnd(0, H) : (cfg.kind === 'rise' ? H + 10 : cfg.kind === 'fall' ? -10 : rnd(0, H)),
            r: rnd(cfg.r[0], cfg.r[1]), c: pick(cfg.colors),
            vx: rnd(-0.15, 0.15), vy: rnd(0.4, 1) * cfg.speed,
            a: rnd(0.25, 0.9), t: rnd(0, Math.PI * 2), tw: rnd(0.01, 0.04)
        };
        if (cfg.kind === 'orbit') {
            p.ang = rnd(0, Math.PI * 2);
            p.rad = rnd(Math.min(W, H) * 0.12, Math.min(W, H) * 0.55);
            p.w = rnd(0.5, 1.2) * cfg.speed * (Math.random() < 0.5 ? -1 : 1);
        }
        return p;
    }

    function resize() {
        W = window.innerWidth; H = window.innerHeight;
        canvas.width = W * dpr; canvas.height = H * dpr;
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        parts = []; for (var i = 0; i < count; i++) parts.push(make(true));
    }

    function drawStar(x, y, r) {
        ctx.beginPath();
        ctx.moveTo(x - r * 2.2, y); ctx.lineTo(x + r * 2.2, y);
        ctx.moveTo(x, y - r * 2.2); ctx.lineTo(x, y + r * 2.2);
        ctx.stroke();
    }

    function frame(ts) {
        if (!running) return;
        var dt = Math.min(48, ts - (last || ts)) / 16.67; last = ts;
        ctx.clearRect(0, 0, W, H);
        var cx = W / 2, cy = H / 2;

        for (var i = 0; i < parts.length; i++) {
            var p = parts[i];
            p.t += p.tw * dt;
            var alpha = p.a;

            switch (cfg.kind) {
                case 'rise':
                    p.y -= p.vy * 2 * dt; p.x += (p.vx + Math.sin(p.t) * 0.3) * dt;
                    if (cfg.flicker) alpha *= 0.6 + Math.random() * 0.4;
                    alpha *= Math.min(1, p.y / (H * 0.25));
                    if (p.y < -10) parts[i] = make(false);
                    break;
                case 'fall':
                    p.y += p.vy * 2 * dt; p.x += (p.vx + (cfg.sway ? Math.sin(p.t) * 0.6 : 0)) * dt;
                    if (p.y > H + 10) parts[i] = make(false);
                    break;
                case 'float':
                    p.x += p.vx * dt; p.y -= p.vy * dt;
                    alpha *= 0.5 + Math.sin(p.t) * 0.5;
                    if (p.y < -10) { p.y = H + 10; p.x = rnd(0, W); }
                    if (p.x < -10) p.x = W + 10; if (p.x > W + 10) p.x = -10;
                    break;
                case 'twinkle':
                    alpha *= 0.15 + Math.abs(Math.sin(p.t)) * 0.85;
                    if (cfg.spiral) {
                        var dx = p.x - cx, dy = p.y - cy;
                        var ang = Math.atan2(dy, dx) + 0.0015 * dt, dist = Math.sqrt(dx * dx + dy * dy) - 0.08 * dt;
                        if (dist < 12) { parts[i] = make(true); continue; }
                        p.x = cx + Math.cos(ang) * dist; p.y = cy + Math.sin(ang) * dist;
                    }
                    break;
                case 'orbit':
                    p.ang += p.w * dt;
                    p.x = cx + Math.cos(p.ang) * p.rad;
                    p.y = cy + Math.sin(p.ang) * p.rad * 0.62;
                    alpha *= 0.4 + Math.abs(Math.sin(p.t)) * 0.6;
                    break;
            }

            ctx.globalAlpha = Math.max(0, Math.min(1, alpha));
            ctx.shadowBlur = cfg.glow; ctx.shadowColor = p.c;
            if (cfg.star) {
                ctx.strokeStyle = p.c; ctx.lineWidth = 1; drawStar(p.x, p.y, p.r);
            } else {
                ctx.fillStyle = p.c;
                ctx.beginPath(); ctx.arc(p.x, p.y, cfg.soft ? p.r * 1.4 : p.r, 0, Math.PI * 2); ctx.fill();
            }
        }
        ctx.globalAlpha = 1; ctx.shadowBlur = 0;
        requestAnimationFrame(frame);
    }

    function setRunning(on) {
        if (on === running) return;
        running = on;
        root.classList.toggle('is-paused', !on);
        if (on) { last = 0; requestAnimationFrame(frame); }
    }

    function onVis() { setRunning(!document.hidden); }
    var rt; function onResize() { clearTimeout(rt); rt = setTimeout(resize, 200); }
    document.addEventListener('visibilitychange', onVis);
    window.addEventListener('resize', onResize);
    resize();
    requestAnimationFrame(frame);

    stopCurrent = function () {
        running = false;
        document.removeEventListener('visibilitychange', onVis);
        window.removeEventListener('resize', onResize);
        ctx.clearRect(0, 0, W, H);
    };
    }

    /** Troca o efeito ao vivo (create/edit): ArkFx.set('hades', {primary:'#f97316', ...}) */
    function set(fx, colors) {
        var root = document.querySelector('.ark-fx[data-fx]');
        if (!root) return;
        root.className = 'ark-fx ark-fx--' + fx;
        root.dataset.fx = fx;
        if (colors) {
            root.style.setProperty('--theme-primary', colors.primary);
            root.style.setProperty('--theme-secondary', colors.secondary);
            root.style.setProperty('--theme-accent', colors.accent);
            root.style.setProperty('--theme-deep', colors.deep);
            root.style.setProperty('--theme-soft', colors.soft);
        }
        start();
    }

    window.ArkFx = { restart: start, set: set };
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start);
    else start();
})();
