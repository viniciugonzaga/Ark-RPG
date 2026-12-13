<?php

namespace App\Http\Controllers;

use App\Models\Character;
use App\Models\RollLog;
use App\Support\DiceFormula;
use Illuminate\Http\Request;

class RollController extends Controller
{
    public function index()
    {
        $characters = Character::where('user_id', auth()->id())
            ->orderBy('name')
            ->get(['id', 'name', 'class_main', 'class_sub', 'level', 'image']);
        return view('rolagens.index', compact('characters'));
    }

    public function loadCharacter($id)
    {
        $char = Character::with(['mutations', 'bonuses'])
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        // AGORA: pega o ÚLTIMO log do USUÁRIO (independe da ficha)
        $rollLog = RollLog::where('user_id', auth()->id())
            ->latest('id')
            ->first();

        return response()->json([
            'char' => array_merge($char->toArray(), [
                'arsenal' => $this->toLegacyShape($char->armas),
            ]),
            'lastRoll' => $rollLog ? [
                'dice_result'  => $rollLog->dice_result,
                'event_result' => $rollLog->event_result,
            ] : null,
        ]);
    }

    public function saveRoll(Request $request)
    {
        $request->validate([
            'character_id' => 'required|exists:fichas,id',
            'dice_result'  => 'nullable',
            'event_result' => 'nullable',
        ]);

        $userId = auth()->id();

        // AGORA: uma linha por usuário. Sempre atualiza a mesma.
        $rollLog = RollLog::where('user_id', $userId)->latest('id')->first();
        if (!$rollLog) {
            $rollLog = new RollLog(['user_id' => $userId]);
        }

        // Referência de qual ficha estava em uso no último roll
        $rollLog->character_id = (int) $request->character_id;

        if ($request->has('dice_result') && !is_null($request->dice_result)) {
            $rollLog->dice_result = $request->dice_result;
        }
        if ($request->has('event_result') && !is_null($request->event_result)) {
            $rollLog->event_result = $request->event_result;
        }

        $rollLog->updated_at = now();
        $rollLog->save();

        return response()->json(['status' => 'ok']);
    }

    /**
     * Salva/atualiza UMA arma no arsenal da ficha (coluna `armas`).
     * Antes gravava em `arsenal`, apagando o texto do inventário.
     */
    public function saveWeapon(Request $request)
    {
        $request->validate([
            'character_id'  => ['required', 'exists:fichas,id'],
            'weapon.name'   => ['required', 'string', 'max:120'],
            'weapon.hit'    => ['nullable', 'string', 'max:120'],
            'weapon.damage' => ['nullable', 'string', 'max:120'],
        ]);

        $character = Character::where('user_id', auth()->id())
            ->findOrFail($request->character_id);

        $name   = trim((string) $request->input('weapon.name'));
        $hitRaw = trim((string) $request->input('weapon.hit'));
        $dmgRaw = trim((string) $request->input('weapon.damage'));
        $hit    = DiceFormula::normalize($hitRaw);
        $damage = DiceFormula::normalize($dmgRaw);

        if ($name === '') {
            return response()->json(['message' => 'O nome da arma é obrigatório.'], 422);
        }
        if (($hitRaw !== '' && $hit === '') || ($dmgRaw !== '' && $damage === '')) {
            return response()->json(['message' => 'Fórmula inválida. Use algo como 4d20+5 ou 3d12+3d6+2d8+5.'], 422);
        }
        if ($hit === '' && $damage === '') {
            return response()->json(['message' => 'Informe ao menos um campo de acerto ou dano.'], 422);
        }

        $weapons = $character->armas;
        $novo = ['nome' => $name, 'acerto' => $hit, 'dano' => $damage];

        $existingIndex = null;
        foreach ($weapons as $index => $weapon) {
            if (mb_strtolower(trim($weapon['nome'])) === mb_strtolower($name)) {
                $existingIndex = $index;
                break;
            }
        }

        if ($existingIndex !== null) {
            $weapons[$existingIndex] = array_merge($weapons[$existingIndex], $novo);
        } else {
            $weapons[] = $novo;
        }

        $character->armas = $weapons;
        $character->save();

        return response()->json(['status' => 'ok', 'arsenal' => $this->toLegacyShape($character->armas)]);
    }

    /**
     * Formato que a tela de rolagens consome: {name, hit, damage, ...}.
     */
    private function toLegacyShape(array $armas): array
    {
        return array_map(fn ($a) => [
            'name'          => $a['nome'],
            'hit'           => $a['acerto'],
            'damage'        => $a['dano'],
            'margem'        => $a['margem'] ?? null,
            'multiplicador' => $a['multiplicador'] ?? null,
            'notas'         => $a['notas'] ?? null,
        ], $armas);
    }
}
