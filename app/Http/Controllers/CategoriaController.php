<?php

namespace App\Http\Controllers;

use App\Models\Categoria;

class CategoriaController extends Controller
{
    // Listar categorias
    public function index()
    {
        $categorias = Categoria::withCount('livros')
            ->orderBy('nome')
            ->get();

        return view('categorias.index', compact('categorias'));
    }

    // Mostrar detalhes de uma categoria
    public function show(Categoria $categoria)
    {
        $livros = $categoria->livros()
            ->orderBy('titulo')
            ->paginate(9);

        return view('categorias.show', compact(
            'categoria',
            'livros'
        ));
    }
}
