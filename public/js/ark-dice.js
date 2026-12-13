/* =============================================================================
   ARK — Motor de fórmulas de dados (espelho de app/Support/DiceFormula.php)
   -----------------------------------------------------------------------------
   ArkDice.parse('3d12+3d6+2d8+1d10+5')
     → { dados: [{qtd:3,faces:12},{qtd:3,faces:6},{qtd:2,faces:8},{qtd:1,faces:10}], bonus: 5 }
   ArkDice.format(parsed)          → '3d12+3d6+2d8+1d10+5'
   ArkDice.range('4d20+5')         → { min: 9, max: 85 }
   ArkDice.roll('4d20+5','attack') → maior d20 + 5   (regra de acerto do Ark)
   ArkDice.roll('3d12+10')         → soma de tudo     (dano)
   ========================================================================== */
(function (global) {
    'use strict';

    var FACES = [2, 3, 4, 6, 8, 10, 12, 20, 100];
    var MAX_QTD = 100;
    var MAX_MOD = 9999;

    function parse(formula) {
        var f = String(formula == null ? '' : formula).toLowerCase().trim();
        if (!f) return null;
        f = f.replace(/\s+/g, '').replace(/[−–]/g, '-');

        if (!/^[+-]?(\d*d\d+|\d+)([+-](\d*d\d+|\d+))*$/.test(f)) return null;

        var re = /([+-]?)(\d*d\d+|\d+)/g;
        var m, order = [], byFaces = {}, bonus = 0;

        while ((m = re.exec(f)) !== null) {
            var neg = m[1] === '-';
            var tok = m[2];
            if (tok.indexOf('d') !== -1) {
                var p = tok.split('d');
                var qtd = p[0] === '' ? 1 : parseInt(p[0], 10);
                var faces = parseInt(p[1], 10);
                if (neg || qtd < 1 || FACES.indexOf(faces) === -1) return null;
                if (!(faces in byFaces)) { byFaces[faces] = 0; order.push(faces); }
                byFaces[faces] = Math.min(MAX_QTD, byFaces[faces] + qtd);
            } else {
                bonus += (neg ? -1 : 1) * parseInt(tok, 10);
            }
        }

        bonus = Math.max(-MAX_MOD, Math.min(MAX_MOD, bonus));
        if (!order.length && bonus === 0) return null;

        return {
            dados: order.map(function (fc) { return { qtd: byFaces[fc], faces: fc }; }),
            bonus: bonus
        };
    }

    function format(parsed) {
        if (!parsed) return '';
        var txt = (parsed.dados || []).filter(function (d) { return d.qtd > 0; })
            .map(function (d) { return d.qtd + 'd' + d.faces; }).join('+');
        var b = parseInt(parsed.bonus || 0, 10) || 0;
        if (b !== 0) txt += (b > 0 ? (txt ? '+' : '') : '-') + Math.abs(b);
        return txt;
    }

    function normalize(formula) { return format(parse(formula)); }

    function range(formula) {
        var p = typeof formula === 'string' ? parse(formula) : formula;
        if (!p) return null;
        var min = p.bonus, max = p.bonus;
        p.dados.forEach(function (d) { min += d.qtd; max += d.qtd * d.faces; });
        return { min: min, max: max };
    }

    function rand(faces) {
        if (global.crypto && global.crypto.getRandomValues) {
            var a = new Uint32Array(1);
            global.crypto.getRandomValues(a);
            return (a[0] % faces) + 1;
        }
        return Math.floor(Math.random() * faces) + 1;
    }

    /**
     * mode 'damage' (padrão): soma todos os dados + bônus.
     * mode 'attack': regra do Ark — rola todos e usa o MAIOR resultado + bônus.
     * multiplicador (crítico): multiplica apenas os DADOS (manual, cap. Crítico).
     */
    function roll(formula, mode, multiplicador) {
        var p = typeof formula === 'string' ? parse(formula) : formula;
        if (!p) throw new Error('Fórmula inválida. Use algo como 4d20+5 ou 3d12+3d6+2d8+5.');
        mode = mode || 'damage';
        multiplicador = Math.max(1, parseInt(multiplicador || 1, 10) || 1);

        var grupos = [], flat = [];
        p.dados.forEach(function (d) {
            var rolls = [];
            for (var i = 0; i < d.qtd * (mode === 'damage' ? multiplicador : 1); i++) rolls.push(rand(d.faces));
            grupos.push({ qtd: d.qtd, faces: d.faces, rolls: rolls });
            flat = flat.concat(rolls);
        });

        var dadosTotal;
        if (mode === 'attack') {
            dadosTotal = flat.length ? Math.max.apply(null, flat) : 0;
        } else {
            dadosTotal = flat.reduce(function (s, v) { return s + v; }, 0);
        }

        var natural20 = p.dados.some(function (d) { return d.faces === 20; }) &&
            grupos.some(function (g) { return g.faces === 20 && g.rolls.indexOf(20) !== -1; });

        return {
            formula: format(p),
            mode: mode,
            total: dadosTotal + p.bonus,
            dadosTotal: dadosTotal,
            bonus: p.bonus,
            grupos: grupos,
            rolls: flat,
            natural20: natural20,
            maiorD20: (function () {
                var d20 = [];
                grupos.forEach(function (g) { if (g.faces === 20) d20 = d20.concat(g.rolls); });
                return d20.length ? Math.max.apply(null, d20) : null;
            })()
        };
    }

    /** Texto curto: "[12, 7, 3] +5" agrupado por dado. */
    function describe(result) {
        if (!result) return '';
        var parts = result.grupos.map(function (g) { return g.rolls.length + 'd' + g.faces + '[' + g.rolls.join(', ') + ']'; });
        var b = result.bonus ? (result.bonus > 0 ? ' +' : ' ') + result.bonus : '';
        return parts.join(' ') + b;
    }

    global.ArkDice = {
        FACES: FACES,
        parse: parse,
        format: format,
        normalize: normalize,
        range: range,
        roll: roll,
        describe: describe,
        isValid: function (f) { return parse(f) !== null; }
    };
})(window);
