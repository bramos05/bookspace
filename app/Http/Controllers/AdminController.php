<?php

namespace App\Http\Controllers;

use App\Models\Livro;
use App\Models\Categoria;

class AdminController extends Controller
{
    // Apresentar o dashboard administrativo
    public function index()
    {
        // Contar o total de livros
        $totalLivros = Livro::count();

        // Contar o total de categorias
        $totalCategorias = Categoria::count();

        return view('admin.dashboard', compact(
            'totalLivros',
            'totalCategorias'
        ));
    }
}
