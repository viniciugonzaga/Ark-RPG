<?php

namespace App\Http\Controllers;

use App\Models\Character;
use App\Support\DiceFormula;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CharacterController extends Controller
{
    /**
     * Formatos de imagem aceitos para o Tema de Fundo.
     */
    private const BACKGROUND_MIMES = 'jpg,jpeg,png,webp,gif,bmp';
    private const BACKGROUND_MIMETYPES = 'image/jpeg,image/png,image/webp,image/gif,image/bmp';
    private const BACKGROUND_MIN_KB = 10;      // 10 KB
    private const BACKGROUND_MAX_KB = 8192;    // 8 MB

    /**
     * Campos escalares que o formulário pode alterar (whitelist).
     * Antes o update usava $request->except(...), o que permitia enviar
     * campos como user_id / original_character_id manualmente.
     */
    private const EDITABLE_FIELDS = [
        'name', 'titulo', 'level', 'age', 'class_main', 'class_sub', 'lore', 'inventario',
        'agi', 'for', 'int', 'set', 'vig',
        'vida', 'armadura', 'determinacao', 'folego', 'resistencia',
    ];

    private function getStorageDisk()
    {
        return config('filesystems.image_disk', 'public');
    }

    private function validationMessages(): array
    {
        return [
            'background_image.file'      => 'Falha no upload do tema de fundo. Verifique o arquivo e tente novamente.',
            'background_image.mimes'     => 'O tema de fundo deve ser um arquivo do tipo: JPG, JPEG, PNG, WEBP, GIF ou BMP.',
            'background_image.mimetypes' => 'O tipo real do arquivo não é uma imagem suportada. Use JPG, PNG, WEBP, GIF ou BMP.',
            'background_image.min'       => 'O tema de fundo deve ter no mínimo 10 KB.',
            'background_image.max'       => 'O tema de fundo não pode exceder 8 MB.',
            'background_image.uploaded'  => 'Falha no upload. A imagem pode ter excedido o limite do servidor (upload_max_filesize).',
            'image.mimes'                => 'A pele (IMG) deve ser do tipo: JPG, JPEG, PNG ou WEBP.',
            'image.max'                  => 'A pele (IMG) não pode exceder 2 MB.',
            'titulo.max'                 => 'O título pode ter no máximo 80 caracteres.',
            'armas_json.json'            => 'Os dados do arsenal estão corrompidos. Recarregue a página e tente novamente.',
        ];
    }

    private function rules(bool $creating): array
    {
        $req = $creating ? 'required' : 'sometimes';

        return [
            'name'         => [$req, 'string', 'max:255'],
            'titulo'       => ['nullable', 'string', 'max:80'],
            'image'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'background_image' => [
                'nullable', 'file',
                'mimes:' . self::BACKGROUND_MIMES,
                'mimetypes:' . self::BACKGROUND_MIMETYPES,
                'min:' . self::BACKGROUND_MIN_KB,
                'max:' . self::BACKGROUND_MAX_KB,
            ],
            'remove_background_image' => ['nullable', 'boolean'],
            'level'        => [$req, 'integer', 'min:1'],
            'age'          => ['nullable', 'integer'],
            'class_main'   => [$req, 'string', 'max:60'],
            'class_sub'    => ['nullable', 'string', 'max:60'],
            'lore'         => ['nullable', 'string'],
            'inventario'   => ['nullable', 'string', 'max:20000'],
            'armas_json'   => ['nullable', 'json'],
            'agi'          => [$req, 'integer', 'min:0'],
            'for'          => [$req, 'integer', 'min:0'],
            'int'          => [$req, 'integer', 'min:0'],
            'set'          => [$req, 'integer', 'min:0'],
            'vig'          => [$req, 'integer', 'min:0'],
            'vida'         => ['nullable', 'integer'],
            'armadura'     => ['nullable', 'integer'],
            'determinacao' => ['nullable', 'integer'],
            'folego'       => ['nullable', 'integer'],
            'resistencia'  => ['nullable', 'integer'],
        ];
    }

    /**
     * Monta os dados escalares a partir do request validado.
     */
    private function payloadFromRequest(Request $request): array
    {
        $data = $request->only(self::EDITABLE_FIELDS);

        if (array_key_exists('titulo', $data)) {
            $titulo = trim((string) $data['titulo']);
            $data['titulo'] = $titulo === '' ? null : $titulo;
        }

        if (array_key_exists('inventario', $data)) {
            // Sem recuo/margem acidental: remove só quebras de linha nas pontas.
            $data['inventario'] = trim(str_replace("\r\n", "\n", (string) $data['inventario']), "\n");
        }

        foreach (['vida', 'armadura', 'determinacao', 'folego', 'resistencia'] as $stat) {
            if (array_key_exists($stat, $data) && ($data[$stat] === null || $data[$stat] === '')) {
                $data[$stat] = 0;
            }
        }

        if ($request->has('armas_json')) {
            $data['armas'] = DiceFormula::normalizeArmas((string) $request->input('armas_json'));
        }

        // Colunas novas só são gravadas se a migration já rodou.
        foreach (['titulo', 'inventario', 'armas'] as $col) {
            if (array_key_exists($col, $data) && !Character::hasColumnCached($col)) {
                if ($col === 'inventario') {
                    $data['arsenal'] = $data['inventario'];
                }
                unset($data[$col]);
            }
        }

        return $data;
    }

    // =========================================================
    // CRUD
    // =========================================================

    public function index()
    {
        // Antes carregava mutações, bônus, poderes e rituais de TODAS as fichas
        // sem usar nenhum deles na listagem. Agora só o necessário.
        $query = Auth::user()->characters()->with('originalUser:id,name');

        if (Character::hasColumnCached('is_pinned')) {
            $query->orderByDesc('is_pinned');
        }

        $characters = $query->latest()->get();

        return view('fichas.index', compact('characters'));
    }

    public function create()
    {
        return view('fichas.create');
    }

    public function store(Request $request)
    {
        $request->validate($this->rules(true), $this->validationMessages());

        $data = $this->payloadFromRequest($request);

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeCharacterImage($request->file('image'));
        }

        if ($request->hasFile('background_image')) {
            $data['background_image'] = $this->storeBackgroundImage($request->file('background_image'));
        }

        $character = DB::transaction(function () use ($data, $request) {
            $char = new Character($data);
            $char->user_id = Auth::id();
            if (array_key_exists('arsenal', $data)) {
                $char->arsenal = $data['arsenal'];
            }
            $char->save();
            $this->syncRelationsBulk($char, $request);
            return $char;
        });

        return redirect()->route('fichas.show', $character->id)->with('success', 'Unidade Registrada.');
    }

    public function show($id)
    {
        $ficha = Character::with(['mutations', 'bonuses', 'survivorPowers', 'rituals', 'originalUser:id,name'])
            ->findOrFail($id);

        if ((int) $ficha->user_id !== (int) Auth::id()) {
            abort(403, 'Acesso negado a Ficha.');
        }

        return view('fichas.show', compact('ficha'));
    }

    public function edit($id)
    {
        $ficha = Character::with(['mutations', 'bonuses', 'survivorPowers', 'rituals'])
            ->findOrFail($id);

        if ((int) $ficha->user_id !== (int) Auth::id()) {
            abort(403);
        }

        return view('fichas.edit', compact('ficha'));
    }

    public function update(Request $request, $id)
    {
        $ficha = Character::findOrFail($id);

        if ((int) $ficha->user_id !== (int) Auth::id()) {
            abort(403);
        }

        $request->validate($this->rules(false), $this->validationMessages());

        $data = $this->payloadFromRequest($request);

        $oldImagePath = $ficha->image;
        $oldBackgroundPath = $ficha->background_image;

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeCharacterImage($request->file('image'));
        }

        if ($request->hasFile('background_image')) {
            $data['background_image'] = $this->storeBackgroundImage($request->file('background_image'));
        } elseif ($request->boolean('remove_background_image')) {
            $data['background_image'] = null;
        }

        DB::transaction(function () use ($ficha, $data, $request) {
            // Atualiza SOMENTE esta linha (id da ficha do próprio usuário).
            $ficha->fill($data);
            if (array_key_exists('arsenal', $data)) {
                $ficha->arsenal = $data['arsenal'];
            }
            $ficha->save();

            $ficha->mutations()->delete();
            $ficha->bonuses()->delete();
            $ficha->survivorPowers()->delete();
            $ficha->rituals()->delete();

            $this->syncRelationsBulk($ficha, $request);
        });

        if (array_key_exists('image', $data) && $oldImagePath && $oldImagePath !== $data['image']) {
            $this->deleteStoredFileIfUnused('image', $oldImagePath, $ficha->id);
        }

        if (array_key_exists('background_image', $data) && $oldBackgroundPath && $oldBackgroundPath !== $data['background_image']) {
            $this->deleteStoredFileIfUnused('background_image', $oldBackgroundPath, $ficha->id);
        }

        return redirect()->route('fichas.show', $ficha->id)->with('success', 'DNA Reconfigurado.');
    }

    public function destroy($id)
    {
        $character = Character::findOrFail($id);

        if ((int) $character->user_id !== (int) Auth::id()) {
            abort(403, 'Ação não autorizada.');
        }

        DB::transaction(function () use ($character) {
            $character->mutations()->delete();
            $character->bonuses()->delete();
            $character->survivorPowers()->delete();
            $character->rituals()->delete();
            $character->delete();
        });

        if ($character->image) {
            $this->deleteStoredFileIfUnused('image', $character->image);
        }

        if ($character->background_image) {
            $this->deleteStoredFileIfUnused('background_image', $character->background_image);
        }

        return redirect()->route('fichas.index')->with('success', 'Unidade eliminada.');
    }

    public function pin($id)
    {
        if (!Character::hasColumnCached('is_pinned')) {
            return response()->json([
                'message' => 'A funcionalidade de fixar ficha não está disponível: estrutura do banco incompleta (is_pinned).',
            ], 503);
        }

        $ficha = Character::findOrFail($id);

        if ((int) $ficha->user_id !== (int) Auth::id()) {
            abort(403, 'Ação não autorizada.');
        }

        if (!$ficha->is_pinned) {
            $pinnedCount = Character::where('user_id', Auth::id())
                ->where('is_pinned', true)
                ->count();

            if ($pinnedCount >= 3) {
                return response()->json([
                    'message' => 'Você já tem 3 fichas fixadas. Desafixe uma ficha para continuar.',
                ], 422);
            }
        }

        $ficha->is_pinned = !$ficha->is_pinned;
        $ficha->save();

        return response()->json([
            'pinned' => (bool) $ficha->is_pinned,
            'message' => $ficha->is_pinned ? 'Ficha fixada com sucesso.' : 'Ficha desafixada com sucesso.',
        ]);
    }

    // =========================================================
    // Compartilhamento / Resgate
    // =========================================================

    public function share(Request $request, $id)
    {
        if (!$this->shareSchemaIsAvailable()) {
            $message = 'O compartilhamento de ficha não está disponível: estrutura do banco incompleta (share_code/is_resgatada/original_user_id).';
            return response()->json(['message' => $message], 503);
        }

        $ficha = Character::findOrFail($id);
        if ((int) $ficha->user_id !== (int) Auth::id()) {
            abort(403, 'Você não é o dono desta ficha.');
        }

        if ($ficha->is_resgatada) {
            return response()->json([
                'message' => 'Fichas resgatadas não podem ser compartilhadas.',
            ], 422);
        }

        $code = $ficha->share();
        return response()->json(['code' => $code]);
    }

    /**
     * Resgate = FOTOGRAFIA (snapshot) da ficha no momento do resgate.
     *
     * A cópia é 100% independente:
     *  - nova linha em `fichas` com outro id e outro dono;
     *  - mutações / bônus / poderes / rituais duplicados com o novo id;
     *  - imagem e tema de fundo copiados para NOVOS arquivos (antes, se a
     *    cópia falhasse, as duas fichas apontavam para o MESMO arquivo e
     *    trocar a imagem de uma afetava a outra);
     *  - armas, título e inventário copiados por valor.
     * Alterações do criador depois do resgate NÃO chegam na cópia, e
     * alterações de quem resgatou NÃO voltam para o original.
     */
    public function resgatar(Request $request)
    {
        if (!$this->shareSchemaIsAvailable()) {
            return back()->with('error', 'O resgate de ficha não está disponível: estrutura do banco incompleta (share_code/is_resgatada/original_user_id).');
        }

        $code = strtoupper(trim((string) $request->input('code')));
        $request->merge(['code' => $code]);

        $request->validate([
            'code' => [
                'required',
                'string',
                Rule::exists('fichas', 'share_code')->where(function ($query) {
                    $query->where('is_resgatada', false);
                }),
            ],
        ], [
            'code.exists' => 'Código inválido ou expirado.',
        ]);

        $original = Character::with(['mutations', 'bonuses', 'survivorPowers', 'rituals'])
            ->whereRaw('UPPER(share_code) = ?', [$code])
            ->where('is_resgatada', false)
            ->firstOrFail();

        if ((int) $original->user_id === (int) Auth::id()) {
            return back()->with('error', 'Você já é o dono desta ficha.');
        }

        $hasOriginalCharacterId = Character::hasColumnCached('original_character_id');

        if ($hasOriginalCharacterId) {
            $alreadyRescued = Character::where('user_id', Auth::id())
                ->where('original_character_id', $original->id)
                ->exists();

            if ($alreadyRescued) {
                return back()->with('error', 'Você já resgatou esta ficha.');
            }
        }

        $novosArquivos = [];

        try {
            DB::transaction(function () use ($original, $hasOriginalCharacterId, &$novosArquivos) {
                $nova = $original->replicate([
                    'share_code', 'is_pinned', 'is_resgatada', 'original_user_id', 'original_character_id',
                    'image', 'background_image', 'created_at', 'updated_at',
                ]);

                $nova->user_id = Auth::id();
                $nova->share_code = null;
                $nova->is_resgatada = true;
                $nova->is_pinned = false;
                $nova->original_user_id = $original->user_id;
                if ($hasOriginalCharacterId) {
                    $nova->original_character_id = $original->id;
                }

                // Cópia por valor das armas (array → novo JSON)
                if (Character::hasColumnCached('armas')) {
                    $nova->armas = $original->armas;
                }

                $nova->image = $this->copyStoredFile($original->image, 'characters');
                $nova->background_image = $this->copyStoredFile($original->background_image, 'BackgroundPerso');
                $novosArquivos = array_filter([$nova->image, $nova->background_image]);

                $nova->save();

                $now = now();
                foreach (['mutations', 'bonuses', 'survivorPowers', 'rituals'] as $rel) {
                    foreach ($original->$rel as $item) {
                        $newItem = $item->replicate(['created_at', 'updated_at']);
                        $newItem->character_id = $nova->id;
                        $newItem->created_at = $now;
                        $newItem->updated_at = $now;
                        $newItem->save();
                    }
                }
            });
        } catch (\Throwable $e) {
            // Desfaz arquivos copiados se o banco falhar
            foreach ($novosArquivos as $path) {
                if ($path !== $original->image && $path !== $original->background_image) {
                    Storage::disk($this->getStorageDisk())->delete($path);
                }
            }
            report($e);
            return back()->with('error', 'Não foi possível resgatar a ficha agora. Tente novamente.');
        }

        return redirect()->route('fichas.index')
            ->with('success', 'Ficha resgatada! Ela é uma cópia independente: mudanças do criador não alteram a sua versão.');
    }

    // =========================================================
    // Relações
    // =========================================================

    private function syncRelationsBulk(Character $character, Request $request)
    {
        $now = now();

        if (is_array($request->mutations)) {
            $rows = [];
            foreach ($request->mutations as $mut) {
                if (!empty($mut['name'])) {
                    $rows[] = [
                        'character_id' => $character->id,
                        // origin/description são NOT NULL no banco: vazio quebrava o salvamento
                        'origin'       => trim((string) ($mut['origin'] ?? '')) !== '' ? $mut['origin'] : 'Inicial',
                        'name'         => $mut['name'],
                        'description'  => (string) ($mut['description'] ?? ''),
                        'created_at'   => $now,
                        'updated_at'   => $now,
                    ];
                }
            }
            if ($rows) {
                $character->mutations()->insert($rows);
            }
        }

        if (is_array($request->bonuses)) {
            $rows = [];
            foreach ($request->bonuses as $bonus) {
                if (!empty($bonus['name'])) {
                    $rows[] = [
                        'character_id' => $character->id,
                        'name'         => $bonus['name'],
                        'value'        => (int) ($bonus['value'] ?? 0),
                        'created_at'   => $now,
                        'updated_at'   => $now,
                    ];
                }
            }
            if ($rows) {
                $character->bonuses()->insert($rows);
            }
        }

        if (is_array($request->rituals)) {
            $rows = [];
            foreach ($request->rituals as $ritual) {
                if (!empty($ritual['name'])) {
                    $rows[] = [
                        'character_id' => $character->id,
                        'name'         => $ritual['name'],
                        'description'  => (string) ($ritual['description'] ?? ''),
                        'type'         => trim((string) ($ritual['type'] ?? '')) !== '' ? $ritual['type'] : 'ritual',
                        'created_at'   => $now,
                        'updated_at'   => $now,
                    ];
                }
            }
            if ($rows) {
                $character->rituals()->insert($rows);
            }
        }

        if (is_array($request->powers)) {
            $rows = [];
            foreach ($request->powers as $power) {
                if (!empty($power['name'])) {
                    $rows[] = [
                        'character_id' => $character->id,
                        'name'         => $power['name'],
                        'description'  => $power['description'] ?? null,
                        'created_at'   => $now,
                        'updated_at'   => $now,
                    ];
                }
            }
            if ($rows) {
                $character->survivorPowers()->insert($rows);
            }
        }
    }

    // =========================================================
    // Arquivos
    // =========================================================

    private function shareSchemaIsAvailable(): bool
    {
        return Character::hasColumnCached('share_code')
            && Character::hasColumnCached('is_resgatada')
            && Character::hasColumnCached('original_user_id');
    }

    private function storeCharacterImage($file): string
    {
        return $file->store('characters', $this->getStorageDisk());
    }

    private function storeBackgroundImage($file): string
    {
        return $file->store('BackgroundPerso', $this->getStorageDisk());
    }

    /**
     * Copia um arquivo para um NOVO caminho. Procura no disco configurado e
     * nos mesmos locais alternativos que o MediaController usa (public/storage,
     * public/uploads...). Se não encontrar o arquivo em lugar nenhum, retorna
     * null em vez de reaproveitar o caminho do original — assim as duas fichas
     * nunca compartilham o mesmo arquivo.
     */
    private function copyStoredFile(?string $path, string $directory): ?string
    {
        if (!$path) {
            return null;
        }

        $disk = Storage::disk($this->getStorageDisk());
        $extension = pathinfo($path, PATHINFO_EXTENSION);
        $newPath = trim($directory, '\\/') . '/' . uniqid('copy_', true) . ($extension ? '.' . $extension : '');

        try {
            if ($disk->exists($path)) {
                $disk->copy($path, $newPath);
                return $newPath;
            }

            $clean = ltrim(preg_replace('#^storage/#', '', ltrim($path, '/')), '/');
            $candidatos = [
                public_path('storage/' . $clean),
                public_path('uploads/' . $clean),
                public_path($clean),
                storage_path('app/public/' . $clean),
            ];

            foreach ($candidatos as $arquivo) {
                if (is_file($arquivo)) {
                    $stream = fopen($arquivo, 'rb');
                    $disk->put($newPath, $stream);
                    if (is_resource($stream)) {
                        fclose($stream);
                    }
                    return $newPath;
                }
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return null;
    }

    private function deleteStoredFileIfUnused(string $column, ?string $path, ?int $excludingCharacterId = null): void
    {
        if (!$path) {
            return;
        }

        $query = Character::where($column, $path);

        if ($excludingCharacterId) {
            $query->where('id', '!=', $excludingCharacterId);
        }

        if (!$query->exists()) {
            Storage::disk($this->getStorageDisk())->delete($path);
        }
    }
}
