<?php

namespace App\Http\ViewComposers;

use App\Models\SessionParticipant;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Compartilha a sessão ativa do usuário com as views.
 *
 * OTIMIZAÇÃO: este composer está registrado em '*' (todas as views). Antes,
 * cada view/partial/componente renderizado disparava UMA consulta ao banco —
 * uma página de ficha chegava a fazer dezenas de consultas iguais. Agora o
 * resultado é calculado uma única vez por requisição.
 */
class SessionComposer
{
    private static bool $resolved = false;
    private static $activeSession = null;

    public function compose(View $view)
    {
        if (!self::$resolved) {
            self::$resolved = true;

            if (Auth::check()) {
                $participant = SessionParticipant::where('user_id', Auth::id())
                    ->with('session')
                    ->first();

                if ($participant && $participant->session && $participant->session->status === 'active') {
                    self::$activeSession = $participant->session;
                }
            }
        }

        $view->with('activeSession', self::$activeSession);
    }

    /** Para testes / requisições longas. */
    public static function reset(): void
    {
        self::$resolved = false;
        self::$activeSession = null;
    }
}
