<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RegraController extends Controller
{
    public function index()
    {
        // Certifique-se que o arquivo está em resources/views/regras/index.blade.php
        return view('regras.index');
    }

    public function download()
    {
        // O caminho antigo (pdfs/manual-ark.pdf) não existia no projeto → download quebrado.
        $file = collect(['pdfs/Manual-Ark-RPG.pdf', 'pdfs/manual.pdf', 'pdfs/manual-ark.pdf'])
            ->map(fn ($f) => public_path($f))
            ->first(fn ($f) => file_exists($f));

        if (!$file) {
            return redirect()->back()->with('error', 'Arquivo não encontrado no servidor.');
        }

        return response()->download($file, 'Manual-Ark-RPG.pdf');
    }
}