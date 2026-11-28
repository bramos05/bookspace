<?php

namespace App\Http\Controllers;

use App\Models\Livro;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class FavoritoController extends Controller
{
    // Mostrar os favoritos do utilizador autenticado
    public function index(): View
    {
        $favoritos = Auth::user()
            ->favoritos()
            ->with('categoria')
            ->get();

        return view('favoritos.index', compact('favoritos'));
    }

    // Adicionar livro aos favoritos
    public function store(Livro $livro): RedirectResponse
    {
        $user = Auth::user();

        // Adicionar apenas se ainda não existir
        $user->favoritos()->syncWithoutDetaching([$livro->id]);

        return back()->with(
            'success',
            'Livro adicionado aos favoritos com sucesso!'
        );
    }

    // Remover livro dos favoritos
    public function destroy(Livro $livro): RedirectResponse
    {
        $user = Auth::user();

        $user->favoritos()->detach($livro->id);

        return back()->with(
            'success',
            'Livro removido dos favoritos com sucesso!'
        );
    }
}
