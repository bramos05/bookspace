<?php

namespace App\Http\Controllers;

use App\Models\Livro;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminLivroController extends Controller
{
    // Listar todos os livros na área administrativa
    public function index(Request $request)
    {
        $query = Livro::with('categoria');

        // Filtrar por estado de destaque
        if ($request->filled('destaque')) {
            $query->where('destaque', $request->destaque);
        }

        $livros = $query
            ->orderBy('titulo', 'asc')
            ->paginate(10)
            ->withQueryString();

        // Contar todos os livros destacados
        $totalDestaques = Livro::where('destaque', true)->count();

        return view('admin.livros.index', compact(
            'livros',
            'totalDestaques'
        ));
    }


    // Apresentar o formulário de criação de livros
    public function create()
    {
        $categorias = Categoria::orderBy('nome', 'asc')->get();

        return view('admin.livros.create', compact('categorias'));
    }

    // Guardar um novo livro na base de dados
    public function store(Request $request)
    {
        $dados = $request->validate([
            'categoria_id' => 'required|exists:categorias,id',
            'titulo' => 'required|string|max:255',
            'autor' => 'required|string|max:255',
            'descricao' => 'required|string',
            'editora' => 'nullable|string|max:255',
            'ano_publicacao' => 'nullable|integer|min:1000|max:2100',
            'isbn' => 'nullable|string|max:20',
            'destaque' => 'nullable|boolean',
            'imagem' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Converter o campo destaque para booleano
        $dados['destaque'] = $request->boolean('destaque');

        // Remover o ficheiro dos dados antes de criar o livro
        unset($dados['imagem']);

        // Verificar se foi selecionada uma imagem
        if ($request->hasFile('imagem')) {

            // Enviar a imagem para a Cloudinary
            $path = Storage::disk('cloudinary')
                ->putFile('bookspace-livros', $request->file('imagem'));

            if (!$path) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'imagem' => 'Não foi possível enviar a imagem. Tenta novamente.'
                    ]);
            }

            // Guardar o URL e o caminho da imagem
            $dados['imagem'] = Storage::disk('cloudinary')->url($path);
            $dados['imagem_public_id'] = $path;
        }

        // Criar o livro
        Livro::create($dados);

        return redirect()
            ->route('admin.livros.index')
            ->with('success', 'Livro criado com sucesso!');
    }

    // Apresentar o formulário de edição de livros
    public function edit(Livro $livro)
    {
        $categorias = Categoria::orderBy('nome', 'asc')->get();

        return view('admin.livros.edit', compact('livro', 'categorias'));
    }

    // Atualizar um livro na base de dados
    public function update(Request $request, Livro $livro)
    {
        $dados = $request->validate([
            'categoria_id' => 'required|exists:categorias,id',
            'titulo' => 'required|string|max:255',
            'autor' => 'required|string|max:255',
            'descricao' => 'required|string',
            'editora' => 'nullable|string|max:255',
            'ano_publicacao' => 'nullable|integer|min:1000|max:2100',
            'isbn' => 'nullable|string|max:20',
            'destaque' => 'nullable|boolean',
            'imagem' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Converter o campo destaque para booleano
        $dados['destaque'] = $request->boolean('destaque');

        // Remover o ficheiro dos dados antes de atualizar o livro
        unset($dados['imagem']);

        // Guardar o caminho da imagem anterior
        $imagemAnterior = $livro->imagem_public_id;

        // Verificar se foi selecionada uma nova imagem
        if ($request->hasFile('imagem')) {

            // Enviar a nova imagem para a Cloudinary
            $path = Storage::disk('cloudinary')
                ->putFile('bookspace-livros', $request->file('imagem'));

            if (!$path) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'imagem' => 'Não foi possível enviar a nova imagem. Tenta novamente.'
                    ]);
            }

            // Atualizar o URL e o caminho da imagem
            $dados['imagem'] = Storage::disk('cloudinary')->url($path);
            $dados['imagem_public_id'] = $path;
        }

        // Atualizar os dados do livro
        $livro->update($dados);

        // Eliminar a imagem anterior apenas se foi enviada uma nova
        if (
            $request->hasFile('imagem') &&
            $imagemAnterior
        ) {
            Storage::disk('cloudinary')->delete($imagemAnterior);
        }

        return redirect()
            ->route('admin.livros.index')
            ->with('success', 'Livro atualizado com sucesso!');
    }

    // Eliminar um livro da base de dados
    public function destroy(Livro $livro)
    {
        // Eliminar a imagem da Cloudinary, se existir
        if ($livro->imagem_public_id) {
            Storage::disk('cloudinary')->delete($livro->imagem_public_id);
        }

        // Eliminar o livro da base de dados
        $livro->delete();

        return redirect()
            ->route('admin.livros.index')
            ->with('success', 'Livro eliminado com sucesso!');
    }
}
