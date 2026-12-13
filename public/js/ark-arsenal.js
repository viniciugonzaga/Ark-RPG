/* =============================================================================
   ARK — Editor do Arsenal (armas da ficha)
   -----------------------------------------------------------------------------
   Uso (create/edit, web e mobile):
     <div data-ark-arsenal data-input="#armas_json" data-initial='[...]'></div>
     <input type="hidden" name="armas_json" id="armas_json">

   Cada arma: nome, fórmula de ACERTO, fórmula de DANO e (opcional) margem de
   ameaça, multiplicador de crítico e notas. As fórmulas aceitam vários dados
   de tamanhos diferentes: 3d12+3d6+2d8+1d10+5.
   Depende de: public/js/ark-dice.js
   ========================================================================== */
(function () {
    'use strict';

    var QUICK = [4, 6, 8, 10, 12, 20, 100];

    function esc(v) {
        return String(v == null ? '' : v).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[c];
        });
    }

    function emptyWeapon() {
        return { nome: '', acerto: '', dano: '', margem: '', multiplicador: '', notas: '' };
    }

    function Editor(root) {
        this.root = root;
        this.input = document.querySelector(root.dataset.input || '#armas_json');
        var initial = [];
        try { initial = JSON.parse(root.dataset.initial || '[]') || []; } catch (e) { initial = []; }
        this.armas = initial.map(function (a) {
            return {
                nome: a.nome || a.name || '',
                acerto: a.acerto || a.hit || '',
                dano: a.dano || a.damage || '',
                margem: a.margem == null ? '' : a.margem,
                multiplicador: a.multiplicador == null ? '' : a.multiplicador,
                notas: a.notas || ''
            };
        });
        this.list = root.querySelector('[data-arsenal-list]');
        this.empty = root.querySelector('[data-arsenal-empty]');
        this.counter = root.querySelector('[data-arsenal-count]');
        var self = this;

        root.querySelectorAll('[data-arsenal-add]').forEach(function (btn) {
            btn.addEventListener('click', function () { self.add(); });
        });

        this.list.addEventListener('input', function (e) { self.onInput(e); });
        this.list.addEventListener('change', function (e) { self.onChange(e); });
        this.list.addEventListener('click', function (e) { self.onClick(e); });

        var form = root.closest('form');
        if (form) form.addEventListener('submit', function () { self.sync(); });

        this.render();
    }

    Editor.prototype.add = function () {
        this.armas.push(emptyWeapon());
        this.render();
        var cards = this.list.querySelectorAll('[data-weapon]');
        var last = cards[cards.length - 1];
        if (last) {
            var inp = last.querySelector('[data-field="nome"]');
            last.scrollIntoView({ behavior: 'smooth', block: 'center' });
            if (inp) setTimeout(function () { inp.focus(); }, 250);
        }
    };

    Editor.prototype.sync = function () {
        var out = this.armas
            .filter(function (a) { return String(a.nome).trim() !== ''; })
            .map(function (a) {
                return {
                    nome: String(a.nome).trim(),
                    acerto: ArkDice.normalize(a.acerto),
                    dano: ArkDice.normalize(a.dano),
                    margem: a.margem === '' ? null : parseInt(a.margem, 10),
                    multiplicador: a.multiplicador === '' ? null : parseInt(a.multiplicador, 10),
                    notas: String(a.notas || '').trim() || null
                };
            });
        if (this.input) this.input.value = JSON.stringify(out);
        if (this.counter) this.counter.textContent = out.length;
    };

    Editor.prototype.chipsHtml = function (formula, kind) {
        var p = ArkDice.parse(formula) || { dados: [], bonus: 0 };
        var chips = p.dados.map(function (d, i) {
            return '<span class="arsenal-chip">' +
                '<button type="button" class="arsenal-chip-step" data-act="dec" data-kind="' + kind + '" data-i="' + i + '" aria-label="Menos">−</button>' +
                '<input type="number" min="1" max="100" inputmode="numeric" class="arsenal-chip-qtd" data-act="qtd" data-kind="' + kind + '" data-i="' + i + '" value="' + d.qtd + '">' +
                '<span class="arsenal-chip-d">d' + d.faces + '</span>' +
                '<button type="button" class="arsenal-chip-step" data-act="inc" data-kind="' + kind + '" data-i="' + i + '" aria-label="Mais">+</button>' +
                '<button type="button" class="arsenal-chip-x" data-act="rm" data-kind="' + kind + '" data-i="' + i + '" aria-label="Remover dado">✕</button>' +
                '</span>';
        }).join('');

        var quick = QUICK.map(function (f) {
            return '<button type="button" class="arsenal-quick" data-act="addDie" data-kind="' + kind + '" data-faces="' + f + '">+d' + f + '</button>';
        }).join('');

        return '<div class="arsenal-chips">' + (chips || '<span class="arsenal-hint">Nenhum dado — use os botões abaixo</span>') + '</div>' +
            '<div class="arsenal-quick-row">' + quick +
            '<label class="arsenal-bonus">Fixo <input type="number" inputmode="numeric" data-act="bonus" data-kind="' + kind + '" value="' + (p.bonus || 0) + '"></label>' +
            '</div>';
    };

    Editor.prototype.cardHtml = function (a, idx) {
        var acertoOk = !a.acerto || ArkDice.isValid(a.acerto);
        var danoOk = !a.dano || ArkDice.isValid(a.dano);
        var ra = ArkDice.range(a.acerto), rd = ArkDice.range(a.dano);

        return '<div class="arsenal-card" data-weapon="' + idx + '">' +
            '<div class="arsenal-card-head">' +
                '<span class="arsenal-idx">#' + String(idx + 1).padStart(2, '0') + '</span>' +
                '<input type="text" maxlength="120" class="ark-input arsenal-name" data-field="nome" placeholder="Nome da arma (ex: Lança de Obsidiana)" value="' + esc(a.nome) + '">' +
                '<button type="button" class="arsenal-remove" data-act="removeWeapon" title="Remover arma">✕</button>' +
            '</div>' +

            '<div class="arsenal-grid">' +
                '<div class="arsenal-formula-box" data-box="acerto">' +
                    '<div class="arsenal-label"><span>🎯 Acerto</span><span class="arsenal-range">' + (ra ? ra.min + '–' + ra.max : '') + '</span></div>' +
                    '<input type="text" class="ark-input arsenal-formula ' + (acertoOk ? '' : 'is-invalid') + '" data-field="acerto" placeholder="4d20+5" value="' + esc(a.acerto) + '" autocomplete="off" spellcheck="false">' +
                    this.chipsHtml(a.acerto, 'acerto') +
                '</div>' +
                '<div class="arsenal-formula-box" data-box="dano">' +
                    '<div class="arsenal-label"><span>⚔ Dano</span><span class="arsenal-range">' + (rd ? rd.min + '–' + rd.max : '') + '</span></div>' +
                    '<input type="text" class="ark-input arsenal-formula ' + (danoOk ? '' : 'is-invalid') + '" data-field="dano" placeholder="3d12+3d6+10" value="' + esc(a.dano) + '" autocomplete="off" spellcheck="false">' +
                    this.chipsHtml(a.dano, 'dano') +
                '</div>' +
            '</div>' +

            '<details class="arsenal-extra"' + ((a.margem !== '' || a.multiplicador !== '' || a.notas) ? ' open' : '') + '>' +
                '<summary>Crítico e notas (opcional)</summary>' +
                '<div class="arsenal-extra-grid">' +
                    '<label>Margem de ameaça<input type="number" min="2" max="20" class="ark-input" data-field="margem" placeholder="20" value="' + esc(a.margem) + '"></label>' +
                    '<label>Multiplicador<input type="number" min="1" max="10" class="ark-input" data-field="multiplicador" placeholder="x2" value="' + esc(a.multiplicador) + '"></label>' +
                    '<label class="arsenal-notes">Notas<input type="text" maxlength="500" class="ark-input" data-field="notas" placeholder="Era de Ferro, perfurante, alcance 2 quadrados..." value="' + esc(a.notas) + '"></label>' +
                '</div>' +
            '</details>' +
        '</div>';
    };

    Editor.prototype.render = function () {
        var self = this;
        this.list.innerHTML = this.armas.map(function (a, i) { return self.cardHtml(a, i); }).join('');
        if (this.empty) this.empty.hidden = this.armas.length > 0;
        this.sync();
    };

    Editor.prototype.renderBox = function (idx, kind) {
        var card = this.list.querySelector('[data-weapon="' + idx + '"]');
        if (!card) return;
        var box = card.querySelector('[data-box="' + kind + '"]');
        var a = this.armas[idx];
        var r = ArkDice.range(a[kind]);
        box.querySelector('.arsenal-range').textContent = r ? r.min + '–' + r.max : '';
        var old = box.querySelectorAll('.arsenal-chips, .arsenal-quick-row');
        old.forEach(function (n) { n.remove(); });
        box.insertAdjacentHTML('beforeend', this.chipsHtml(a[kind], kind));
        var input = box.querySelector('[data-field="' + kind + '"]');
        input.classList.toggle('is-invalid', !!a[kind] && !ArkDice.isValid(a[kind]));
    };

    Editor.prototype.mutate = function (idx, kind, fn) {
        var a = this.armas[idx];
        var p = ArkDice.parse(a[kind]) || { dados: [], bonus: 0 };
        fn(p);
        a[kind] = ArkDice.format(p);
        var card = this.list.querySelector('[data-weapon="' + idx + '"]');
        card.querySelector('[data-field="' + kind + '"]').value = a[kind];
        this.renderBox(idx, kind);
        this.sync();
    };

    Editor.prototype.onInput = function (e) {
        var card = e.target.closest('[data-weapon]');
        if (!card) return;
        var idx = parseInt(card.dataset.weapon, 10);
        var field = e.target.dataset.field;
        if (field) {
            this.armas[idx][field] = e.target.value;
            if (field === 'acerto' || field === 'dano') {
                var ok = !e.target.value || ArkDice.isValid(e.target.value);
                e.target.classList.toggle('is-invalid', !ok);
                var r = ArkDice.range(e.target.value);
                card.querySelector('[data-box="' + field + '"] .arsenal-range').textContent = r ? r.min + '–' + r.max : '';
            }
            this.sync();
        }
    };

    Editor.prototype.onChange = function (e) {
        var card = e.target.closest('[data-weapon]');
        if (!card) return;
        var idx = parseInt(card.dataset.weapon, 10);
        var field = e.target.dataset.field;
        var act = e.target.dataset.act;
        var self = this;

        if (field === 'acerto' || field === 'dano') {
            var norm = ArkDice.normalize(e.target.value);
            if (norm) { this.armas[idx][field] = norm; e.target.value = norm; }
            this.renderBox(idx, field);
            this.sync();
        }
        if (act === 'qtd') {
            var i = parseInt(e.target.dataset.i, 10);
            var v = Math.max(1, Math.min(100, parseInt(e.target.value, 10) || 1));
            this.mutate(idx, e.target.dataset.kind, function (p) { p.dados[i].qtd = v; });
        }
        if (act === 'bonus') {
            var b = parseInt(e.target.value, 10) || 0;
            this.mutate(idx, e.target.dataset.kind, function (p) { p.bonus = b; });
        }
        void self;
    };

    Editor.prototype.onClick = function (e) {
        var btn = e.target.closest('[data-act]');
        if (!btn || btn.tagName === 'INPUT') return;
        var card = btn.closest('[data-weapon]');
        if (!card) return;
        var idx = parseInt(card.dataset.weapon, 10);
        var act = btn.dataset.act;
        var kind = btn.dataset.kind;
        var i = parseInt(btn.dataset.i, 10);

        if (act === 'removeWeapon') {
            var nome = this.armas[idx].nome || 'esta arma';
            if (this.armas[idx].nome && !confirm('Remover "' + nome + '" do arsenal?')) return;
            this.armas.splice(idx, 1);
            this.render();
            return;
        }
        if (act === 'addDie') {
            var faces = parseInt(btn.dataset.faces, 10);
            this.mutate(idx, kind, function (p) {
                var found = p.dados.filter(function (d) { return d.faces === faces; })[0];
                if (found) found.qtd = Math.min(100, found.qtd + 1);
                else p.dados.push({ qtd: 1, faces: faces });
            });
            return;
        }
        if (act === 'inc') this.mutate(idx, kind, function (p) { p.dados[i].qtd = Math.min(100, p.dados[i].qtd + 1); });
        if (act === 'dec') this.mutate(idx, kind, function (p) {
            if (p.dados[i].qtd > 1) p.dados[i].qtd--; else p.dados.splice(i, 1);
        });
        if (act === 'rm') this.mutate(idx, kind, function (p) { p.dados.splice(i, 1); });
    };

    function boot() {
        if (!window.ArkDice) { console.error('[Arsenal] ark-dice.js não carregado'); return; }
        document.querySelectorAll('[data-ark-arsenal]').forEach(function (el) {
            if (!el.__arkArsenal) el.__arkArsenal = new Editor(el);
        });
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot);
    else boot();

    window.ArkArsenal = { boot: boot };
})();
