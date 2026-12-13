<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CharacterController;
use App\Http\Controllers\RollController;
use App\Http\Controllers\RegraController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\DinoController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

// =====================================================
// ROTAS PÚBLICAS (sem autenticação e SEM SESSÃO)
// =====================================================
Route::get('/media/{path}', [MediaController::class, 'show'])
    ->where('path', '.*')
    ->name('media.show')
    ->withoutMiddleware([
        \App\Http\Middleware\StartSession::class,
        \App\Http\Middleware\VerifyCsrfToken::class,
    ]);

// =====================================================
// ROTAS PÚBLICAS (com sessão, mas sem autenticação)
// =====================================================

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/regras', [RegraController::class, 'index'])->name('regras');
Route::get('/regras/download', [RegraController::class, 'download'])->name('regras.download');
Route::get('/offline', fn() => view('offline'))->name('offline');
Route::get('/jogo', function () {
    return view('jogo');
})->name('jogo');

// =====================================================
// ROTAS PROTEGIDAS (autenticação + verificação de email)
// =====================================================

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/perfil', [PerfilController::class, 'index'])->name('perfil');
    Route::resource('fichas', CharacterController::class);

    // NOVAS ROTAS PARA COMPARTILHAMENTO
    Route::post('/fichas/{ficha}/share', [CharacterController::class, 'share'])->name('fichas.share');
    Route::post('/fichas/resgatar', [CharacterController::class, 'resgatar'])->name('fichas.resgatar');
    Route::post('/fichas/{ficha}/pin', [CharacterController::class, 'pin'])->name('fichas.pin');

    Route::prefix('rolagens')->name('rolagens.')->group(function () {
        Route::get('/', [RollController::class, 'index'])->name('index');
        Route::get('/char/{id}', [RollController::class, 'loadCharacter'])->name('load');
        Route::post('/save', [RollController::class, 'saveRoll'])->name('save');
        Route::post('/arma/salvar', [RollController::class, 'saveWeapon'])->name('saveWeapon');
    });

    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'edit'])->name('edit');
        Route::patch('/', [ProfileController::class, 'update'])->name('update');
        Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');
    });

    Route::post('/dino-record', [DinoController::class, 'saveRecord'])->name('dino.record');
    Route::get('/dino-record', [DinoController::class, 'getRecord'])->name('dino.record.get');
});

// Rotas do Mestre
Route::middleware(['auth'])->prefix('mestre')->name('master.')->group(function () {
    Route::get('/mesa', [MasterController::class, 'index'])->name('mesa');
    Route::get('/buscar/{crystalId}', [MasterController::class, 'buscarJogador'])->name('buscar.jogador');
    Route::post('/criar-mesa', [MasterController::class, 'criarMesa'])->name('criar.mesa');
    Route::get('/sessao/{code}', [MasterController::class, 'showSessao'])->name('sessao');
    Route::get('/sessao/{code}/participantes', [MasterController::class, 'getParticipantesComRolagens'])->name('sessao.participantes');
    Route::post('/sessao/{code}/encerrar', [MasterController::class, 'encerrarMesa'])->name('encerrar.mesa');
});

// Rotas de Sessão para jogadores
Route::middleware(['auth'])->prefix('sessao')->name('session.')->group(function () {
    Route::get('/entrar', [SessionController::class, 'entrarForm'])->name('entrar.form');
    Route::post('/entrar', [SessionController::class, 'entrar'])->name('entrar');
    Route::get('/minha-sessao', [SessionController::class, 'getMinhaSessao'])->name('minha');
    Route::get('/stream', [SessionController::class, 'stream'])->name('stream'); // SSE
    Route::post('/sair', [SessionController::class, 'sair'])->name('sair');
});

// =====================================================
// MANUTENÇÃO (somente usuário logado com cargo "mestre")
// Úteis na Hostinger quando não há acesso SSH.
// =====================================================
Route::middleware(['auth'])->group(function () {
    $soMestre = function () {
        abort_unless(auth()->user()?->cargo === 'mestre', 403, 'Apenas mestres podem executar manutenção.');
    };

    Route::get('/criar-link-storage', function () use ($soMestre) {
        $soMestre();
        try {
            Artisan::call('storage:link');
            return '✅ Link simbólico do storage criado com sucesso!';
        } catch (\Exception $e) {
            return '❌ Erro: ' . $e->getMessage();
        }
    });

    Route::get('/limpar-cache', function () use ($soMestre) {
        $soMestre();
        try {
            Artisan::call('optimize:clear');
            return '✅ Cache do Laravel limpo com sucesso!';
        } catch (\Exception $e) {
            return '❌ Erro: ' . $e->getMessage();
        }
    });

    // Mostra quais migrations já rodaram e quais estão pendentes (não altera nada).
    Route::get('/manutencao/status', function () use ($soMestre) {
        $soMestre();
        Artisan::call('migrate:status');
        $status = Artisan::output();
        Artisan::call('about');
        return response('<pre>' . e($status) . PHP_EOL . e(Artisan::output()) . '</pre>');
    });

    // Recria os caches de configuração, rotas e telas (deixa o site mais rápido).
    // Use depois de cada atualização, DEPOIS do /manutencao/migrar.
    Route::get('/manutencao/otimizar', function () use ($soMestre) {
        $soMestre();
        try {
            Artisan::call('optimize:clear');
            Artisan::call('config:cache');
            Artisan::call('route:cache');
            Artisan::call('view:cache');
            return response('<pre>✅ Caches recriados (config, rotas e telas).</pre>');
        } catch (\Throwable $e) {
            Artisan::call('optimize:clear');
            return response('<pre>❌ Erro: ' . e($e->getMessage()) . PHP_EOL . 'Caches limpos para o site continuar funcionando.</pre>', 500);
        }
    });

    // Roda as migrations pendentes (ex.: título/arsenal/inventário da v3) sem SSH.
    Route::get('/manutencao/migrar', function () use ($soMestre) {
        $soMestre();
        try {
            Artisan::call('migrate', ['--force' => true]);
            $out = Artisan::output();
            Artisan::call('optimize:clear');
            return response('<pre>✅ Migrations executadas' . PHP_EOL . PHP_EOL . e($out) . '</pre>');
        } catch (\Throwable $e) {
            return response('<pre>❌ Erro: ' . e($e->getMessage()) . '</pre>', 500);
        }
    });
});

Route::get('/ping', function () {
    return response()->json(['status' => 'ok']);
})->middleware('auth');

require __DIR__ . '/auth.php';
//https://rpgark.com.br/limpar-cache
//https://rpgark.com.br/criar-link-storage
