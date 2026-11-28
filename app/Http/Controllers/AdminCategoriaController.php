<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class AdminCategoriaController extends Controller
{
    // Listar categorias na área administrativa
    public function index()
    {
        $categorias = Categoria::withCount('livros')
            ->orderBy('nome', 'asc')
            ->paginate(10);

        return view('admin.categorias.index', compact('categorias'));
    }

    // Apresentar o formulário de criação de categorias
    public function create()
    {
        return view('admin.categorias.create');
    }

    // Guardar uma nova categoria na base de dados
    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => 'required|string|min:3|max:100',
            'descricao' => 'nullable|string',
        ], [
            'nome.required' => 'O nome da categoria é obrigatório.',
            'nome.min' => 'O nome deve ter pelo menos 3 caracteres.',
            'nome.max' => 'O nome não pode ultrapassar 100 caracteres.',
        ]);

        Categoria::create($dados);

        return redirect()
            ->route('admin.categorias.index')
            ->with('success', 'Categoria criada com sucesso!');
    }

    // Apresentar o formulário de edição de uma categoria
    public function edit(Categoria $categoria)
    {
        return view('admin.categorias.edit', compact('categoria'));
    }

    // Atualizar os dados de uma categoria
    public function update(Request $request, Categoria $categoria)
    {
        $dados = $request->validate([
            'nome' => 'required|string|min:3|max:100',
            'descricao' => 'nullable|string',
        ], [
            'nome.required' => 'O nome da categoria é obrigatório.',
            'nome.min' => 'O nome deve ter pelo menos 3 caracteres.',
            'nome.max' => 'O nome não pode ultrapassar 100 caracteres.',
        ]);

        $categoria->update($dados);

        return redirect()
            ->route('admin.categorias.index')
            ->with('success', 'Categoria atualizada com sucesso!');
    }

    // Eliminar uma categoria da base de dados
    public function destroy(Categoria $categoria)
    {
        // Verificar se existem livros associados à categoria
        if ($categoria->livros()->exists()) {

            return redirect()
                ->route('admin.categorias.index')
                ->with('error', 'Não é possível eliminar esta categoria porque existem livros associados.');
        }

        // Eliminar a categoria
        $categoria->delete();

        return redirect()
            ->route('admin.categorias.index')
            ->with('success', 'Categoria eliminada com sucesso!');
    }
}
