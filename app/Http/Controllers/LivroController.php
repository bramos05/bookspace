<?php

namespace App\Http\Controllers;

use App\Models\Livro;
use App\Models\Categoria;
use Illuminate\Http\Request;

class LivroController extends Controller
{
    // Listar livros
    public function index(Request $request)
    {
        $query = Livro::with('categoria')
            ->when(auth()->check(), function ($query) {
                $query->with(['favoritos' => function ($query) {
                    $query->where('users.id', auth()->id());
                }]);
            });

        // Pesquisa por título ou autor
        if ($request->filled('pesquisa')) {
            $pesquisa = $request->pesquisa;

            $query->where(function ($q) use ($pesquisa) {
                $q->where('titulo', 'like', '%' . $pesquisa . '%')
                ->orWhere('autor', 'like', '%' . $pesquisa . '%');
            });
        }

        // Filtrar por categoria
        if ($request->filled('categoria')) {
            $query->where(
                'categoria_id',
                $request->categoria
            );
        }

        // Ordenação
        $ordem = $request->get('ordem', 'asc');

        if (!in_array($ordem, ['asc', 'desc'])) {
            $ordem = 'asc';
        }

        $livros = $query
            ->orderBy('titulo', $ordem)
            ->paginate(9)
            ->withQueryString();

        $categorias = Categoria::orderBy('nome')->get();

        return view('livros.index', compact(
            'livros',
            'categorias',
            'ordem'
        ));
    }

    // Mostrar detalhes de um livro
    public function show(Livro $livro)
    {
        $livro->load('categoria');

        return view('livros.show', compact('livro'));
    }
}