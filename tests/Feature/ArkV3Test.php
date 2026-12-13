<?php

use App\Models\Character;
use App\Models\User;
use App\Support\DiceFormula;

function fichaPayload(array $extra = []): array
{
    return array_merge([
        'name' => 'Kael', 'titulo' => 'Domador de Feras', 'level' => 5, 'age' => 30,
        'class_main' => 'Humano', 'class_sub' => 'Hades',
        'agi' => 2, 'for' => 3, 'int' => 1, 'set' => 1, 'vig' => 2,
        'vida' => 40, 'armadura' => 10, 'determinacao' => 5, 'folego' => 5, 'resistencia' => 5,
        'lore' => "Nasceu na ilha.\nSobreviveu.",
        'inventario' => "Corda\nTocha\n  Faca (com recuo proposital)",
        'armas_json' => json_encode([
            ['nome' => 'Lança', 'acerto' => '4d20+5', 'dano' => '3d12+3d6+2d8+1d10+5', 'margem' => 18, 'multiplicador' => 3],
            ['nome' => 'Arco', 'acerto' => '2d20 + 2d20 + 2', 'dano' => '2d8+1d8+4'],
            ['nome' => '', 'acerto' => '1d20'], // sem nome → descartada
        ]),
        'mutations' => [['origin' => 'Fogo', 'name' => 'Pele de Brasa', 'description' => 'Queima']],
        'bonuses' => [['name' => 'Furtividade', 'value' => 5]],
    ], $extra);
}

test('DiceFormula normaliza combinações de dados', function () {
    expect(DiceFormula::normalize('4d20+5'))->toBe('4d20+5')
        ->and(DiceFormula::normalize('3d12+3d6+2d8+1d10+5'))->toBe('3d12+3d6+2d8+1d10+5')
        ->and(DiceFormula::normalize('2d6 + 2d6 + 3'))->toBe('4d6+3')
        ->and(DiceFormula::normalize('d20'))->toBe('1d20')
        ->and(DiceFormula::normalize('3d7'))->toBe('')
        ->and(DiceFormula::range('4d20+5'))->toBe(['min' => 9, 'max' => 85]);
});

test('criar ficha salva título, inventário e arsenal', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->post('/fichas', fichaPayload())->assertRedirect();

    $ficha = Character::first();
    expect($ficha->titulo)->toBe('Domador de Feras')
        ->and($ficha->inventario)->toBe("Corda\nTocha\n  Faca (com recuo proposital)")
        ->and($ficha->armas)->toHaveCount(2)
        ->and($ficha->armas[0]['dano'])->toBe('3d12+3d6+2d8+1d10+5')
        ->and($ficha->armas[0]['margem'])->toBe(18)
        ->and($ficha->armas[1]['acerto'])->toBe('4d20+2')
        ->and($ficha->armas[1]['dano'])->toBe('3d8+4');
});

test('visualização e edição renderizam título, arsenal e inventário sem recuo', function () {
    $user = User::factory()->create();
    $this->actingAs($user)->post('/fichas', fichaPayload());
    $ficha = Character::first();

    $html = $this->get("/fichas/{$ficha->id}")->assertOk()->getContent();
    expect($html)->toContain('Domador de Feras')
        ->toContain('3d12+3d6+2d8+1d10+5')
        ->toContain('pdf-page-arsenal')
        ->toContain('ark-fx--brasas')
        ->toContain('<pre class="inventario-texto text-gray-300 bg-black/40 rounded-lg border shadow-inner" style="border-color:var(--theme-border)">Corda');

    $this->get("/fichas/{$ficha->id}/edit")->assertOk()->assertSee('Domador de Feras')->assertSee('armas_json', false);
});

test('update não permite trocar o dono da ficha', function () {
    $dono = User::factory()->create();
    $outro = User::factory()->create();
    $this->actingAs($dono)->post('/fichas', fichaPayload());
    $ficha = Character::first();

    $this->actingAs($dono)->put("/fichas/{$ficha->id}", fichaPayload(['user_id' => $outro->id, 'name' => 'Kael 2']))->assertRedirect();

    expect($ficha->fresh()->user_id)->toBe($dono->id)->and($ficha->fresh()->name)->toBe('Kael 2');
});

test('ficha resgatada é uma cópia independente (snapshot)', function () {
    $dono = User::factory()->create();
    $jogador = User::factory()->create();

    $this->actingAs($dono)->post('/fichas', fichaPayload());
    $original = Character::first();
    $code = $this->actingAs($dono)->postJson("/fichas/{$original->id}/share")->json('code');

    $this->actingAs($jogador)->post('/fichas/resgatar', ['code' => $code])->assertRedirect('/fichas');
    $copia = Character::where('user_id', $jogador->id)->firstOrFail();

    // Dono altera a original
    $this->actingAs($dono)->put("/fichas/{$original->id}", fichaPayload([
        'name' => 'Kael Alterado', 'titulo' => 'Rei Caído', 'inventario' => 'Nada',
        'armas_json' => json_encode([['nome' => 'Machado', 'acerto' => '1d20', 'dano' => '1d4']]),
        'mutations' => [['name' => 'Nova Mutação']],
    ]));

    $copia->refresh();
    expect($copia->name)->toBe('Kael')
        ->and($copia->titulo)->toBe('Domador de Feras')
        ->and($copia->inventario)->toBe("Corda\nTocha\n  Faca (com recuo proposital)")
        ->and($copia->armas)->toHaveCount(2)
        ->and($copia->mutations()->pluck('name')->all())->toBe(['Pele de Brasa'])
        ->and($copia->is_resgatada)->toBeTrue();

    // Jogador altera a cópia → original não muda
    $this->actingAs($jogador)->put("/fichas/{$copia->id}", fichaPayload(['name' => 'Cópia do Jogador']));
    expect($original->fresh()->name)->toBe('Kael Alterado');
});

test('rolagens salva arma no arsenal sem apagar o inventário', function () {
    $user = User::factory()->create();
    $this->actingAs($user)->post('/fichas', fichaPayload());
    $ficha = Character::first();

    $this->postJson('/rolagens/arma/salvar', [
        'character_id' => $ficha->id,
        'weapon' => ['name' => 'Besta', 'hit' => '3d20+2', 'damage' => '2d10+1d6+3'],
    ])->assertOk();

    $ficha->refresh();
    expect($ficha->armas)->toHaveCount(3)
        ->and($ficha->inventario)->toContain('Corda');

    $this->getJson("/rolagens/char/{$ficha->id}")->assertOk()->assertJsonPath('char.arsenal.2.damage', '2d10+1d6+3');
});

test('modo mobile troca as views e o modo web mantém as originais', function () {
    $user = User::factory()->create();
    $this->actingAs($user)->post('/fichas', fichaPayload());
    $ficha = Character::first();

    $mobile = $this->withUnencryptedCookie('ark_view', 'mobile')->get('/fichas');
    $mobile->assertOk()->assertHeader('X-Ark-View', 'mobile');
    expect($mobile->getContent())->toContain('m-tabbar');

    $mobileShow = $this->withUnencryptedCookie('ark_view', 'mobile')->get("/fichas/{$ficha->id}");
    $mobileShow->assertOk();
    expect($mobileShow->getContent())->toContain('Domador de Feras')->toContain('m-ficha');

    $web = $this->withUnencryptedCookie('ark_view', 'web')->get('/fichas');
    $web->assertOk()->assertHeader('X-Ark-View', 'web');
    expect($web->getContent())->not->toContain('m-tabbar');
});

test('PWA (?source=pwa) abre direto na versão mobile', function () {
    $res = $this->withHeader('User-Agent', 'Mozilla/5.0 (Linux; Android 14) Mobile')->get('/?source=pwa');
    $res->assertOk()->assertHeader('X-Ark-View', 'mobile')->assertCookie('ark_pwa', '1', false);
});

test('?view=web grava a preferência e redireciona', function () {
    $this->get('/regras?view=web')->assertRedirect()->assertCookie('ark_view_pref', 'web', false);
});

test('todas as telas principais renderizam nos dois modos', function () {
    $user = User::factory()->create(['cargo' => 'mestre']);
    $this->actingAs($user)->post('/fichas', fichaPayload());
    $ficha = Character::first();

    $urls = ['/', '/regras', '/jogo', '/fichas', '/fichas/create', "/fichas/{$ficha->id}", "/fichas/{$ficha->id}/edit",
             '/rolagens', '/perfil', '/profile', '/sessao/entrar', '/mestre/mesa'];

    foreach (['web', 'mobile'] as $mode) {
        foreach ($urls as $url) {
            $res = $this->withUnencryptedCookie('ark_view', $mode)->get($url);
            expect($res->status())->toBe(200, "{$mode} {$url} → {$res->status()}");
        }
    }
});
