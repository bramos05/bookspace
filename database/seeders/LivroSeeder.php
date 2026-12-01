<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Livro;
use App\Models\Categoria;

class LivroSeeder extends Seeder
{
    public function run(): void
    {
        $livros = [
            [
                'titulo' => 'Os Lusíadas',
                'autor' => 'Luís de Camões',
                'descricao' => 'Uma das obras mais importantes da literatura portuguesa.',
                'editora' => 'Porto Editora',
                'ano_publicacao' => 1572,
                'isbn' => '9789720041234',
                'imagem' => 'https://placehold.co/400x600?text=Os+Lusiadas',
                'categoria' => 'História',
                'destaque' => true,
            ],
            [
                'titulo' => 'O Principezinho',
                'autor' => 'Antoine de Saint-Exupéry',
                'descricao' => 'Uma história sobre amizade, amor e descoberta.',
                'editora' => 'Editorial Presença',
                'ano_publicacao' => 1943,
                'isbn' => '9789722334567',
                'imagem' => 'https://placehold.co/400x600?text=O+Principezinho',
                'categoria' => 'Fantasia',
                'destaque' => true,
            ],
            [
                'titulo' => 'Orgulho e Preconceito',
                'autor' => 'Jane Austen',
                'descricao' => 'Um romance clássico sobre relações e sociedade.',
                'editora' => 'Penguin Books',
                'ano_publicacao' => 1813,
                'isbn' => '9780141439518',
                'imagem' => 'https://placehold.co/400x600?text=Orgulho+e+Preconceito',
                'categoria' => 'Romance',
                'destaque' => false,
            ],
            [
                'titulo' => '1984',
                'autor' => 'George Orwell',
                'descricao' => 'Uma obra sobre vigilância, poder e liberdade.',
                'editora' => 'Penguin Books',
                'ano_publicacao' => 1949,
                'isbn' => '9780451524935',
                'imagem' => 'https://placehold.co/400x600?text=1984',
                'categoria' => 'Ficção Científica',
                'destaque' => true,
            ],
            [
                'titulo' => 'O Código Da Vinci',
                'autor' => 'Dan Brown',
                'descricao' => 'Um mistério que envolve símbolos e investigações.',
                'editora' => 'Doubleday',
                'ano_publicacao' => 2003,
                'isbn' => '9780307474278',
                'imagem' => 'https://placehold.co/400x600?text=Codigo+Da+Vinci',
                'categoria' => 'Mistério',
                'destaque' => false,
            ],
        ];

        foreach ($livros as $dados) {
            $categoria = Categoria::where(
                'nome',
                $dados['categoria']
            )->first();

            $livro = Livro::updateOrCreate(
                ['isbn' => $dados['isbn']],
                [
                    'categoria_id' => $categoria->id,
                    'titulo' => $dados['titulo'],
                    'autor' => $dados['autor'],
                    'descricao' => $dados['descricao'],
                    'editora' => $dados['editora'],
                    'ano_publicacao' => $dados['ano_publicacao'],
                    'destaque' => $dados['destaque'],
                ]
            );

            if (!$livro->imagem) {
                $livro->update([
                    'imagem' => $dados['imagem'],
                ]);
            }
        }
    }
}